import os

PROJECT_ROOT = r'C:\Users\Анна\IdeaProjects\expmy'

BITRIX_SCRIPT = '''<!-- Bitrix24 CRM button -->
<script>
  (function(w,d,u){
    var s=d.createElement('script');s.async=true;s.src=u+'?'+(Date.now()/60000|0);
    var h=d.getElementsByTagName('script')[0];h.parentNode.insertBefore(s,h);
  })(window,document,'https://cdn-ru.bitrix24.ru/b28395472/crm/site_button/loader_1_4bhu01.js');
</script>'''

def add_bitrix_to_file(filepath):
    """Добавляет скрипт Bitrix24 перед </body>"""
    with open(filepath, 'r', encoding='utf-8') as f:
        content = f.read()
    
    if 'bitrix24' in content:
        print(f"  УЖЕ ЕСТЬ: {filepath}")
        return False
    
    # Вставляем перед </body>
    if '</body>' in content:
        new_content = content.replace('</body>', BITRIX_SCRIPT + '\n</body>')
        with open(filepath, 'w', encoding='utf-8') as f:
            f.write(new_content)
        print(f"  ДОБАВЛЕН: {filepath}")
        return True
    else:
        print(f"  НЕТ </body>: {filepath}")
        return False

def main():
    count = 0
    for root, dirs, files in os.walk(PROJECT_ROOT):
        dirs[:] = [d for d in dirs if d not in ['node_modules', 'dist', '.git', '.gigacode', '.gigacode_vsc']]
        
        if 'index.html' in files:
            filepath = os.path.join(root, 'index.html')
            if add_bitrix_to_file(filepath):
                count += 1
    
    print(f"\nВсего добавлено: {count} файлов")

if __name__ == '__main__':
    main()
