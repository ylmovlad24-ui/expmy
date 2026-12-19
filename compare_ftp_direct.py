import os
import hashlib
from ftplib import FTP

FTP_SERVER = 'ruvip69.hostiman.ru'
FTP_PORT = 21
FTP_USER = 's277847'
FTP_PASS = '!Vlad752312'
REMOTE_DIR = '/www/exper'
LOCAL_DIR = r'C:\Users\Vlad\Documents\Ptodjec\expmy'

def get_file_hash(ftp, filepath):
    """Get MD5 hash of file from FTP without saving."""
    md5 = hashlib.md5()
    def chunk_handler(chunk):
        md5.update(chunk)
    try:
        ftp.retrbinary(f'RETR {filepath}', chunk_handler)
        return md5.hexdigest()
    except Exception as e:
        return None

def list_files(ftp, remote_path):
    """List all files recursively."""
    files = []
    ftp.cwd(remote_path)
    
    for entry in ftp.nlst():
        if entry in ('.', '..'):
            continue
        full_path = remote_path.rstrip('/') + '/' + entry
        try:
            ftp.cwd(full_path)
            ftp.cwd('..')
            files.extend(list_files(ftp, full_path))
        except Exception:
            files.append(full_path)
    
    return files

def get_local_hash(filepath):
    """Get MD5 hash of local file."""
    try:
        md5 = hashlib.md5()
        with open(filepath, 'rb') as f:
            for chunk in iter(lambda: f.read(8192), b''):
                md5.update(chunk)
        return md5.hexdigest()
    except:
        return None

def get_local_size(filepath):
    try:
        return os.path.getsize(filepath)
    except:
        return None

def get_ftp_size(ftp, filepath):
    try:
        ftp.size(filepath)
    except:
        return None

def main():
    print("Connecting to FTP...")
    ftp = FTP()
    ftp.connect(FTP_SERVER, FTP_PORT)
    ftp.login(FTP_USER, FTP_PASS)
    
    all_files = list_files(ftp, REMOTE_DIR)
    print(f"Found {len(all_files)} files on FTP\n")
    
    only_on_ftp = []
    only_on_local = []
    different_size = []
    same_size = []
    
    for ftp_path in all_files:
        # Get relative path
        rel_path = ftp_path.replace(REMOTE_DIR + '/', '').replace('\\', '/')
        local_path = os.path.join(LOCAL_DIR, rel_path.replace('/', os.sep))
        
        if not os.path.exists(local_path):
            only_on_ftp.append(rel_path)
            continue
        
        # Compare sizes first (fast)
        ftp_size = get_ftp_size(ftp, ftp_path)
        local_size = get_local_size(local_path)
        
        if ftp_size != local_size:
            different_size.append((rel_path, ftp_size, local_size))
        else:
            same_size.append(rel_path)
    
    # Find local files not on FTP
    for root, dirs, files in os.walk(LOCAL_DIR):
        for file in files:
            local_full = os.path.join(root, file)
            rel = os.path.relpath(local_full, LOCAL_DIR).replace('\\', '/')
            
            # Skip our own scripts and non-site files
            if rel.replace('/', os.sep) in [f.replace('\\', '/') for f in [
                'compare_ftp_direct.py', 'download_ftp.py', 'upload_ftp.py',
                'show_ftp_structure.py', 'update_from_ftp.py', 'compare_ftp.py',
                'ftp_cmd.txt', 'ftp_cmd2.txt', '_ftp_download', 'download_output.txt',
                'exper.tar.gz', 'router.php', 'server.js', 'build.js',
                'package.json', 'package-lock.json', 'vite.config.js',
                '.eslintrc.json', '.eslintignore', '.gitignore',
                '.prettierrc', '.prettierignore', '.git-commit-msg.txt',
                'README.md', 'robots.txt', 'sitemap.xml', 'verify-avto.txt',
                '404.html', '.htaccess', 'config.php', 'index.php',
                'fix-noscript.py', 'fix-noscript.ps1', 'convert.ps1',
                'update-css-versions.py', 'fix-paths.py', 'fix-tovarovedcheskaya.py',
                'add_bitrix.py', 'add_metrika.py', 'cleanup_duplicates.py',
                'local-server.cjs', 'update_pages.js'
            ]]:
                continue
            
            # Check if file exists on FTP
            ftp_rel = rel.replace('/', os.sep)
            ftp_full = os.path.join(LOCAL_DIR, ftp_rel)
            if not os.path.exists(ftp_full):
                # Check if it would match any FTP path
                found = False
                for fp in [f.replace(REMOTE_DIR + '/', '').replace('\\', '/') for f in all_files]:
                    if fp == rel:
                        found = True
                        break
                if not found:
                    only_on_local.append(rel)
    
    ftp.quit()
    
    print("=" * 80)
    print("COMPARISON: FTP vs Local")
    print("=" * 80)
    print(f"Files ONLY on FTP (not on local):    {len(only_on_ftp)}")
    print(f"Files ONLY on local (not on FTP):    {len(only_on_local)}")
    print(f"Different sizes:                     {len(different_size)}")
    print(f"Same size:                           {len(same_size)}")
    
    if only_on_ftp:
        print(f"\n{'='*80}")
        print("FILES ONLY ON FTP:")
        print(f"{'='*80}")
        for f in sorted(only_on_ftp)[:50]:
            print(f"  + {f}")
        if len(only_on_ftp) > 50:
            print(f"  ... and {len(only_on_ftp) - 50} more")
    
    if only_on_local:
        print(f"\n{'='*80}")
        print("FILES ONLY ON LOCAL:")
        print(f"{'='*80}")
        for f in sorted(only_on_local)[:50]:
            print(f"  - {f}")
        if len(only_on_local) > 50:
            print(f"  ... and {len(only_on_local) - 50} more")
    
    if different_size:
        print(f"\n{'='*80}")
        print("FILES WITH DIFFERENT SIZE:")
        print(f"{'='*80}")
        for rel, ftp_size, local_size in sorted(different_size, key=lambda x: x[0])[:50]:
            ftp_str = f"{ftp_size:,}" if ftp_size else "?"
            local_str = f"{local_size:,}" if local_size else "?"
            print(f"  ~ {rel}  (FTP: {ftp_str} | Local: {local_str})")
        if len(different_size) > 50:
            print(f"  ... and {len(different_size) - 50} more")

if __name__ == '__main__':
    main()
