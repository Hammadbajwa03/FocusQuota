import re

with open('disclaimer.html', 'r', encoding='utf-8') as f:
    content = f.read()

html_content = """
        <p style="text-align: center; color: #666; font-size: 15px; margin-top: -10px; margin-bottom: 40px; font-weight: 500;">Effective Date: [Insert Date]</p>

        <div id="general-info">
            <h2>1. General Information</h2>
            <p>The information provided on FocusQuota.com is for general informational and research participation purposes only.</p>
        </div>

        <hr>

        <div id="no-advice">
            <h2>2. No Professional Advice</h2>
            <p>We do not provide legal, medical, or financial advice. Any information shared should not be relied upon as professional guidance.</p>
        </div>

        <div id="affiliate">
            <h2>3. Affiliate Disclosure</h2>
            <p>In accordance with FTC Endorsement Guidelines, Focus Quota may earn commissions from affiliate links.</p>
            <p>This does not impact participant eligibility, study selection, or compensation.</p>
        </div>

        <hr>

        <div id="research">
            <h2>4. Research Participation</h2>
            <ul>
                <li>Participation in studies is voluntary</li>
                <li>Qualification is not guaranteed</li>
                <li>Incentives vary and are not guaranteed until completion</li>
            </ul>
        </div>

        <hr>

        <div id="earnings">
            <h2>5. Earnings Disclaimer</h2>
            <p>We do not guarantee:</p>
            <ul>
                <li>Frequency of study invitations</li>
                <li>Eligibility for studies</li>
                <li>Specific earnings or income</li>
            </ul>
        </div>

        <hr>

        <div id="links">
            <h2>6. External Links</h2>
            <p>We are not responsible for third-party websites, services, or content accessed through external links.</p>
        </div>

        <div id="liability">
            <h2>7. Limitation of Liability</h2>
            <p>Focus Quota is not liable for:</p>
            <ul>
                <li>Decisions made based on site content</li>
                <li>Missed opportunities or study eligibility</li>
                <li>Third-party actions</li>
            </ul>
        </div>

        <hr>

        <div id="contact">
            <h2>8. Contact</h2>
            <p>For questions:<br><strong>Opinions@FocusQuota.com</strong></p>
        </div>
"""

# Replace content from <h2>General Information</h2> up to just before <div class="footer-links">
pattern = re.compile(r'<h2>General Information</h2>.*?<div class="footer-links">', re.DOTALL)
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

with open('disclaimer.html', 'w', encoding='utf-8') as f:
    f.write(new_content)

print("Done")
