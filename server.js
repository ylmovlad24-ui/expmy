import http from 'http';
import fs from 'fs';
import path from 'path';
import { fileURLToPath } from 'url';

const __dirname = path.dirname(fileURLToPath(import.meta.url));
const PORT = 8000;

const mimeTypes = {
  '.html': 'text/html; charset=utf-8',
  '.css': 'text/css; charset=utf-8',
  '.js': 'text/javascript; charset=utf-8',
  '.json': 'application/json',
  '.png': 'image/png',
  '.jpg': 'image/jpeg',
  '.svg': 'image/svg+xml',
  '.woff': 'font/woff',
  '.woff2': 'font/woff2',
  '.txt': 'text/plain',
  '.xml': 'application/xml',
  '.ico': 'image/x-icon',
  '.webp': 'image/webp',
  '.ttf': 'font/ttf',
  '.otf': 'font/otf',
  '.eot': 'application/vnd.ms-fontobject',
};

function sendFile(res, filePath, isHtml) {
  const ext = path.extname(filePath);
  const contentType = mimeTypes[ext] || 'application/octet-stream';

  fs.readFile(filePath, (err, content) => {
    if (err) {
      if (err.code === 'ENOENT') {
        if (isHtml) {
          // SPA fallback: serve index.html
          const indexPath = path.join(__dirname, 'index.html');
          fs.readFile(indexPath, (err2, indexContent) => {
            if (err2) {
              res.writeHead(404);
              res.end('Not found');
            } else {
              res.writeHead(200, { 'Content-Type': 'text/html; charset=utf-8' });
              res.end(indexContent, 'utf-8');
            }
          });
        } else {
          res.writeHead(404);
          res.end('Not found');
        }
        return;
      }
      console.error(`Server error for ${filePath}:`, err.message);
      res.writeHead(500);
      res.end('Read error: ' + err.message);
      return;
    }

    // Remove BOM if present
    if (content.length >= 3 && content[0] === 0xEF && content[1] === 0xBB && content[2] === 0xBF) {
      content = content.slice(3);
    }
    res.writeHead(200, { 'Content-Type': contentType });
    res.end(content, 'utf-8');
  });
}

const server = http.createServer((req, res) => {
  let urlPath = req.url.split('?')[0];

  // Normalize root path
  if (urlPath === '/' || urlPath === '') {
    urlPath = '/index.html';
  }

  // Remove trailing slash (except for root)
  if (urlPath.length > 1 && urlPath.endsWith('/')) {
    urlPath = urlPath.slice(0, -1);
  }

  // Rewrite: if path contains /assets/, serve from root
  if (urlPath.includes('/assets/')) {
    urlPath = urlPath.split('/assets/')[1];
  }

  let filePath = path.join(__dirname, urlPath);

  // Security: ensure file is within __dirname
  if (!filePath.startsWith(__dirname)) {
    res.writeHead(403);
    res.end('Forbidden');
    return;
  }

  // If it's a directory, serve index.html
  if (fs.existsSync(filePath) && fs.statSync(filePath).isDirectory()) {
    filePath = path.join(filePath, 'index.html');
  }

  // Determine if this is an HTML path (SPA fallback target)
  const ext = path.extname(filePath);
  const isHtml = !ext || ext === '.html';

  console.log(`[${new Date().toISOString()}] ${req.method} ${urlPath} -> ${filePath}`);
  sendFile(res, filePath, isHtml);
});

server.listen(PORT, () => {
  console.log(`Server running at http://localhost:${PORT}/`);
});
