import { build } from 'vite';
import fs from 'fs';
import path from 'path';
import { fileURLToPath } from 'url';

const __dirname = path.dirname(fileURLToPath(import.meta.url));

function copyFileSync(src, dest) {
  if (!fs.existsSync(src)) return;
  fs.copyFileSync(src, dest);
}

function copyDirSync(src, dest) {
  if (!fs.existsSync(src)) return;
  fs.mkdirSync(dest, { recursive: true });
  for (const entry of fs.readdirSync(src)) {
    if (entry === 'node_modules') continue;
    if (entry === '.gigacode_vsc') continue;
    if (entry === '.gigacode') continue;
    const srcPath = path.join(src, entry);
    const destPath = path.join(dest, entry);
    const stat = fs.statSync(srcPath);
    if (stat.isDirectory()) {
      copyDirSync(srcPath, destPath);
    } else {
      copyFileSync(srcPath, destPath);
    }
  }
}

async function buildProject() {
  console.log('Building CSS/JS with Vite...');
  try {
    await build();
    console.log('Vite build complete.');
  } catch (err) {
    console.error('Vite build failed:', err);
    process.exit(1);
  }

  console.log('Copying static files to dist/...');

  // Static root files
  const staticFiles = [
    'index.html',
    '404.html',
    'favicon.svg',
    'robots.txt',
    'sitemap.xml',
    'verify-avto.txt',
    '.htaccess',
    'privacy.html',
  ];
  for (const file of staticFiles) {
    copyFileSync(path.join(__dirname, file), path.join(__dirname, 'dist', file));
  }

  // Page directories
  const entries = fs.readdirSync(__dirname);
  for (const entry of entries) {
    const fullPath = path.join(__dirname, entry);
    if (!fs.statSync(fullPath).isDirectory()) continue;
    if (entry.startsWith('.')) continue;
    if (entry === 'node_modules') continue;
    if (entry === 'dist') continue;
    if (entry === 'docs') continue;
    if (entry === 'content-extraction') continue;
    if (entry === 'api') continue;

    const indexHtml = path.join(fullPath, 'index.html');
    if (fs.existsSync(indexHtml)) {
      copyDirSync(fullPath, path.join(__dirname, 'dist', entry));
    }
  }

  // Copy fonts and JS separately
  const fontsSrc = path.join(__dirname, 'assets', 'fonts');
  const fontsDest = path.join(__dirname, 'dist', 'assets', 'fonts');
  copyDirSync(fontsSrc, fontsDest);

  const jsSrc = path.join(__dirname, 'assets', 'js');
  const jsDest = path.join(__dirname, 'dist', 'assets', 'js');
  copyDirSync(jsSrc, jsDest);

  // Copy components
  const componentsSrc = path.join(__dirname, 'components');
  const componentsDest = path.join(__dirname, 'dist', 'components');
  copyDirSync(componentsSrc, componentsDest);

  // Copy CSS pages
  const cssPagesSrc = path.join(__dirname, 'assets', 'css', 'pages');
  const cssPagesDest = path.join(__dirname, 'dist', 'assets', 'css', 'pages');
  copyDirSync(cssPagesSrc, cssPagesDest);

  // Copy CSS components
  const cssComponentsSrc = path.join(__dirname, 'assets', 'css', 'components');
  const cssComponentsDest = path.join(__dirname, 'dist', 'assets', 'css', 'components');
  copyDirSync(cssComponentsSrc, cssComponentsDest);

  console.log('Build complete. Output: dist/');
}

buildProject();
