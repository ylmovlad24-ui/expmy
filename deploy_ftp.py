import os
import sys
from ftplib import FTP

FTP_SERVER = 'ruvip69.hostiman.ru'
FTP_PORT = 21
FTP_USER = 's277847'
FTP_PASS = '!Vlad752312'
REMOTE_DIR = '/www/exper'
LOCAL_DIR = r'C:\Users\Vlad\Documents\Ptodjec\expmy'

SKIP_DIRS = {'.git', '.gigacode', '.gigacode_vsc', '.gigaide', 'archive', 'content-extraction', '_ftp_sync', '_ftp_download', 'node_modules', '.idea'}
SKIP_FILES = {
    '.gitignore', '.eslintrc.json', '.eslintignore',
    '.prettierrc', '.prettierignore', '.git-commit-msg.txt',
    'package.json', 'package-lock.json', 'vite.config.js',
    'build.js', 'update_pages.js', 'server.js', 'local-server.cjs',
    'router.php', 'config.php', 'README.md',
    'compare_ftp.py', 'download_ftp.py', 'upload_ftp.py',
    'show_ftp_structure.py', 'update_from_ftp.py', 'compare_ftp_direct.py',
    'ftp_cmd.txt', 'ftp_cmd2.txt', '_ftp_download', 'download_output.txt',
    'exper.tar.gz', 'add_bitrix.py', 'add_metrika.py', 'cleanup_duplicates.py',
    'fix-noscript.py', 'fix-noscript.ps1', 'convert.ps1',
    'update-css-versions.py', 'fix-paths.py', 'fix-tovarovedcheskaya.py',
}

def flush():
    sys.stdout.flush()
    sys.stderr.flush()

def connect_ftp():
    ftp = FTP()
    ftp.connect(FTP_SERVER, FTP_PORT)
    ftp.login(FTP_USER, FTP_PASS)
    return ftp

def should_skip(filename, rel_path):
    if filename in SKIP_FILES:
        return True
    parts = rel_path.replace('\\', '/').split('/')
    for part in parts[:-1]:
        if part in SKIP_DIRS:
            return True
    return False

def upload_files(ftp):
    log = open('C:/Users/Vlad/Documents/Ptodjec/expmy/deploy_progress.txt', 'w', encoding='utf-8')
    
    total = 0
    skipped = 0
    
    for root, dirs, files in os.walk(LOCAL_DIR):
        dirs[:] = [d for d in dirs if d not in SKIP_DIRS]
        for filename in files:
            rel_path = os.path.relpath(os.path.join(root, filename), LOCAL_DIR)
            if not should_skip(filename, rel_path):
                total += 1
    
    log.write(f"Total: {total}\n")
    log.flush()
    print(f"Total files to upload: {total}")
    flush()
    
    uploaded = 0
    errors = 0
    last_pct = 0
    
    for root, dirs, files in os.walk(LOCAL_DIR):
        dirs[:] = [d for d in dirs if d not in SKIP_DIRS]
        
        for filename in files:
            local_path = os.path.join(root, filename)
            rel_path = os.path.relpath(local_path, LOCAL_DIR).replace('\\', '/')
            
            if should_skip(filename, rel_path):
                skipped += 1
                continue
            
            remote_path = REMOTE_DIR + '/' + rel_path.replace('/', '/')
            
            parent = os.path.dirname(rel_path)
            if parent:
                parts = parent.split('/')
                current = REMOTE_DIR
                for part in parts:
                    current = current.rstrip('/') + '/' + part
                    try:
                        ftp.mkd(current)
                    except Exception:
                        pass
            
            try:
                with open(local_path, 'rb') as f:
                    ftp.storbinary(f'STOR {remote_path}', f)
                uploaded += 1
            except Exception as e:
                errors += 1
                if errors <= 5:
                    log.write(f"ERROR: {rel_path}: {e}\n")
                    log.flush()
            
            pct = int(uploaded / total * 100)
            if pct != last_pct and pct % 5 == 0:
                last_pct = pct
                log.write(f"Progress: {uploaded}/{total} = {pct}%\n")
                log.flush()
                print(f"Progress: {uploaded}/{total} = {pct}%")
                flush()
    
    ftp.quit()
    
    log.write(f"\nDONE: uploaded={uploaded} skipped={skipped} errors={errors}\n")
    log.flush()
    log.close()
    
    print(f"\nDONE! Uploaded: {uploaded}/{total}, Skipped: {skipped}, Errors: {errors}")
    flush()

def main():
    print("FTP Deploy starting...")
    flush()
    
    ftp = connect_ftp()
    print("Connected to FTP")
    flush()
    
    upload_files(ftp)
    print("Deploy complete!")
    flush()

if __name__ == '__main__':
    main()
