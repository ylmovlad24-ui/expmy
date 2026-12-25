import sys
from ftplib import FTP

FTP_SERVER = 'ruvip69.hostiman.ru'
FTP_PORT = 21
FTP_USER = 's277847'
FTP_PASS = '!Vlad752312'

ftp = FTP()
ftp.connect(FTP_SERVER, FTP_PORT)
ftp.login(FTP_USER, FTP_PASS)
print(f"Connected. PWD: {ftp.pwd()}")

# Try to change to the directory
try:
    ftp.cwd('/www/exper/avtotehnicheskaya')
    print(f"CWD success: {ftp.pwd()}")
except Exception as e:
    print(f"CWD failed: {e}")

# Upload test-include.php
local_path = r'C:\Users\Vlad\Documents\Ptodjec\expmy\_ftp_sync\avtotehnicheskaya\test-include.php'
remote_path = 'test-include.php'

with open(local_path, 'rb') as f:
    ftp.storbinary(f'STOR {remote_path}', f)

print("Uploaded successfully!")
print(f"Files in directory:")
lines = []
ftp.retrlines('LIST', lines.append)
for line in lines:
    print(f"  {line}")

ftp.quit()
print("Done!")
