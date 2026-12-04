import os

LOCAL_DIST = r'C:\Users\Анна\IdeaProjects\expmy\dist'

def find_duplicate_paths():
    """Find files with nested/duplicate paths."""
    duplicates = []
    
    for root, dirs, files in os.walk(LOCAL_DIST):
        for file in files:
            full_path = os.path.join(root, file)
            rel_path = os.path.relpath(full_path, LOCAL_DIST)
            parts = rel_path.replace('\\', '/').split('/')
            
            # Check for duplicate directory prefixes
            # e.g., ['avtotehnicheskaya', 'avtotehnicheskaya', 'index.html']
            is_duplicate = False
            for i in range(len(parts) - 1):
                if parts[i] == parts[i+1]:
                    is_duplicate = True
                    break
            
            # Check for backslash in filename
            has_backslash = '\\' in file
            
            if is_duplicate or has_backslash:
                duplicates.append((rel_path, is_duplicate, has_backslash))
    
    return duplicates

def cleanup_duplicates():
    duplicates = find_duplicate_paths()
    
    if not duplicates:
        print("No duplicates found!")
        return
    
    print(f"Found {len(duplicates)} duplicate/problematic files:")
    print("=" * 70)
    
    for rel_path, is_dup, has_bs in duplicates:
        dup_marker = " [DUPLICATE PATH]" if is_dup else ""
        bs_marker = " [BACKSLASH NAME]" if has_bs else ""
        print(f"  {rel_path}{dup_marker}{bs_marker}")
    
    # Confirm
    print("\n" + "=" * 70)
    response = input("Delete these files? (y/n): ").strip().lower()
    
    if response != 'y':
        print("Cancelled.")
        return
    
    deleted = 0
    for rel_path, is_dup, has_bs in duplicates:
        full_path = os.path.join(LOCAL_DIST, rel_path.replace('/', os.sep))
        try:
            os.remove(full_path)
            print(f"  Deleted: {rel_path}")
            deleted += 1
        except Exception as e:
            print(f"  Error: {rel_path} - {e}")
    
    print(f"\nDeleted {deleted} files")

if __name__ == '__main__':
    cleanup_duplicates()
