import os
import sys
from ftplib import FTP

FTP_SERVER = 'ruvip69.hostiman.ru'
FTP_PORT = 21
FTP_USER = 's277847'
FTP_PASS = '!Vlad752312'
REMOTE_DIR = '/www/exper'
LOCAL_DOWNLOAD_DIR = r'C:\ftp_sync_download'

def list_dir_structure(ftp, remote_path):
    entries = []
    ftp.cwd(remote_path)
    
    for entry in ftp.nlst():
        if entry in ('.', '..'):
            continue
        full_path = remote_path.rstrip('/') + '/' + entry
        try:
            ftp.cwd(full_path)
            ftp.cwd('..')
            entries.append(('dir', full_path))
            entries.extend(list_dir_structure(ftp, full_path))
        except Exception:
            entries.append(('file', full_path))
    
    return entries

def ensure_dir(path):
    """Ensure directory exists, handling race conditions."""
    try:
        os.makedirs(path, exist_ok=True)
    except FileExistsError:
        if os.path.isdir(path):
            pass  # Already exists as directory, OK
        else:
            raise

def download_all():
    ftp = FTP()
    ftp.connect(FTP_SERVER, FTP_PORT)
    ftp.login(FTP_USER, FTP_PASS)
    
    print("Connected to " + FTP_SERVER)
    print("Remote dir: " + REMOTE_DIR)
    
    print("\nScanning directory structure...")
    entries = list_dir_structure(ftp, REMOTE_DIR)
    print("Found " + str(len(entries)) + " entries")
    
    ensure_dir(LOCAL_DOWNLOAD_DIR)
    
    count = 0
    errors = 0
    for entry_type, entry_path in entries:
        if entry_type == 'file':
            rel_path = entry_path.replace(REMOTE_DIR + '/', '').replace('\\', '/')
            local_path = os.path.join(LOCAL_DOWNLOAD_DIR, rel_path.replace('/', os.sep))
            
            local_dir = os.path.dirname(local_path)
            if local_dir:
                ensure_dir(local_dir)
            
            try:
                with open(local_path, 'wb') as f:
                    ftp.retrbinary('RETR ' + entry_path, f.write)
                count += 1
                if count % 50 == 0:
                    print("  Downloaded " + str(count) + " files...")
            except Exception as e:
                errors += 1
                rel = entry_path.replace(REMOTE_DIR + '/', '')
                print("  Error: " + rel + " - " + str(e))
    
    ftp.quit()
    print("\nDownloaded " + str(count) + " files (" + str(errors) + " errors)")
    print("Saved to: " + LOCAL_DOWNLOAD_DIR)

if __name__ == '__main__':
    download_all()
