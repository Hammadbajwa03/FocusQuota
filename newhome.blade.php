<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Focus Quota - Connecting the Nation to Research</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap"
        rel="stylesheet">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css"
        integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    <style>
        :root {
            /* Branding Colors */
            --fq-navy: #060F25;
            --fq-dark-navy: #020716;
            --fq-cyan: #40D3EF;
            --fq-gold: #FFFC00;
            --fq-green: #378229;
            --fq-green-hover: #2E6E22;
            --fq-purple: #3B2A6B;
            --fq-link-blue: #C2D5F2;
            --text-main: #333333;
            --bg-light: #F8F9FA;
            --border-color: #E2E8F0;

            /* Typography */
            --font-heading: 'Montserrat', sans-serif;
            --font-body: 'Inter', sans-serif;
        }

        /* Essential Resets */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: var(--font-body);
            color: var(--text-main);
            background: linear-gradient(180deg, #020716 0%, #060F25 30%, #172F67 55%, #060F25 85%, #020716 100%);
            background-attachment: fixed;
            line-height: 1.6;
            min-height: 100vh;
            overflow-x: hidden;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        ul {
            list-style: none;
        }

        button {
            cursor: pointer;
            font-family: var(--font-heading);
            border: none;
        }

        .container {
            width: 100%;
            max-width: 1600px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .btn-green {
            background-color: var(--fq-green);
            color: white;
            padding: 12px 24px;
            border-radius: 6px;
            font-weight: 600;
            font-size: 15px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: background 0.3s;
        }

        .btn-green:hover {
            background-color: var(--fq-green-hover);
        }

        .section-padding {
            padding: 80px 0;
        }

        /* --- Top Notification Bar --- */
        .top-notification-wrapper {
            background-color: transparent;
            padding: 15px 0;
            color: white;
        }

        .top-card {
            border: 1px solid var(--border-color);
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.03);
            background: #ffffff;
            overflow: hidden !important;
            position: relative;
            margin-bottom: 15px;
        }

        .top-card-header {
            display: flex;
            align-items: center;
            padding: 15px 25px;
            border-bottom: 1px solid var(--border-color);
        }

        .top-card-left,
        .top-card-right {
            flex: 1;
            display: flex;
            align-items: flex-start;
            gap: 15px;
        }

        .top-card-left {
            border-right: 1px solid var(--border-color);
            padding-right: 25px;
        }

        .top-card-right {
            padding-left: 25px;
            justify-content: flex-start;
        }

        .audience-icon {
            width: 45px;
            height: 45px;
            background-color: #E6E1F6;
            color: var(--fq-purple);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            flex-shrink: 0;
        }

        .audience-info h3 {
            font-family: var(--font-body);
            font-size: 16px;
            font-weight: 600;
            color: #111;
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 4px;
        }

        .audience-info p {
            font-size: 13px;
            color: #666;
        }

        .social-icons {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .social-icons-slider-container {
            display: flex;
            align-items: center;
        }

        .slider-arrow {
            display: none;
            /* Hidden on desktop */
        }

        .social-icons a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 24px;
            height: 24px;
            border-radius: 4px;
            color: white;
            font-size: 13px;
            transition: transform 0.2s;
            overflow: hidden;
            border: 1px solid transparent;
        }

        .social-icons a:hover {
            transform: translateY(-2px);
        }



        .social-icons a.white-bg {
            background-color: #ffffff !important;
            border-color: #cbd5e1 !important;
        }

        /* Branded Styles */
        .color-li {
            background-color: #0077b5;
        }

        /* LinkedIn */
        .color-md {
            background-color: #000000;
            color: #ffffff !important;
        }

        /* Medium */
        .color-al {
            background-color: #613896;
        }

        /* Alignable */
        .color-x {
            background-color: #000000;
            color: #ffffff !important;
        }

        /* X Logo */
        .color-th {
            color: #000000 !important;
            background-color: #ffffff;
        }

        /* Threads Logo */
        .color-bs {
            color: #0085FF !important;
            background-color: #ffffff;
        }

        /* Bluesky Logo */
        .color-ms {
            background-color: #563ACC;
        }

        /* Mastodon */

        .color-fb {
            background-color: #1877F2;
        }

        /* Facebook */
        .color-ig {
            background: linear-gradient(45deg, #f09433 0%, #e6683c 25%, #dc2743 50%, #cc2366 75%, #bc1888 100%);
        }

        /* Instagram */
        .color-rd {
            background-color: #FF4500;
        }

        /* Reddit */
        .color-sc {
            background-color: #FFFC00;
            color: #000 !important;
        }

        /* Snapchat */
        .color-nd {
            background-color: #8DC63F;
        }

        /* Nextdoor */
        .color-pt {
            background-color: #BD081C;
        }

        /* Pinterest */
        .color-tm {
            background-color: #35465C;
        }

        /* Tumblr */

        .join-studies-actions {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 8px;
        }

        .join-link-purple {
            color: #4A3A75;
            font-weight: 600;
            font-size: 14px;
        }

        .btn-join-small {
            background-color: var(--fq-green);
            color: white;
            padding: 8px 16px;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .stats-row {
            padding: 12px 25px;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 35px;
            background-color: #ffffff;
            border-radius: 0 0 12px 12px !important;
        }

        .stat-item {
            font-size: 13px;
            font-weight: 500;
            color: #666;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .stat-highlight {
            color: #2F348F !important;
            font-weight: 700;
        }


        .stat-dot {
            color: #2F348F;
            font-size: 5px;
        }


        .container-full {
            width: 100%;
            padding: 0 20px;
        }

        @media (max-width: 992px) {
            .top-card-header {
                flex-direction: column;
            }

            .top-card-left {
                border-right: none;
                border-bottom: 1px solid var(--border-color);
                padding-right: 0;
                padding-bottom: 15px;
                margin-bottom: 15px;
            }

            .top-card-right {
                padding-left: 0;
                width: 100%;
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }

            .join-studies-actions {
                align-items: flex-start;
            }

            .stats-row {
                justify-content: center;
                gap: 15px;
            }
        }

        /* --- Header --- */
        .site-header {
            position: relative;
            z-index: 1001;
            background: transparent;
            padding: 15px 0;
            width: 100%;
        }

        .header-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo-area {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
        }

        .logo-fq-circle {
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Montserrat', sans-serif;
            font-weight: 900;
            font-size: 48px;
            letter-spacing: -4px;
            line-height: 1;
        }

        .logo-fq-circle .f-blue {
            color: #00AEEF;
            position: relative;
            z-index: 2;
        }

        .logo-fq-circle .q-green {
            color: #8DC63F;
            margin-left: -5px;
            position: relative;
            z-index: 1;
        }

        .logo-text-wrapper {
            display: flex;
            flex-direction: column;
            justify-content: center;
            border-left: none !important;
            /* Line removed globally as requested */
            padding-left: 15px;
            /* Spacing preserved for desktop layout */
        }

        .logo-main-text {
            color: white;
            font-family: 'Montserrat', sans-serif;
            font-weight: 700;
            font-size: 28px;
            letter-spacing: 0.5px;
            line-height: 1;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .logo-main-text span {
            color: #8DC63F;
        }

        .logo-sub-text {
            color: #bbb;
            font-size: 13px;
            font-weight: 500;
            margin-top: 5px;
            letter-spacing: 0.2px;
            white-space: nowrap;
        }

        .main-nav {
            display: flex;
            gap: 40px;
            transform: translateY(-18px);
            /* Nudge text even higher */
        }

        .main-nav a {
            color: white;
            font-family: var(--font-heading);
            font-size: 14px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            transition: color 0.3s;
        }

        .main-nav a:hover {
            color: var(--fq-cyan);
        }

        .header-icons {
            display: flex;
            align-items: center;
            gap: 20px;
            color: white;
            font-size: 20px;
            transform: translateY(-18px);
            /* Nudge icons even higher */
        }

        .header-chat {
            position: relative;
            cursor: pointer;
        }

        .chat-dot {
            position: absolute;
            top: -2px;
            right: -4px;
            width: 8px;
            height: 8px;
            background-color: var(--fq-gold);
            border-radius: 50%;
        }

        .header-user {
            cursor: pointer;
        }

        .top-card-tag {
            color: var(--fq-cyan);
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            padding: 2px 8px;
            border: 1px solid var(--fq-cyan);
            border-radius: 4px;
            margin-left: 10px;
            vertical-align: middle;
        }

        /* --- Hero Section --- */
        .hero-section {
            background:
                linear-gradient(to right, #060F25 40%, rgba(6, 15, 37, 0) 70%),
                url("images/focus_quota_finish_line_hero_image.png") no-repeat right bottom / 65% auto;
            margin-top: -100px;
            padding: 160px 0 60px;
            position: relative;
            background-color: transparent;
            min-height: 550px;
            display: flex;
            align-items: center;
            overflow: hidden;
        }

        .hero-tech-pattern {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: url("data:image/svg+xml,%3Csvg width='400' height='400' viewBox='0 0 400 400' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M10 10l20 20m10 0h30m0 0l20-20m-20 70l20 20m10 0h40m0 0l20-20' stroke='rgba(0,174,239,0.05)' stroke-width='1' fill='none'/%3E%3Ccircle cx='10' cy='10' r='1.5' fill='rgba(0,174,239,0.1)'/%3E%3Ccircle cx='80' cy='10' r='1.5' fill='rgba(0,174,239,0.1)'/%3E%3C/svg%3E");
            opacity: 0.6;
            z-index: 1;
            pointer-events: none;
        }

        .hero-container {
            width: 100%;
            position: relative;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .hero-content {
            max-width: 650px;
            z-index: 2;
            position: relative;
        }

        .hero-separator {
            display: flex;
            align-items: center;
            gap: 15px;
            margin: 15px 0;
            width: 100%;
            max-width: 500px;
        }

        .hero-separator::before,
        .hero-separator::after {
            content: '';
            flex: 1;
            height: 1px;
            background: rgba(255, 255, 255, 0.2);
        }

        .hero-separator i {
            font-size: 8px;
            color: white;
            opacity: 0.5;
        }

        .hero-right-action {
            position: absolute;
            right: 3%;
            bottom: 55px;
            z-index: 10;
        }

        .hero-btn-wrapper {
            margin-top: 20px;
        }

        .btn-hero-action {
            background: linear-gradient(180deg, #4CAF50 0%, #2E7D32 100%);
            color: white;
            padding: 14px 28px;
            border-radius: 6px;
            display: inline-flex;
            align-items: center;
            gap: 12px;
            text-align: center;
            text-decoration: none;
            box-shadow: 0 15px 40px rgba(46, 125, 50, 0.4);
            transition: all 0.3s ease;
            border: 2px solid rgba(255, 255, 255, 0.1);
        }

        .btn-hero-action:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 50px rgba(46, 125, 50, 0.6);
        }

        .btn-action-text {
            font-family: var(--font-heading);
            font-weight: 700;
            font-size: 16px;
            text-transform: uppercase;
        }

        .btn-action-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 16px;
        }

        .hero-title {
            font-family: var(--font-heading);
            color: white;
            font-weight: 800;
            line-height: 1.0;
            margin-bottom: 25px;
            text-transform: uppercase;
        }

        .hero-title .text-top {
            font-size: clamp(30px, 4vw, 45px);
            display: block;
            margin-bottom: -5px;
            opacity: 0.9;
        }

        .text-cyan {
            background: linear-gradient(to bottom, #ffffff 20%, #26D0CE 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-size: clamp(45px, 6vw, 75px);
            display: block;
            line-height: 1.1;
            font-weight: 700;
            letter-spacing: 0px;
            margin-top: 5px;
            white-space: nowrap;
        }

        .hero-subtitle {
            display: inline-flex;
            align-items: center;
            gap: 15px;
            color: var(--fq-gold);
            font-family: var(--font-heading);
            font-weight: 700;
            font-size: 22px;
            letter-spacing: 1px;
            margin-bottom: 40px;
            text-transform: uppercase;
        }

        .hero-stats {
            display: flex;
            gap: 30px;
            margin-bottom: 45px;
            padding: 10px 0;
            flex-wrap: wrap;
        }

        .hero-stat-item {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .hero-stat-icon {
            font-size: 28px;
            color: var(--fq-gold);
        }

        .hero-stat-text {
            color: white;
            font-family: var(--font-heading);
        }

        .hero-stat-val {
            font-weight: 800;
            font-size: 20px;
            line-height: 1.2;
        }

        .hero-stat-label {
            font-size: 13px;
            color: #A0AABF;
            font-weight: 500;
        }

        .btn-xl {
            padding: 16px 36px;
            font-size: 18px;
            border-radius: 50px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            box-shadow: 0 10px 20px rgba(55, 130, 41, 0.3);
        }

        /* Responsive Section Removed - Moved to end of style tag for better specificity */

        /* --- Middle Stats Strip --- */
        .middle-stats-wrapper {
            position: relative;
            z-index: 30;
            margin-top: -30px;
            margin-bottom: 5px;
        }

        .middle-stats-strip {
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            padding: 20px 35px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border: 1px solid #E2E8F0;
        }

        .mid-stat-item {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .mid-stat-icon {
            font-size: 30px;
        }

        .mid-stat-text {
            display: flex;
            flex-direction: column;
            line-height: 1.3;
            font-size: 14px;
            color: #4A5568;
            font-weight: 500;
        }

        .mid-stat-val {
            font-weight: 800;
            font-size: 17px;
        }

        .mid-stat-divider {
            width: 1px;
            height: 35px;
            background-color: #E2E8F0;
        }

        .color-blue {
            color: #00AEEF;
        }

        .color-purple {
            color: #4A3A75;
        }

        .color-green {
            color: #378229;
        }

        .color-orange {
            color: #F7941D;
        }

        @media (max-width: 992px) {
            .middle-stats-strip {
                flex-wrap: wrap;
                gap: 20px;
                padding: 20px;
            }

            .mid-stat-divider {
                display: none;
            }

            .mid-stat-item {
                width: 45%;
            }
        }

        /* --- Dual Action Section --- */
        .dual-action-section {
            background-color: transparent;
            padding: 20px 0 20px;
            margin-top: 0;
            position: relative;
            z-index: 20;
        }

        .dual-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
        }

        .action-card {
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
            padding: 30px;
            background: #ffffff;
            display: grid;
            grid-template-columns: 1.1fr 0.9fr;
            align-items: start;
            border: 1px solid var(--border-color);
            min-height: 400px;
            position: relative;
            overflow: hidden;
        }

        .action-card-right {
            background: #ffffff;
        }

        .card-content-left {
            flex: 1.1;
            padding-right: 20px;
        }

        .card-content-right {
            flex: 0.9;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
        }

        .card-content-right img {
            width: 100%;
            max-width: 320px;
            height: auto;
            margin-bottom: 15px;
        }

        .card-badge-caption {
            font-size: 15px;
            font-weight: 700;
            color: #4A5568;
            line-height: 1.4;
        }

        .action-header {
            display: flex;
            align-items: center;
            gap: 18px;
            margin-bottom: 20px;
        }

        .action-icon-wrapper {
            width: 72px;
            height: 72px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #f8fafc;
            border: 2px solid #cbd5e1;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
            flex-shrink: 0;
        }

        .action-icon-inner {
            width: 52px;
            height: 52px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            color: white;
            box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .bg-green {
            background-color: #378229 !important;
        }

        .bg-navy {
            background-color: #060F25 !important;
        }

        .action-header {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 12px;
        }

        .action-icon-circle {
            width: 58px;
            height: 58px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1.5px solid #D1D5DB;
            background-color: transparent;
            padding: 4px;
            flex-shrink: 0;
        }

        .icon-inner {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            color: white;
        }

        .icon-green .icon-inner {
            background-color: #4CAF50;
        }

        .icon-blue .icon-inner {
            background-color: #2F348F;
        }

        .action-title {
            color: var(--fq-purple);
            font-family: var(--font-heading);
            font-size: 22px;
            font-weight: 800;
            margin-bottom: 6px;
            line-height: 1.1;
        }

        .action-subtitle {
            font-size: 14px;
            color: #666;
            margin-bottom: 12px;
        }

        .check-list {
            margin-top: 10px;
            display: flex;
            flex-direction: column;
            gap: 6px;
            margin-bottom: 15px;
        }

        .check-item {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #333;
            font-weight: 500;
        }

        .check-item i {
            color: var(--fq-green);
            font-size: 14px;
        }

        .card-footer {
            margin-top: auto;
            border-top: 1px solid #eee;
            padding-top: 15px;
            color: #4A3A75;
            font-weight: 700;
            font-size: 13px;
            display: flex;
            gap: 8px;
            align-items: center;
            justify-content: center;
        }

        .card-footer .dot {
            color: #888;
            font-size: 6px;
        }

        /* Forms / Buttons in Cards */
        .btn-blue {
            background-color: #2F348F;
            color: white;
            padding: 10px 20px;
            border-radius: 6px;
            font-weight: 700;
            font-size: 15px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            justify-content: center;
            width: 100%;
            margin-bottom: 12px;
        }

        .btn-dark {
            background-color: #12164A;
            color: white;
            padding: 12px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            width: 100%;
            margin-bottom: 20px;
        }

        .form-row {
            display: flex;
            gap: 12px;
            margin-bottom: 10px;
        }

        .form-row input,
        .form-row select {
            width: 100%;
            padding: 14px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 15px;
            font-family: var(--font-body);
        }

        .phone-group {
            display: flex;
            gap: 8px;
            margin-bottom: 15px;
        }

        .phone-code {
            flex: 0 0 100px;
            display: flex;
            align-items: center;
            background: white;
            border: 1px solid #ccc;
            border-radius: 6px;
            padding: 0 10px;
        }

        .phone-code select {
            border: none;
            background: transparent;
            width: 100%;
            padding: 10px 5px;
            outline: none;
            font-weight: 600;
        }

        .phone-input {
            flex: 1;
        }

        .btn-orange {
            background-color: #FFFC00;
            color: #060F25;
            padding: 14px;
            border-radius: 6px;
            font-weight: 800;
            font-size: 16px;
            width: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
            text-transform: uppercase;
        }

        .uk-link {
            text-align: center;
            margin-top: 15px;
            font-size: 14px;
            font-weight: 600;
            color: #333;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        @media (max-width: 992px) {
            .dual-container {
                grid-template-columns: 1fr;
            }

            .dual-action-section {
                margin-top: 0;
            }
        }

        /* --- Trust & Features Banner --- */
        .trust-banner {
            display: flex;
            flex-direction: column;
            margin-top: 0;
        }

        .features-row {
            background-color: transparent;
            padding: 10px 0;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            background-color: #060F25;
            color: white;
            padding: 30px;
            border-radius: 12px;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .feature-item {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .feature-icon {
            font-size: 32px;
            color: #7AA2F7;
            /* lighter blue accent */
        }

        .feature-title {
            font-weight: 700;
            font-size: 15px;
            text-transform: uppercase;
            margin-bottom: 2px;
        }

        .feature-desc {
            font-size: 13px;
            color: white;
            font-weight: 500;
            line-height: 1.3;
        }

        .security-row {
            padding: 40px 0;
            background-color: #ffffff;
        }

        .security-grid {
            display: grid;
            grid-template-columns: repeat(6, 1fr);
            gap: 10px;
            background-color: transparent !important;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: none !important;
            border: none;
            /* Borders removed */
        }

        .security-item {
            display: flex;
            align-items: center;
            gap: 10px;
            background: transparent !important;
            padding: 15px 10px;
            color: #333;
        }

        .security-item:not(:last-child) {
            border-right: none;
            /* Borders removed */
        }

        .security-icon {
            flex: 0 0 45px;
        }

        .security-icon img {
            width: 100%;
            height: auto;
        }

        .security-text {
            flex: 1;
            text-align: left;
        }

        .security-title {
            font-family: var(--font-heading);
            font-weight: 800;
            font-size: 13px;
            color: #060F25 !important;
            text-transform: uppercase;
            margin-bottom: 1px;
        }

        .security-desc {
            color: #555555 !important;
            font-size: 11px;
        }

        .security-check {
            width: 20px;
            height: 20px;
            background-color: var(--fq-green);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 10px;
            margin-left: 5px;
            flex-shrink: 0;
        }

        /* --- CTA Banner --- */
        .cta-banner {
            background: linear-gradient(90deg, #381A6E 0%, #202D75 100%);
            padding: 30px 0;
            color: white;
        }

        .cta-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .cta-title {
            font-family: var(--font-heading);
            font-weight: 800;
            font-size: 28px;
            margin-bottom: 5px;
        }

        .cta-desc {
            font-size: 16px;
            color: #D3DBF4;
        }

        /* Mobile rules moved to high-priority block below */
        /* --- Footer --- */
        .site-footer {
            background-color: var(--fq-navy);
            color: white;
            padding: 20px 0;
        }



        .footer-brand .logo-fq {
            font-size: 28px;
        }

        .footer-brand .logo-text {
            font-size: 20px;
        }

        .footer-brand p {
            color: #A0AABF;
            font-size: 13px;
            margin: 15px 0;
            max-width: 200px;
        }

        .footer-socials {
            display: flex;
            gap: 15px;
            font-size: 18px;
        }

        .footer-socials a {
            color: white;
            transition: color 0.3s;
        }

        .footer-socials a:hover {
            color: var(--fq-cyan);
        }

        .footer-col h4 {
            font-family: var(--font-heading);
            font-size: 14px;
            text-transform: uppercase;
            font-weight: 700;
            margin-bottom: 20px;
            color: white;
            letter-spacing: 0.5px;
        }

        .footer-col ul {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .footer-col a {
            color: #A0AABF;
            font-size: 13px;
            transition: color 0.3s;
        }

        .footer-col a:hover {
            color: white;
        }

        .footer-bottom {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 12px;
            color: #A0AABF;
        }

        .footer-bottom a {
            color: #A0AABF;
            transition: color 0.3s;
        }

        .footer-bottom a:hover {
            color: white;
        }


        /* ... structural footer rules ... */
        @media (max-width: 992px) {
            .footer-top {
                grid-template-columns: 1fr 1fr;
            }

            .footer-brand {
                grid-column: span 2;
            }

            .footer-bottom {
                flex-direction: column;
                gap: 15px;
            }
        }
    </style>

    <!-- CLEAN WHITE MOBILE RESTORATION -->
    <style>
        /* Global Header Fixes */
        .nav-toggle {
            display: none !important;
        }

        .header-actions {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .hamburger {
            display: none;
        }

        @media (max-width: 992px) {

            /* Global Reset */
            * {
                max-width: 100vw !important;
                box-sizing: border-box !important;
            }

            html,
            body {
                width: 100vw;
                overflow-x: hidden !important;
                position: relative;
                margin: 0;
                padding: 0;
            }

            /* 0. Wrapper for swapping */
            .header-notification-group {
                display: flex !important;
                flex-direction: column-reverse !important;
            }

            /* 1. Header Realignment - Navbar on TOP */
            .site-header {
                background: #060F25 !important;
                padding: 10px 0 !important;
                position: relative !important;
                z-index: 10005 !important;
            }

            .header-container {
                flex-direction: row !important;
                align-items: center !important;
                justify-content: space-between !important;
                padding: 0 15px !important;
                height: 60px !important;
            }

            .logo-area {
                scale: 1 !important;
                margin: 0 !important;
            }

            .logo-text-wrapper {
                display: flex !important;
            }

            .logo-main-text {
                font-size: 20px !important;
            }

            .logo-sub-text {
                font-size: 10px !important;
            }

            /* Unified Actions Container */
            .header-actions {
                display: flex !important;
                align-items: center !important;
                gap: 0 !important;
                margin-left: auto !important;
            }

            /* Hide extra icons on mobile as per screenshot */
            .header-icons {
                display: none !important;
            }

            .hamburger {
                display: flex !important;
                flex-direction: column;
                justify-content: center;
                gap: 5px;
                cursor: pointer;
                z-index: 10005;
                width: 25px;
                height: 25px;
                margin: 0 !important;
            }

            .hamburger span {
                display: block;
                width: 25px;
                height: 2px;
                background: white !important;
                border-radius: 3px;
                transition: all 0.3s ease;
            }

            #nav-toggle:checked~.header-actions .hamburger span:nth-child(1) {
                transform: translateY(7.5px) rotate(45deg);
            }

            #nav-toggle:checked~.header-actions .hamburger span:nth-child(2) {
                opacity: 0;
            }

            #nav-toggle:checked~.header-actions .hamburger span:nth-child(3) {
                transform: translateY(-7.5px) rotate(-45deg);
            }

            /* Mobile Dropdown */
            .main-nav {
                position: fixed !important;
                top: 0 !important;
                left: 0 !important;
                width: 100vw !important;
                height: 100vh !important;
                background: #060F25 !important;
                display: flex !important;
                flex-direction: column !important;
                align-items: center !important;
                justify-content: center !important;
                gap: 30px !important;
                z-index: 10000 !important;
                transition: transform 0.4s ease !important;
                transform: translateX(100%) !important;
                visibility: visible !important;
            }

            #nav-toggle:checked~.main-nav {
                transform: translateX(0) !important;
            }

            .main-nav a {
                font-size: 22px !important;
                color: white !important;
                font-weight: 700 !important;
                text-transform: uppercase;
            }

            /* 2. Top Bar White Banner */
            .top-notification-wrapper {
                display: block !important;
                padding: 10px 0 !important;
                background: #060F25 !important;
                border-bottom: none !important;
                position: relative !important;
                z-index: 10004 !important;
            }

            /* White Stat Grid - REMOVED FOR MOBILE */
            /* Top Banner Badges (Stats Row) */
            .stats-row {
                display: flex !important;
                flex-wrap: nowrap !important;
                overflow-x: auto !important;
                background: transparent !important;
                padding: 15px 0 5px !important;
                gap: 10px !important;
                justify-content: flex-start !important;
                -ms-overflow-style: none;
                scrollbar-width: none;
            }

            .stats-row::-webkit-scrollbar {
                display: none;
            }

            .stat-item {
                font-size: 11px !important;
                color: white !important;
                background: rgba(255, 255, 255, 0.1) !important;
                padding: 8px 12px !important;
                border-radius: 50px !important;
                border: 1px solid rgba(255, 255, 255, 0.2) !important;
                display: flex !important;
                flex-direction: row !important;
                align-items: center !important;
                text-align: left !important;
                gap: 6px !important;
                white-space: nowrap !important;
            }

            .stat-item i {
                font-size: 12px !important;
                color: var(--fq-cyan) !important;
            }

            .stat-highlight {
                color: white !important;
                font-size: 11px !important;
                font-weight: 700 !important;
            }

            .stat-dot {
                display: none !important;
            }


            /* 2. Top Bar Mobile Refactor */
            .top-card {
                background: transparent !important;
                border: none !important;
                box-shadow: none !important;
                margin-bottom: 0 !important;
            }

            .top-card-header {
                flex-direction: column !important;
                padding: 0 !important;
                gap: 0 !important;
            }

            .top-card-left,
            .top-card-right {
                width: 100% !important;
                background: #ffffff !important;
                border-radius: 12px !important;
                box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15) !important;
                margin-bottom: 2px !important;
                padding: 12px 15px !important;
                position: relative;
                display: flex !important;
                flex-direction: row !important;
                align-items: center !important;
                gap: 12px !important;
                border: none !important;
            }

            .top-card-right {
                margin-bottom: 0 !important;
            }

            .audience-icon {
                width: 36px !important;
                height: 36px !important;
                font-size: 16px !important;
                flex-shrink: 0 !important;
            }

            .audience-info {
                flex-grow: 1 !important;
                display: flex !important;
                flex-direction: column !important;
                align-items: flex-start !important;
            }

            .audience-info h3 {
                display: contents !important;
            }

            .audience-title {
                display: block !important;
                font-size: 14px !important;
                color: #060F25 !important;
                font-weight: 700 !important;
                margin: 0 0 2px 0 !important;
                order: 1;
            }

            .audience-info p {
                display: block !important;
                font-size: 11px !important;
                line-height: 1 !important;
                margin: 0 0 4px 0 !important;
                color: #475569 !important;
                white-space: nowrap !important;
                order: 2;
            }

            .social-icons-slider-container {
                display: flex !important;
                align-items: center;
                gap: 8px;
                overflow: hidden;
                width: 250px !important;
                margin-left: 0 !important;
                position: relative;
                order: 3;
            }

            .social-icons {
                display: flex !important;
                gap: 15px !important;
                overflow-x: auto;
                scroll-behavior: smooth;
                -ms-overflow-style: none;
                scrollbar-width: none;
                padding: 2px 0;
                width: 100%;
                margin-left: 0 !important;
                /* Remove desktop margin */
            }

            .social-icons a {
                flex-shrink: 0 !important;
                width: 32px !important;
                height: 32px !important;
                display: flex !important;
                align-items: center !important;
                justify-content: center !important;
                border-radius: 4px !important;
                font-size: 16px !important;
            }

            .social-icons::-webkit-scrollbar {
                display: none;
            }

            .slider-arrow {
                display: flex !important;
                align-items: center;
                justify-content: center;
                width: auto !important;
                height: auto !important;
                background: transparent !important;
                border: none !important;
                font-size: 14px !important;
                color: #cbd5e1 !important;
                z-index: 10;
                flex-shrink: 0;
                cursor: pointer;
                margin-left: 8px !important;
            }

            .join-studies-actions {
                display: none !important;
            }

            /* 3. Hero Clearance Fix */
            /* 3. Hero Section - Race Car Theme */
            .hero-section {
                min-height: auto !important;
                padding: 120px 20px 0 !important;
                background: linear-gradient(rgba(6, 15, 37, 0.5), rgba(6, 15, 37, 0.5)),
                    url("{{ asset('images/focus_quota_finish_line_hero_image.png') }}") no-repeat center center/cover !important;
                display: flex !important;
                flex-direction: column !important;
                align-items: center !important;
                text-align: center !important;
                position: relative !important;
            }

            .hero-tech-pattern {
                display: none !important;
            }

            .hero-title {
                margin-bottom: 5px !important;
                display: flex !important;
                flex-direction: column !important;
                align-items: center !important;
            }

            .text-top {
                font-size: 22px !important;
                color: white !important;
                font-weight: 700 !important;
                letter-spacing: 1.5px !important;
                margin-bottom: 4px !important;
                text-transform: uppercase !important;
            }

            .text-cyan {
                font-size: 36px !important;
                font-weight: 700 !important;
                background: linear-gradient(to bottom, #ffffff 20%, #26D0CE 100%) !important;
                -webkit-background-clip: text !important;
                -webkit-text-fill-color: transparent !important;
                margin: 0 !important;
                line-height: 1 !important;
                text-shadow: none !important;
                /* Shadows break text-clip gradients in some browsers */
                letter-spacing: 1.5px !important;
                display: inline-block !important;
            }

            .hero-subtitle {
                color: #FFFC00 !important;
                font-size: 15px !important;
                font-weight: 800 !important;
                margin: 5px 0 30px !important;
                letter-spacing: 0.5px !important;
                text-transform: uppercase !important;
            }

            .hero-separator {
                display: none !important;
            }

            .hero-stats {
                display: flex !important;
                flex-direction: row !important;
                justify-content: center !important;
                gap: 15px !important;
                margin-bottom: 25px !important;
                scale: 1 !important;
                width: 100% !important;
            }

            .hero-stat-item {
                flex-direction: column !important;
                align-items: center !important;
                gap: 5px !important;
                flex: 1 !important;
            }

            .hero-stat-icon {
                font-size: 22px !important;
                color: #FFFC00 !important;
                margin-bottom: 2px !important;
            }

            .hero-stat-val {
                font-size: 15px !important;
                font-weight: 800 !important;
                color: white !important;
                line-height: 1 !important;
            }

            .hero-stat-label {
                font-size: 9px !important;
                text-transform: uppercase !important;
                color: rgba(255, 255, 255, 0.9) !important;
                font-weight: 600 !important;
            }

            .hero-btn-wrapper {
                display: none !important;
            }

            /* Middle Stats Strip Refactor */
            .middle-stats-wrapper {
                padding: 0 !important;
                max-width: 100% !important;
            }

            .middle-stats-strip {
                display: flex !important;
                flex-wrap: nowrap !important;
                overflow-x: auto !important;
                padding: 15px 15px !important;
                background: transparent !important;
                gap: 0 !important;
                justify-content: flex-start !important;
                align-items: stretch !important;
                -ms-overflow-style: none;
                scrollbar-width: none;
                border: none !important;
                box-shadow: none !important;
                border-radius: 0 !important;
            }

            .middle-stats-strip::-webkit-scrollbar {
                display: none;
            }

            .mid-stat-item {
                background: #ffffff !important;
                border-radius: 0 !important;
                padding: 12px 15px !important;
                min-width: 160px !important;
                flex-shrink: 0 !important;
                display: flex !important;
                flex-direction: row !important;
                align-items: center !important;
                gap: 10px !important;
                box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1) !important;
                border: 1px solid #e2e8f0 !important;
            }

            .mid-stat-icon {
                width: 32px !important;
                height: 32px !important;
                border-radius: 50% !important;
                background: #f8fafc !important;
                display: flex !important;
                align-items: center !important;
                justify-content: center !important;
                font-size: 14px !important;
                flex-shrink: 0 !important;
            }

            .mid-stat-text {
                display: flex !important;
                flex-direction: column !important;
                text-align: left !important;
            }

            .mid-stat-val {
                font-size: 14px !important;
                font-weight: 800 !important;
                line-height: 1.2 !important;
            }

            .mid-stat-text span:last-child {
                font-size: 10px !important;
                color: #475569 !important;
                font-weight: 500 !important;
            }

            .mid-stat-divider {
                display: none !important;
            }

            .dual-action-section {
                padding: 10px 0 !important;
                background: transparent !important;
            }

            .dual-container,
            .cta-container {
                display: flex !important;
                flex-direction: column !important;
                align-items: center !important;
                width: 100% !important;
                gap: 25px !important;
            }

            .trust-banner,
            .security-row {
                background: transparent !important;
                padding: 5px 0 !important;
                border: none !important;
                width: 100% !important;
            }

            .security-grid {
                display: grid !important;
                grid-template-columns: repeat(3, 1fr) !important;
                gap: 20px 10px !important;
                padding: 25px 15px !important;
                width: calc(100% - 40px) !important;
                margin: 0 auto !important;
                background: #ffffff !important;
                border-radius: 16px !important;
                box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1) !important;
            }

            .security-item {
                display: flex !important;
                flex-direction: column !important;
                align-items: center !important;
                text-align: center !important;
                padding: 0 !important;
                background: transparent !important;
                gap: 8px !important;
            }

            .security-icon {
                width: 100% !important;
                display: flex !important;
                justify-content: center !important;
            }

            .security-icon img {
                max-width: 45px !important;
                height: auto !important;
            }

            .security-text {
                display: flex !important;
                flex-direction: column !important;
                align-items: center !important;
            }

            .security-title {
                font-size: 9px !important;
                font-weight: 800 !important;
                color: #060F25 !important;
                text-transform: uppercase !important;
                line-height: 1.1 !important;
            }

            .security-desc {
                font-size: 8px !important;
                color: #64748b !important;
                font-weight: 600 !important;
            }

            .security-check {
                display: none !important;
            }

            .card-inner {
                flex-direction: column !important;
                text-align: center !important;
                gap: 20px !important;
            }

            .card-right-badge {
                flex: 0 0 auto !important;
                width: 100% !important;
            }

            .card-right-badge img {
                max-width: 200px !important;
            }

            .action-card {
                min-height: auto !important;
                padding: 30px 20px !important;
                display: flex !important;
                flex-direction: column !important;
                background: #ffffff !important;
                border-radius: 16px !important;
                box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05) !important;
                border: 1px solid #f1f5f9 !important;
            }

            .card-content-left {
                display: contents !important;
            }

            .action-header {
                order: 1 !important;
                display: flex !important;
                align-items: center !important;
                gap: 12px !important;
                margin-bottom: 12px !important;
            }

            .action-icon-inner {
                width: 32px !important;
                height: 32px !important;
                font-size: 14px !important;
            }

            .action-title {
                order: 1 !important;
                font-size: 22px !important;
                font-weight: 800 !important;
                color: #060F25 !important;
                text-align: left !important;
            }

            .action-subtitle {
                order: 2 !important;
                font-size: 14px !important;
                color: #64748b !important;
                margin-bottom: 20px !important;
                text-align: left !important;
            }

            .check-list {
                order: 3 !important;
                display: flex !important;
                flex-direction: column !important;
                gap: 10px !important;
                margin-bottom: 20px !important;
                text-align: left !important;
            }

            .check-item {
                justify-content: flex-start !important;
                font-size: 14px !important;
                gap: 10px !important;
            }

            .card-content-right {
                order: 4 !important;
                display: flex !important;
                justify-content: center !important;
                margin: 20px 0 !important;
                width: 100% !important;
            }

            .card-content-right img {
                max-width: 100% !important;
                height: auto !important;
            }

            .btn-green,
            .btn-orange {
                order: 5 !important;
                width: 100% !important;
                justify-content: center !important;
                padding: 14px !important;
                font-size: 15px !important;
                font-weight: 700 !important;
                border-radius: 8px !important;
            }

            /* Social links in second card */
            .action-card>div[style*="grid-column"] {
                order: 6 !important;
                flex-direction: column !important;
                align-items: flex-start !important;
                gap: 12px !important;
                margin-top: 25px !important;
                padding-top: 20px !important;
            }

            /* --- MOBILE FOOTER REFACTOR V2: 2-COLUMN GRID --- */
            .site-footer {
                padding: 40px 0 20px !important;
                background: #020817 !important;
            }

            .footer-top {
                display: grid !important;
                grid-template-columns: 1fr 1fr !important;
                gap: 30px !important;
                padding: 0 20px !important;
                text-align: left !important;
            }

            .footer-brand {
                grid-column: 1 / -1 !important;
                display: flex !important;
                flex-direction: column !important;
                align-items: flex-start !important;
                text-align: left !important;
                margin-bottom: 40px !important;
                padding-left: 0 !important;
                margin-left: 0 !important;
                width: 100% !important;
            }

            .logo-area {
                margin-bottom: 10px !important;
                justify-content: flex-start !important;
                flex-shrink: 0 !important;
                /* Prevent squashing */
                width: 180px !important;
                height: auto !important;
                object-fit: contain !important;
                margin-left: 0 !important;
                padding-left: 0 !important;
                display: flex !important;
                align-items: center !important;
            }

            .logo-fq-circle {
                flex-shrink: 0 !important;
                margin-left: 0 !important;
                padding-left: 0 !important;
                justify-content: flex-start !important;
                /* Force content left */
                width: auto !important;
            }

            .logo-text-wrapper {
                padding-left: 10px !important;
                /* Tighter gap for text */
                margin-left: 0 !important;
            }

            .footer-socials {
                display: flex !important;
                gap: 15px !important;
                justify-content: flex-start !important;
                margin-top: 10px !important;
                padding-left: 31px !important;
                /* Matches logo offset */
            }

            .footer-col {
                text-align: left !important;
                padding: 0 0 0 31px !important;
                /* Matches logo offset */
                display: flex !important;
                flex-direction: column !important;
                align-items: flex-start !important;
            }

            .footer-col h4 {
                text-align: left !important;
                width: auto !important;
                margin-bottom: 15px !important;
                display: block !important;
                font-size: 14px !important;
                color: var(--fq-cyan) !important;
                font-weight: 700 !important;
            }

            .footer-link-list {
                text-align: left !important;
                padding: 0 !important;
                list-style: none !important;
                display: flex !important;
                flex-direction: column !important;
                align-items: flex-start !important;
            }

            .footer-link-list li {
                text-align: left !important;
                margin-bottom: 10px !important;
                width: 100% !important;
            }

            .footer-link-list li a {
                display: inline-block !important;
                text-align: left !important;
                width: auto !important;
                font-size: 14px !important;
            }

            .footer-col {
                padding: 0 !important;
            }

            .footer-col h4 {
                margin-bottom: 12px !important;
                font-size: 14px !important;
                color: var(--fq-cyan) !important;
            }

            .footer-col ul {
                align-items: flex-start !important;
                gap: 10px !important;
            }

            .footer-col ul li a {
                font-size: 14px !important;
            }

            .footer-bottom {
                flex-direction: column !important;
                gap: 20px !important;
                text-align: center !important;
                padding-top: 30px !important;
                border-top: 1px solid rgba(255, 255, 255, 0.1) !important;
            }

            /* 4 badges = 2x2 grid on mobile */
            .features-grid {
                display: grid !important;
                grid-template-columns: 1fr 1fr !important;
                gap: 15px !important;
                width: 100% !important;
                padding: 15px !important;
                justify-items: center !important;
            }

            .features-grid .feature-item {
                width: 100% !important;
                justify-content: center !important;
                margin: 0 !important;
            }

            .features-grid .feature-item img {
                max-height: 100px !important;
                width: auto !important;
                max-width: 100% !important;
            }
        }
    </style>
    </style>
</head>

<body>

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
                                    <div class="social-icons-slider-container">
                                        <div class="social-icons" id="buyer-socials">
                                            <a href="#" class="color-li" target="_blank" rel="noopener noreferrer"><i
                                                    class="fa-brands fa-linkedin"></i></a>
                                            <a href="https://medium.com/@FocusQuota" class="color-md" target="_blank"
                                                rel="noopener noreferrer" style="text-decoration: none;"><span
                                                    style="font-family: 'Georgia', serif; font-weight: 900; font-size: 17px; color: white; line-height: 1;">M</span></a>
                                            <a href="https://www.alignable.com/new-york-ny/focus-quota-2?preview=true&user=17727749"
                                                class="color-al" target="_blank" rel="noopener noreferrer">
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 40 40" role="img"
                                                    style="width:16px;height:16px;fill:white">
                                                    <path fill-rule="evenodd"
                                                        d="M34.1 14.865C31.728 7.968 25.198 3 17.528 3a17.34 17.34 0 0 0-5.75.978l.265.82c.431 1.328.88 2.714 1.35 4.095.276.81.56 1.613.85 2.404.922 2.507 1.915 4.85 2.993 6.61.474.774.967 1.421 1.474 1.932.734.738 1.503 1.18 2.31 1.18 1.18 0 2.277-.912 3.302-2.381.877 1.763 1.773 4.055 2.55 6.23-1.642 1.415-3.55 2.267-5.85 2.267h-.003c-1.746 0-3.263-.5-4.615-1.348a10.72 10.72 0 0 1-1.82-1.427c-1.618-1.59-2.959-3.773-4.137-6.275a48.728 48.728 0 0 1-1.183-2.735c-1.05-2.628-1.985-5.473-2.904-8.307A17.502 17.502 0 0 0 4.614 8.71 17.545 17.545 0 0 0 0 20.585c0 3.995 1.338 7.683 3.585 10.64a17.6 17.6 0 0 0 1.66 1.889 218.651 218.651 0 0 0 1.79-5.384c.752-2.328 1.513-4.667 2.335-6.898 1.249 2.337 2.694 4.342 4.434 5.82a359.435 359.435 0 0 0-.968 2.963c-.768 2.38-1.544 4.776-2.386 7.051.66.294 1.341.55 2.04.762 1.597.48 3.289.742 5.038.742 4.71 0 8.987-1.876 12.14-4.918a17.695 17.695 0 0 0 1.677-1.864c-.195-.595-.387-1.19-.58-1.785a260.15 260.15 0 0 0-1.348-4.087c-.277-.811-.56-1.615-.85-2.407-.92-2.504-1.912-4.85-2.99-6.61-.473-.775-.967-1.422-1.474-1.933a5.78 5.78 0 0 0-.556-.495c-.563-.436-1.144-.684-1.75-.684-1.18 0-2.28.911-3.306 2.382-.879-1.765-1.772-4.055-2.551-6.23.205-.177.414-.345.628-.505 1.5-1.113 3.212-1.763 5.227-1.763h.006c1.742 0 3.256.499 4.608 1.347.643.402 1.251.868 1.821 1.425 1.618 1.59 2.957 3.775 4.135 6.278.413.877.806 1.79 1.184 2.736a86.59 86.59 0 0 1 1.369 3.706c.088-.715.14-1.44.14-2.178 0-2.003-.34-3.926-.958-5.72Z"
                                                        clip-rule="evenodd"></path>
                                                </svg>
                                            </a>
                                            <a href="https://x.com/focusquota" class="color-x" target="_blank"
                                                rel="noopener noreferrer"><i class="fa-brands fa-x-twitter"></i></a>
                                            <a href="https://www.threads.com/@focusquota" class="color-th white-bg"
                                                target="_blank" rel="noopener noreferrer"><i
                                                    class="fa-brands fa-threads"></i></a>
                                            <a href="https://focusquota.bsky.social" class="color-bs white-bg"
                                                target="_blank" rel="noopener noreferrer"><i
                                                    class="fa-brands fa-bluesky"></i></a>
                                        </div>
                                        <div class="slider-arrow" onclick="scrollSlider('buyer-socials', 'next')">
                                            <i class="fa-solid fa-chevron-right"></i>
                                        </div>
                                    </div>
                                </h3>
                                <p>Need participants fast? We recruit nationwide.</p>
                            </div>
                        </div>

                        <!-- Right: Participants -->
                        <div class="top-card-right">
                            <div class="audience-icon">
                                <i class="fa-solid fa-user"></i>
                            </div>
                            <div class="audience-info">
                                <h3 class="participant-h3">
                                    <span class="audience-title">For Participants:</span>
                                    <div class="social-icons-slider-container">
                                        <div class="social-icons" id="participant-socials">
                                            <a href="https://www.snapchat.com/@focusquota" class="color-sc"
                                                target="_blank" rel="noopener noreferrer">
                                                <svg width="16" height="16" viewBox="0 0 24 24"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path
                                                        d="M12.206.793c.99 0 4.347.276 5.93 3.821.529 1.193.403 3.219.299 4.847l-.003.06c-.012.18-.022.345-.03.51.075.045.203.09.401.09.3-.016.659-.12 1.033-.301.165-.088.344-.104.464-.104.182 0 .359.029.509.09.45.149.734.479.734.838.015.449-.39.839-1.213 1.168-.089.029-.209.075-.344.119-.45.135-1.139.36-1.333.81-.09.224-.061.524.12.868l.015.015c.06.136 1.526 3.475 4.791 4.014.255.044.435.27.42.509 0 .075-.015.149-.045.225-.24.569-1.273.988-3.146 1.271-.059.091-.12.375-.164.57-.029.179-.074.36-.134.553-.076.271-.27.405-.555.405h-.03c-.135 0-.313-.031-.538-.074-.36-.075-.765-.135-1.273-.135-.3 0-.599.015-.913.074-.6.104-1.123.464-1.723.884-.853.599-1.826 1.288-3.294 1.288-.06 0-.119-.015-.18-.015h-.149c-1.468 0-2.427-.675-3.279-1.288-.599-.42-1.107-.779-1.707-.884-.314-.045-.629-.074-.928-.074-.54 0-.958.089-1.272.149-.211.043-.391.074-.54.074-.374 0-.523-.224-.583-.42-.061-.192-.09-.389-.135-.567-.046-.181-.105-.494-.166-.57-1.918-.222-2.95-.642-3.189-1.226-.031-.063-.052-.15-.055-.225-.015-.243.165-.465.42-.509 3.264-.54 4.73-3.879 4.791-4.02l.016-.029c.18-.345.224-.645.119-.869-.195-.434-.884-.658-1.332-.809-.121-.029-.24-.074-.346-.119-1.107-.435-1.257-.93-1.197-1.273.09-.479.674-.793 1.168-.793.146 0 .27.029.383.074.42.194.789.3 1.104.3.234 0 .384-.06.465-.105l-.046-.569c-.098-1.626-.225-3.651.307-4.837C7.392 1.077 10.739.807 11.727.807l.419-.015h.06z"
                                                        fill="white" stroke="black" stroke-width="1" />
                                                </svg>
                                            </a>
                                            <a href="https://www.facebook.com/focusquotaHQ/" class="color-fb"
                                                target="_blank" rel="noopener noreferrer"><i
                                                    class="fa-brands fa-facebook"></i></a>
                                            <a href="https://www.instagram.com/focusquota/" class="color-ig"
                                                target="_blank" rel="noopener noreferrer"><i
                                                    class="fa-brands fa-instagram"></i></a>
                                            <a href="https://www.facebook.com/focusquotaHQ/" class="color-fb"
                                                target="_blank" rel="noopener noreferrer"><i
                                                    class="fa-solid fa-users"></i></a>
                                            <a href="https://www.reddit.com/user/focusquota/" class="color-rd"
                                                target="_blank" rel="noopener noreferrer"><i
                                                    class="fa-brands fa-reddit"></i></a>
                                            <a href="https://nextdoor.com/pages/focus-quota/" class="color-nd"
                                                target="_blank" rel="noopener noreferrer">
                                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path
                                                        d="M18.1 21.25V11.53c0-1.92-1.2-3.32-3.15-3.32-1.9 0-3.32 1.4-3.32 3.32v9.72H7.2V6.2h4.43v1.54c1.1-1.2 2.6-1.85 4.53-1.85 3.33 0 6.3 2.33 6.3 6.64v8.72h-4.36z"
                                                        fill="white" />
                                                </svg>
                                            </a>
                                            <a href="https://www.pinterest.com/FocusQuotaHQ/" class="color-pt"
                                                target="_blank" rel="noopener noreferrer"><i
                                                    class="fa-brands fa-pinterest"></i></a>
                                            <a href="#" class="color-tm" target="_blank" rel="noopener noreferrer"><i
                                                    class="fa-brands fa-tumblr"></i></a>
                                        </div>
                                        <div class="slider-arrow" onclick="scrollSlider('participant-socials', 'next')">
                                            <i class="fa-solid fa-chevron-right"></i>
                                        </div>
                                    </div>
                                </h3>
                                <p>Join studies and get paid for your opinions.</p>
                            </div>

                            <!-- Join Studies actions removed as requested -->
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Header -->
        <header class="site-header">
            <div class="container header-container">
                <a href="#" class="logo-area">
                    <div class="logo-fq-circle">
                        <span class="f-blue">F</span><span class="q-green">Q</span>
                    </div>
                    <div class="logo-text-wrapper">
                        <div class="logo-main-text">FOCUS <span>QUOTA</span></div>
                        <div class="logo-sub-text">Connecting the Nation to Research</div>
                    </div>
                </a>

                <!-- Hamburger Menu Toggle -->
                <input type="checkbox" id="nav-toggle" class="nav-toggle">

                <nav class="main-nav">
                    <a href="#">HOME</a>
                    <a href="#">SERVICES</a>
                    <a href="#">RESOURCES</a>
                    <a href="#">EARN</a>
                    <a href="#">ABOUT US</a>
                    <a href="#">CONTACT</a>
                </nav>

                <!-- Hamburger & User Actions Group (Positioned after Nav for Desktop) -->
                <div class="header-actions">
                    <label for="nav-toggle" class="hamburger">
                        <span></span>
                        <span></span>
                        <span></span>
                    </label>

                    <div class="header-icons">
                        <div class="header-chat">
                            <i class="fa-regular fa-comment-dots"></i>
                            <span class="chat-dot"></span>
                        </div>
                        <div class="header-user">
                            <i class="fa-solid fa-user"></i>
                        </div>
                        <a href="#" class="btn-green"
                            style="font-size: 13px; font-weight: 700; padding: 10px 18px; border-radius: 6px; margin-left: 10px;">GET
                            PARTICIPANTS <i class="fa-solid fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>
        </header>
    </div>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="hero-tech-pattern"></div>
        <div class="container hero-container">
            <div class="hero-content">
                <h1 class="hero-title">
                    <span class="text-top">Better Data Starts with Better</span>
                    <span class="text-cyan">PARTICIPANTS.</span>
                </h1>

                <div class="hero-separator">
                    <i class="fa-solid fa-circle"></i>
                </div>

                <div class="hero-subtitle">
                    B2B & CONSUMER RECRUITING SOLUTIONS
                </div>

                <div class="hero-stats">
                    <div class="hero-stat-item">
                        <div class="hero-stat-icon">
                            <i class="fa-solid fa-coins"></i>
                        </div>
                        <div class="hero-stat-text">
                            <div class="hero-stat-val">32B+</div>
                            <div class="hero-stat-label">Consumer Data</div>
                        </div>
                    </div>

                    <div class="hero-stat-item">
                        <div class="hero-stat-icon">
                            <i class="fa-solid fa-chart-column"></i>
                        </div>
                        <div class="hero-stat-text">
                            <div class="hero-stat-val">HIGH</div>
                            <div class="hero-stat-label">SHOW RATES</div>
                        </div>
                    </div>

                    <div class="hero-stat-item">
                        <div class="hero-stat-icon">
                            <i class="fa-solid fa-shield-halved"></i>
                        </div>
                        <div class="hero-stat-text">
                            <div class="hero-stat-val">HIPAA</div>
                            <div class="hero-stat-label">Compliant</div>
                        </div>
                    </div>
                </div>

                <div class="hero-btn-wrapper">
                    <a href="#" class="btn-hero-action">
                        <div class="btn-action-text">
                            REQUEST QUALIFIED PARTICIPANTS
                        </div>
                        <div class="btn-action-icon">
                            <i class="fa-solid fa-arrow-right"></i>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Middle Stats Strip -->
    <div class="container middle-stats-wrapper">
        <div class="middle-stats-strip">
            <div class="mid-stat-item">
                <div class="mid-stat-icon color-blue">
                    <i class="fa-solid fa-users"></i>
                </div>
                <div class="mid-stat-text">
                    <span class="mid-stat-val color-blue">980,000+</span>
                    <span>Verified Participants</span>
                </div>
            </div>

            <div class="mid-stat-divider"></div>

            <div class="mid-stat-item">
                <div class="mid-stat-icon color-purple">
                    <i class="fa-solid fa-database"></i>
                </div>
                <div class="mid-stat-text">
                    <span class="mid-stat-val color-purple">32B+</span>
                    <span>Consumer Data</span>
                </div>
            </div>

            <div class="mid-stat-divider"></div>

            <div class="mid-stat-item">
                <div class="mid-stat-icon color-green">
                    <i class="fa-solid fa-location-dot"></i>
                </div>
                <div class="mid-stat-text">
                    <span>Nationwide</span>
                    <span>Coverage</span>
                </div>
            </div>

            <div class="mid-stat-divider"></div>

            <div class="mid-stat-item">
                <div class="mid-stat-icon color-orange">
                    <i class="fa-solid fa-award"></i>
                </div>
                <div class="mid-stat-text">
                    <span>High</span>
                    <span>Show Rates</span>
                </div>
            </div>

            <div class="mid-stat-divider"></div>

            <div class="mid-stat-item">
                <div class="mid-stat-icon color-blue">
                    <i class="fa-regular fa-clock"></i>
                </div>
                <div class="mid-stat-text">
                    <span>Fast</span>
                    <span>Turnaround</span>
                </div>
            </div>
        </div>
    </div>



    <!-- Dual Action Cards -->
    <section class="dual-action-section">
        <div class="container dual-container">

            <!-- Left Card: Need Participants Fast? -->
            <div class="action-card">
                <div class="card-content-left">
                    <div class="action-header">
                        <div class="action-icon-wrapper">
                            <div class="action-icon-inner bg-green">
                                <i class="fa-solid fa-users"></i>
                            </div>
                        </div>
                        <h2 class="action-title" style="font-size: 26px; margin-bottom: 0;">Need Participants Fast?</h2>
                    </div>
                    <div class="action-subtitle" style="font-size: 15px; margin-bottom: 20px;">B2B & Consumer recruiting
                        with high show rates.</div>

                    <div class="check-list" style="margin-bottom: 25px;">
                        <div class="check-item" style="font-size: 15px; font-weight: 600;">
                            <i class="fa-solid fa-circle-check" style="color: #378229;"></i>
                            <span>980K+ Verified Participants</span>
                        </div>
                        <div class="check-item" style="font-size: 15px; font-weight: 600;">
                            <i class="fa-solid fa-circle-check" style="color: #378229;"></i>
                            <span>High Show Rates - Fast Turnaround</span>
                        </div>
                        <div class="check-item" style="font-size: 15px; font-weight: 600;">
                            <i class="fa-solid fa-circle-check" style="color: #378229;"></i>
                            <span>Nationwide Coverage</span>
                        </div>
                    </div>

                    <a href="#" class="btn-green"
                        style="font-size: 16px; padding: 14px 32px; text-transform: uppercase;">GET PARTICIPANTS <i
                            class="fa-solid fa-arrow-right"></i></a>
                </div>

                <div class="card-content-right">
                    <img src="images/icon-nationwide-usa-coverage.png" alt="Nationwide USA Coverage">
                    <div
                        style="font-size: 11px; color: #475569; font-weight: 700; margin-top: 10px; text-align: center;">
                        Trusted by Brands,<br>Agencies & Research Teams
                    </div>
                </div>
            </div>

            <!-- Right Card: Get Paid -->
            <div class="action-card">
                <div class="card-content-left">
                    <div class="action-header">
                        <div class="action-icon-wrapper">
                            <div class="action-icon-inner bg-navy">
                                <i class="fa-solid fa-dollar-sign"></i>
                            </div>
                        </div>
                        <h2 class="action-title" style="font-size: 26px; margin-bottom: 0;">Get Paid for Research &
                            Focus Groups</h2>
                    </div>
                    <div class="action-subtitle" style="font-size: 15px; margin-bottom: 20px;">Share your opinions and
                        earn real money in minutes.</div>

                    <div class="check-list" style="margin-bottom: 25px;">
                        <div class="check-item" style="font-size: 15px; font-weight: 600;">
                            <i class="fa-solid fa-circle-check" style="color: #060F25;"></i>
                            <span>Takes 2-3 minutes</span>
                        </div>
                        <div class="check-item" style="font-size: 15px; font-weight: 600;">
                            <i class="fa-solid fa-circle-check" style="color: #060F25;"></i>
                            <span>No spam ever</span>
                        </div>
                        <div class="check-item" style="font-size: 15px; font-weight: 600;">
                            <i class="fa-solid fa-circle-check" style="color: #060F25;"></i>
                            <span>Real paid studies ($75-$250+)!</span>
                        </div>
                    </div>

                    <a href="#" class="btn-orange"
                        style="font-size: 16px; padding: 14px 32px; border-radius: 6px; font-weight: 700; text-transform: uppercase; color: #060F25; background: #FFFC00; display: inline-flex; align-items: center; gap: 10px; text-decoration: none;">SEE
                        IF YOU QUALIFY <i class="fa-solid fa-arrow-right"></i></a>
                </div>

                <div class="card-content-right">
                    <img src="gdpr_badge.png" alt="GDPR & CCPA READY" style="max-width: 320px;">
                </div>

                <!-- Footer Links Row -->
                <div
                    style="grid-column: 1 / span 2; display: flex; justify-content: space-between; align-items: center; margin-top: 30px; width: 100%; border-top: 1px solid #f1f5f9; pt: 15px; padding-top: 15px;">
                    <a href="#" target="_blank" rel="noopener noreferrer"
                        style="color:#060F25; font-size: 13px; font-weight: 700; display: flex; align-items: center; gap: 8px; text-decoration: none;">
                        <i class="fa-brands fa-facebook" style="font-size: 18px;"></i> Join our community on Facebook
                    </a>

                    <a href="#" target="_blank" rel="noopener noreferrer"
                        style="display: flex; align-items: center; gap: 10px; text-decoration: none; font-size: 11px; color: #4A5568; font-weight: 800; text-transform: none; letter-spacing: 0.2px;">
                        <img src="https://flagcdn.com/w40/gb.png" width="22" height="22" alt="UK"
                            style="border-radius: 50%; object-fit: cover; border: 1px solid #e2e8f0;">
                        <span>Join our UK community (488+ members)</span>
                        <i class="fa-solid fa-arrow-right" style="font-size: 10px; margin-left: 2px; opacity: 0.8;"></i>
                    </a>
                </div>
            </div>

        </div>
    </section>

    <!-- Trust & Security Banner -->
    <section class="trust-banner">
        <div class="security-row">
            <div class="container security-grid">
                <!-- HIPAA -->
                <div class="security-item">
                    <div class="security-icon">
                        <img src="hipaa_badge.png" alt="HIPAA">
                    </div>
                    <div class="security-text">
                        <div class="security-title">HIPAA</div>
                        <div class="security-desc">Compliant</div>
                    </div>
                    <div class="security-check">
                        <i class="fa-solid fa-check"></i>
                    </div>
                </div>

                <!-- GDPR -->
                <div class="security-item">
                    <div class="security-icon">
                        <img src="gdpr_badge.png" alt="GDPR">
                    </div>
                    <div class="security-text">
                        <div class="security-title">GDPR & CCPA</div>
                        <div class="security-desc">Ready</div>
                    </div>
                    <div class="security-check">
                        <i class="fa-solid fa-check"></i>
                    </div>
                </div>

                <!-- SSL -->
                <div class="security-item">
                    <div class="security-icon">
                        <img src="ssl_badge.png" alt="SSL">
                    </div>
                    <div class="security-text">
                        <div class="security-title">SSL Secure</div>
                        <div class="security-desc">Encryption</div>
                    </div>
                    <div class="security-check">
                        <i class="fa-solid fa-check"></i>
                    </div>
                </div>

                <!-- Nationwide Coverage -->
                <div class="security-item">
                    <div class="security-icon">
                        <img src="images/icon-nationwide-usa-coverage.png" alt="Nationwide Coverage">
                    </div>
                    <div class="security-text">
                        <div class="security-title">Nationwide</div>
                        <div class="security-desc">Coverage</div>
                    </div>
                    <div class="security-check">
                        <i class="fa-solid fa-check"></i>
                    </div>
                </div>

                <!-- Studies Conducted -->
                <div class="security-item">
                    <div class="security-icon">
                        <img src="images/icon-studies-conducted.png" alt="Studies Conducted">
                    </div>
                    <div class="security-text">
                        <div class="security-title">1,250+</div>
                        <div class="security-desc">Studies Conducted</div>
                    </div>
                    <div class="security-check">
                        <i class="fa-solid fa-check"></i>
                    </div>
                </div>

                <!-- Trusted Brands -->
                <div class="security-item">
                    <div class="security-icon">
                        <img src="images/icon-trusted-by-leading-brands.png" alt="Trusted Brands">
                    </div>
                    <div class="security-text">
                        <div class="security-title">Trusted</div>
                        <div class="security-desc">By Leading Brands</div>
                    </div>
                    <div class="security-check">
                        <i class="fa-solid fa-check"></i>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Banner -->
    <section class="cta-banner" style="background: linear-gradient(135deg, #2F348F 0%, #172F67 100%);">
        <div class="container cta-container">
            <div style="display: flex; align-items: center; gap: 15px;">
                <div
                    style="width: 40px; height: 40px; background: rgba(255,255,255,0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 20px; color: #fff;">
                    <i class="fa-solid fa-rocket"></i>
                </div>
                <div>
                    <h2 class="cta-title">Ready to recruit high-quality participants?</h2>
                    <div class="cta-desc">Get started today and see the Focus Quota difference.</div>
                </div>
            </div>
            <div>
                <a href="#" class="btn-green" style="font-size:18px; padding:16px 32px;">Get Participants <i
                        class="fa-solid fa-arrow-right"></i></a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="site-footer">
        <div class="container">

            <div class="footer-bottom">
                <div>&copy; 2025 Focus Quota. All rights reserved.</div>
                <div>opinions@focusquota.com</div>
                <div>
                    <a href="focusquota.com/privacy" target="_blank" rel="noopener noreferrer">Privacy Policy</a>
                    &nbsp;|&nbsp;
                    <a href="focusquota.com/terms" target="_blank" rel="noopener noreferrer">Terms of Service</a>
                    &nbsp;|&nbsp;
                    <a href="focusquota.com/cookies" target="_blank" rel="noopener noreferrer">Cookie Policy</a>
                    &nbsp;|&nbsp;
                    <a href="focusquota.com/disclaimer" target="_blank" rel="noopener noreferrer">Disclaimer</a>
                    &nbsp;|&nbsp;
                    <a href="focusquota.com/participant-agreement" target="_blank" rel="noopener noreferrer">Participant
                        Agreement</a>
                </div>
            </div>
        </div>
    </footer>

    <script>
        function scrollSlider(id, direction) {
            const container = document.getElementById(id);
            if (container) {
                const scrollAmount = container.clientWidth + 10; // Scroll by roughly 3 icons

                // Check if we are near the end
                if (container.scrollLeft + container.clientWidth >= container.scrollWidth - 20) {
                    container.scrollTo({ left: 0, behavior: 'smooth' });
                } else {
                    container.scrollBy({ left: scrollAmount, behavior: 'smooth' });
                }
            }
        }
    </script>
</body>

</html>