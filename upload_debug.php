import sys
from ftplib import FTP

ftp = FTP()
ftp.connect('ruvip69.hostiman.ru', 21)
ftp.login('s277847', '!Vlad752312')
ftp.cwd('/www/exper/avtotehnicheskaya')

local = r'C:\Users\Vlad\Documents\Ptodjec\expmy\_ftp_sync\avtotehnicheskaya\debug-full.php'
with open(local, 'rb') as f:
    ftp.storbinary('STOR debug-full.php', f)

print("Загружен: debug-full.php")

# Проверим что есть
lines = []
ftp.retrlines('LIST', lines.append)
for l in lines:
    print(f"  {l}")

ftp.quit()
