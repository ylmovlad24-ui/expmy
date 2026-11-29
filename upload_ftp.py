import os
from ftplib import FTP

FTP_SERVER = 'ruvip69.hostiman.ru'
FTP_PORT = 21
FTP_USER = 's277847'
FTP_PASS = '!Vlad752312'
DIST_DIR = r'C:\Users\Анна\IdeaProjects\expmy\dist'
REMOTE_DIR = '/www/exper'

def upload_files():
    ftp = FTP()
    ftp.connect(FTP_SERVER, FTP_PORT)
    ftp.login(FTP_USER, FTP_PASS)
    ftp.cwd(REMOTE_DIR)
    
    count = 0
    for root, dirs, files in os.walk(DIST_DIR):
        for file in files:
            local_path = os.path.join(root, file)
            relative_path = os.path.relpath(local_path, DIST_DIR)
            
            # Create directories
            parent_dir = os.path.dirname(relative_path)
            if parent_dir:
                parts = parent_dir.split(os.sep)
                for part in parts:
                    try:
                        ftp.cwd(part)
                    except:
                        ftp.mkd(part)
                        ftp.cwd(part)
            
            # Upload file
            file_path = os.path.join(root, file)
            with open(file_path, 'rb') as f:
                ftp.storbinary(f'STOR {file}', f)
            print(f"  {relative_path}")
            count += 1
            
            # Return to root
            ftp.cwd(REMOTE_DIR)
    
    ftp.quit()
    print(f"\nUploaded {count} files")

if __name__ == '__main__':
    upload_files()
