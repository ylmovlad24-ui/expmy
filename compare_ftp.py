import os
import filecmp
import shutil

FTP_DOWNLOAD = r'C:\ftp_sync_download'
LOCAL_DIST = r'C:\Users\Анна\IdeaProjects\expmy\dist'

def compare():
    print("=" * 70)
    print("COMPARISON: FTP (hosting) vs Local (dist/)")
    print("=" * 70)
    
    only_on_ftp = []
    only_on_local = []
    different = []
    same = []
    
    # Check FTP files against local
    for root, dirs, files in os.walk(FTP_DOWNLOAD):
        for file in files:
            ftp_path = os.path.join(root, file)
            rel_path = os.path.relpath(ftp_path, FTP_DOWNLOAD)
            local_path = os.path.join(LOCAL_DIST, rel_path)
            
            if os.path.exists(local_path):
                if filecmp.cmp(ftp_path, local_path, shallow=False):
                    same.append(rel_path)
                else:
                    # Get file sizes
                    ftp_size = os.path.getsize(ftp_path)
                    local_size = os.path.getsize(local_path)
                    different.append((rel_path, ftp_size, local_size))
            else:
                only_on_ftp.append(rel_path)
    
    # Check local files not on FTP
    for root, dirs, files in os.walk(LOCAL_DIST):
        for file in files:
            local_path = os.path.join(root, file)
            rel_path = os.path.relpath(local_path, LOCAL_DIST)
            ftp_path = os.path.join(FTP_DOWNLOAD, rel_path)
            if not os.path.exists(ftp_path):
                only_on_local.append(rel_path)
    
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
        for rel_path, ftp_size, local_size in sorted(different, key=lambda x: x[0]):
            print(f"  ~ {rel_path}  (FTP: {ftp_size:,} bytes | Local: {local_size:,} bytes)")
    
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
