import re

with open('services.html', 'r', encoding='utf-8') as f:
    services = f.read()

with open('privacy.html', 'r', encoding='utf-8') as f:
    privacy = f.read()

hero_match = re.search(r'(.*?)(?=<div class="hero-section"|<section class="hero-section")', services, re.DOTALL)
if hero_match:
    services_head_header = hero_match.group(1)
else:
    services_head_header = ''

footer_idx = services.find('<footer class="site-footer">')
if footer_idx != -1:
    services_footer = services[footer_idx:]
else:
    services_footer = ''

privacy_css_match = re.search(r'(/\* Content Styling \*/.*?</style>)', privacy, re.DOTALL)
if privacy_css_match:
    privacy_css = privacy_css_match.group(1)
else:
    privacy_css = ''

privacy_body_match = re.search(r'(<div class="policy-container">.*?)<div class="footer-links">', privacy, re.DOTALL)
if privacy_body_match:
    privacy_body = privacy_body_match.group(1).strip()
else:
    privacy_body = ''

sticky_cta_match = re.search(r'(<div class="sticky-cta">.*?</div>)', privacy, re.DOTALL)
if sticky_cta_match:
    sticky_cta = sticky_cta_match.group(1)
else:
    sticky_cta = ''

new_content = services_head_header.replace('</style>', '\n' + privacy_css + '\n')

new_content += '\n\n' + privacy_body + '\n\n' + sticky_cta + '\n\n' + services_footer

with open('privacy.html', 'w', encoding='utf-8') as f:
    f.write(new_content)
print('Done!')
