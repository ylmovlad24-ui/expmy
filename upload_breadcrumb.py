import sys
from ftplib import FTP

ftp = FTP()
ftp.connect('ruvip69.hostiman.ru', 21)
ftp.login('s277847', '!Vlad752312')
ftp.cwd('/www/exper')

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
        print(f"OK {filename}")
    except Exception as e:
        print(f"FAIL {filename}: {e}")

ftp.quit()
print("Done")
