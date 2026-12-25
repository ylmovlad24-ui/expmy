import sys
from ftplib import FTP

ftp = FTP()
ftp.connect('ruvip69.hostiman.ru', 21)
ftp.login('s277847', '!Vlad752312')

print(f"Текущая папка: {ftp.pwd()}")

# Переходим в корень хостинга ~/
try:
    ftp.cwd('/')
    print(f"Перешёл в корень: {ftp.pwd()}")
except Exception as e:
    print(f"Не удалось перейти в корень: {e}")
    sys.exit(1)

# Проверяем что есть
lines = []
ftp.retrlines('LIST', lines.append)
print("\nСодержимое корня:")
for l in lines:
    print(f"  {l}")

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

print("\nЗагружаю helper-файлы в корень:")
for local_path in files:
    filename = local_path.split('\\')[-1]
    try:
        with open(local_path, 'rb') as f:
            ftp.storbinary(f'STOR {filename}', f)
        print(f"✅ {filename}")
    except Exception as e:
        print(f"❌ {filename}: {e}")

ftp.quit()
print("\nГотово!")
