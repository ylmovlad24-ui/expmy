import os
from ftplib import FTP
from pathlib import Path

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
    
    # Удаляем все старые файлы
    print("Удаляем старые файлы...")
    for file in ftp.nlst():
        if file not in ['.htaccess']:  # Сохраняем .htaccess
            try:
                ftp.delete(file)
                print(f"  Удалён: {file}")
            except:
                pass
    
    # Загружаем файлы из dist
    print("\nЗагружаем новые файлы...")
    for root, dirs, files in os.walk(DIST_DIR):
        for file in files:
            local_path = os.path.join(root, file)
            relative_path = os.path.relpath(local_path, DIST_DIR)
            
            # Создаём поддиректории
            parent_dir = os.path.dirname(relative_path)
            if parent_dir:
                try:
                    ftp.cwd(parent_dir)
                except:
                    # Создаём директорию рекурсивно
                    parts = parent_dir.split(os.sep)
                    for part in parts:
                        try:
                            ftp.cwd(part)
                        except:
                            ftp.mkd(part)
                            ftp.cwd(part)
            
            # Загружаем файл
            file_path = os.path.join(root, file)
            with open(file_path, 'rb') as f:
                ftp.storbinary(f'STOR {relative_path}', f)
            print(f"  Загружен: {relative_path}")
            
            # Возвращаемся в корень
            ftp.cwd(REMOTE_DIR)
    
    ftp.quit()
    print("\nГотово!")

if __name__ == '__main__':
    upload_files()
