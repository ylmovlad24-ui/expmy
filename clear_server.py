#!/usr/bin/env python3
"""
Удаляет ВСЕ файлы на сервере, кроме корневой директории.
"""

import sys
from ftplib import FTP

FTP_SERVER = 'ruvip69.hostiman.ru'
FTP_PORT = 21
FTP_USER = 's277847'
FTP_PASS = '!Vlad752312'

ftp = FTP()
ftp.connect(FTP_SERVER, FTP_PORT)
ftp.login(FTP_USER, FTP_PASS)
print(f"Connected. PWD: {ftp.pwd()}")

# Переходим в корень сайта
ftp.cwd('/www/exper')
print(f"Changed to: {ftp.pwd()}")

# Получаем список всех файлов и директорий
lines = []
ftp.retrlines('LIST', lines.append)

deleted = 0
errors = 0

for line in lines:
    parts = line.split()
    if len(parts) < 8:
        continue
    
    filename = parts[-1]
    
    # Пропускаем . и ..
    if filename in ('.', '..'):
        continue
    
    # Пропускаем наш скрипт
    if filename == 'fix_domains.py':
        continue
    
    try:
        # Пробуем удалить как файл
        ftp.delete(filename)
        print(f"  ✅ Deleted: {filename}")
        deleted += 1
    except Exception:
        # Пробуем удалить как директорию
        try:
            ftp.rmd(filename)
            print(f"  ✅ Deleted dir: {filename}")
            deleted += 1
        except Exception as e:
            print(f"  ⚠️  Skip {filename}: {e}")
            errors += 1

ftp.quit()

print(f"\nУдалено: {deleted}")
print(f"Ошибки: {errors}")
print("Готово!")
