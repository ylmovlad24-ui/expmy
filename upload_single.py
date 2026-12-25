import sys
from ftplib import FTP

ftp = FTP()
ftp.connect('ruvip69.hostiman.ru', 21)
ftp.login('s277847', '!Vlad752312')
ftp.cwd('/www/exper/avtotehnicheskaya')

local = r'C:\Users\Vlad\Documents\Ptodjec\expmy\_ftp_sync\avtotehnicheskaya\test-minimal.php'
with open(local, 'rb') as f:
    ftp.storbinary('STOR test-minimal.php', f)

print("Загружен: test-minimal.php")
ftp.quit()
