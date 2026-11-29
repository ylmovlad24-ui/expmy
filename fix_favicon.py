import os
import re

base = r'C:\Users\Анна\IdeaProjects\expmy'
fixed = []

for dp, dn, fn in os.walk(base):
    if '.gigacode_vsc' in dp:
        continue
    for f in fn:
        if f != 'index.html':
            continue
        filepath = os.path.join(dp, f)
        if dp == base:
            continue
        with open(filepath, 'r', encoding='utf-8') as fh:
            content = fh.read()
        new_content = content.replace('href="..favicon.svg"', 'href="favicon.svg"').replace('href="../..favicon.svg"', 'href="favicon.svg"')
        if new_content != content:
            with open(filepath, 'w', encoding='utf-8') as fh:
                fh.write(new_content)
            fixed.append(os.path.relpath(filepath, base))

print(f'Fixed {len(fixed)} files:')
for f in fixed:
    print(f'  {f}')
