import sys
from ftplib import FTP

ftp = FTP()
ftp.connect('ruvip69.hostiman.ru', 21)
ftp.login('s277847', '!Vlad752312')
ftp.cwd('/www/exper')

print("Удаляем папку www рекурсивно...")

# Сначала удаляем всё внутри www
ftp.cwd('www')
lines = []
ftp.retrlines('LIST', lines.append)
for l in lines:
    parts = l.split()
    if len(parts) >= 8:
        fname = parts[-1]
        if fname not in ('.', '..'):
            try:
                ftp.rmd(fname)
                print(f"  Удалена папка: {fname}")
            except:
                try:
                    ftp.delete(fname)
                    print(f"  Удалён файл: {fname}")
                except:
                    print(f"  Не удалось удалить: {fname}")

ftp.cwd('..')
try:
    ftp.rmd('www')
    print("  ✅ Папка www удалена")
except Exception as e:
    print(f"  ❌ Не удалось удалить: {e}")

ftp.quit()
print("Готово!")
