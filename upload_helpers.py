import sys
from ftplib import FTP

FTP_SERVER = 'ruvip69.hostiman.ru'
FTP_PORT = 21
FTP_USER = 's277847'
FTP_PASS = '!Vlad752312'

local_files = [
    r'C:\Users\Vlad\Documents\Ptodjec\expmy\article-helper.php',
    r'C:\Users\Vlad\Documents\Ptodjec\expmy\breadcrumb-helper.php',
    r'C:\Users\Vlad\Documents\Ptodjec\expmy\faq-helper.php',
    r'C:\Users\Vlad\Documents\Ptodjec\expmy\geoip-helper.php',
    r'C:\Users\Vlad\Documents\Ptodjec\expmy\howto-helper.php',
    r'C:\Users\Vlad\Documents\Ptodjec\expmy\related-articles-helper.php',
    r'C:\Users\Vlad\Documents\Ptodjec\expmy\service-articles-helper.php',
]

ftp = FTP()
ftp.connect(FTP_SERVER, FTP_PORT)
ftp.login(FTP_USER, FTP_PASS)
ftp.cwd('/www/exper')
print(f"PWD: {ftp.pwd()}")

for local_path in local_files:
    filename = local_path.split('\\')[-1]
    try:
        with open(local_path, 'rb') as f:
            ftp.storbinary(f'STOR {filename}', f)
        print(f"✅ {filename}")
    except Exception as e:
        print(f"❌ {filename}: {e}")

ftp.quit()
print("Done!")
