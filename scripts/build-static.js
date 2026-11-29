#!/usr/bin/env node
/**
 * Builds static HTML for Vercel (public/) and keeps root HTML copies
 * for dual deployment alongside the PHP shared-hosting sources.
 */
const { execFileSync } = require('child_process');
const fs = require('fs');
const path = require('path');

const root = path.join(__dirname, '..');
const publicDir = path.join(root, 'public');

const pages = [
  ['index', 'index'],
  ['about', 'about'],
  ['services', 'services'],
  ['approach', 'approach'],
  ['enquiries', 'enquiries'],
  ['contact', 'contact'],
  ['privacy', 'privacy'],
  ['terms', 'terms'],
];

function copyDir(src, dest) {
  fs.mkdirSync(dest, { recursive: true });
  for (const entry of fs.readdirSync(src, { withFileTypes: true })) {
    if (entry.name === '.DS_Store') continue;
    const from = path.join(src, entry.name);
    const to = path.join(dest, entry.name);
    if (entry.isDirectory()) copyDir(from, to);
    else fs.copyFileSync(from, to);
  }
}

function rimraf(dir) {
  if (!fs.existsSync(dir)) return;
  for (const entry of fs.readdirSync(dir, { withFileTypes: true })) {
    const p = path.join(dir, entry.name);
    if (entry.isDirectory()) rimraf(p);
    else fs.unlinkSync(p);
  }
  fs.rmdirSync(dir);
}

fs.mkdirSync(publicDir, { recursive: true });

let usedPhp = false;
try {
  execFileSync('php', ['-v'], { stdio: 'ignore' });
  usedPhp = true;
} catch {}

if (usedPhp) {
  for (const [phpName, htmlName] of pages) {
    const out = execFileSync('php', [path.join(root, `${phpName}.php`)], {
      cwd: root,
      encoding: 'utf8',
      maxBuffer: 10 * 1024 * 1024,
    });
    fs.writeFileSync(path.join(root, `${htmlName}.html`), out);
    fs.writeFileSync(path.join(publicDir, `${htmlName}.html`), out);
  }
  console.log('Built HTML from PHP (root + public).');
} else {
  for (const [, htmlName] of pages) {
    const src = path.join(root, `${htmlName}.html`);
    if (!fs.existsSync(src)) throw new Error(`Missing ${htmlName}.html and PHP unavailable`);
    fs.copyFileSync(src, path.join(publicDir, `${htmlName}.html`));
  }
  console.log('Copied committed HTML into public/.');
}

const assetsSrc = path.join(root, 'assets');
const assetsDest = path.join(publicDir, 'assets');
if (fs.existsSync(assetsDest)) rimraf(assetsDest);
copyDir(assetsSrc, assetsDest);

for (const file of ['robots.txt', 'sitemap.xml']) {
  fs.copyFileSync(path.join(root, file), path.join(publicDir, file));
}

console.log('Static build complete → public/');
