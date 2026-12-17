import os
import re

noscript = '<noscript><div><img src="https://mc.yandex.ru/watch/103560259" style="position:absolute; left:-9999px;" alt="" /></div></noscript>'

root = 'C:/Users/Анна/IdeaProjects/expmy'

for dirpath, dirnames, filenames in os.walk(root):
    # Skip unwanted directories
    dirnames[:] = [d for d in dirnames if d not in ('node_modules', 'dist', '.gigacode_vsc')]
    
    for filename in filenames:
        if filename == 'index.html':
            filepath = os.path.join(dirpath, filename)
            with open(filepath, 'r', encoding='utf-8') as f:
                content = f.read()
            
            if noscript in content:
                content = content.replace(noscript, '')
                content = content.replace(
                    '<div id="header-container"></div>',
                    '<div id="header-container"></div>\n  ' + noscript
                )
                with open(filepath, 'w', encoding='utf-8') as f:
                    f.write(content)
                print(f"Fixed: {filepath}")
            else:
                print(f"Skip: {filepath}")
