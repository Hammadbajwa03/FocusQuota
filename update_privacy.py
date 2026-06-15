import re

with open('privacy.html', 'r', encoding='utf-8') as f:
    content = f.read()

html_content = """
        <div id="overview">
            <h2>1. Overview</h2>
            <p>Focus Quota (“we,” “our,” or “us”) provides qualitative research recruitment services connecting participants with research studies conducted by clients (research buyers, agencies, and organizations).</p>
            <p>This Privacy Policy explains how we collect, use, disclose, and protect your information when you visit FocusQuota.com or participate in research activities.</p>
        </div>

        <div id="info-collect">
            <h2>2. Information We Collect</h2>
            <h3>Personal Information</h3>
            <ul>
                <li>Name, email address, phone number</li>
                <li>Location and demographic information</li>
            </ul>
            
            <h3>Research & Screening Data</h3>
            <ul>
                <li>Survey responses</li>
                <li>Professional and lifestyle information</li>
                <li>Opinions and behaviors relevant to studies</li>
            </ul>
            
            <h3>Health Information</h3>
            <p>We may collect health-related information for research purposes. This is treated as sensitive data and handled with enhanced protections.</p>
            
            <h3>Technical & Tracking Data</h3>
            <ul>
                <li>IP address</li>
                <li>Device type</li>
                <li>Browser data</li>
                <li>Cookies and tracking technologies</li>
            </ul>
        </div>

        <div id="how-we-use">
            <h2>3. How We Use Information</h2>
            <p>We use your data to:</p>
            <ul>
                <li>Match you with research studies</li>
                <li>Facilitate participation in interviews, surveys, or focus groups</li>
                <li>Process incentives/payments</li>
                <li>Communicate study opportunities</li>
                <li>Improve our services</li>
                <li>Track affiliate activity and performance</li>
            </ul>
        </div>

        <div id="legal-basis">
            <h2>4. Legal Basis (UK/EU Users)</h2>
            <p>Under GDPR and UK GDPR, we rely on:</p>
            <ul>
                <li>Consent</li>
                <li>Legitimate interests</li>
                <li>Legal obligations</li>
            </ul>
        </div>

        <div id="affiliate">
            <h2>5. Affiliate Disclosure</h2>
            <p>In accordance with FTC Endorsement Guidelines, we may earn commissions from affiliate links. These do not impact participant eligibility or compensation.</p>
        </div>

        <hr>

        <div id="cookies">
            <h2>6. Cookies & Tracking</h2>
            <p>We use cookies and similar technologies for:</p>
            <ul>
                <li>Site functionality</li>
                <li>Analytics</li>
                <li>Affiliate tracking</li>
            </ul>
            <p>Users in the UK/EU will be asked for consent in compliance with cookie laws (e.g., PECR/ePrivacy).</p>
        </div>

        <hr>

        <div id="share-data">
            <h2>7. How We Share Data</h2>
            <p>We may share information with:</p>
            <ul>
                <li>Research clients conducting studies</li>
                <li>Service providers (hosting, payment, tools)</li>
                <li>Affiliate partners (tracking only)</li>
            </ul>
            <p>We do not sell personal data.</p>
        </div>

        <div id="international">
            <h2>8. International Data Transfers</h2>
            <p>Data may be transferred from the UK/EU to the United States. We implement safeguards such as Standard Contractual Clauses (SCCs).</p>
        </div>

        <hr>

        <div id="retention">
            <h2>9. Data Retention</h2>
            <p>We retain data only as long as necessary for:</p>
            <ul>
                <li>Research participation</li>
                <li>Legal obligations</li>
                <li>Business operations</li>
            </ul>
        </div>

        <div id="rights">
            <h2>10. Your Rights</h2>
            <h3>UK/EU Users</h3>
            <p>Under GDPR:</p>
            <ul>
                <li>Access your data</li>
                <li>Request deletion</li>
                <li>Correct inaccurate data</li>
                <li>Restrict or object to processing</li>
            </ul>
            
            <h3>U.S. Users</h3>
            <p>Under CPRA and similar laws:</p>
            <ul>
                <li>Request access</li>
                <li>Request deletion</li>
                <li>Opt out of certain data uses</li>
            </ul>
        </div>

        <hr>

        <div id="children">
            <h2>11. Children’s Privacy</h2>
            <p>We comply with COPPA.<br>Where applicable, parental consent is required for minors participating in research.</p>
        </div>

        <div id="health-data">
            <h2>12. Health Data Handling</h2>
            <p>Health-related data is treated as special category data under applicable laws.<br>We collect such data only with explicit consent and apply enhanced safeguards.</p>
        </div>

        <hr>

        <div id="security">
            <h2>13. Security Measures</h2>
            <p>We implement administrative, technical, and organizational safeguards to protect your data.</p>
        </div>

        <hr>

        <div id="ethics">
            <h2>14. Research Ethics</h2>
            <p>Focus Quota aligns with industry standards, including:</p>
            <ul>
                <li>ESOMAR</li>
                <li>Insights Association</li>
            </ul>
        </div>

        <div id="contact">
            <h2>15. Data Protection Contact (DPO / Privacy Contact)</h2>
            <p>For privacy-related requests, contact:<br><strong>Opinions@FocusQuota.com</strong></p>
        </div>

        <hr>

        <div id="updates">
            <h2>16. Updates to This Policy</h2>
            <p>We may update this Privacy Policy periodically. Updates will be posted on this page.</p>
        </div>
"""

# Replace content from <ul class="toc"> to <div class="security-row">
pattern = re.compile(r'<ul class="toc">.*?<div class="security-row">', re.DOTALL)
new_content = pattern.sub(html_content + '\n        <div class="security-row">', content)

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

with open('privacy.html', 'w', encoding='utf-8') as f:
    f.write(new_content)

print("Done")
