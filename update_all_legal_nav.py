import re
import os

files = [
    'privacy.html',
    'terms.html',
    'cookies.html',
    'disclaimer.html',
    'participant-agreement.html'
]

media_query_replacement = """        @media (max-width: 992px) {
            .header-container { padding: 10px 15px; height: 60px; display: flex; align-items: center; justify-content: space-between; }
            .logo-area { scale: 0.8; transform-origin: left center; }
            .logo-text-wrapper { display: none; }
            
            .hamburger {
                display: flex !important;
                flex-direction: column;
                justify-content: center;
                gap: 5px;
                cursor: pointer;
                width: 25px;
                height: 25px;
                z-index: 10005 !important;
            }

            .hamburger span {
                display: block;
                width: 25px;
                height: 2px;
                background: white;
                transition: 0.3s;
            }

            .nav-toggle:checked~.header-actions .hamburger span:nth-child(1) {
                transform: translateY(7px) rotate(45deg);
            }

            .nav-toggle:checked~.header-actions .hamburger span:nth-child(2) {
                opacity: 0;
            }

            .nav-toggle:checked~.header-actions .hamburger span:nth-child(3) {
                transform: translateY(-7px) rotate(-45deg);
            }

            .main-nav {
                position: fixed;
                top: 0;
                left: 100%;
                width: 100%;
                height: 100vh;
                background: #060F25;
                flex-direction: column;
                justify-content: center;
                align-items: center;
                transition: 0.4s;
                z-index: 10000;
                display: flex !important;
            }

            .nav-toggle:checked~.main-nav {
                left: 0;
            }

            .main-nav a {
                font-size: 22px !important;
                color: white !important;
                font-weight: 700 !important;
                text-transform: uppercase;
                margin: 15px 0 !important;
                display: block;
            }

            .close-menu {
                display: block !important;
                position: absolute;
                top: 20px;
                right: 20px;
                color: white;
                cursor: pointer;
                z-index: 10006;
            }

            .header-actions .header-icons {
                display: none !important;
            }
        }"""

for filename in files:
    if not os.path.exists(filename):
        print(f"Skipping {filename}")
        continue
        
    with open(filename, 'r', encoding='utf-8') as f:
        content = f.read()
        
    # 1. Update the .nav-toggle and .hamburger global CSS
    content = re.sub(r'\.nav-toggle\s*\{\s*display:\s*none\s*!important;\s*\}', '.nav-toggle { display: none; }', content)
    content = re.sub(r'\.hamburger\s*\{\s*display:\s*none;\s*\}', '.hamburger { display: none; }\n        .close-menu { display: none; }', content)
    
    # 2. Replace Media Query
    content = re.sub(r'@media\s*\(max-width:\s*992px\)\s*\{.*?\}\s*(?=\s*/\* Content Styling)', media_query_replacement + '\n\n        ', content, flags=re.DOTALL)
    
    # 3. Update HTML - Add label for hamburger and cross
    if '<label for="nav-toggle" class="hamburger">' not in content:
        hamburger_html = """            <div class="header-actions">
                <label for="nav-toggle" class="hamburger">
                    <span></span>
                    <span></span>
                    <span></span>
                </label>
                <div class="header-icons">"""
        content = content.replace('<div class="header-actions">\n                 <div class="header-icons">', hamburger_html)
        content = content.replace('<div class="header-actions">\n                <div class="header-icons">', hamburger_html)
        
    if '<label for="nav-toggle" class="close-menu">' not in content:
        content = content.replace('<nav class="main-nav">', '<nav class="main-nav">\n                <label for="nav-toggle" class="close-menu"><i class="fa-solid fa-xmark" style="font-size: 30px;"></i></label>')
        
    with open(filename, 'w', encoding='utf-8') as f:
        f.write(content)
    print(f"Updated {filename}")

print("Done")
