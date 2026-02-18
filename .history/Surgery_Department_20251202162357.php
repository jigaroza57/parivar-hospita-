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
                    <h1>Surgery Department</h1>
                    <ul class="bread-crumb clearfix">
                        <li><a href="index.php">Home</a></li>
                        <li>Surgery Department</li>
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
            /* max-width: 1600px; */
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
            padding: 20px;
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
            font-size: 3em;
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
            font-size: 1em;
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
            font-size: 2.5em;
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
            font-size: 2em;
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
            font-size: 4em;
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

            .services-grid {
                grid-template-columns: 1fr;
            }

            .features-section {
                grid-template-columns: repeat(2, 1fr);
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

            .feature-card {
                padding: 10px;
            }

            .feature-icon {
                margin-top: 10px;
                font-size: 2em;
                margin-bottom: 25px;
            }

            .section-title {
                font-size: 1.5em !important;
            }

            .why-choose-section {
                padding: 20px;
            }

            .cta-title {
                font-size: 1.5em;
            }

            .cta-section{
                padding: 15px;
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
                <!-- <div class="hero-badge">🏆 Award Winning Surgery Department</div> -->
                <h1 class="hero-title">Department of <span>Surgery</span></h1>
                <p class="hero-description">
                    Leading the way in advanced surgical care with state-of-the-art technology,
                    experienced surgeons, and compassionate patient care. Your health and recovery
                    are our top priorities.
                </p>
                <div class="hero-stats">
                    <div class="hero-stat-item">
                        <span class="hero-stat-number">15+</span>
                        <br>
                        <span class="hero-stat-label">Expert Surgeons</span>
                    </div>
                    <div class="hero-stat-item">
                        <span class="hero-stat-number">10,000+</span>
                        <br>
                        <span class="hero-stat-label">Successful Surgeries</span>
                    </div>
                    <div class="hero-stat-item">
                        <span class="hero-stat-number">24/7</span>
                        <br>
                        <span class="hero-stat-label">Emergency Care</span>
                    </div>
                    <div class="hero-stat-item">
                        <span class="hero-stat-number">99%</span>
                        <br>
                        <span class="hero-stat-label">Success Rate</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Features Section -->
        <div class="features-section">
            <div class="feature-card">
                <div class="feature-icon">🔬</div>
                <h3 class="feature-title">Advanced Technology</h3>
                <p class="feature-text">Latest surgical equipment and techniques</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">👨‍⚕️</div>
                <h3 class="feature-title">Expert Team</h3>
                <p class="feature-text">Highly qualified and experienced surgeons</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">🏥</div>
                <h3 class="feature-title">Modern Facility</h3>
                <p class="feature-text">State-of-the-art operation theaters</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">💚</div>
                <h3 class="feature-title">Patient Care</h3>
                <p class="feature-text">Compassionate and personalized treatment</p>
            </div>
        </div>

        <br>
        <br>
        <br>
        <!-- Services Section -->
        <div class="section-header">



            <h1 class="section-title">Our Surgical Services</h1>


            <p class="section-subtitle">
                Comprehensive surgical solutions with advanced minimally invasive techniques
                and 24/7 emergency care availability
            </p>
        </div>

        <div class="services-grid">
            <div class="service-card">
                <div class="service-header">
                    <div class="service-icon-box">💎</div>
                    <div class="service-number">01</div>
                </div>
                <h3 class="service-title">Gall Bladder Stone Treatment</h3>
                <p class="service-description">
                    Advanced laparoscopic cholecystectomy for gallstone removal with minimal scarring
                    and faster recovery time. Same-day discharge available.
                </p>
                <ul class="service-features">
                    <li>Laparoscopic Surgery</li>
                    <li>Quick Recovery</li>
                    <li>Minimal Pain</li>
                </ul>
                <!-- <a href="#" class="service-link">Learn More →</a> -->
            </div>

            <div class="service-card">
                <div class="service-header">
                    <div class="service-icon-box">🫀</div>
                    <div class="service-number">02</div>
                </div>
                <h3 class="service-title">Liver Abscess Treatment</h3>
                <p class="service-description">
                    Expert diagnosis and treatment of liver infections using advanced imaging,
                    percutaneous drainage, and antibiotic therapy.
                </p>
                <ul class="service-features">
                    <li>CT-Guided Drainage</li>
                    <li>24/7 Care Available</li>
                    <li>Antibiotic Therapy</li>
                </ul>
                <!-- <a href="#" class="service-link">Learn More →</a> -->
            </div>

            <div class="service-card">
                <div class="service-header">
                    <div class="service-icon-box">🩹</div>
                    <div class="service-number">03</div>
                </div>
                <h3 class="service-title">All Types of Hernia Repair</h3>
                <p class="service-description">
                    Comprehensive hernia surgery including inguinal, umbilical, incisional,
                    hiatal, and femoral hernias with mesh repair options.
                </p>
                <ul class="service-features">
                    <li>Mesh Repair Available</li>
                    <li>Day Care Surgery</li>
                    <li>Laparoscopic Options</li>
                </ul>
                <!-- <a href="#" class="service-link">Learn More →</a> -->
            </div>

            <div class="service-card">
                <div class="service-header">
                    <div class="service-icon-box">🔗</div>
                    <div class="service-number">04</div>
                </div>
                <h3 class="service-title">Intestinal Adhesion Surgery</h3>
                <p class="service-description">
                    Specialized treatment for post-surgical abdominal adhesions causing pain
                    and obstruction using advanced laparoscopic techniques.
                </p>
                <ul class="service-features">
                    <li>Adhesiolysis</li>
                    <li>Pain Relief & Symptom Control</li>
                    <li>Minimally Invasive Options</li>
                    <li>Reduced Recurrence Strategies</li>
                </ul>
                <!-- <a href="#" class="service-link">Learn More →</a> -->
            </div>

            <div class="service-card">
                <div class="service-header">
                    <div class="service-icon-box">💊</div> <!-- changed icon if you want -->
                    <div class="service-number">05</div> <!-- next number -->
                </div>
                <h3 class="service-title">Intestinal Obstruction</h3>
                <p class="service-description">
                    Comprehensive management of intestinal blockages caused by adhesions, hernias, or tumors,
                    ensuring safe and effective restoration of bowel function.
                </p>
                <ul class="service-features">
                    <li>Diagnosis & Evaluation</li>
                    <li>Laparoscopic Treatment</li>
                    <li>Post-Surgery Care</li>
                    <li>Prevention of Recurrence</li>
                </ul>
                <!-- <a href="#" class="service-link">Learn More →</a> -->
            </div>

            <div class="service-card">
                <div class="service-header">
                    <div class="service-icon-box">🩺</div> <!-- medical-themed icon -->
                    <div class="service-number">06</div> <!-- sequential number -->
                </div>
                <h3 class="service-title">Intestinal Perforation</h3>
                <p class="service-description">
                    Emergency surgical treatment for perforations in the intestinal wall, focusing on infection control,
                    tissue repair, and rapid recovery through advanced laparoscopic or open techniques.
                </p>
                <ul class="service-features">
                    <li>Immediate Diagnosis & Stabilization</li>
                    <li>Sepsis & Infection Management</li>
                    <li>Precision Surgical Repair</li>
                    <li>Comprehensive Post-Operative Care</li>
                </ul>
                <!-- <a href="#" class="service-link">Learn More →</a> -->
            </div>

            <div class="service-card">
                <div class="service-header">
                    <div class="service-icon-box">🔭</div> <!-- binoculars-style icon -->
                    <div class="service-number">07</div> <!-- sequential number -->
                </div>
                <h3 class="service-title">Appendix (Laparoscopic)</h3>
                <p class="service-description">
                    Minimally invasive laparoscopic surgery for appendix removal, ensuring faster recovery,
                    minimal scarring, and reduced post-operative pain compared to open surgery.
                </p>
                <ul class="service-features">
                    <li>Accurate Diagnosis of Appendicitis</li>
                    <li>Keyhole (Laparoscopic) Technique</li>
                    <li>Quick Recovery & Discharge</li>
                    <li>Minimal Post-Operative Pain</li>
                </ul>
                <!-- <a href="#" class="service-link">Learn More →</a> -->
            </div>

            <div class="service-card">
                <div class="service-header">
                    <div class="service-icon-box">🔬</div> <!-- precision/laparoscopic icon -->
                    <div class="service-number">08</div> <!-- sequential number -->
                </div>
                <h3 class="service-title">Fistula & Warts (Laparoscopic)</h3>
                <p class="service-description">
                    Advanced minimally invasive surgery for anal fistula and perianal warts, using precise laparoscopic
                    techniques to ensure faster healing, less discomfort, and lower recurrence rates.
                </p>
                <ul class="service-features">
                    <li>Laser or Laparoscopic Fistula Treatment</li>
                    <li>Painless Wart Removal</li>
                    <li>Quick Recovery & Minimal Scarring</li>
                    <li>Reduced Risk of Recurrence</li>
                </ul>
                <!-- <a href="#" class="service-link">Learn More →</a> -->
            </div>

            <div class="service-card">
                <div class="service-header">
                    <div class="service-icon-box">🧬</div> <!-- intestine/medical theme icon -->
                    <div class="service-number">08</div> <!-- sequential number -->
                </div>
                <h3 class="service-title">Intestinal Problems</h3>
                <p class="service-description">
                    Comprehensive diagnosis and treatment of various intestinal conditions, including inflammation,
                    blockages, and infections, with advanced laparoscopic and minimally invasive surgical techniques.
                </p>
                <ul class="service-features">
                    <li>Accurate Diagnostic Evaluation</li>
                    <li>Laparoscopic & Endoscopic Procedures</li>
                    <li>Management of Obstruction & Infection</li>
                    <li>Faster Recovery & Reduced Complications</li>
                </ul>
                <!-- <a href="#" class="service-link">Learn More →</a> -->
            </div>

            <div class="service-card">
                <div class="service-header">
                    <div class="service-icon-box">💉</div> <!-- suitable icon for minor surgical procedures -->
                    <div class="service-number">09</div> <!-- sequential number -->
                </div>
                <h3 class="service-title">Lump Removal Surgery</h3>
                <p class="service-description">
                    Safe and precise removal of benign lumps, cysts, or soft tissue growths using advanced
                    surgical and minimally invasive methods to ensure effective treatment with minimal scarring.
                </p>
                <ul class="service-features">
                    <li>Comprehensive Clinical Evaluation</li>
                    <li>Minimally Invasive Excision Techniques</li>
                    <li>Quick Recovery & Minimal Scarring</li>
                    <li>Pathological Examination & Follow-up</li>
                </ul>
                <!-- <a href="#" class="service-link">Learn More →</a> -->
            </div>

            <div class="service-card">
                <div class="service-header">
                    <div class="service-icon-box">💊</div> <!-- icon representing treatment or care -->
                    <div class="service-number">09</div> <!-- sequential number -->
                </div>
                <h3 class="service-title">Swelling</h3>
                <p class="service-description">
                    Expert evaluation and management of swelling caused by infections, cysts, or soft tissue inflammation.
                    Treatments include medication, drainage, or minor surgical procedures for lasting relief and recovery.
                </p>
                <ul class="service-features">
                    <li>Detailed Clinical Examination</li>
                    <li>Ultrasound & Diagnostic Imaging</li>
                    <li>Medical or Surgical Treatment Options</li>
                    <li>Quick Recovery & Minimal Discomfort</li>
                </ul>
                <!-- <a href="#" class="service-link">Learn More →</a> -->
            </div>

            <div class="service-card">
                <div class="service-header">
                    <div class="service-icon-box">🔥</div> <!-- icon representing burn treatment -->
                    <div class="service-number">10</div> <!-- sequential number -->
                </div>
                <h3 class="service-title">Burn Injuries</h3>
                <p class="service-description">
                    Specialized care for minor to severe burn injuries, focusing on infection control, wound healing,
                    skin grafting when required, and scar management to restore both function and appearance.
                </p>
                <ul class="service-features">
                    <li>Immediate Burn Assessment & First Aid</li>
                    <li>Infection Prevention & Wound Care</li>
                    <li>Skin Grafting & Reconstruction</li>
                    <li>Scar Management & Rehabilitation</li>
                </ul>
                <!-- <a href="#" class="service-link">Learn More →</a> -->
            </div>

            <div class="service-card">
                <div class="service-header">
                    <div class="service-icon-box">🚑</div> <!-- icon representing emergency/accident care -->
                    <div class="service-number">11</div> <!-- sequential number -->
                </div>
                <h3 class="service-title">Accident Surgery</h3>
                <p class="service-description">
                    Comprehensive trauma and accident care, including emergency stabilization, fracture management,
                    soft tissue repair, and reconstructive procedures to ensure complete recovery and functional restoration.
                </p>
                <ul class="service-features">
                    <li>Emergency Trauma Assessment</li>
                    <li>Fracture Fixation & Wound Management</li>
                    <li>Reconstructive & Plastic Surgery Options</li>
                    <li>Rehabilitation & Post-Surgery Care</li>
                </ul>
                <!-- <a href="#" class="service-link">Learn More →</a> -->
            </div>

            <div class="service-card">
                <div class="service-header">
                    <div class="service-icon-box">🎗️</div> <!-- icon representing cancer awareness and care -->
                    <div class="service-number">12</div> <!-- sequential number -->
                </div>
                <h3 class="service-title">Cancer Care</h3>
                <p class="service-description">
                    Comprehensive diagnosis and treatment of cancer through a multidisciplinary approach,
                    including surgical oncology, chemotherapy coordination, and personalized recovery programs
                    focused on long-term health and quality of life.
                </p>
                <ul class="service-features">
                    <li>Early Detection & Diagnostic Evaluation</li>
                    <li>Surgical Oncology Expertise</li>
                    <li>Coordinated Chemotherapy & Radiation Support</li>
                    <li>Rehabilitation & Long-Term Follow-up</li>
                </ul>
                <!-- <a href="#" class="service-link">Learn More →</a> -->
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
        <div class="why-choose-section">
            <div class="why-choose-content">
                <h2 class="section-title" style="color: white; font-size: 2.8em; text-align: center;">Why Choose Our Department</h2>
                <br>
                <p class="section-subtitle" style="color: rgba(255,255,255,0.95); margin-top: 10px; text-align: center;">
                    Combining expert clinical judgment, cutting-edge technology and a compassionate team to ensure
                    safe surgeries and fast recoveries.
                </p>

                <div class="why-choose-grid">
                    <div class="why-card">
                        <div class="why-icon">👩‍⚕️</div>
                        <div class="why-title">Experienced Surgeons</div>
                        <div class="why-text">Board-certified specialists with extensive experience across general and subspecialty surgery.</div>
                    </div>

                    <div class="why-card">
                        <div class="why-icon">⚙️</div>
                        <div class="why-title">Advanced Technology</div>
                        <div class="why-text">Minimally invasive equipment, robotic-assisted systems, and advanced imaging for precise care.</div>
                    </div>

                    <div class="why-card">
                        <div class="why-icon">🤝</div>
                        <div class="why-title">Patient-Centered Care</div>
                        <div class="why-text">Personalized treatment plans, family-centered communication, and dedicated post-op support.</div>
                    </div>
                </div>
            </div>
        </div>


        <br>
        <br>
        <br>
        <!-- Testimonials -->
        <div class="testimonials-section">
            <div class="section-header">
                <h2 class="section-title">Patient Testimonials</h2>
                <p class="section-subtitle">Real stories from patients who chose our surgical team and regained their quality of life.</p>
            </div>

            <div class="testimonials-grid">
                <div class="testimonial-card">
                    <div class="quote-icon">“</div>
                    <p class="testimonial-text">The team was exceptional — from pre-op planning to post-op care. I was home and back to work sooner than expected.</p>
                    <div class="testimonial-author">
                        <div class="author-avatar">AK</div>
                        <div class="author-info">
                            <h4>Asha K.</h4>
                            <p>Gallbladder surgery - 2024</p>
                        </div>
                    </div>
                    <div class="rating">★★★★★</div>
                </div>

                <div class="testimonial-card">
                    <div class="quote-icon">“</div>
                    <p class="testimonial-text">Professional, caring, and highly skilled team. Clear explanations and outstanding recovery support.</p>
                    <div class="testimonial-author">
                        <div class="author-avatar">RS</div>
                        <div class="author-info">
                            <h4>Rahul S.</h4>
                            <p>Hernia repair - 2023</p>
                        </div>
                    </div>
                    <div class="rating">★★★★★</div>
                </div>

                <div class="testimonial-card">
                    <div class="quote-icon">“</div>
                    <p class="testimonial-text">State-of-the-art facilities and a compassionate staff. I felt confident every step of the way.</p>
                    <div class="testimonial-author">
                        <div class="author-avatar">MP</div>
                        <div class="author-info">
                            <h4>Meera P.</h4>
                            <p>Liver abscess treatment - 2025</p>
                        </div>
                    </div>
                    <div class="rating">★★★★★</div>
                </div>
            </div>
        </div>

        <!-- CTA -->
        <div class="cta-section">
            <div class="cta-content">
                <h2 class="cta-title" style="color: white;">Ready to Schedule a Consultation?</h2>
                <p class="cta-subtitle">Speak with our surgical team to discuss options, risks, and expected outcomes.</p>
                <div class="cta-buttons">
                    <a href="tel:9106662665" class="btn-white"><i class="fa-regular fa-calendar-check"></i>&nbsp; Book Appointment</a>
                    <!-- <a href="tel:9106662665" class="btn-outline"><i class="fa-solid fa-phone fa-shake"></i> &nbsp; Call Emergency Line</a> -->
                </div>
            </div>
        </div>

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">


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