import os
from ftplib import FTP

FTP_SERVER = 'ruvip69.hostiman.ru'
FTP_PORT = 21
FTP_USER = 's277847'
FTP_PASS = '!Vlad752312'
REMOTE_DIR = '/www/exper'

def show_structure(ftp, remote_path, depth=0):
    """Show directory structure."""
    indent = "  " * depth
    ftp.cwd(remote_path)
    name = remote_path.split('/')[-1] or 'root'
    print(indent + "+ " + name)
    
    dirs = []
    files = []
    
    for entry in ftp.nlst():
        if entry in ('.', '..'):
            continue
        full_path = remote_path.rstrip('/') + '/' + entry
        try:
            ftp.cwd(full_path)
            ftp.cwd('..')
            dirs.append(entry)
        except Exception:
            files.append(entry)
    
    for d in sorted(dirs):
        show_structure(ftp, remote_path.rstrip('/') + '/' + d, depth + 1)
    
    for f in sorted(files):
        print(indent + "  - " + f)

ftp = FTP()
ftp.connect(FTP_SERVER, FTP_PORT)
ftp.login(FTP_USER, FTP_PASS)

print("FTP Directory Structure:")
print("=" * 50)
show_structure(ftp, REMOTE_DIR)
ftp.quit()
