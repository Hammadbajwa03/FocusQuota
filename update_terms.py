import re

with open('terms.html', 'r', encoding='utf-8') as f:
    content = f.read()

html_content = """
        <p style="text-align: center; color: #666; font-size: 15px; margin-top: -10px; margin-bottom: 40px; font-weight: 500;">Effective Date: [Insert Date]</p>

        <hr>

        <div id="acceptance">
            <h2>1. Acceptance of Terms</h2>
            <p>By accessing or using FocusQuota.com, you agree to these Terms of Service.</p>
        </div>

        <hr>

        <div id="eligibility">
            <h2>2. Eligibility</h2>
            <p>You must:</p>
            <ul>
                <li>Be at least 18 years old (or have parental consent if applicable)</li>
                <li>Provide accurate and truthful information</li>
            </ul>
        </div>

        <hr>

        <div id="responsibilities">
            <h2>3. Participant Responsibilities</h2>
            <p>You agree to:</p>
            <ul>
                <li>Provide honest responses</li>
                <li>Not create duplicate accounts</li>
                <li>Not misrepresent identity or qualifications</li>
            </ul>
            <p>Failure to comply may result in removal from studies or termination.</p>
        </div>

        <div id="research">
            <h2>4. Research Participation</h2>
            <ul>
                <li>Participation is voluntary</li>
                <li>Qualification is not guaranteed</li>
                <li>Studies may have specific eligibility requirements</li>
            </ul>
        </div>

        <hr>

        <div id="incentives">
            <h2>5. Incentives & Payments</h2>
            <ul>
                <li>Incentives vary by study</li>
                <li>Payments are issued after successful participation</li>
                <li>Fraudulent or incomplete participation may result in non-payment</li>
            </ul>
        </div>

        <div id="disqualification">
            <h2>6. Disqualification</h2>
            <p>You may be disqualified if:</p>
            <ul>
                <li>You do not meet study criteria</li>
                <li>You provide inconsistent or false information</li>
            </ul>
        </div>

        <hr>

        <div id="termination">
            <h2>7. Account Termination</h2>
            <p>We reserve the right to:</p>
            <ul>
                <li>Suspend or terminate accounts</li>
                <li>Remove users for fraud, abuse, or policy violations</li>
            </ul>
        </div>

        <hr>

        <div id="ip">
            <h2>8. Intellectual Property</h2>
            <p>All content on FocusQuota.com is owned by Focus Quota and may not be copied or reused without permission.</p>
        </div>

        <hr>

        <div id="no-guarantees">
            <h2>9. No Guarantees</h2>
            <p>We do not guarantee:</p>
            <ul>
                <li>Study availability</li>
                <li>Qualification for studies</li>
                <li>Specific payment timelines</li>
            </ul>
        </div>

        <div id="liability">
            <h2>10. Limitation of Liability</h2>
            <p>Focus Quota is not liable for:</p>
            <ul>
                <li>Indirect or incidental damages</li>
                <li>Loss of opportunity or participation</li>
            </ul>
        </div>

        <hr>

        <div id="affiliate">
            <h2>11. Affiliate Relationships</h2>
            <p>We may participate in affiliate marketing programs. This does not affect user participation or incentives.</p>
        </div>

        <div id="governing-law">
            <h2>12. Governing Law</h2>
            <p>These Terms are governed by applicable laws of the United States and relevant jurisdictions.</p>
        </div>

        <hr>

        <div id="changes">
            <h2>13. Changes to Terms</h2>
            <p>We may update these Terms at any time. Continued use of the site constitutes acceptance.</p>
        </div>

        <hr>

        <div id="contact">
            <h2>14. Contact</h2>
            <p>For questions, contact:<br><strong>Opinions@FocusQuota.com</strong></p>
        </div>
"""

# Replace content from <h2>Use of Service</h2> up to just before <div class="footer-links">
pattern = re.compile(r'<h2>Use of Service</h2>.*?<div class="footer-links">', re.DOTALL)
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

with open('terms.html', 'w', encoding='utf-8') as f:
    f.write(new_content)

print("Done")
