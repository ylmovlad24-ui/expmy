const fs = require('fs');
const path = require('path');

const cssLinks = [
  'assets/css/components/hero.css?v=1',
  'assets/css/components/main-page.css?v=1',
  'assets/css/components/marquee.css?v=1',
  'assets/css/components/sections.css?v=1',
  'assets/css/components/buttons.css?v=1',
  'assets/css/components/velocity-effects.css?v=1',
  'assets/css/components/3d-cards.css?v=1',
].map(href => `  <link rel="stylesheet" href="${href}">`).join('\n');

const insertAfter = '<link rel="stylesheet" href="assets/css/components/footer.css';

function processFile(filePath) {
  try {
    let content = fs.readFileSync(filePath, 'utf8');
    
    if (content.includes('hero.css')) {
      return false; // Already has hero.css
    }
    
    const idx = content.indexOf(insertAfter);
    if (idx === -1) {
      return false; // Can't find insertion point
    }
    
    // Find the end of the line
    const lineEnd = content.indexOf('">', idx) + 2;
    const newContent = content.slice(0, lineEnd) + '\n' + cssLinks + content.slice(lineEnd);
    
    fs.writeFileSync(filePath, newContent, 'utf8');
    return true;
  } catch (err) {
    console.error('Error processing', filePath, err.message);
    return false;
  }
}

function walkDir(dir) {
  const entries = fs.readdirSync(dir, { withFileTypes: true });
  let count = 0;
  
  for (const entry of entries) {
    const fullPath = path.join(dir, entry.name);
    
    if (entry.name === 'node_modules' || entry.name === 'dist' || entry.name === 'content-extraction' || entry.name === '.gigacode') {
      continue;
    }
    
    if (entry.isDirectory()) {
      count += walkDir(fullPath);
    } else if (entry.name === 'index.html') {
      if (processFile(fullPath)) {
        console.log('Updated:', path.relative(process.cwd(), fullPath));
        count++;
      }
    }
  }
  
  return count;
}

const root = process.cwd();
const total = walkDir(root);
console.log(`\nTotal updated: ${total} files`);
