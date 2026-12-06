import os
import filecmp

FTP_DOWNLOAD = r'C:\ftp_sync_download'
LOCAL_DIST = r'C:\Users\Анна\IdeaProjects\expmy\dist'

def get_clean_path(rel_path):
    """
    Normalize path to handle FTP duplicates.
    FTP has files like:
      - avtotehnicheskaya/index.html (correct)
      - avtotehnicheskaya/avtotehnicheskaya/index.html (duplicate)
    We want the shortest/cleanest path.
    """
    # Replace backslashes with forward slashes
    normalized = rel_path.replace('\\', '/')
    parts = normalized.split('/')
    
    # Remove duplicate directory prefixes
    # e.g., ['avtotehnicheskaya', 'avtotehnicheskaya', 'index.html'] 
    # should become ['avtotehnicheskaya', 'index.html']
    result = []
    i = 0
    while i < len(parts):
        if i + 1 < len(parts) and parts[i] == parts[i+1]:
            # Skip duplicate
            i += 1
        else:
            result.append(parts[i])
            i += 1
    
    return '/'.join(result)

def compare():
    # Track clean paths and their sources
    ftp_files = {}  # clean_path -> ftp_path
    local_files = {}  # clean_path -> local_path
    
    # Collect FTP files
    for root, dirs, files in os.walk(FTP_DOWNLOAD):
        for file in files:
            ftp_path = os.path.join(root, file)
            rel_path = os.path.relpath(ftp_path, FTP_DOWNLOAD)
            clean = get_clean_path(rel_path)
            
            if clean not in ftp_files:
                ftp_files[clean] = rel_path
    
    # Collect local files
    for root, dirs, files in os.walk(LOCAL_DIST):
        for file in files:
            local_path = os.path.join(root, file)
            rel_path = os.path.relpath(local_path, LOCAL_DIST)
            clean = get_clean_path(rel_path)
            
            if clean not in local_files:
                local_files[clean] = rel_path
    
    print("=" * 70)
    print("COMPARISON: FTP (hosting) vs Local (dist/)")
    print("=" * 70)
    print(f"FTP files (clean): {len(ftp_files)}")
    print(f"Local files (clean): {len(local_files)}")
    
    only_on_ftp = []
    only_on_local = []
    different = []
    same = []
    
    # Compare
    for clean_path in set(ftp_files.keys()):
        ftp_rel = ftp_files[clean_path]
        local_rel = local_files.get(clean_path)
        
        ftp_full = os.path.join(FTP_DOWNLOAD, ftp_rel.replace('/', os.sep))
        
        if local_rel:
            local_full = os.path.join(LOCAL_DIST, local_rel.replace('/', os.sep))
            if os.path.exists(local_full):
                if filecmp.cmp(ftp_full, local_full, shallow=False):
                    same.append(clean_path)
                else:
                    ftp_size = os.path.getsize(ftp_full)
                    local_size = os.path.getsize(local_full)
                    different.append((clean_path, ftp_size, local_size))
            else:
                only_on_ftp.append(clean_path)
        else:
            only_on_ftp.append(clean_path)
    
    for clean_path in set(local_files.keys()):
        if clean_path not in ftp_files:
            only_on_local.append(clean_path)
    
    print(f"\nFiles ONLY on FTP (newer on hosting):  {len(only_on_ftp)}")
    print(f"Files ONLY on local (not on hosting):  {len(only_on_local)}")
    print(f"Different files:                       {len(different)}")
    print(f"Identical files:                       {len(same)}")
    
    if only_on_ftp:
        print(f"\n{'='*70}")
        print("FILES ONLY ON FTP (need to update locally):")
        print(f"{'='*70}")
        for f in sorted(only_on_ftp):
            print(f"  + {f}")
    
    if different:
        print(f"\n{'='*70}")
        print("DIFFERENT FILES (FTP size vs Local size):")
        print(f"{'='*70}")
        for clean_path, ftp_size, local_size in sorted(different, key=lambda x: x[0]):
            print(f"  ~ {clean_path}  (FTP: {ftp_size:,} | Local: {local_size:,})")
    
    return {
        'only_on_ftp': only_on_ftp,
        'only_on_local': only_on_local,
        'different': different,
        'same': same
    }

if __name__ == '__main__':
    result = compare()
    
    total_updates = len(result['only_on_ftp']) + len(result['different'])
    if total_updates > 0:
        print(f"\n{'='*70}")
        print(f"TOTAL FILES TO UPDATE: {total_updates}")
        print(f"{'='*70}")
    else:
        print(f"\nAll files are identical!")
