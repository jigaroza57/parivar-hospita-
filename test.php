<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ayushman Bharat PMJAY Benefits - We Accept MA Card</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: "Poppins", sans-serif;
            background: #F5F7FA;
            color: #2C3E50;
        }

        /* TOP INFO BANNER */
        .top-info-strip {
            background: #204D8F;
            color: #FFFFFF;
            padding: 12px 20px;
            text-align: center;
            font-size: 15px;
            font-weight: 500;
        }

        .top-info-strip i {
            color: #FE600D;
            margin-right: 8px;
        }

        /* MAIN WRAPPER */
        .pmjay-wrapper {
            max-width: 1400px;
            margin: 0 auto;
            padding: 40px 20px;
        }

        /* HERO SECTION WITH SIDE IMAGE */
        .hero-section {
            display: grid;
            grid-template-columns: 1.3fr 1fr;
            gap: 50px;
            margin-bottom: 60px;
            align-items: center;
        }

        @media(max-width: 1000px) {
            .hero-section {
                grid-template-columns: 1fr;
            }
        }

        .hero-content-box {
            background: #FFFFFF;
            padding: 50px;
            border-radius: 20px;
            box-shadow: 0 8px 40px rgba(0, 0, 0, 0.08);
        }

        .scheme-logo {
            display: inline-block;
            background: #FFF5F0;
            padding: 12px 24px;
            border-radius: 50px;
            margin-bottom: 20px;
        }

        .scheme-logo i {
            color: #FE600D;
            font-size: 24px;
            margin-right: 10px;
        }

        .scheme-logo span {
            color: #FE600D;
            font-weight: 700;
            font-size: 15px;
        }

        .hero-content-box h1 {
            font-size: 44px;
            font-weight: 900;
            color: #2C3E50;
            line-height: 1.2;
            margin-bottom: 20px;
        }

        .hero-content-box h1 .highlight-text {
            color: #FE600D;
        }

        .hero-content-box .subtitle-large {
            font-size: 20px;
            color: #6B7280;
            line-height: 1.6;
            margin-bottom: 30px;
        }

        .benefits-quick-list {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
            margin-bottom: 30px;
        }

        .benefit-item {
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 600;
            color: #2C3E50;
            font-size: 15px;
        }

        .benefit-item i {
            background: #FE600D;
            color: #FFFFFF;
            width: 32px;
            height: 32px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
        }

        .info-highlight-box {
            background: #F0F9FF;
            border-left: 5px solid #204D8F;
            padding: 20px;
            border-radius: 12px;
        }

        .info-highlight-box p {
            font-size: 16px;
            color: #2C3E50;
            line-height: 1.6;
            margin: 0;
        }

        .info-highlight-box strong {
            color: #204D8F;
            font-weight: 700;
        }

        /* HERO RIGHT IMAGE CARD */
        .hero-image-card {
            background: #204D8F;
            border-radius: 20px;
            padding: 40px;
            text-align: center;
            box-shadow: 0 12px 40px rgba(32, 77, 143, 0.25);
            position: relative;
            overflow: hidden;
        }

        .hero-image-card::before {
            content: "";
            position: absolute;
            top: -50%;
            right: -20%;
            width: 300px;
            height: 300px;
            background: rgba(254, 96, 13, 0.1);
            border-radius: 50%;
        }

        .card-icon-large {
            width: 120px;
            height: 120px;
            background: #FE600D;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 30px;
            box-shadow: 0 10px 30px rgba(254, 96, 13, 0.4);
            position: relative;
            z-index: 2;
        }

        .card-icon-large i {
            font-size: 60px;
            color: #FFFFFF;
        }

        .hero-image-card h3 {
            font-size: 28px;
            font-weight: 800;
            color: #FFFFFF;
            margin-bottom: 16px;
            position: relative;
            z-index: 2;
        }

        .hero-image-card p {
            font-size: 17px;
            color: rgba(255, 255, 255, 0.9);
            line-height: 1.6;
            position: relative;
            z-index: 2;
        }

        /* FEATURES SECTION */
        .features-section {
            background: #FFFFFF;
            border-radius: 20px;
            padding: 50px;
            margin-bottom: 50px;
            box-shadow: 0 5px 30px rgba(0, 0, 0, 0.06);
        }

        .section-title-center {
            text-align: center;
            margin-bottom: 50px;
        }

        .section-title-center h2 {
            font-size: 40px;
            font-weight: 900;
            color: #2C3E50;
            margin-bottom: 12px;
        }

        .section-title-center .title-underline {
            width: 100px;
            height: 5px;
            background: #FE600D;
            margin: 0 auto;
            border-radius: 5px;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 30px;
        }

        @media(max-width: 1100px) {
            .features-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media(max-width: 600px) {
            .features-grid {
                grid-template-columns: 1fr;
            }
        }

        .feature-card {
            text-align: center;
            padding: 35px 25px;
            background: #F8F9FA;
            border-radius: 16px;
            transition: all 0.3s ease;
            border: 2px solid transparent;
        }

        .feature-card:hover {
            transform: translateY(-10px);
            border-color: #FE600D;
            box-shadow: 0 15px 40px rgba(254, 96, 13, 0.12);
            background: #FFFFFF;
        }

        .feature-icon-circle {
            width: 80px;
            height: 80px;
            background: #204D8F;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
        }

        .feature-icon-circle i {
            font-size: 36px;
            color: #FFFFFF;
        }

        .feature-card h4 {
            font-size: 18px;
            font-weight: 700;
            color: #2C3E50;
            margin-bottom: 10px;
        }

        .feature-card p {
            font-size: 14px;
            color: #6B7280;
            line-height: 1.6;
        }

        /* SERVICES SECTION - DIFFERENT LAYOUT */
        .services-showcase {
            margin-bottom: 50px;
        }

        .services-header {
            background: #FE600D;
            padding: 40px 50px;
            border-radius: 20px 20px 0 0;
            text-align: center;
        }

        .services-header h2 {
            font-size: 38px;
            font-weight: 900;
            color: #FFFFFF;
            margin-bottom: 10px;
        }

        .services-header p {
            font-size: 18px;
            color: rgba(255, 255, 255, 0.95);
        }

        .services-content-area {
            background: #FFFFFF;
            padding: 50px;
            border-radius: 0 0 20px 20px;
            box-shadow: 0 8px 40px rgba(0, 0, 0, 0.08);
        }

        .services-grid-three {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 35px;
        }

        @media(max-width: 1000px) {
            .services-grid-three {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media(max-width: 650px) {
            .services-grid-three {
                grid-template-columns: 1fr;
            }
        }

        .service-box {
            background: #F8F9FA;
            padding: 35px 30px;
            border-radius: 16px;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .service-box::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 5px;
            height: 100%;
            background: #FE600D;
            transform: scaleY(0);
            transition: transform 0.3s ease;
        }

        .service-box:hover {
            transform: translateX(8px);
            box-shadow: 0 12px 35px rgba(0, 0, 0, 0.1);
        }

        .service-box:hover::before {
            transform: scaleY(1);
        }

        .service-icon-square {
            width: 70px;
            height: 70px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
        }

        .service-icon-square i {
            font-size: 32px;
            color: #FFFFFF;
        }

        .service-box h4 {
            font-size: 20px;
            font-weight: 700;
            color: #2C3E50;
            margin-bottom: 10px;
        }

        .service-box p {
            font-size: 15px;
            color: #6B7280;
            line-height: 1.7;
        }

        /* BOTTOM CTA SECTION */
        .bottom-cta-section {
            background: #204D8F;
            padding: 60px 50px;
            border-radius: 20px;
            text-align: center;
            box-shadow: 0 12px 40px rgba(32, 77, 143, 0.3);
        }

        .bottom-cta-section h2 {
            font-size: 36px;
            font-weight: 900;
            color: #FFFFFF;
            margin-bottom: 16px;
        }

        .bottom-cta-section p {
            font-size: 18px;
            color: rgba(255, 255, 255, 0.9);
            margin-bottom: 30px;
            max-width: 700px;
            margin-left: auto;
            margin-right: auto;
        }

        .contact-info-large {
            display: inline-flex;
            align-items: center;
            gap: 15px;
            background: #FFFFFF;
            padding: 20px 40px;
            border-radius: 50px;
            font-size: 20px;
            font-weight: 700;
            color: #2C3E50;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }

        .contact-info-large i {
            color: #FE600D;
            font-size: 24px;
        }

        /* RESPONSIVE */
        @media(max-width: 768px) {
            .hero-content-box {
                padding: 35px 25px;
            }

            .hero-content-box h1 {
                font-size: 32px;
            }

            .benefits-quick-list {
                grid-template-columns: 1fr;
            }

            .features-section,
            .services-content-area {
                padding: 35px 25px;
            }

            .services-header {
                padding: 30px 25px;
            }

            .bottom-cta-section {
                padding: 40px 25px;
            }

            .contact-info-large {
                font-size: 16px;
                padding: 16px 30px;
            }
        }
    </style>
</head>

<body>

    <!-- TOP INFO STRIP -->
    <div class="top-info-strip">
        <i class="fas fa-info-circle"></i>
        <strong>We Accept Ayushman Bharat PMJAY MA Cards</strong> - Get Free Cashless Treatment at Our Hospital
    </div>

    <!-- MAIN WRAPPER -->
    <div class="pmjay-wrapper">

        <!-- HERO SECTION -->
        <div class="hero-section">
            <div class="hero-content-box">
                <div class="scheme-logo">
                    <i class="fas fa-hospital"></i>
                    <span>GOVERNMENT OF INDIA SCHEME</span>
                </div>

                <h1>Ayushman Bharat <span class="highlight-text">PMJAY Benefits</span> Available Here</h1>

                <p class="subtitle-large">We are proud to be an empanelled hospital under the Ayushman Bharat Pradhan Mantri Jan Arogya Yojana (PMJAY). Bring your MA Card and receive completely free medical treatment.</p>

                <div class="benefits-quick-list">
                    <div class="benefit-item">
                        <i class="fas fa-check"></i>
                        <span>100% Cashless Treatment</span>
                    </div>
                    <div class="benefit-item">
                        <i class="fas fa-check"></i>
                        <span>No Hidden Charges</span>
                    </div>
                    <div class="benefit-item">
                        <i class="fas fa-check"></i>
                        <span>All Surgeries Covered</span>
                    </div>
                    <div class="benefit-item">
                        <i class="fas fa-check"></i>
                        <span>Medicine Included</span>
                    </div>
                </div>

                <div class="info-highlight-box">
                    <p><strong>Important:</strong> Simply present your valid MA Card at our reception desk. Our dedicated PMJAY team will handle all documentation and provide you with completely free medical care as per scheme guidelines.</p>
                </div>
            </div>

            <div class="hero-image-card">
                <div class="card-icon-large">
                    <i class="fas fa-id-card-alt"></i>
                </div>
                <h3>MA Card Accepted</h3>
                <p>We are an authorized PMJAY empanelled hospital. All eligible MA card holders can avail free treatment for covered procedures without any out-of-pocket expenses.</p>
            </div>
        </div>

        <!-- FEATURES SECTION -->
        <div class="features-section">
            <div class="section-title-center">
                <h2>Why Choose Our Hospital for PMJAY Treatment</h2>
                <div class="title-underline"></div>
            </div>

            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon-circle">
                        <i class="fas fa-user-shield"></i>
                    </div>
                    <h4>Zero Charges</h4>
                    <p>Complete treatment without any payment for eligible procedures</p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon-circle">
                        <i class="fas fa-clipboard-check"></i>
                    </div>
                    <h4>Easy Process</h4>
                    <p>Simple documentation and quick admission with MA card</p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon-circle">
                        <i class="fas fa-hospital-user"></i>
                    </div>
                    <h4>Quality Care</h4>
                    <p>Expert doctors and modern facilities for best treatment</p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon-circle">
                        <i class="fas fa-hands-helping"></i>
                    </div>
                    <h4>Dedicated Support</h4>
                    <p>PMJAY assistance team available to help you</p>
                </div>
            </div>
        </div>

        <!-- SERVICES SECTION -->
        <div class="services-showcase">
            <div class="services-header">
                <h2>Medical Services Covered Under PMJAY</h2>
                <p>All these departments provide free cashless treatment to MA card holders</p>
            </div>

            <div class="services-content-area">
                <div class="services-grid-three">
                    <div class="service-box">
                        <div class="service-icon-square" style="background: #FE600D;">
                            <i class="fas fa-user-md"></i>
                        </div>
                        <h4>Gynecology & Obstetrics</h4>
                        <p>Complete maternal care including deliveries, C-sections, and gynecological surgeries covered under PMJAY.</p>
                    </div>

                    <div class="service-box">
                        <div class="service-icon-square" style="background: #204D8F;">
                            <i class="fas fa-procedures"></i>
                        </div>
                        <h4>General Surgery</h4>
                        <p>All major and minor surgical procedures including laparoscopic surgeries are covered.</p>
                    </div>

                    <div class="service-box">
                        <div class="service-icon-square" style="background: #E67E22;">
                            <i class="fas fa-bone"></i>
                        </div>
                        <h4>Orthopedics</h4>
                        <p>Fracture treatment, joint replacements, trauma care and bone surgeries available free.</p>
                    </div>

                    <div class="service-box">
                        <div class="service-icon-square" style="background: #8E44AD;">
                            <i class="fas fa-child"></i>
                        </div>
                        <h4>Pediatrics</h4>
                        <p>Complete child healthcare services including surgeries and inpatient treatment covered.</p>
                    </div>

                    <div class="service-box">
                        <div class="service-icon-square" style="background: #16A085;">
                            <i class="fas fa-stethoscope"></i>
                        </div>
                        <h4>Urology</h4>
                        <p>Kidney stones, urinary tract surgeries and urological procedures available under scheme.</p>
                    </div>

                    <div class="service-box">
                        <div class="service-icon-square" style="background: #C0392B;">
                            <i class="fas fa-heartbeat"></i>
                        </div>
                        <h4>General Medicine</h4>
                        <p>Inpatient medical treatment and ward care for various medical conditions covered.</p>
                    </div>
                </div>
            </div>
        </div>



    </div>

</body>

</html>