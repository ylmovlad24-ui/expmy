import sys
from ftplib import FTP

ftp = FTP()
ftp.connect('ruvip69.hostiman.ru', 21)
ftp.login('s277847', '!Vlad752312')

# Переходим на уровень выше — в /var/www/s277847/data/www/
try:
    ftp.cwd('/var/www/s277847/data/www')
    print(f"✅ Перешёл в: {ftp.pwd()}")
except Exception as e:
    print(f"❌ Не удалось перейти: {e}")
    print(f"Текущая папка: {ftp.pwd()}")
    sys.exit(1)

files = [
    r'C:\Users\Vlad\Documents\Ptodjec\expmy\breadcrumb-helper.php',
    r'C:\Users\Vlad\Documents\Ptodjec\expmy\geoip-helper.php',
    r'C:\Users\Vlad\Documents\Ptodjec\expmy\article-helper.php',
    r'C:\Users\Vlad\Documents\Ptodjec\expmy\faq-helper.php',
    r'C:\Users\Vlad\Documents\Ptodjec\expmy\howto-helper.php',
    r'C:\Users\Vlad\Documents\Ptodjec\expmy\related-articles-helper.php',
    r'C:\Users\Vlad\Documents\Ptodjec\expmy\service-articles-helper.php',
    r'C:\Users\Vlad\Documents\Ptodjec\expmy\geoip.php',
]

for local_path in files:
    filename = local_path.split('\\')[-1]
    try:
        with open(local_path, 'rb') as f:
            ftp.storbinary(f'STOR {filename}', f)
        print(f"✅ {filename}")
    except Exception as e:
        print(f"❌ {filename}: {e}")

ftp.quit()
print("Готово!")
