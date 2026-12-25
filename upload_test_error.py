import sys
from ftplib import FTP

ftp = FTP()
ftp.connect('ruvip69.hostiman.ru', 21)
ftp.login('s277847', '!Vlad752312')
ftp.cwd('/www/exper/avtotehnicheskaya')

local = r'C:\Users\Vlad\Documents\Ptodjec\expmy\_ftp_sync\avtotehnicheskaya\test-error.php'
with open(local, 'rb') as f:
    ftp.storbinary('STOR test-error.php', f)

print("Загружен: test-error.php")
ftp.quit()
