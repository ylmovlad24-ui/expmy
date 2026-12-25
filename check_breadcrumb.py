import sys
from ftplib import FTP

ftp = FTP()
ftp.connect('ruvip69.hostiman.ru', 21)
ftp.login('s277847', '!Vlad752312')
ftp.cwd('/www/exper')

print("Проверяю файлы в /www/exper/:")
files = ['breadcrumb-helper.php', 'geoip-helper.php', 'article-helper.php', 'faq-helper.php', 'howto-helper.php', 'related-articles-helper.php', 'service-articles-helper.php']
for f in files:
    try:
        size = ftp.size(f)
        print(f"  ✅ {f} — {size} байт")
    except:
        print(f"  ❌ {f} — НЕТ")

ftp.quit()
