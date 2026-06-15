import re

with open('participant-agreement.html', 'r', encoding='utf-8') as f:
    content = f.read()

html_content = """
        <p style="text-align: center; color: #666; font-size: 15px; margin-top: -10px; margin-bottom: 40px; font-weight: 500;">Effective Date: [Insert Date]</p>

        <div id="overview">
            <h2>1. Agreement Overview</h2>
            <p>By signing up or participating in any Focus Quota study, you agree to this Participant Agreement.</p>
        </div>

        <hr>

        <div id="eligibility">
            <h2>2. Eligibility</h2>
            <p>You agree that:</p>
            <ul>
                <li>All information provided is accurate and truthful</li>
                <li>You meet study-specific requirements</li>
                <li>You will not create duplicate accounts</li>
            </ul>
        </div>

        <div id="rules">
            <h2>3. Participation Rules</h2>
            <p>You agree to:</p>
            <ul>
                <li>Provide honest and thoughtful responses</li>
                <li>Follow instructions during studies</li>
                <li>Maintain professionalism during interviews or sessions</li>
            </ul>
        </div>

        <hr>

        <div id="confidentiality">
            <h2>4. Confidentiality</h2>
            <p>You agree to:</p>
            <ul>
                <li>Keep all study materials confidential</li>
                <li>Not record, share, or distribute study content</li>
                <li>Not disclose client or research details</li>
            </ul>
        </div>

        <div id="payments">
            <h2>5. Incentives & Payments</h2>
            <ul>
                <li>Incentives are provided after successful participation</li>
                <li>Payments may be withheld for:
                    <ul style="margin-top: 10px; margin-bottom: 0;">
                        <li>Fraud</li>
                        <li>Incomplete participation</li>
                        <li>Violation of rules</li>
                    </ul>
                </li>
            </ul>
        </div>

        <hr>

        <div id="disqualification">
            <h2>6. Disqualification</h2>
            <p>You may be removed from a study if:</p>
            <ul>
                <li>You do not meet criteria</li>
                <li>You provide inconsistent or false responses</li>
                <li>You violate participation rules</li>
            </ul>
        </div>

        <hr>

        <div id="fraud">
            <h2>7. Fraud & Abuse</h2>
            <p>The following are strictly prohibited:</p>
            <ul>
                <li>Multiple accounts</li>
                <li>Misrepresentation</li>
                <li>Use of bots or automation</li>
            </ul>
            <p>Violations may result in permanent removal.</p>
        </div>

        <hr>

        <div id="health-data">
            <h2>8. Health Data & Sensitive Information</h2>
            <p>You acknowledge that some studies may involve sensitive data (including health-related information). Participation is voluntary and based on explicit consent.</p>
        </div>

        <hr>

        <div id="data-usage">
            <h2>9. Data Usage</h2>
            <p>Your data will be handled in accordance with our Privacy Policy.</p>
        </div>

        <hr>

        <div id="no-guarantee">
            <h2>10. No Guarantee of Participation</h2>
            <p>Focus Quota does not guarantee:</p>
            <ul>
                <li>Selection for studies</li>
                <li>Frequency of opportunities</li>
                <li>Payment timing</li>
            </ul>
        </div>

        <div id="termination">
            <h2>11. Termination</h2>
            <p>We reserve the right to:</p>
            <ul>
                <li>Remove participants</li>
                <li>Deny future participation</li>
            </ul>
        </div>

        <hr>

        <div id="contact">
            <h2>12. Contact</h2>
            <p>For questions:<br><strong>Opinions@FocusQuota.com</strong></p>
        </div>
"""

# Replace content from <h2>Participation Rules</h2> up to just before <div class="footer-links">
pattern = re.compile(r'<h2>Participation Rules</h2>.*?<div class="footer-links">', re.DOTALL)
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

with open('participant-agreement.html', 'w', encoding='utf-8') as f:
    f.write(new_content)

print("Done")
