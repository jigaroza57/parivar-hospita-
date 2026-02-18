<!DOCTYPE html>
<html lang="en">

<!-- Mirrored from azim.commonsupport.com/Optcare/about.html by HTTrack Website Copier/3.x [XR&CO'2014], Fri, 08 Nov 2024 05:42:30 GMT -->

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">

    <title>Parivar Healthcare Hospital</title>

    <!-- Fav Icon -->
    <link rel="icon" href="img/parivar_logo.png" type="image/x-icon">


    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&amp;display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Jost:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,300;1,400;1,500;1,600;1,700;1,800;1,900&amp;display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Rubik:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,300;1,400;1,500;1,600;1,700;1,800;1,900&amp;display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,300;1,400;1,500;1,600;1,700;1,800;1,900&amp;display=swap" rel="stylesheet">

    <!-- Stylesheets -->
    <link href="assets/css/font-awesome-all.css" rel="stylesheet">
    <link href="assets/css/flaticon.css" rel="stylesheet">
    <link href="assets/css/owl.css" rel="stylesheet">
    <link href="assets/css/bootstrap.css" rel="stylesheet">
    <link href="assets/css/jquery.fancybox.min.css" rel="stylesheet">
    <link href="assets/css/animate.css" rel="stylesheet">
    <link href="assets/css/color.css" rel="stylesheet">
    <link href="assets/css/elpath.css" rel="stylesheet">
    <link href="assets/css/jquery-ui.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
    <link href="assets/css/responsive.css" rel="stylesheet">


    <style>
        @media (max-width: 768px) {

            html,
            body {
                overflow-x: hidden;
            }
        }

        @media (max-width: 768px) {
            .page-title .bg-layer {
                background-position: 70% center !important;
                /* Right side properly visible */
                background-size: cover;
                /* Ensure full coverage */
            }

            .hero-section{
                padding: 20px !important;
            }
        }
    </style>

</head>


<!-- page wrapper -->

<body>

    <div class="boxed_wrapper">



        <?php

        include 'nav.php'; // Include the navigation
        ?>






        <!-- Page Title -->
        <section class="page-title">
            <div class="bg-layer" style="background-image: url(assets/images/background/back4.png);"></div>
            <div class="auto-container">
                <div class="content-box">
                    <h1>Dental Department</h1>
                    <ul class="bread-crumb clearfix">
                        <li><a href="index.php">Home</a></li>
                        <li>Dental Department</li>
                    </ul>
                </div>
            </div>
        </section>
        <!-- End Page Title -->

    </div>

    <!-- service-style-two end -->

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
            min-height: 100vh;
            overflow-x: hidden;
            position: relative;
        }

        /* Decorative Background Elements */
        .bg-decoration {
            position: fixed;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            z-index: 0;
            overflow: hidden;
            pointer-events: none;
        }

        .bg-shape {
            position: absolute;
            opacity: 0.08;
        }

        .shape1 {
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, #FD691F, transparent);
            border-radius: 50%;
            top: -200px;
            right: -200px;
            animation: float1 25s infinite ease-in-out;
        }

        .shape2 {
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, #1F4F8D, transparent);
            border-radius: 50%;
            bottom: -150px;
            left: -150px;
            animation: float2 20s infinite ease-in-out;
        }

        .shape3 {
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, #FD691F, transparent);
            border-radius: 50%;
            top: 50%;
            left: 50%;
            animation: float3 30s infinite ease-in-out;
        }

        @keyframes float1 {

            0%,
            100% {
                transform: translate(0, 0) rotate(0deg);
            }

            50% {
                transform: translate(-100px, 100px) rotate(180deg);
            }
        }

        @keyframes float2 {

            0%,
            100% {
                transform: translate(0, 0) rotate(0deg);
            }

            50% {
                transform: translate(100px, -100px) rotate(-180deg);
            }
        }

        @keyframes float3 {

            0%,
            100% {
                transform: translate(-50%, -50%) scale(1);
            }

            50% {
                transform: translate(-50%, -50%) scale(1.3);
            }
        }

        .container {
            max-width: 1600px;
            margin: 0 auto;
            padding: 20px;
            position: relative;
            z-index: 1;
        }

        /* Top Bar */
        .top-bar {
            background: linear-gradient(135deg, #FD691F, #ff8f4d);
            padding: 15px 40px;
            border-radius: 20px;
            margin-bottom: 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 10px 40px rgba(253, 105, 31, 0.3);
            animation: slideDown 0.8s ease;
        }

        @keyframes slideDown {
            from {
                transform: translateY(-100px);
                opacity: 0;
            }

            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .top-bar-left {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .logo2 {
            width: 50px;
            height: 50px;
            background: white;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .hospital-name {
            color: white;
            font-size: 1.3em;
            font-weight: 700;
        }

        .emergency-btn {
            background: white;
            color: #FD691F;
            padding: 12px 30px;
            border-radius: 30px;
            font-weight: 700;
            text-decoration: none;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
            transition: all 0.3s ease;
        }

        .emergency-btn:hover {
            transform: scale(1.05);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
        }

        /* Hero Section */
        .hero-section {
            background: linear-gradient(135deg, rgba(253, 105, 31, 0.05), rgba(31, 79, 141, 0.05));
            border-radius: 30px;
            padding: 80px 60px;
            margin-bottom: 60px;
            position: relative;
            overflow: hidden;
            border: 3px solid rgba(253, 105, 31, 0.1);
        }

        .hero-content {
            position: relative;
            z-index: 2;
            text-align: center;
        }

        .hero-badge {
            display: inline-block;
            background: linear-gradient(135deg, #FD691F, #ff8f4d);
            color: white;
            padding: 10px 30px;
            border-radius: 50px;
            font-weight: 700;
            margin-bottom: 25px;
            box-shadow: 0 8px 25px rgba(253, 105, 31, 0.3);
            animation: bounceIn 1s ease;
        }

        @keyframes bounceIn {
            0% {
                transform: scale(0);
                opacity: 0;
            }

            50% {
                transform: scale(1.1);
            }

            100% {
                transform: scale(1);
                opacity: 1;
            }
        }

        .hero-title {
            font-size: 5em;
            font-weight: 900;
            color: #1F4F8D;
            margin-bottom: 25px;
            line-height: 1.2;
            animation: fadeInUp 1s ease 0.2s both;
        }

        .hero-title span {
            background: linear-gradient(135deg, #FD691F, #ff8f4d);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        @keyframes fadeInUp {
            from {
                transform: translateY(40px);
                opacity: 0;
            }

            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .hero-description {
            font-size: 1.4em;
            color: #5a6c7d;
            max-width: 800px;
            margin: 0 auto 40px;
            line-height: 1.8;
            animation: fadeInUp 1s ease 0.4s both;
        }

        .hero-stats {
            display: flex;
            justify-content: center;
            gap: 60px;
            flex-wrap: wrap;
            animation: fadeInUp 1s ease 0.6s both;
        }

        .hero-stat-item {
            text-align: center;
        }

        .hero-stat-number {
            font-size: 3.5em;
            font-weight: 900;
            background: linear-gradient(135deg, #FD691F, #1F4F8D);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            /* display: block; */
        }

        .hero-stat-label {
            color: #5a6c7d;
            font-weight: 600;
            font-size: 1.1em;
        }

        /* Features Section */
        .features-section {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 25px;
            margin-bottom: 60px;
        }

        .feature-card {
            background: white;
            padding: 35px 25px;
            border-radius: 20px;
            text-align: center;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
            transition: all 0.4s ease;
            border: 2px solid transparent;
        }

        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(253, 105, 31, 0.2);
            border-color: #FD691F;
        }

        .feature-icon {
            font-size: 3em;
            margin-bottom: 35px;
            display: inline-block;
            animation: bounce 2s infinite;
        }

        @keyframes bounce {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-10px);
            }
        }

        .feature-card:hover .feature-icon {
            animation: none;
            transform: scale(1.2);
        }

        .feature-title {
            font-size: 1.2em;
            color: #1F4F8D;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .feature-text {
            color: #5a6c7d;
            font-size: 0.95em;
        }

        /* Section Title */
        .section-header {
            text-align: center;
            margin-bottom: 50px;
        }

        .section-title {
            font-size: 3.5em;
            font-weight: 900;
            color: #1F4F8D;
            margin-bottom: 15px;
            position: relative;
            /* display: inline-block; */

        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            height: 5px;
            background: linear-gradient(90deg, #FD691F, #ff8f4d);
            border-radius: 5px;
        }

        .section-subtitle {
            font-size: 1.2em;
            color: #5a6c7d;
            max-width: 700px;
            margin: 0 auto;
            line-height: 1.6;
        }

        /* Services Grid */
        .services-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 35px;
            margin-bottom: 60px;
        }

        .service-card {
            background: white;
            border-radius: 25px;
            padding: 45px 35px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.08);
            transition: all 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            border: 3px solid transparent;
            position: relative;
            overflow: hidden;
        }

        .service-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: linear-gradient(90deg, #FD691F, #1F4F8D);
            transform: scaleX(0);
            transition: transform 0.5s ease;
        }

        .service-card:hover::before {
            transform: scaleX(1);
        }

        .service-card:hover {
            transform: translateY(-15px) scale(1.02);
            box-shadow: 0 20px 60px rgba(253, 105, 31, 0.25);
            border-color: rgba(253, 105, 31, 0.3);
        }

        .service-header {
            display: flex;
            align-items: center;
            gap: 20px;
            margin-bottom: 25px;
        }

        .service-icon-box {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #FD691F, #ff8f4d);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 40px;
            box-shadow: 0 10px 30px rgba(253, 105, 31, 0.4);
            transition: all 0.4s ease;
            position: relative;
        }

        .service-icon-box::after {
            content: '';
            position: absolute;
            width: 100%;
            height: 100%;
            background: inherit;
            border-radius: inherit;
            opacity: 0.5;
            filter: blur(20px);
            z-index: -1;
        }

        .service-card:hover .service-icon-box {
            transform: rotate(360deg) scale(1.1);
        }

        .service-number {
            font-size: 2.5em;
            font-weight: 900;
            color: #1F4F8D;
            opacity: 0.15;
        }

        .service-title {
            font-size: 1.6em;
            color: #1F4F8D;
            font-weight: 800;
            margin-bottom: 15px;
            transition: all 0.3s ease;
        }

        .service-card:hover .service-title {
            color: #FD691F;
        }

        .service-description {
            color: #5a6c7d;
            line-height: 1.8;
            font-size: 1.05em;
            margin-bottom: 20px;
        }

        .service-features {
            list-style: none;
            margin-bottom: 20px;
        }

        .service-features li {
            padding: 8px 0;
            color: #5a6c7d;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 0.95em;
        }

        .service-features li::before {
            content: '✓';
            display: inline-block;
            width: 25px;
            height: 25px;
            background: linear-gradient(135deg, #FD691F, #ff8f4d);
            color: white;
            border-radius: 50%;
            text-align: center;
            line-height: 25px;
            font-weight: bold;
            flex-shrink: 0;
        }

        .service-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #FD691F;
            font-weight: 700;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .service-link:hover {
            gap: 15px;
            color: #1F4F8D;
        }

        /* Why Choose Us Section */
        .why-choose-section {
            background: linear-gradient(135deg, #1F4F8D, #2d6bb8);
            border-radius: 30px;
            padding: 80px 60px;
            margin-bottom: 60px;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .why-choose-section::before {
            content: '';
            position: absolute;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.1), transparent);
            top: -200px;
            right: -200px;
            border-radius: 50%;
        }

        .why-choose-content {
            position: relative;
            z-index: 1;
        }

        .why-choose-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 40px;
            margin-top: 50px;
        }

        .why-card {
            text-align: center;
            padding: 30px;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            border: 2px solid rgba(255, 255, 255, 0.2);
            transition: all 0.4s ease;
        }

        .why-card:hover {
            background: rgba(255, 255, 255, 0.15);
            transform: translateY(-10px);
        }

        .why-icon {
            font-size: 2em;
            margin-bottom: 20px;
            display: inline-block;
        }

        .why-title {
            font-size: 1.5em;
            font-weight: 700;
            margin-bottom: 15px;
        }

        .why-text {
            opacity: 0.9;
            line-height: 1.7;
        }

        /* Testimonials Section */
        .testimonials-section {
            margin-bottom: 60px;
        }

        .testimonials-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 30px;
        }

        .testimonial-card {
            background: white;
            padding: 40px;
            border-radius: 25px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.08);
            position: relative;
            border: 2px solid transparent;
            transition: all 0.4s ease;
        }

        .testimonial-card:hover {
            border-color: #FD691F;
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(253, 105, 31, 0.2);
        }

        .quote-icon {
            font-size: 4em;
            color: #FD691F;
            opacity: 0.2;
            line-height: 1;
        }

        .testimonial-text {
            color: #5a6c7d;
            font-size: 1.1em;
            line-height: 1.8;
            margin: 20px 0;
            font-style: italic;
        }

        .testimonial-author {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .author-avatar {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #FD691F, #1F4F8D);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.5em;
            font-weight: 700;
        }

        .author-info h4 {
            color: #1F4F8D;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .author-info p {
            color: #5a6c7d;
            font-size: 0.9em;
        }

        .rating {
            color: #FD691F;
            font-size: 1.2em;
            margin-top: 15px;
        }

        /* CTA Section */
        .cta-section {
            background: linear-gradient(135deg, #FD691F, #ff8f4d);
            border-radius: 30px;
            padding: 80px 60px;
            text-align: center;
            color: white;
            position: relative;
            overflow: hidden;
            margin-bottom: 60px;
        }

        .cta-section::before {
            content: '';
            position: absolute;
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.2), transparent);
            bottom: -300px;
            left: -150px;
            animation: pulse 4s infinite;
        }

        @keyframes pulse {

            0%,
            100% {
                transform: scale(1);
                opacity: 1;
            }

            50% {
                transform: scale(1.1);
                opacity: 0.8;
            }
        }

        .cta-content {
            position: relative;
            z-index: 1;
        }

        .cta-title {
            font-size: 3.5em;
            font-weight: 900;
            margin-bottom: 20px;
        }

        .cta-subtitle {
            font-size: 1.3em;
            margin-bottom: 40px;
            opacity: 0.95;
            color: white
        }

        .cta-buttons {
            display: flex;
            gap: 20px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .btn-white {
            background: white;
            color: #FD691F;
            padding: 18px 45px;
            border-radius: 50px;
            font-weight: 700;
            font-size: 1.1em;
            text-decoration: none;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            transition: all 0.4s ease;
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }

        .btn-white:hover {
            transform: translateY(-5px) scale(1.05);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.3);
        }

        .btn-outline {
            background: transparent;
            color: white;
            padding: 18px 45px;
            border-radius: 50px;
            font-weight: 700;
            font-size: 1.1em;
            text-decoration: none;
            border: 3px solid white;
            transition: all 0.4s ease;
        }

        .btn-outline:hover {
            background: white;
            color: #FD691F;
            transform: translateY(-5px);
        }


        @media (max-width: 1200px) {
            .services-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .why-choose-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
            .hero-title {
                font-size: 2em;
            }

            .hero-stat-number{
                font-size: 2.5em;
            }

            .hero-description{
                font-size: 1em;
            }

            .services-grid {
                grid-template-columns: 1fr;
            }

            .features-section {
                grid-template-columns: repeat(1, 1fr);
            }

            .section-title{
                font-size: 1.8em !important; 
            }

            .why-choose-grid {
                grid-template-columns: 1fr;
            }

            .testimonials-grid {
                grid-template-columns: 1fr;
            }



            .top-bar {
                flex-direction: column;
                gap: 15px;
            }
        }
    </style>

    <div class="bg-decoration">
        <div class="bg-shape shape1"></div>
        <div class="bg-shape shape2"></div>
        <div class="bg-shape shape3"></div>
    </div>

    <div class="container">


        <!-- Hero Section -->
        <div class="hero-section">
            <div class="hero-content">
                <h1 class="hero-title">Department of <span>Dental</span></h1>
                <p class="hero-description">
                    Providing comprehensive dental care with advanced technology, expert dentists, and compassionate patient care.
                    From routine check-ups to specialized procedures, your oral health is our priority.
                </p>
                <div class="hero-stats">
                    <div class="hero-stat-item">
                        <span class="hero-stat-number">10+</span><br>
                        <span class="hero-stat-label">Expert Dentists</span>
                    </div>
                    <div class="hero-stat-item">
                        <span class="hero-stat-number">20,000+</span><br>
                        <span class="hero-stat-label">Happy Patients</span>
                    </div>
                    <div class="hero-stat-item">
                        <span class="hero-stat-number">24/7</span><br>
                        <span class="hero-stat-label">Emergency Dental Care</span>
                    </div>
                    <div class="hero-stat-item">
                        <span class="hero-stat-number">99%</span><br>
                        <span class="hero-stat-label">Success Rate</span>
                    </div>
                </div>
            </div>
        </div>


        <!-- Dental Features Section -->
        <div class="features-section">
            <div class="feature-card">
                <div class="feature-icon">🦷</div>
                <h3 class="feature-title">Comprehensive Checkups</h3>
                <p class="feature-text">Regular dental examinations to detect early problems and maintain oral health.</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">🪥</div>
                <h3 class="feature-title">Teeth Cleaning & Polishing</h3>
                <p class="feature-text">Professional cleaning and polishing for strong, healthy, and sparkling teeth.</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">💎</div>
                <h3 class="feature-title">Cosmetic Dentistry</h3>
                <p class="feature-text">Veneers, whitening, tooth jewellery, and smile enhancement treatments.</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">🛡️</div>
                <h3 class="feature-title">Restorative Treatments</h3>
                <p class="feature-text">Fillings, crowns, implants, dentures, and root canal treatments for damaged teeth.</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">📐</div>
                <h3 class="feature-title">Orthodontic Care</h3>
                <p class="feature-text">Braces, aligners, and jaw correction treatments for proper teeth alignment.</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">⚡</div>
                <h3 class="feature-title">Emergency Dental Care</h3>
                <p class="feature-text">Quick response for dental trauma, pain, or sudden tooth problems.</p>
            </div>
        </div>


        <br>
        <br>
        <br>
        <!-- Services Section -->

        <!-- Dental Services Section -->
        <div class="section-header">
            <h1 class="section-title">Our Dental Services</h1>
            <p class="section-subtitle">
                Comprehensive dental solutions for all ages, from routine care to advanced procedures.
            </p>
        </div>

        <div class="services-grid">

            <div class="service-card">
                <div class="service-header">
                    <div class="service-icon-box">🦷</div>
                    <div class="service-number">01</div>
                </div>
                <h3 class="service-title">Digital X-Ray Facility</h3>
                <p class="service-description">
                    Accurate diagnosis using modern digital imaging techniques.
                </p>
                <ul class="service-features">
                    <li>High-resolution imaging</li>
                    <li>Quick and safe X-rays</li>
                    <li>Early detection of dental issues</li>
                </ul>
            </div>

            <div class="service-card">
                <div class="service-header">
                    <div class="service-icon-box">🩺</div>
                    <div class="service-number">02</div>
                </div>
                <h3 class="service-title">Dental & Gum Diagnosis</h3>
                <p class="service-description">
                    Comprehensive dental and periodontal assessments to detect early issues.
                </p>
                <ul class="service-features">
                    <li>Gum disease screening</li>
                    <li>Oral health evaluation</li>
                    <li>Customized treatment plan</li>
                </ul>
            </div>

            <div class="service-card">
                <div class="service-header">
                    <div class="service-icon-box">🦷</div>
                    <div class="service-number">03</div>
                </div>
                <h3 class="service-title">Tooth-Colored Filling</h3>
                <p class="service-description">
                    Aesthetic fillings that match natural tooth color for cavity treatment.
                </p>
                <ul class="service-features">
                    <li>Natural-looking results</li>
                    <li>Durable and safe materials</li>
                    <li>Quick, painless procedure</li>
                </ul>
            </div>

            <div class="service-card">
                <div class="service-header">
                    <div class="service-icon-box">💉</div>
                    <div class="service-number">04</div>
                </div>
                <h3 class="service-title">Root Canal Treatment (RCT)</h3>
                <p class="service-description">
                    Pain-free root canal treatments to save infected teeth.
                </p>
                <ul class="service-features">
                    <li>Preserve natural teeth</li>
                    <li>Minimally invasive procedure</li>
                    <li>Quick recovery and follow-up</li>
                </ul>
            </div>


            <!-- Continued Dental Services Cards -->
            <div class="service-card">
                <div class="service-header">
                    <div class="service-icon-box">🦷</div>
                    <div class="service-number">05</div>
                </div>
                <h3 class="service-title">Post & Core Treatment</h3>
                <p class="service-description">
                    Restoration of severely damaged teeth to provide strength and support for crowns.
                </p>
                <ul class="service-features">
                    <li>Supports weakened teeth</li>
                    <li>Prepares teeth for crown placement</li>
                    <li>Long-lasting restoration</li>
                </ul>
            </div>

            <div class="service-card">
                <div class="service-header">
                    <div class="service-icon-box">🛡️</div>
                    <div class="service-number">06</div>
                </div>
                <h3 class="service-title">Painless Extraction</h3>
                <p class="service-description">
                    Gentle and pain-free removal of teeth when necessary.
                </p>
                <ul class="service-features">
                    <li>Minimally invasive procedure</li>
                    <li>Quick and safe</li>
                    <li>Post-extraction care guidance</li>
                </ul>
            </div>

            <div class="service-card">
                <div class="service-header">
                    <div class="service-icon-box">🦷</div>
                    <div class="service-number">07</div>
                </div>
                <h3 class="service-title">Fixed Teeth (Metal / Ceramic / Zirconia)</h3>
                <p class="service-description">
                    Durable and aesthetic fixed teeth solutions for long-term dental restoration.
                </p>
                <ul class="service-features">
                    <li>Metal, ceramic, or zirconia options</li>
                    <li>Natural appearance and durability</li>
                    <li>Custom-fit for comfort</li>
                </ul>
            </div>

            <div class="service-card">
                <div class="service-header">
                    <div class="service-icon-box">🪥</div>
                    <div class="service-number">08</div>
                </div>
                <h3 class="service-title">Ultrasonic Scaling</h3>
                <p class="service-description">
                    Advanced plaque and tartar removal for healthy gums and teeth.
                </p>
                <ul class="service-features">
                    <li>Deep cleaning below gum line</li>
                    <li>Reduces gum disease risk</li>
                    <li>Painless and effective</li>
                </ul>
            </div>

            <div class="service-card">
                <div class="service-header">
                    <div class="service-icon-box">🦷</div>
                    <div class="service-number">09</div>
                </div>
                <h3 class="service-title">Tooth-Colored Filling</h3>
                <p class="service-description">
                    Aesthetic fillings that match natural tooth color for cavity treatment.
                </p>
                <ul class="service-features">
                    <li>Blends with natural teeth</li>
                    <li>Durable and safe materials</li>
                    <li>Minimally invasive</li>
                </ul>
            </div>

            <div class="service-card">
                <div class="service-header">
                    <div class="service-icon-box">📐</div>
                    <div class="service-number">10</div>
                </div>
                <h3 class="service-title">Orthodontic Treatment</h3>
                <p class="service-description">
                    Braces and aligners for teeth alignment and bite correction.
                </p>
                <ul class="service-features">
                    <li>Metal and ceramic braces</li>
                    <li>Clear aligner options</li>
                    <li>Customized treatment plan</li>
                </ul>
            </div>

            <div class="service-card">
                <div class="service-header">
                    <div class="service-icon-box">🦷</div>
                    <div class="service-number">11</div>
                </div>
                <h3 class="service-title">Fixed & Removable Dentures</h3>
                <p class="service-description">
                    Custom dentures to restore aesthetics and functionality of teeth.
                </p>
                <ul class="service-features">
                    <li>Full and partial dentures</li>
                    <li>Comfortable and durable</li>
                    <li>Natural appearance</li>
                </ul>
            </div>

            <div class="service-card">
                <div class="service-header">
                    <div class="service-icon-box">🦷</div>
                    <div class="service-number">12</div>
                </div>
                <h3 class="service-title">Dental Implant</h3>
                <p class="service-description">
                    Permanent tooth replacement with advanced implant technology.
                </p>
                <ul class="service-features">
                    <li>Restores chewing and function</li>
                    <li>Long-lasting and biocompatible</li>
                    <li>Natural-looking crowns</li>
                </ul>
            </div>

            <div class="service-card">
                <div class="service-header">
                    <div class="service-icon-box">🦷</div>
                    <div class="service-number">13</div>
                </div>
                <h3 class="service-title">Wisdom Tooth & Jaw Cyst Treatment</h3>
                <p class="service-description">
                    Specialized treatment for impacted wisdom teeth and jaw cyst removal.
                </p>
                <ul class="service-features">
                    <li>Safe surgical extraction</li>
                    <li>Minimally invasive techniques</li>
                    <li>Post-operative care guidance</li>
                </ul>
            </div>

            <div class="service-card">
                <div class="service-header">
                    <div class="service-icon-box">💎</div>
                    <div class="service-number">14</div>
                </div>
                <h3 class="service-title">Tooth Jewellery</h3>
                <p class="service-description">
                    Cosmetic dental jewellery for a stylish and unique smile.
                </p>
                <ul class="service-features">
                    <li>Safe and non-invasive</li>
                    <li>Enhances smile aesthetics</li>
                    <li>Custom designs available</li>
                </ul>
            </div>


        </div>





        <style>
            /* Doctor Section */
            .section-header {
                text-align: center;
                margin: 80px 0 40px;
            }

            .section-title {
                font-size: 2rem;
                color: #1e3a8a;
                margin-bottom: 10px;
                font-weight: 600;
            }

            .section-subtitle {
                color: #555;
                font-size: 1rem;
            }

            .doctors-grid {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
                gap: 30px;
                margin-bottom: 80px;
            }

            .doctor-card {
                background: linear-gradient(135deg, #f0f4ff, #ffffff);
                border-radius: 20px;
                text-align: center;
                padding: 30px 20px;
                box-shadow: 0 10px 20px rgba(0, 0, 0, 0.08);
                transition: transform 0.3s, box-shadow 0.3s;
                cursor: pointer;
            }

            .doctor-card:hover {
                transform: translateY(-8px);
                box-shadow: 0 15px 25px rgba(0, 0, 0, 0.15);
            }

            .doctor-icon {
                width: 80px;
                height: 80px;
                margin: 0 auto 15px;
                border-radius: 50%;
                background: #2563eb;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 2rem;
                color: white;
                box-shadow: 0 5px 15px rgba(37, 99, 235, 0.4);
            }

            .doctor-name {
                font-size: 1.2rem;
                color: #1e3a8a;
                font-weight: 600;
                margin-bottom: 5px;
            }

            .doctor-role {
                color: #2563eb;
                font-size: 0.95rem;
                margin-bottom: 10px;
            }

            .doctor-desc {
                font-size: 0.85rem;
                color: #555;
                line-height: 1.4;
            }
        </style>

        <!-- Doctor Section -->
        <div class="section-header">
            <br>
            <br>
            <br>
            <br>

            <h2 class="section-title">Meet Our Pediatric Specialists</h2>
            <p class="section-subtitle">
                Dedicated experts committed to your child’s well-being.
            </p>
        </div>

        <div class="doctors-grid">
            <div class="doctor-card">
                <div class="doctor-icon">AP</div>
                <h4 class="doctor-name">Dr. A. Patel</h4>
                <p class="doctor-role">Head Dentist</p>
                <p class="doctor-desc">
                    Expert in cosmetic and restorative dentistry with 12+ years of experience.
                </p>
            </div>

            <div class="doctor-card">
                <div class="doctor-icon">RS</div>
                <h4 class="doctor-name">Dr. R. Shah</h4>
                <p class="doctor-role">Orthodontist</p>
                <p class="doctor-desc">
                    Specialist in braces, aligners, and bite correction treatments.
                </p>
            </div>

            <div class="doctor-card">
                <div class="doctor-icon">MD</div>
                <h4 class="doctor-name">Dr. M. Desai</h4>
                <p class="doctor-role">Prosthodontist</p>
                <p class="doctor-desc">
                    Experienced in dental implants, dentures, and aesthetic tooth restorations.
                </p>
            </div>
        </div>


        <br>



        <div class="section-header">
            <h1 class="section-title">Facilities & Infrastructure</h1>
            <p class="section-subtitle">
                Equipped with modern technology for complete dental care.
            </p>
        </div>

        <!-- Dental Facilities Section -->
        <div class="features-section">

            <div class="feature-card">
                <h3 class="feature-title">Digital X-Ray & Imaging</h3>
                <p class="feature-text">
                    High-precision digital X-rays and imaging for accurate diagnosis and treatment planning.
                </p>
            </div>

            <div class="feature-card">
                <h3 class="feature-title">Advanced Dental Chairs</h3>
                <p class="feature-text">
                    Ergonomically designed dental chairs for patient comfort during procedures.
                </p>
            </div>

            <div class="feature-card">
                <h3 class="feature-title">Sterilization & Infection Control</h3>
                <p class="feature-text">
                    Modern autoclaves and sterilization units ensuring 100% safe and hygienic dental care.
                </p>
            </div>

            <div class="feature-card">
                <h3 class="feature-title">Laser & Ultrasonic Equipment</h3>
                <p class="feature-text">
                    Cutting-edge lasers and ultrasonic tools for precise and minimally invasive treatments.
                </p>
            </div>

            <div class="feature-card">
                <h3 class="feature-title">Dental Laboratory On-Site</h3>
                <p class="feature-text">
                    In-house lab for crowns, bridges, dentures, and other custom dental restorations.
                </p>
            </div>

            <div class="feature-card">
                <h3 class="feature-title">Patient Comfort & Amenities</h3>
                <p class="feature-text">
                    Relaxing environment with entertainment, soothing interiors, and specialized care for anxious patients.
                </p>
            </div>

        </div>

        <!-- Top Bar -->
        <!-- <div class="top-bar">
            <div class="top-bar-left">
                <div class="logo2">🏥</div>
                <div class="hospital-name">Premier Healthcare Hospital</div>
            </div>
            <a href="#" class="emergency-btn">🚨 24/7 Emergency</a>
        </div> -->

        <!-- Why Choose Us -->
        <div class="why-choose-section" style="background:#1e3a8a; padding:60px 20px; border-radius:20px;">
            <div class="why-choose-content">
                <h2 class="section-title" style="color: white; font-size: 2.8em; text-align: center;">Patient Education & Guidance</h2>
                <br>
                <p class="section-subtitle" style="color: rgba(255,255,255,0.95); margin-top: 10px; text-align: center;">
                    Helping patients maintain healthy teeth and gums with proper guidance and care.
                </p>

                <div class="why-choose-grid" style="display:grid; grid-template-columns:repeat(auto-fit,minmax(250px,1fr)); gap:30px; margin-top:40px;">

                    <div class="why-card" style="background:white; border-radius:20px; padding:25px; text-align:center; box-shadow:0 10px 20px rgba(0,0,0,0.08); transition:transform 0.3s;">
                        <div class="why-icon" style="font-size:2.5rem; color:#2563eb; margin-bottom:15px;">🦷</div>
                        <div class="why-title" style="font-size:1.3rem; font-weight:600; color:#1e3a8a; margin-bottom:10px;">Oral Hygiene Guidance</div>
                        <div class="why-text" style="color:#555; font-size:0.95rem; line-height:1.5;">
                            Learn proper brushing, flossing, and daily care routines for healthy teeth and gums.
                        </div>
                    </div>

                    <div class="why-card" style="background:white; border-radius:20px; padding:25px; text-align:center; box-shadow:0 10px 20px rgba(0,0,0,0.08); transition:transform 0.3s;">
                        <div class="why-icon" style="font-size:2.5rem; color:#2563eb; margin-bottom:15px;">🪥</div>
                        <div class="why-title" style="font-size:1.3rem; font-weight:600; color:#1e3a8a; margin-bottom:10px;">Preventive Care Tips</div>
                        <div class="why-text" style="color:#555; font-size:0.95rem; line-height:1.5;">
                            Advice on diet, fluoride use, and check-ups to prevent cavities, gum disease, and other dental issues.
                        </div>
                    </div>

                    <div class="why-card" style="background:white; border-radius:20px; padding:25px; text-align:center; box-shadow:0 10px 20px rgba(0,0,0,0.08); transition:transform 0.3s;">
                        <div class="why-icon" style="font-size:2.5rem; color:#2563eb; margin-bottom:15px;">💬</div>
                        <div class="why-title" style="font-size:1.3rem; font-weight:600; color:#1e3a8a; margin-bottom:10px;">Consultation & Counseling</div>
                        <div class="why-text" style="color:#555; font-size:0.95rem; line-height:1.5;">
                            Personalized guidance on treatments, cosmetic procedures, and maintaining long-term oral health.
                        </div>
                    </div>

                </div>
            </div>
        </div>



        <br>

        <!-- Dental Patient Testimonials -->
        <div class="testimonials-section">
            <div class="section-header">
                <h2 class="section-title">Patient Testimonials</h2>
                <p class="section-subtitle">Real stories from patients who experienced our dental care and smile transformations.</p>
            </div>

            <div class="testimonials-grid">
                <div class="testimonial-card">
                    <div class="quote-icon">“</div>
                    <p class="testimonial-text">
                        I had a root canal and tooth-colored filling done here. The process was painless and the staff was very supportive.
                    </p>
                    <div class="testimonial-author">
                        <div class="author-avatar">RS</div>
                        <div class="author-info">
                            <h4>Riya S.</h4>
                            <p>Root Canal & Filling - 2025</p>
                        </div>
                    </div>
                    <div class="rating">★★★★★</div>
                </div>

                <div class="testimonial-card">
                    <div class="quote-icon">“</div>
                    <p class="testimonial-text">
                        My braces treatment was smooth and comfortable. Now I have perfectly aligned teeth and a confident smile!
                    </p>
                    <div class="testimonial-author">
                        <div class="author-avatar">AP</div>
                        <div class="author-info">
                            <h4>Aarav P.</h4>
                            <p>Orthodontic Treatment - 2024</p>
                        </div>
                    </div>
                    <div class="rating">★★★★★</div>
                </div>

                <div class="testimonial-card">
                    <div class="quote-icon">“</div>
                    <p class="testimonial-text">
                        I got a dental implant here. The procedure was explained well and I felt confident throughout. Excellent care!
                    </p>
                    <div class="testimonial-author">
                        <div class="author-avatar">MK</div>
                        <div class="author-info">
                            <h4>Manisha K.</h4>
                            <p>Dental Implant - 2025</p>
                        </div>
                    </div>
                    <div class="rating">★★★★★</div>
                </div>

                <div class="testimonial-card">
                    <div class="quote-icon">“</div>
                    <p class="testimonial-text">
                        My teeth cleaning and whitening session was amazing! Friendly staff and very professional service.
                    </p>
                    <div class="testimonial-author">
                        <div class="author-avatar">VS</div>
                        <div class="author-info">
                            <h4>Vivek S.</h4>
                            <p>Teeth Whitening & Cleaning - 2025</p>
                        </div>
                    </div>
                    <div class="rating">★★★★★</div>
                </div>
            </div>
        </div>


        <!-- Dental CTA Section -->
        <div class="cta-section" style="background: #214D8C; color:white; padding:60px 20px; text-align:center; border-radius:20px; margin-top:60px;">
            <div class="cta-content">
                <h2 class="cta-title" style="font-size:2.5em; color: white;">Your Smile is Our Priority</h2>
                <p class="cta-subtitle" style="font-size:1.2em; margin-top:15px;">
                    Consult our dental experts for safe, advanced, and compassionate care for all your dental needs.
                </p>
                <div class="cta-buttons" style="margin-top:30px;">
                    <a href="tel:+9106662665" class="btn-white" style="background:white; color:#2563eb; padding:15px 30px; border-radius:10px; font-weight:600; margin-right:15px; text-decoration:none;"><i class="fa-regular fa-calendar-check"></i>&nbsp; Book Appointment</a>
                    <!-- <a href="#" class="btn-outline" style="border:2px solid white; color:white; padding:15px 30px; border-radius:10px; font-weight:600; text-decoration:none;">Call Dental Helpline</a> -->
                </div>
            </div>
        </div>



    </div>

    <script>
        // small JS utilities: current year and smooth anchor fallback
        document.getElementById('year').textContent = new Date().getFullYear();

        // simple smooth scroll for same-page anchors (progressive enhancement)
        document.addEventListener('click', function(e) {
            const a = e.target.closest('a');
            if (!a) return;
            const href = a.getAttribute('href') || '';
            if (href.startsWith('#') && href.length > 1) {
                const target = document.querySelector(href);
                if (target) {
                    e.preventDefault();
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            }
        });
    </script>




    <!-- main-footer -->
    <?php include 'footer.php' ?>

    <!-- main-footer end -->



    <!-- scroll to top -->
    <button class="scroll-top scroll-to-target" data-target="html">
        <i class="fal fa-long-arrow-up"></i>
    </button>

    </div>


    <!-- jequery plugins -->
    <script src="assets/js/jquery.js"></script>
    <script src="assets/js/popper.min.js"></script>
    <script src="assets/js/bootstrap.min.js"></script>
    <script src="assets/js/owl.js"></script>
    <script src="assets/js/wow.js"></script>
    <script src="assets/js/validation.js"></script>
    <script src="assets/js/jquery.fancybox.js"></script>
    <script src="assets/js/appear.js"></script>
    <script src="assets/js/scrollbar.js"></script>
    <script src="assets/js/isotope.js"></script>
    <script src="assets/js/jquery.nice-select.min.js"></script>
    <script src="assets/js/jquery-ui.js"></script>

    <!-- main-js -->
    <script src="assets/js/script.js"></script>

</body><!-- End of .page_wrapper -->

<!-- Mirrored from azim.commonsupport.com/Optcare/about.html by HTTrack Website Copier/3.x [XR&CO'2014], Fri, 08 Nov 2024 05:42:34 GMT -->

</html>