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

const browser = await puppeteer.launch({
  executablePath,
  headless: true,
  args: ['--no-sandbox', '--disable-dev-shm-usage'],
});

let failed = 0;

try {
  for (const width of widths) {
    const page = await browser.newPage();
    await page.setViewport({ width, height: 900, deviceScaleFactor: 1 });

    for (const target of targets) {
      const response = await page.goto(target, { waitUntil: 'networkidle0', timeout: 30000 });
      const status = response ? response.status() : 0;

      const metrics = await page.evaluate(() => {
        const root = document.documentElement;
        const nav = document.querySelector('header nav');
        const h1s = document.querySelectorAll('h1');
        const h1 = h1s[0] ?? null;

        return {
          clientWidth: root.clientWidth,
          scrollWidth: root.scrollWidth,
          bodyScrollWidth: document.body.scrollWidth,
          navDisplay: nav ? getComputedStyle(nav).display : null,
          h1Count: h1s.length,
          h1Size: h1 ? getComputedStyle(h1).fontSize : null,
          lang: root.lang,
          title: document.title,
        };
      });

      const overflow = metrics.scrollWidth > metrics.clientWidth + 1 || metrics.bodyScrollWidth > metrics.clientWidth + 1;
      const structureOk = metrics.h1Count === 1 && metrics.lang === 'id';
      if (status !== 200 || overflow || !structureOk) {
        failed++;
      }

      let menu = null;
      if (width < 1024) {
        const buttonSelector = 'button[aria-controls="menu-seluler"]';
        const initial = await page.$eval(buttonSelector, (element) => element.getAttribute('aria-expanded'));
        await page.click(buttonSelector);
        await new Promise((resolve) => setTimeout(resolve, 250));
        const opened = await page.$eval(buttonSelector, (element) => element.getAttribute('aria-expanded'));
        const panelVisible = await page.$eval('#menu-seluler', (element) => element.offsetParent !== null);
        await page.keyboard.press('Escape');
        await new Promise((resolve) => setTimeout(resolve, 250));
        const closed = await page.$eval(buttonSelector, (element) => element.getAttribute('aria-expanded'));

        menu = { initial, opened, panelVisible, closed };
        if (initial !== 'false' || opened !== 'true' || !panelVisible || closed !== 'false') {
          failed++;
        }
      }

      const screenshot = join(outputDirectory, `responsive-${slugFor(target)}-${width}.png`);
      await page.screenshot({ path: screenshot, fullPage: true });

      console.log(JSON.stringify({ target, width, status, overflow, structureOk, metrics, menu, screenshot }, null, 2));
    }

    await page.close();
  }
} finally {
  await browser.close();
}

if (failed > 0) {
  console.error(`\nPemeriksaan responsif gagal pada ${failed} kondisi.`);
  process.exit(1);
}

console.log(
  `\nPemeriksaan responsif lulus untuk ${targets.length} halaman pada 360px, 768px, dan 1280px.`
);
