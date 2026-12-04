import os
import filecmp
import shutil

FTP_DOWNLOAD = r'C:\ftp_sync_download'
LOCAL_DIST = r'C:\Users\Анна\IdeaProjects\expmy\dist'

def get_clean_path(rel_path):
    normalized = rel_path.replace('\\', '/')
    parts = normalized.split('/')
    result = []
    i = 0
    while i < len(parts):
        if i + 1 < len(parts) and parts[i] == parts[i+1]:
            i += 1
        else:
            result.append(parts[i])
            i += 1
    return '/'.join(result)

def update_from_ftp():
    # Collect FTP files with clean paths
    ftp_files = {}
    for root, dirs, files in os.walk(FTP_DOWNLOAD):
        for file in files:
            ftp_path = os.path.join(root, file)
            rel_path = os.path.relpath(ftp_path, FTP_DOWNLOAD)
            clean = get_clean_path(rel_path)
            if clean not in ftp_files:
                ftp_files[clean] = rel_path
    
    # Collect local files with clean paths
    local_files = {}
    for root, dirs, files in os.walk(LOCAL_DIST):
        for file in files:
            local_path = os.path.join(root, file)
            rel_path = os.path.relpath(local_path, LOCAL_DIST)
            clean = get_clean_path(rel_path)
            if clean not in local_files:
                local_files[clean] = rel_path
    
    updated = 0
    skipped = 0
    errors = 0
    
    print("Updating local dist/ from FTP...")
    print("=" * 70)
    
    for clean_path, ftp_rel in sorted(ftp_files.items()):
        ftp_full = os.path.join(FTP_DOWNLOAD, ftp_rel.replace('/', os.sep))
        local_rel = local_files.get(clean_path)
        
        if local_rel:
            local_full = os.path.join(LOCAL_DIST, local_rel.replace('/', os.sep))
            if os.path.exists(local_full) and filecmp.cmp(ftp_full, local_full, shallow=False):
                skipped += 1
                continue
        
        # Copy file
        try:
            os.makedirs(os.path.dirname(local_full), exist_ok=True)
            shutil.copy2(ftp_full, local_full)
            print(f"  Updated: {clean_path}")
            updated += 1
        except Exception as e:
            print(f"  Error: {clean_path} - {e}")
            errors += 1
    
    print("\n" + "=" * 70)
    print(f"Updated:      {updated}")
    print(f"Skipped:      {skipped} (already identical)")
    print(f"Errors:       {errors}")
    print("=" * 70)

if __name__ == '__main__':
    update_from_ftp()
