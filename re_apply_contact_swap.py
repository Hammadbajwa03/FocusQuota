import re

with open('contact.html', 'r', encoding='utf-8') as f:
    content = f.read()

# 1. Update HTML structure: Wrap in .header-notification-group
# We need to find the notification wrapper and the header and wrap them.
notif_start = '<!-- Top Notification Bar -->'
header_end = '</header>'

# Find the end of the header
header_match = re.search(r'<header class="site-header">.*?</header>', content, re.DOTALL)
if header_match:
    header_full = header_match.group(0)
    # Find the top notification bar
    notif_match = re.search(r'<!-- Top Notification Bar -->.*?<div class="top-notification-wrapper">.*?</div>\s*</div>', content, re.DOTALL)
    if notif_match:
        notif_full = notif_match.group(0)
        
        # Combine them inside the group
        combined = f'<div class="header-notification-group">\n        {notif_full}\n\n        {header_full}\n    </div>'
        
        # Replace the individual parts with the combined group
        # This is tricky because they are separate. I'll replace from notif_start to header_end.
        pattern = re.escape(notif_full) + r'.*?' + re.escape(header_full)
        content = re.sub(pattern, combined, content, count=1, flags=re.DOTALL)

# 2. Update CSS: Add the swapping logic
swap_css = """
        .header-notification-group {
            display: flex;
            flex-direction: column;
            width: 100%;
        }

        @media (max-width: 992px) {
            .header-notification-group {
                flex-direction: column-reverse !important;
            }
            
            .site-header {
                background: #060F25 !important;
                z-index: 10005 !important;
            }
        }
"""

# Insert before Hero Section
content = content.replace('/* --- Hero Section --- */', swap_css + '\n\n        /* --- Hero Section --- */')

# 3. Fix Footer Links (missing https://)
content = content.replace('href="focusquota.com/terms"', 'href="https://focusquota.com/terms"')
content = content.replace('href="focusquota.com/cookies"', 'href="https://focusquota.com/cookies"')
content = content.replace('href="focusquota.com/disclaimer"', 'href="https://focusquota.com/disclaimer"')
content = content.replace('href="focusquota.com/participant-agreement"', 'href="https://focusquota.com/participant-agreement"')

with open('contact.html', 'w', encoding='utf-8') as f:
    f.write(content)

print("Done")
