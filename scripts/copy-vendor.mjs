import { copyFile, mkdir } from 'node:fs/promises';
import { dirname } from 'node:path';

const files = [
  ['node_modules/alpinejs/dist/cdn.min.js', 'public/assets/vendor/alpine.min.js'],
  ['node_modules/chart.js/dist/chart.umd.js', 'public/assets/vendor/chart.umd.js'],
];

for (const [source, target] of files) {
  await mkdir(dirname(target), { recursive: true });
  await copyFile(source, target);
  console.log(`  disalin  ${source} -> ${target}`);
}
