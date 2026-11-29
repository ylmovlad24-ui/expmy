import os
import re

PROJECT_ROOT = r'C:\Users\Анна\IdeaProjects\expmy'

COUNTER = '''  <!-- Yandex.Metrika counter -->
  <script type="text/javascript">
    (function(m,e,t,r,i,k,a){
        m[i]=m[i]||function(){(m[i].a=m[i].a||[]).push(arguments)};
        m[i].l=1*new Date();
        for (var j = 0; j < document.scripts.length; j++) {if (document.scripts[j].src === r) { return; }}
        k=e.createElement(t),a=e.getElementsByTagName(t)[0],k.async=1,k.src=r,a.parentNode.insertBefore(k,a)
    })(window, document,'script','https://mc.yandex.ru/metrika/tag.js?id=103560259', 'ym');

    ym(103560259, 'init', {ssr:true, webvisor:true, clickmap:true, ecommerce:"dataLayer", referrer: document.referrer, url: location.href, accurateTrackBounce:true, trackLinks:true});
  </script>
  <noscript><div><img src="https://mc.yandex.ru/watch/103560259" style="position:absolute; left:-9999px;" alt="" /></div></noscript>
  <!-- /Yandex.Metrika counter -->
'''

def add_counter_to_file(filepath):
    """Добавляет счётчик Метрики в <head> после <meta charset>"""
    with open(filepath, 'r', encoding='utf-8') as f:
        content = f.read()
    
    # Проверяем есть ли уже счётчик
    if '103560259' in content:
        print(f"  УЖЕ ЕСТЬ: {filepath}")
        return False
    
    # Ищем <meta charset и добавляем после него
    pattern = r'(<meta charset="UTF-8">)'
    replacement = r'\1\n' + COUNTER
    new_content = re.sub(pattern, replacement, content)
    
    if new_content != content:
        with open(filepath, 'w', encoding='utf-8') as f:
            f.write(new_content)
        print(f"  ДОБАВЛЕН: {filepath}")
        return True
    else:
        print(f"  НЕ НАЙДЕН charset: {filepath}")
        return False

def main():
    count = 0
    for root, dirs, files in os.walk(PROJECT_ROOT):
        # Пропускаем node_modules, dist, .git
        dirs[:] = [d for d in dirs if d not in ['node_modules', 'dist', '.git', '.gigacode']]
        
        if 'index.html' in files:
            filepath = os.path.join(root, 'index.html')
            if add_counter_to_file(filepath):
                count += 1
    
    print(f"\nВсего добавлено: {count} файлов")

if __name__ == '__main__':
    main()
