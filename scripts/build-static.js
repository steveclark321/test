#!/usr/bin/env node
const { execFileSync } = require('child_process');
const fs = require('fs');
const path = require('path');
const root = path.join(__dirname, '..');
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
    const from = path.join(src, entry.name);
    const to = path.join(dest, entry.name);
    if (entry.isDirectory()) copyDir(from, to);
    else fs.copyFileSync(from, to);
  }
}
let usedPhp = false;
try { execFileSync('php', ['-v'], { stdio: 'ignore' }); usedPhp = true; } catch {}
if (usedPhp) {
  for (const [phpName, htmlName] of pages) {
    const out = execFileSync('php', [path.join(root, `${phpName}.php`)], { cwd: root, encoding: 'utf8', maxBuffer: 10 * 1024 * 1024 });
    fs.writeFileSync(path.join(root, `${htmlName}.html`), out);
  }
  console.log('Built root HTML from PHP.');
} else {
  console.log('PHP unavailable — expecting committed HTML.');
}
console.log('Static build complete.');
