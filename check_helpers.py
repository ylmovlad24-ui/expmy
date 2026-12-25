import sys
from ftplib import FTP

FTP_SERVER = 'ruvip69.hostiman.ru'
FTP_PORT = 21
FTP_USER = 's277847'
FTP_PASS = '!Vlad752312'

ftp = FTP()
ftp.connect(FTP_SERVER, FTP_PORT)
ftp.login(FTP_USER, FTP_PASS)
ftp.cwd('/www/exper')

print("Проверяем helper-файлы на сервере:")
files = ['article-helper.php', 'breadcrumb-helper.php', 'faq-helper.php', 'geoip-helper.php', 'howto-helper.php', 'related-articles-helper.php', 'service-articles-helper.php']
for f in files:
    try:
        ftp.size(f)
        print(f"  ✅ {f} — существует")
    except:
        print(f"  ❌ {f} — НЕТ на сервере")

ftp.quit()
