import re

with open('cookies.html', 'r', encoding='utf-8') as f:
    content = f.read()

html_content = """
        <p style="text-align: center; color: #666; font-size: 15px; margin-top: -10px; margin-bottom: 40px; font-weight: 500;">Effective Date: [Insert Date]</p>

        <hr>

        <div id="what-are-cookies">
            <h2>1. What Are Cookies</h2>
            <p>Cookies are small text files stored on your device when you visit our website. They help us improve functionality, analyze usage, and support affiliate tracking.</p>
        </div>

        <div id="types-of-cookies">
            <h2>2. Types of Cookies We Use</h2>
            <h3>Essential Cookies</h3>
            <ul>
                <li>Required for site functionality</li>
                <li>Cannot be disabled</li>
            </ul>
            
            <h3>Analytics Cookies</h3>
            <ul>
                <li>Help us understand how users interact with the site</li>
                <li>Improve performance and user experience</li>
            </ul>
            
            <h3>Advertising & Affiliate Cookies</h3>
            <ul>
                <li>Track referrals and affiliate performance</li>
                <li>May be used to measure campaign effectiveness</li>
            </ul>
        </div>

        <div id="legal-compliance">
            <h2>3. Legal Compliance</h2>
            <p>For users in the UK/EU, we comply with:</p>
            <ul>
                <li>ePrivacy Directive</li>
                <li>UK PECR (Privacy and Electronic Communications Regulations)</li>
            </ul>
            <p>You will be asked to accept or manage cookies before non-essential cookies are used.</p>
        </div>

        <hr>

        <div id="managing-cookies">
            <h2>4. Managing Cookies</h2>
            <p>You can:</p>
            <ul>
                <li>Adjust your browser settings</li>
                <li>Use our cookie banner to accept/reject categories</li>
            </ul>
            <p>Disabling cookies may impact site functionality.</p>
        </div>

        <hr>

        <div id="third-party-cookies">
            <h2>5. Third-Party Cookies</h2>
            <p>We may use third-party services (analytics, affiliate platforms) that place cookies on your device.</p>
        </div>

        <hr>

        <div id="updates">
            <h2>6. Updates</h2>
            <p>We may update this Cookie Policy periodically. Updates will be posted here.</p>
        </div>

        <div id="contact">
            <h2>7. Contact</h2>
            <p>For questions:<br><strong>Opinions@FocusQuota.com</strong></p>
        </div>
"""

# Replace content from <h2>What Are Cookies</h2> up to just before <div class="footer-links">
pattern = re.compile(r'<h2>What Are Cookies</h2>.*?<div class="footer-links">', re.DOTALL)
new_content = pattern.sub(html_content + '\n        <div class="footer-links">', content)

# Add CSS for li, ul, h3, hr
css_addition = """
        .policy-container ul {
            margin-bottom: 25px;
            padding-left: 20px;
        }

        .policy-container li {
            color: #555;
            font-size: 17px;
            margin-bottom: 8px;
        }
        
        .policy-container h3 {
            font-family: var(--font-heading);
            font-size: 20px;
            font-weight: 700;
            color: var(--fq-navy);
            margin: 30px 0 15px;
        }

        .policy-container hr {
            border: 0;
            border-top: 1px solid #E2E8F0;
            margin: 40px 0;
        }
"""

css_pattern = re.compile(r'p\s*{\s*margin-bottom:\s*25px;\s*color:\s*#555;\s*font-size:\s*17px;\s*}')
new_content = css_pattern.sub(r'p {\n            margin-bottom: 25px;\n            color: #555;\n            font-size: 17px;\n        }\n' + css_addition, new_content)

with open('cookies.html', 'w', encoding='utf-8') as f:
    f.write(new_content)

print("Done")
