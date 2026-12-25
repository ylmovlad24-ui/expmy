#!/usr/bin/env python3
"""
Заменяет xn----7sbabhqelfgadyzi6bskfx9tpb.xn--p1acf на независимая-экспертиза.рус во всех файлах проекта.
"""

import os
import sys

LOCAL_DIR = r'C:\Users\Vlad\Documents\Ptodjec\expmy'
OLD_DOMAIN = 'xn----7sbabhqelfgadyzi6bskfx9tpb.xn--p1acf'
NEW_DOMAIN = 'xn----7sbabhqelfgadyzi6bskfx9tpb.xn--p1acf'  # независимая-экспертиза.рус в IDN

# Файлы, которые НЕ трогаем
SKIP_DIRS = {'.git', '.gigacode', '.gigacode_vsc', '.gigaide', 'archive', 'content-extraction', '_ftp_sync', '_ftp_download', 'node_modules', '.idea'}
SKIP_FILES = {'.gitignore', '.eslintrc.json', '.eslintignore', '.prettierrc', '.prettierignore',
              'package.json', 'package-lock.json', 'vite.config.js', 'build.js', 'update_pages.js',
              'server.js', 'local-server.cjs', 'router.php', 'config.php', 'README.md',
              'compare_ftp.py', 'download_ftp.py', 'upload_ftp.py', 'show_ftp_structure.py',
              'update_from_ftp.py', 'compare_ftp_direct.py', 'ftp_cmd.txt', 'ftp_cmd2.txt',
              'download_output.txt', 'exper.tar.gz', 'add_bitrix.py', 'add_metrika.py',
              'cleanup_duplicates.py', 'fix-noscript.py', 'fix-noscript.ps1', 'convert.ps1',
              'update-css-versions.py', 'fix-paths.py', 'fix-tovarovedcheskaya.py',
              'deploy_ftp.py', 'upload_helpers.py', 'check_helpers.py', 'upload_test.php',
              'upload_debug.php', 'upload_all_helpers.py', 'upload_changes.py', 'deploy_progress.txt', 'deploy_report.txt'}

modified = 0
skipped = 0
not_found = 0

for root, dirs, files in os.walk(LOCAL_DIR):
    dirs[:] = [d for d in dirs if d not in SKIP_DIRS]
    for filename in files:
        if filename in SKIP_FILES:
            skipped += 1
            continue
        
        filepath = os.path.join(root, filename)
        rel_path = os.path.relpath(filepath, LOCAL_DIR)
        
        try:
            with open(filepath, 'r', encoding='utf-8') as f:
                content = f.read()
            
            if OLD_DOMAIN in content:
                new_content = content.replace(OLD_DOMAIN, NEW_DOMAIN)
                with open(filepath, 'w', encoding='utf-8') as f:
                    f.write(new_content)
                modified += 1
                print(f"  ✅ {rel_path}")
            else:
                not_found += 1
        except Exception as e:
            print(f"  ❌ {rel_path}: {e}")

print(f"\nИзменено: {modified}")
print(f"Пропущено: {skipped}")
print(f"Без замены: {not_found}")
