import sys
from ftplib import FTP

ftp = FTP()
ftp.connect('ruvip69.hostiman.ru', 21)
ftp.login('s277847', '!Vlad752312')
ftp.cwd('/www/exper')

print(f"PWD: {ftp.pwd()}")
print("Содержимое /www/exper/:")
lines = []
ftp.retrlines('LIST', lines.append)
for l in lines:
    print(f"  {l}")

# Удаляем папку www рекурсивно
print("\nУдаляем папку www...")
try:
    ftp.rmd('www')
    print("  ✅ Папка www удалена")
except Exception as e:
    print(f"  ❌ Не удалось удалить www: {e}")
    # Пробуем удалить содержимое
    ftp.cwd('www')
    lines2 = []
    ftp.retrlines('LIST', lines2.append)
    for l in lines2:
        parts = l.split()
        if len(parts) >= 8:
            fname = parts[-1]
            if fname not in ('.', '..'):
                try:
                    ftp.rmd(fname)
                    print(f"    Удалена папка: {fname}")
                except:
                    try:
                        ftp.delete(fname)
                        print(f"    Удалён файл: {fname}")
                    except:
                        pass
    ftp.cwd('..')
    ftp.rmd('www')
    print("  ✅ Папка www удалена (после очистки)")

ftp.quit()
print("Готово!")
