"""
Загрузка только изменённых файлов на хостинг через FTP.
"""
import os
from ftplib import FTP

FTP_SERVER = 'ruvip69.hostiman.ru'
FTP_PORT = 21
FTP_USER = 's277847'
FTP_PASS = '!Vlad752312'
REMOTE_DIR = '/www/exper'
LOCAL_DIR = r'C:\Users\Vlad\Documents\Ptodjec\expmy'

# Список файлов для загрузки
FILES_TO_UPLOAD = [
    # 9 статей внесудебная экспертиза
    'blog/vnesudebnoe-issledovanie/pravovaya-priroda-zaklyucheniya-spencialista/index.php',
    'blog/vnesudebnoe-issledovanie/dogovor-i-zadanie-voprosy-obekt-materialy/index.php',
    'blog/vnesudebnoe-issledovanie/sbor-dannyh-vynuzhdennyy-dobytchik/index.php',
    'blog/vnesudebnoe-issledovanie/issledovanie-bez-processualnoy-ramki/index.php',
    'blog/vnesudebnoe-issledovanie/formalnaya-logika-samoproverka/index.php',
    'blog/vnesudebnoe-issledovanie/dialektika-izmenchivost-obekta-versii/index.php',
    'blog/vnesudebnoe-issledovanie/forma-i-yazyk-zaklyucheniya/index.php',
    'blog/vnesudebnoe-issledovanie/put-v-sud-kak-zaklyuchenie-stanovitsya-dokazatelstvom/index.php',
    'blog/vnesudebnoe-issledovanie/katalog-defektov-vnesudebnyh-zaklyucheniy/index.php',
    # Обновлённый blog/index.php
    'blog/index.php',
    # Обновлённые CSS
    'assets/css/components/blog.css',
    'assets/css/components/related-articles.css',
    # Исправленный avtotehnicheskaya/index.php
    'avtotehnicheskaya/index.php',
]

def ensure_remote_dir(ftp, path):
    """Создать удалённую директорию, если не существует."""
    parts = path.strip('/').split('/')
    current = ''
    for part in parts:
        if not part:
            continue
        current = current + '/' + part if current else '/' + part
        try:
            ftp.cwd(current)
        except Exception:
            try:
                ftp.mkd(current)
                ftp.cwd(current)
            except Exception:
                ftp.cwd(current)

def upload_files():
    ftp = FTP()
    ftp.connect(FTP_SERVER, FTP_PORT)
    ftp.login(FTP_USER, FTP_PASS)
    ftp.cwd(REMOTE_DIR)
    
    count = 0
    for rel_path in FILES_TO_UPLOAD:
        local_path = os.path.join(LOCAL_DIR, rel_path)
        remote_path = REMOTE_DIR + '/' + rel_path.replace('\\', '/')
        
        if not os.path.exists(local_path):
            print(f"  ✗ Файл не найден: {rel_path}")
            continue
        
        # Create remote directory
        remote_dir = os.path.dirname(remote_path)
        try:
            ensure_remote_dir(ftp, remote_dir)
        except Exception:
            pass
        
        try:
            with open(local_path, 'rb') as f:
                ftp.storbinary(f'STOR {remote_path}', f)
            count += 1
            print(f"  ✓ {rel_path}")
        except Exception as e:
            print(f"  ✗ {rel_path} - {e}")
        
        # Return to root
        try:
            ftp.cwd(REMOTE_DIR)
        except Exception:
            pass
    
    ftp.quit()
    print(f"\nЗагружено {count} из {len(FILES_TO_UPLOAD)} файлов")

if __name__ == '__main__':
    upload_files()
