import os
import shutil
from ftplib import FTP

FTP_SERVER = 'ruvip69.hostiman.ru'
FTP_PORT = 21
FTP_USER = 's277847'
FTP_PASS = '!Vlad752312'
REMOTE_DIR = '/www/exper'
LOCAL_DIST = r'C:\Users\Анна\IdeaProjects\expmy\dist'

def is_duplicate_path(remote_path):
    """Check if the remote path has duplicate directory names."""
    parts = remote_path.replace(REMOTE_DIR, '').strip('/').split('/')
    for i in range(len(parts) - 1):
        if parts[i] == parts[i+1]:
            return True
    return False

def has_backslash_in_name(remote_path):
    """Check if the filename contains a backslash."""
    filename = remote_path.split('/')[-1]
    return '\\' in filename

def list_files(ftp, remote_path):
    """List files recursively."""
    files = []
    ftp.cwd(remote_path)
    
    for entry in ftp.nlst():
        if entry in ('.', '..'):
            continue
        full_path = remote_path.rstrip('/') + '/' + entry
        try:
            ftp.cwd(full_path)
            ftp.cwd('..')
            # It's a directory - recurse
            files.extend(list_files(ftp, full_path))
        except Exception:
            # It's a file
            files.append(full_path)
    
    return files

def update_from_ftp():
    ftp = FTP()
    ftp.connect(FTP_SERVER, FTP_PORT)
    ftp.login(FTP_USER, FTP_PASS)
    
    print("Connecting to FTP...")
    all_files = list_files(ftp, REMOTE_DIR)
    print(f"Found {len(all_files)} files on FTP")
    
    updated = 0
    skipped = 0
    errors = 0
    
    for ftp_path in all_files:
        # Skip duplicate paths (e.g., avtotehnicheskaya/avtotehnicheskaya/index.html)
        if is_duplicate_path(ftp_path):
            skipped += 1
            continue
        
        # Skip files with backslash in name
        if has_backslash_in_name(ftp_path):
            skipped += 1
            continue
        
        # Get relative path
        rel_path = ftp_path.replace(REMOTE_DIR + '/', '').replace('\\', '/')
        local_path = os.path.join(LOCAL_DIST, rel_path.replace('/', os.sep))
        
        # Create directory
        os.makedirs(os.path.dirname(local_path), exist_ok=True)
        
        try:
            with open(local_path, 'wb') as f:
                ftp.retrbinary('RETR ' + ftp_path, f.write)
            updated += 1
        except Exception as e:
            errors += 1
            print(f"  Error: {rel_path} - {e}")
    
    ftp.quit()
    
    print(f"\n{'='*70}")
    print(f"Updated:  {updated} files")
    print(f"Skipped:  {skipped} files (duplicates/backslash names)")
    print(f"Errors:   {errors}")
    print(f"{'='*70}")

if __name__ == '__main__':
    update_from_ftp()
