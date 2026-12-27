import { execFileSync } from 'node:child_process';
import { existsSync, mkdirSync } from 'node:fs';
import { join } from 'node:path';
import puppeteer from 'puppeteer-core';

const candidates = [
  process.env.CHROME_PATH,
  'C:/Program Files/Google/Chrome/Application/chrome.exe',
  'C:/Program Files (x86)/Google/Chrome/Application/chrome.exe',
  process.env.LOCALAPPDATA ? join(process.env.LOCALAPPDATA, 'Google/Chrome/Application/chrome.exe') : null,
  'C:/Program Files/Microsoft/Edge/Application/msedge.exe',
  'C:/Program Files (x86)/Microsoft/Edge/Application/msedge.exe',
].filter(Boolean);

const executablePath = candidates.find((candidate) => existsSync(candidate));

if (!executablePath) {
  console.error('Chrome atau Edge tidak ditemukan. Atur CHROME_PATH.');
  process.exit(1);
}

const baseUrl = new URL(process.argv[2] ?? 'http://localhost:8000/website/');
const widths = [360, 768, 1280];
const outputDirectory = join(process.cwd(), 'storage', 'logs');
mkdirSync(outputDirectory, { recursive: true });

const relativePaths = ['', 'profil', 'publikasi', 'publikasi/dokumen'];
const targets = relativePaths.map((path) => new URL(path, baseUrl).href);

try {
  const listingResponse = await fetch(targets[2]);
  if (listingResponse.ok) {
    const listingHtml = await listingResponse.text();
    const detailMatch = listingHtml.match(/href="([^"]*\/publikasi\/berita\/[^"]+)"/);
    if (detailMatch) {
      targets.push(new URL(detailMatch[1].replaceAll('&amp;', '&'), baseUrl).href);
    }
  }
} catch {
  // Halaman detail opsional; kegagalan penemuan tautan tidak menghentikan pemeriksaan halaman utama.
}

function slugFor(target) {
  const url = new URL(target);
  const basePath = baseUrl.pathname.endsWith('/') ? baseUrl.pathname : baseUrl.pathname + '/';
  const relative = url.pathname.startsWith(basePath) ? url.pathname.slice(basePath.length) : url.pathname.replace(/^\/+/, '');
  const clean = relative.replace(/\/+$/, '').replace(/[^a-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
  return clean === '' ? 'beranda' : clean;
}

const adminPaths = [
  'admin',
  'admin/berita',
  'admin/berita/tambah',
  'admin/kategori',
  'admin/kategori/tambah',
  'admin/dokumen',
  'admin/dokumen/tambah',
  'admin/statistik',
  'admin/statistik/tambah',
  'admin/akun',
  'admin/akun/tambah',
];

const adminTargets = adminPaths.map((path) => new URL(path, baseUrl).href);
const loginTarget = new URL('admin/login', baseUrl).href;

function runPhpFixture(args) {
  return execFileSync('php', [join(process.cwd(), 'tests', 'admin_fixture.php'), ...args], {
    cwd: process.cwd(),
    encoding: 'utf8',
  }).trim();
}

async function measurePage(page, target) {
  const response = await page.goto(target, { waitUntil: 'networkidle0', timeout: 30000 });
  const status = response ? response.status() : 0;

  const metrics = await page.evaluate(() => {
    const root = document.documentElement;
    const h1s = document.querySelectorAll('h1');
    const h1 = h1s[0] ?? null;

    return {
      clientWidth: root.clientWidth,
      scrollWidth: root.scrollWidth,
      bodyScrollWidth: document.body.scrollWidth,
      h1Count: h1s.length,
      h1Size: h1 ? getComputedStyle(h1).fontSize : null,
      lang: root.lang,
      title: document.title,
    };
  });

  const overflow = metrics.scrollWidth > metrics.clientWidth + 1 || metrics.bodyScrollWidth > metrics.clientWidth + 1;
  const structureOk = metrics.h1Count === 1 && metrics.lang === 'id';

  return { status, overflow, structureOk, metrics };
}

async function checkMenu(page, width, buttonSelector, panelSelector, minDesktopWidth) {
  if (width >= minDesktopWidth) {
    return null;
  }

  const initial = await page.$eval(buttonSelector, (element) => element.getAttribute('aria-expanded'));
  await page.click(buttonSelector);
  await new Promise((resolve) => setTimeout(resolve, 250));
  const opened = await page.$eval(buttonSelector, (element) => element.getAttribute('aria-expanded'));
  const panelVisible = await page.$eval(panelSelector, (element) => element.offsetParent !== null);
  await page.keyboard.press('Escape');
  await new Promise((resolve) => setTimeout(resolve, 250));
  const closed = await page.$eval(buttonSelector, (element) => element.getAttribute('aria-expanded'));

  return { initial, opened, panelVisible, closed };
}

function menuOk(menu) {
  return menu === null || (menu.initial === 'false' && menu.opened === 'true' && menu.panelVisible && menu.closed === 'false');
}

const browser = await puppeteer.launch({
  executablePath,
  headless: true,
  args: ['--no-sandbox', '--disable-dev-shm-usage'],
});

let failed = 0;
let fixtureUsername = null;
let adminPagesChecked = 0;

try {
  for (const width of widths) {
    const page = await browser.newPage();
    await page.setViewport({ width, height: 900, deviceScaleFactor: 1 });

    for (const target of targets) {
      const { status, overflow, structureOk, metrics } = await measurePage(page, target);
      if (status !== 200 || overflow || !structureOk) {
        failed++;
      }

      const menu = await checkMenu(page, width, 'button[aria-controls="menu-seluler"]', '#menu-seluler', 1024);
      if (!menuOk(menu)) {
        failed++;
      }

      const screenshot = join(outputDirectory, `responsive-${slugFor(target)}-${width}.png`);
      await page.screenshot({ path: screenshot, fullPage: true });

      console.log(JSON.stringify({ target, width, status, overflow, structureOk, metrics, menu, screenshot }, null, 2));
    }

    await page.close();
  }

  // Pemeriksaan halaman login admin tanpa sesi.
  for (const width of widths) {
    const page = await browser.newPage();
    await page.setViewport({ width, height: 900, deviceScaleFactor: 1 });
    const { status, overflow, structureOk, metrics } = await measurePage(page, loginTarget);
    if (status !== 200 || overflow || !structureOk) {
      failed++;
    }

    const screenshot = join(outputDirectory, `responsive-admin-login-${width}.png`);
    await page.screenshot({ path: screenshot, fullPage: true });
    console.log(JSON.stringify({ target: loginTarget, width, status, overflow, structureOk, metrics, screenshot }, null, 2));
    await page.close();
  }

  const fixture = JSON.parse(runPhpFixture(['create']));
  fixtureUsername = fixture.username;

  const loginPage = await browser.newPage();
  await loginPage.setViewport({ width: 1280, height: 900, deviceScaleFactor: 1 });
  await loginPage.goto(loginTarget, { waitUntil: 'networkidle0', timeout: 30000 });
  await loginPage.type('#login-username', fixture.username);
  await loginPage.type('#login-password', fixture.password);
  await Promise.all([
    loginPage.waitForNavigation({ waitUntil: 'networkidle0', timeout: 30000 }),
    loginPage.click('form button[type="submit"]'),
  ]);

  const loggedInUrl = loginPage.url();
  if (!loggedInUrl.endsWith('/admin')) {
    throw new Error(`Login admin gagal, URL akhir: ${loggedInUrl}`);
  }
  await loginPage.close();

  // Pemeriksaan halaman panel admin dengan sesi login sementara.
  for (const width of widths) {
    const page = await browser.newPage();
    await page.setViewport({ width, height: 900, deviceScaleFactor: 1 });

    for (const target of adminTargets) {
      const { status, overflow, structureOk, metrics } = await measurePage(page, target);
      const isLoginPage = page.url().endsWith('/admin/login');
      if (status !== 200 || overflow || !structureOk || isLoginPage) {
        failed++;
      }

      const menu = await checkMenu(page, width, 'button[aria-controls="menu-admin"]', '#menu-admin', 1280);
      if (!menuOk(menu)) {
        failed++;
      }

      const screenshot = join(outputDirectory, `responsive-${slugFor(target)}-${width}.png`);
      await page.screenshot({ path: screenshot, fullPage: true });
      adminPagesChecked++;

      console.log(JSON.stringify({ target, width, status, overflow, structureOk, metrics, menu, screenshot }, null, 2));
    }

    await page.close();
  }
} finally {
  if (fixtureUsername !== null) {
    try {
      runPhpFixture(['delete', fixtureUsername]);
    } catch (error) {
      console.error(`Gagal menghapus akun fixture browser: ${error.message}`);
      failed++;
    }
  }
  await browser.close();
}

if (failed > 0) {
  console.error(`\nPemeriksaan responsif gagal pada ${failed} kondisi.`);
  process.exit(1);
}

console.log(
  `\nPemeriksaan responsif lulus untuk ${targets.length} halaman publik dan ${adminPagesChecked} tampilan panel admin pada 360px, 768px, dan 1280px.`
);
