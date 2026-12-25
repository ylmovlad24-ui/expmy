import sys
from ftplib import FTP

ftp = FTP()
ftp.connect('ruvip69.hostiman.ru', 21)
ftp.login('s277847', '!Vlad752312')
ftp.cwd('/www/exper')

local = r'C:\Users\Vlad\Documents\Ptodjec\expmy\geoip.php'
with open(local, 'rb') as f:
    ftp.storbinary('STOR geoip.php', f)

print("Загружен: geoip.php (исправленный)")
ftp.quit()
