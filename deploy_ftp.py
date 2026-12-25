#!/usr/bin/env python3
"""
Надёжный FTP-деплой. Загружает все файлы из LOCAL_DIR на FTP-сервер.
Логгирует каждый файл, проверяет загрузку, показывает детальный отчёт.

Использование:
    py deploy_ftp.py              — обычная загрузка
    py deploy_ftp.py --dry-run    — показать что будет загружено (без отправки)
    py deploy_ftp.py --verbose    — показывать каждый файл
    py deploy_ftp.py --skip=README.md --skip=package.json  — добавить в skip
"""

import os
import sys
from ftplib import FTP
import argparse

# ─── Настройки ───────────────────────────────────────────────────────────────

FTP_SERVER = 'ruvip69.hostiman.ru'
FTP_PORT = 21
FTP_USER = 's277847'
FTP_PASS = '!Vlad752312'
REMOTE_DIR = '/www/exper'
LOCAL_DIR = r'C:\Users\Vlad\Documents\Ptodjec\expmy'

# Директории, которые НЕ загружаем
SKIP_DIRS = {
    '.git', '.gigacode', '.gigacode_vsc', '.gigaide',
    'archive', 'content-extraction',
    '_ftp_sync', '_ftp_download', 'node_modules', '.idea',
}

# Файлы, которые НЕ загружаем
SKIP_FILES = {
    # Конфиги
    '.gitignore', '.eslintrc.json', '.eslintignore',
    '.prettierrc', '.prettierignore', '.git-commit-msg.txt',
    'package.json', 'package-lock.json', 'vite.config.js',
    'build.js', 'update_pages.js', 'server.js', 'local-server.cjs',
    'router.php', 'config.php', 'README.md',
    # Наши скрипты (не нужны на сервере)
    'compare_ftp.py', 'download_ftp.py', 'upload_ftp.py',
    'show_ftp_structure.py', 'update_from_ftp.py', 'compare_ftp_direct.py',
    'ftp_cmd.txt', 'ftp_cmd2.txt', 'download_output.txt',
    'exper.tar.gz', 'add_bitrix.py', 'add_metrika.py', 'cleanup_duplicates.py',
    'fix-noscript.py', 'fix-noscript.ps1', 'convert.ps1',
    'update-css-versions.py', 'fix-paths.py', 'fix-tovarovedcheskaya.py',
    # Скрипты деплоя
    'deploy_ftp.py', 'upload_helpers.py', 'check_helpers.py',
    'upload_test.php',
}


# ─── Утилиты ─────────────────────────────────────────────────────────────────

def flush():
    sys.stdout.flush()
    sys.stderr.flush()


def connect_ftp():
    ftp = FTP()
    ftp.connect(FTP_SERVER, FTP_PORT)
    ftp.login(FTP_USER, FTP_PASS)
    return ftp


def should_skip(filename, rel_path):
    """Проверяет, нужно ли пропустить файл."""
    if filename in SKIP_FILES:
        return True
    parts = rel_path.replace('\\', '/').split('/')
    for part in parts[:-1]:  # проверяем только директории
        if part in SKIP_DIRS:
            return True
    return False


def ensure_remote_dir(ftp, rel_path):
    """Создаём все промежуточные директории на сервере."""
    parent = os.path.dirname(rel_path)
    if not parent:
        return
    parts = parent.replace('\\', '/').split('/')
    current = REMOTE_DIR
    for part in parts:
        if not part:
            continue
        current = current.rstrip('/') + '/' + part
        try:
            ftp.mkd(current)
        except Exception:
            pass  # уже существует


# ─── Основная логика ─────────────────────────────────────────────────────────

def collect_files(verbose=False):
    """Собираем список файлов для загрузки."""
    to_upload = []
    skipped = []

    for root, dirs, files in os.walk(LOCAL_DIR):
        # Фильтруем директории (in-place, чтобы os.walk не заходил в них)
        dirs[:] = [d for d in dirs if d not in SKIP_DIRS]

        for filename in files:
            local_path = os.path.join(root, filename)
            rel_path = os.path.relpath(local_path, LOCAL_DIR).replace('\\', '/')

            if should_skip(filename, rel_path):
                skipped.append(rel_path)
                continue

            to_upload.append((local_path, rel_path))

    return to_upload, skipped


def verify_upload(ftp, remote_path):
    """Проверяет, что файл реально существует на сервере."""
    try:
        size = ftp.size(remote_path)
        return size is not None
    except Exception:
        return False


def upload_files(ftp, dry_run=False, verbose=False):
    """Загружаем файлы с подробным логированием."""
    to_upload, skipped = collect_files(verbose)

    print(f"\n{'[DRY-RUN] ' if dry_run else ''}Файлов для загрузки: {len(to_upload)}")
    print(f"Пропущено (skip):      {len(skipped)}")

    if verbose:
        print("\n--- Пропущенные файлы ---")
        for f in sorted(skipped):
            print(f"  ⏭  {f}")
        print()

    uploaded = 0
    errors = []
    last_pct = 0

    for i, (local_path, rel_path) in enumerate(to_upload):
        remote_path = REMOTE_DIR + '/' + rel_path

        if verbose:
            print(f"  [{i+1}/{len(to_upload)}] {rel_path}", end='')

        # Создаём директории на сервере (только относительные)
        ensure_remote_dir(ftp, rel_path)

        try:
            if dry_run:
                if verbose:
                    print("  → (dry-run, не загружаем)")
                uploaded += 1
                continue

            with open(local_path, 'rb') as f:
                ftp.storbinary(f'STOR {remote_path}', f)

            # Проверяем что файл загрузился
            if verify_upload(ftp, remote_path):
                uploaded += 1
                if verbose:
                    print("  ✅")
            else:
                errors.append((rel_path, "файл не найден на сервере после загрузки"))
                if verbose:
                    print("  ❌ (не найден на сервере)")
        except Exception as e:
            errors.append((rel_path, str(e)))
            if verbose:
                print(f"  ❌ {e}")

        # Прогресс
        pct = int((i + 1) / len(to_upload) * 100)
        if pct != last_pct and pct % 10 == 0:
            last_pct = pct
            print(f"\r  Прогресс: {i+1}/{len(to_upload)} = {pct}%", end='', flush=True)

    print()  # новая строка после прогресса

    ftp.quit()

    # ─── Отчёт ───────────────────────────────────────────────────────────
    print("\n" + "=" * 60)
    print("ОТЧЁТ ДЕПЛОЯ")
    print("=" * 60)
    print(f"Загружено: {uploaded}/{len(to_upload)}")
    print(f"Пропущено: {len(skipped)}")
    print(f"Ошибки:    {len(errors)}")

    if errors:
        print("\n❌ ОШИБКИ:")
        for rel_path, error in errors:
            print(f"  • {rel_path}: {error}")

    if not errors:
        print("\n✅ Всё загружено успешно!")

    # Сохраняем отчёт в файл
    with open('deploy_report.txt', 'w', encoding='utf-8') as f:
        f.write(f"Загружено: {uploaded}/{len(to_upload)}\n")
        f.write(f"Пропущено: {len(skipped)}\n")
        f.write(f"Ошибки: {len(errors)}\n")
        if errors:
            f.write("\nОШИБКИ:\n")
            for rel_path, error in errors:
                f.write(f"  • {rel_path}: {error}\n")

    return len(errors) == 0


def main():
    parser = argparse.ArgumentParser(description='FTP Deploy')
    parser.add_argument('--dry-run', action='store_true', help='Показать что будет загружено')
    parser.add_argument('--verbose', '-v', action='store_true', help='Показывать каждый файл')
    args = parser.parse_args()

    print("FTP Deploy starting...")
    flush()

    ftp = connect_ftp()
    print(f"Connected to {FTP_SERVER}")
    flush()

    success = upload_files(ftp, dry_run=args.dry_run, verbose=args.verbose)

    if success:
        print("Deploy complete!")
    else:
        print("\n⚠️ Deploy завершён с ошибками. См. deploy_report.txt")

    flush()
    sys.exit(0 if success else 1)


if __name__ == '__main__':
    main()
