import os
import re

root = 'C:/Users/Анна/IdeaProjects/expmy'

# Паттерны для замены относительных путей на абсолютные
replacements = [
    # script src
    (r'src="assets/js/lib/utils\.js"', r'src="/assets/js/lib/utils.js"'),
    (r'src="assets/js/modules/burger\.js"', r'src="/assets/js/modules/burger.js"'),
    (r'src="assets/js/modules/faq\.js"', r'src="/assets/js/modules/faq.js"'),
    (r'src="assets/js/modules/tabs\.js"', r'src="/assets/js/modules/tabs.js"'),
    (r'src="assets/js/modules/smooth-scroll\.js"', r'src="/assets/js/modules/smooth-scroll.js"'),
    (r'src="assets/js/main\.js"', r'src="/assets/js/main.js"'),
    (r'src="assets/js/modules/scroll-animations\.js"', r'src="/assets/js/modules/scroll-animations.js"'),
    (r'src="assets/js/modules/path-utils\.js"', r'src="/assets/js/modules/path-utils.js"'),
    (r'src="assets/js/modules/components\.js"', r'src="/assets/js/modules/components.js"'),
    (r'src="assets/js/modules/prices\.js"', r'src="/assets/js/modules/prices.js"'),
    (r'src="assets/js/modules/motion-injector\.js"', r'src="/assets/js/modules/motion-injector.js"'),
    (r'src="assets/js/modules/3d-cards\.js"', r'src="/assets/js/modules/3d-cards.js"'),
    (r'src="assets/js/modules/animated-icons\.js"', r'src="/assets/js/modules/animated-icons.js"'),
    (r'src="assets/js/modules/card-glare\.js"', r'src="/assets/js/modules/card-glare.js"'),
    (r'src="assets/js/modules/clip-reveals\.js"', r'src="/assets/js/modules/clip-reveals.js"'),
    (r'src="assets/js/modules/custom-cursor\.js"', r'src="/assets/js/modules/custom-cursor.js"'),
    (r'src="assets/js/modules/diplomas\.js"', r'src="/assets/js/modules/diplomas.js"'),
    (r'src="assets/js/modules/form-micro-interactions\.js"', r'src="/assets/js/modules/form-micro-interactions.js"'),
    (r'src="assets/js/modules/gsap-loader\.js"', r'src="/assets/js/modules/gsap-loader.js"'),
    (r'src="assets/js/modules/header\.js"', r'src="/assets/js/modules/header.js"'),
    (r'src="assets/js/modules/lenis-scroll\.js"', r'src="/assets/js/modules/lenis-scroll.js"'),
    (r'src="assets/js/modules/marquee\.js"', r'src="/assets/js/modules/marquee.js"'),
    (r'src="assets/js/modules/motion\.js"', r'src="/assets/js/modules/motion.js"'),
    (r'src="assets/js/modules/page-transitions\.js"', r'src="/assets/js/modules/page-transitions.js"'),
    (r'src="assets/js/modules/parallax\.js"', r'src="/assets/js/modules/parallax.js"'),
    (r'src="assets/js/modules/review-motion\.js"', r'src="/assets/js/modules/review-motion.js"'),
    (r'src="assets/js/modules/scroll-velocity\.js"', r'src="/assets/js/modules/scroll-velocity.js"'),
    (r'src="assets/js/modules/section-spotlight\.js"', r'src="/assets/js/modules/section-spotlight.js"'),
    (r'src="assets/js/modules/section-transitions\.js"', r'src="/assets/js/modules/section-transitions.js"'),
    (r'src="assets/js/modules/uni-steps-motion\.js"', r'src="/assets/js/modules/uni-steps-motion.js"'),
    (r'src="assets/js/modules/webgl-gradient\.js"', r'src="/assets/js/modules/webgl-gradient.js"'),
    # link href CSS
    (r'href="assets/css/components/header\.css', r'href="/assets/css/components/header.css'),
    (r'href="assets/css/components/footer\.css', r'href="/assets/css/components/footer.css'),
    (r'href="assets/css/components/hero\.css', r'href="/assets/css/components/hero.css'),
    (r'href="assets/css/components/main-page\.css', r'href="/assets/css/components/main-page.css'),
    (r'href="assets/css/components/marquee\.css', r'href="/assets/css/components/marquee.css'),
    (r'href="assets/css/components/sections\.css', r'href="/assets/css/components/sections.css'),
    (r'href="assets/css/components/buttons\.css', r'href="/assets/css/components/buttons.css'),
    (r'href="assets/css/components/velocity-effects\.css', r'href="/assets/css/components/velocity-effects.css'),
    (r'href="assets/css/components/3d-cards\.css', r'href="/assets/css/components/3d-cards.css'),
    (r'href="assets/css/main\.css', r'href="/assets/css/main.css'),
    (r'href="assets/css/motion\.css', r'href="/assets/css/motion.css'),
    (r'href="assets/css/pages/', r'href="/assets/css/pages/'),
    # favicon
    (r'href="favicon\.svg"', r'href="/favicon.svg"'),
]

for dirpath, dirnames, filenames in os.walk(root):
    dirnames[:] = [d for d in dirnames if d not in ('node_modules', 'dist', '.gigacode_vsc')]
    
    for filename in filenames:
        if filename == 'index.html':
            filepath = os.path.join(dirpath, filename)
            with open(filepath, 'r', encoding='utf-8') as f:
                content = f.read()
            
            original = content
            for pattern, replacement in replacements:
                content = re.sub(pattern, replacement, content)
            
            if content != original:
                with open(filepath, 'w', encoding='utf-8') as f:
                    f.write(content)
                print(f"Fixed: {filepath}")
