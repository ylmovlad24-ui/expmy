#!/usr/bin/env python
# -*- coding: utf-8 -*-
"""
Финальный скрипт для CSS версионирования.
Просто заменяет все ?v=<любое> на ?v=9 и добавляет ?v=9 туда где его нет.
"""
import re
from pathlib import Path

ROOT = Path(__file__).parent

def fix_css_version(line):
    """Фиксит одну CSS ссылку"""
    if 'href="assets/css/' not in line:
        return line
    
    # Ищем паттерн href="assets/css/... .css..."
    start = line.find('href="assets/css/')
    if start == -1:
        return line
    
    end = line.find('"', start + 1)
    if end == -1:
        return line
    
    href = line[start:end+1]
    
    # Если уже есть ?v=, заменяем число на 9
    if '?v=' in href:
        # Находим позицию ?v=
        v_pos = href.find('?v=')
        rest = href[v_pos+3:]  # После ?v=
        num_end = 0
        for i, c in enumerate(rest):
            if c.isdigit():
                num_end = i
            else:
                break
        if num_end > 0:
            new_href = href[:v_pos+3] + '9' + rest[num_end:]
            line = line.replace(href, new_href)
    else:
        # Нет версии, добавляем ?v=9 перед закрывающей кавычкой
        # Находим .css
        css_pos = href.find('.css')
        if css_pos != -1:
            new_href = href[:css_pos+4] + '?v=9"'
            line = line.replace(href, new_href)
    
    return line

def update_html_file(html_file):
    """Обновляет CSS версии в одном HTML файле"""
    content = None
    for enc in ['utf-8', 'cp1251']:
        try:
            with open(html_file, 'r', encoding=enc) as f:
                content = f.read()
            break
        except (UnicodeDecodeError, UnicodeError):
            continue
    
    if content is None:
        return False
    
    lines = content.split('\n')
    changed = False
    
    for i, line in enumerate(lines):
        if 'href="assets/css/' in line:
            new_line = fix_css_version(line)
            if new_line != line:
                lines[i] = new_line
                changed = True
    
    if changed:
        with open(html_file, 'w', encoding='utf-8') as f:
            f.write('\n'.join(lines))
        return True
    return False

def main():
    html_files = []
    for pattern in ['*.html', '**/*.html']:
        html_files.extend(ROOT.glob(pattern))
    
    html_files = [f for f in html_files 
                  if 'components/' not in str(f) 
                  and 'node_modules/' not in str(f)
                  and '.gigacode' not in str(f)
                  and f.suffix == '.html']
    
    updated_count = 0
    print(f"Processing {len(html_files)} files...")
    for html_file in html_files:
        print(f"Checking: {html_file.relative_to(ROOT)}")
        result = update_html_file(html_file)
        print(f"Result: {result}")
        if result:
            print(f"UPDATED: {html_file.relative_to(ROOT)}")
            updated_count += 1
    
    print(f"\nDone! Updated {updated_count} files.")

if __name__ == '__main__':
    main()
