import os
from ftplib import FTP
import filecmp
import shutil

FTP_SERVER = 'ruvip69.hostiman.ru'
FTP_PORT = 21
FTP_USER = 's277847'
FTP_PASS = '!Vlad752312'
REMOTE_DIR = '/www/exper'
LOCAL_DOWNLOAD_DIR = r'C:\Users\Анна\IdeaProjects\expmy\_ftp_download'

def download_all_files():
    """Download all files from FTP to local directory."""
    ftp = FTP()
    ftp.connect(FTP_SERVER, FTP_PORT)
    ftp.login(FTP_USER, FTP_PASS)
    ftp.cwd(REMOTE_DIR)
    
    count = 0
    for entry in ftp.nlst():
        full_path = os.path.join(REMOTE_DIR, entry)
        if is_directory(ftp, full_path):
            download_recursive(ftp, full_path, LOCAL_DOWNLOAD_DIR)
        else:
            download_file(ftp, entry, LOCAL_DOWNLOAD_DIR)
            count += 1
    
    ftp.quit()
    print(f"\nDownloaded {count} files to {LOCAL_DOWNLOAD_DIR}")

def is_directory(ftp, path):
    """Check if a path is a directory."""
    try:
        ftp.voidcmd('TYPE I')
        ftp.cwd(path)
        ftp.cwd('..')
        return True
    except:
        return False

def download_file(ftp, filename, local_dir):
    """Download a single file."""
    local_path = os.path.join(local_dir, filename)
    try:
        with open(local_path, 'wb') as f:
            ftp.retrbinary(f'RETR {filename}', f.write)
        print(f"  Downloaded: {filename}")
    except Exception as e:
        print(f"  Error downloading {filename}: {e}")

def download_recursive(ftp, remote_path, local_base):
    """Recursively download all files from a directory."""
    # Create local directory
    relative = os.path.relpath(remote_path, REMOTE_DIR)
    local_dir = os.path.join(local_base, relative)
    os.makedirs(local_dir, exist_ok=True)
    
    # List directory
    ftp.cwd(remote_path)
    entries = ftp.nlst()
    
    for entry in entries:
        entry_path = os.path.join(remote_path, entry)
        if entry == '.' or entry == '..':
            continue
        if is_directory(ftp, entry_path):
            download_recursive(ftp, entry_path, local_base)
        else:
            local_file = os.path.join(local_dir, entry)
            try:
                with open(local_file, 'wb') as f:
                    ftp.retrbinary(f'RETR {entry}', f.write)
                print(f"  Downloaded: {relative}/{entry}" if relative else f"  Downloaded: {entry}")
            except Exception as e:
                print(f"  Error downloading {entry_path}: {e}")
    
    ftp.cwd('..')

def compare_with_local():
    """Compare downloaded files with local dist/ folder."""
    dist_dir = r'C:\Users\Анна\IdeaProjects\expmy\dist'
    
    if not os.path.exists(dist_dir):
        print(f"\nLocal dist/ directory not found at {dist_dir}")
        return
    
    print(f"\n{'='*60}")
    print("COMPARISON: FTP vs Local dist/")
    print(f"{'='*60}")
    
    only_on_ftp = []
    only_on_local = []
    different = []
    same = []
    
    # Get all relative paths from FTP download
    for root, dirs, files in os.walk(LOCAL_DOWNLOAD_DIR):
        for file in files:
            local_path = os.path.join(root, file)
            rel_path = os.path.relpath(local_path, LOCAL_DOWNLOAD_DIR)
            dist_path = os.path.join(dist_dir, rel_path)
            
            if os.path.exists(dist_path):
                if filecmp.cmp(local_path, dist_path, shallow=False):
                    same.append(rel_path)
                else:
                    different.append(rel_path)
            else:
                only_on_ftp.append(rel_path)
    
    # Find files only on local
    for root, dirs, files in os.walk(dist_dir):
        for file in files:
            local_path = os.path.join(root, file)
            rel_path = os.path.relpath(local_path, dist_dir)
            ftp_path = os.path.join(LOCAL_DOWNLOAD_DIR, rel_path)
            if not os.path.exists(ftp_path):
                only_on_local.append(rel_path)
    
    print(f"\nFiles on FTP only:      {len(only_on_ftp)}")
    print(f"Files on local only:     {len(only_on_local)}")
    print(f"Different files:         {len(different)}")
    print(f"Identical files:         {len(same)}")
    
    if only_on_ftp:
        print(f"\n--- Files ONLY on FTP (need to download) ---")
        for f in sorted(only_on_ftp):
            print(f"  + {f}")
    
    if only_on_local:
        print(f"\n--- Files ONLY on local (not on FTP) ---")
        for f in sorted(only_on_local):
            print(f"  - {f}")
    
    if different:
        print(f"\n--- Different files ---")
        for f in sorted(different):
            print(f"  ~ {f}")
    
    return {
        'only_on_ftp': only_on_ftp,
        'only_on_local': only_on_local,
        'different': different,
        'same': same
    }

def update_local_from_ftp():
    """Copy files from FTP download to local dist/ folder."""
    dist_dir = r'C:\Users\Анна\IdeaProjects\expmy\dist'
    
    print(f"\n{'='*60}")
    print("UPDATING local dist/ from FTP download...")
    print(f"{'='*60}")
    
    updated = 0
    for root, dirs, files in os.walk(LOCAL_DOWNLOAD_DIR):
        for file in files:
            src = os.path.join(root, file)
            rel_path = os.path.relpath(src, LOCAL_DOWNLOAD_DIR)
            dst = os.path.join(dist_dir, rel_path)
            
            os.makedirs(os.path.dirname(dst), exist_ok=True)
            
            if not os.path.exists(dst) or not filecmp.cmp(src, dst, shallow=False):
                shutil.copy2(src, dst)
                print(f"  Updated: {rel_path}")
                updated += 1
    
    print(f"\nUpdated {updated} files")

if __name__ == '__main__':
    print("Step 1: Downloading all files from FTP...")
    download_all_files()
    
    print("\nStep 2: Comparing with local dist/...")
    result = compare_with_local()
    
    if result and (result['only_on_ftp'] or result['different']):
        print("\n" + "="*60)
        print("Files from FTP are newer/different. Updating local dist/...")
        print("="*60)
        update_local_from_ftp()
        print("\nDone! Local dist/ is now synchronized with FTP.")
    elif result and not (result['only_on_ftp'] or result['different']):
        print("\nAll files are identical!")
    else:
        print("\nNo differences found or dist/ not available.")
