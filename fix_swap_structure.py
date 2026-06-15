import re

with open('contact.html', 'r', encoding='utf-8') as f:
    content = f.read()

# 1. Total Reset of Header Area
# Replace from <body> to <section class="hero-section"> with the correct swapped structure
new_header_area = """<body>
    <div class="header-notification-group">
        <!-- Top Notification Bar -->
        <div class="top-notification-wrapper">
            <div class="container-full">
                <div class="top-card">
                    <div class="top-card-header">
                        <!-- Left: Research Buyers -->
                        <div class="top-card-left">
                            <div class="audience-icon">
                                <i class="fa-solid fa-users"></i>
                            </div>
                            <div class="audience-info">
                                <h3>
                                    <span class="audience-title">For Research Buyers:</span>
                                    <div class="social-icons">
                                        <a href="#" class="color-li"><i class="fa-brands fa-linkedin"></i></a>
                                        <a href="#" class="color-x"><i class="fa-brands fa-x-twitter"></i></a>
                                    </div>
                                </h3>
                                <p>We Recruit Verified Participants for Qualitative Research.</p>
                            </div>
                        </div>
                        <!-- Right: Participants -->
                        <div class="top-card-right">
                            <div class="audience-icon">
                                <i class="fa-solid fa-hand-holding-dollar"></i>
                            </div>
                            <div class="audience-info">
                                <h3>
                                    <span class="audience-title">For Participants:</span>
                                    <div class="social-icons">
                                        <a href="#" class="color-fb"><i class="fa-brands fa-facebook-f"></i></a>
                                        <a href="#" class="color-ig"><i class="fa-brands fa-instagram"></i></a>
                                    </div>
                                </h3>
                                <p>Join Our Panel and Earn Rewards for Your Opinions.</p>
                            </div>
                        </div>
                    </div>
                    <!-- Bottom Strip -->
                    <div class="stats-row">
                        <div class="stat-item"><span class="stat-highlight">Panel size:</span> 980,000+</div>
                        <div class="stat-dot"><i class="fa-solid fa-circle"></i></div>
                        <div class="stat-item"><span class="stat-highlight">Targeting:</span> 32 Billion+ Data Points</div>
                        <div class="stat-dot"><i class="fa-solid fa-circle"></i></div>
                        <div class="stat-item"><span class="stat-highlight">Coverage:</span> Nationwide (USA)</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Header -->
        <header class="site-header">
            <div class="container header-container">
                <a href="newhome.blade.php" class="logo-area">
                    <div class="logo-fq-circle">
                        <span class="f-blue">F</span><span class="q-green">Q</span>
                    </div>
                    <div class="logo-text-wrapper">
                        <div class="logo-main-text">FOCUS <span>QUOTA</span></div>
                        <div class="logo-sub-text">Connecting the Nation to Research</div>
                    </div>
                </a>

                <input type="checkbox" id="nav-toggle" class="nav-toggle">

                <nav class="main-nav">
                    <label for="nav-toggle" class="close-menu"><i class="fa-solid fa-xmark" style="font-size: 30px;"></i></label>
                    <a href="newhome.blade.php">HOME</a>
                    <a href="services.html">SERVICES</a>
                    <a href="#">EARN</a>
                    <a href="#">ABOUT US</a>
                    <a href="contact.html" class="active">CONTACT</a>
                </nav>

                <div class="header-actions">
                    <label for="nav-toggle" class="hamburger">
                        <span></span><span></span><span></span>
                    </label>
                    <div class="header-icons">
                        <div class="header-chat"><i class="fa-regular fa-comment-dots"></i><span class="chat-dot"></span></div>
                        <div class="header-user"><i class="fa-solid fa-user"></i></div>
                        <a href="#" class="btn-green">GET PARTICIPANTS <i class="fa-solid fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>
        </header>
    </div>"""

content = re.sub(r'<body>.*?<section class="hero-section">', new_header_area + '\n\n    <section class="hero-section">', content, flags=re.DOTALL)

with open('contact.html', 'w', encoding='utf-8') as f:
    f.write(content)

print("Done")
