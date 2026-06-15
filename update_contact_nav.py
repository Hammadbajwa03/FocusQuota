import re

with open('contact.html', 'r', encoding='utf-8') as f:
    content = f.read()

# 1. Update the .main-nav a CSS in the media query
# Currently it is:
#             .main-nav a {
#                 font-size: 22px !important;
#                 margin: 15px 0 !important;
#                 display: block;
#             }
# Change it to what the user asked:
new_nav_a_css = """            .main-nav a {
                font-size: 22px !important;
                color: white !important;
                font-weight: 700 !important;
                text-transform: uppercase;
                margin: 15px 0 !important;
                display: block;
            }"""

content = re.sub(r'\.main-nav a\s*\{[^}]*display:\s*block;\s*\}', new_nav_a_css, content, count=1)

# 2. Add the .close-menu CSS inside the media query
close_menu_css = """
            .close-menu {
                display: block !important;
                position: absolute;
                top: 20px;
                right: 20px;
                color: white;
                cursor: pointer;
            }
"""
content = re.sub(r'(\.nav-toggle:checked~\.main-nav\s*\{\s*left:\s*0;\s*\})', r'\1\n' + close_menu_css, content)

# Also ensure close-menu is hidden globally by default
content = re.sub(r'(\.nav-toggle\s*\{\s*display:\s*none;\s*\})', r'\1\n\n        .close-menu {\n            display: none;\n        }', content)

# 3. Add the cross to the HTML
nav_html = """                <nav class="main-nav">
                    <label for="nav-toggle" class="close-menu"><i class="fa-solid fa-xmark" style="font-size: 30px;"></i></label>
                    <a href="newhome.blade.php">HOME</a>"""

content = content.replace('                <nav class="main-nav">\n                    <a href="newhome.blade.php">HOME</a>', nav_html)

with open('contact.html', 'w', encoding='utf-8') as f:
    f.write(content)

print("Done")
