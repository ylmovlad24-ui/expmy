import sys
from ftplib import FTP

ftp = FTP()
ftp.connect('ruvip69.hostiman.ru', 21)
ftp.login('s277847', '!Vlad752312')
ftp.cwd('/www/exper')

print("Проверяю breadcrumb-helper.php:")
try:
    size = ftp.size('breadcrumb-helper.php')
    print(f"✅ Файл существует — {size} байт")
except Exception as e:
    print(f"❌ Файл НЕ найден: {e}")

# Проверяю все helper-файлы
files = ['breadcrumb-helper.php', 'geoip-helper.php', 'article-helper.php', 'faq-helper.php', 'howto-helper.php', 'related-articles-helper.php', 'service-articles-helper.php']
print("\nВсе helper-файлы:")
for f in files:
    try:
        size = ftp.size(f)
        print(f"  ✅ {f} — {size} байт")
    except:
        print(f"  ❌ {f} — НЕТ")

ftp.quit()
