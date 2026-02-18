<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Parivar Healthcare Hospital</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">


    <style>
        @media only screen and (max-width: 768px) {

            /* Your CSS styles for mobile devices */
            #mob_toggle {
                position: absolute;
                right: 0;
            }

            .auto-container {
                padding: 0px 15px;
            }
        }


        /* Icon Hover Effect */
        /* .contact-icon:hover {
            transform: rotate(360deg);
            color: white;
           
        } */


        .navigation .active>a {
            color: #214D8C !important;
            /* Your theme color */
            font-weight: bold !important;
            border-bottom: 3px solid #214D8C;
            /* Example of visual indicator */
        }
    </style>

</head>

<body>



    <!-- preloader -->


    <!-- <div class="loader-wrap">
        <div class="preloader">
            <div class="preloader-close">x</div>
            <div id="handle-preloader" class="handle-preloader">
                <div class="animation-preloader">
                    <div class="spinner"></div>
                    <div class="txt-loading">
                        <span data-text-preloader="o" class="letters-loading">
                            o
                        </span>
                        <span data-text-preloader="p" class="letters-loading">
                            p
                        </span>
                        <span data-text-preloader="t" class="letters-loading">
                            t
                        </span>
                        <span data-text-preloader="c" class="letters-loading">
                            c
                        </span>
                        <span data-text-preloader="a" class="letters-loading">
                            a
                        </span>
                        <span data-text-preloader="r" class="letters-loading">
                            r
                        </span>
                        <span data-text-preloader="e" class="letters-loading">
                            e
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div> -->


    <!-- preloader end -->

    <!-- main header -->
    <header class="main-header">
        <!-- header-top -->
        <div class="header-top ">
            <div class="auto-container">
                <div class="top-inner">
                    <div class="left-column d-none d-md-block">
                        <ul class="info clearfix">
                            <li><i class="icon-1"></i>
                                <a href="mailto:parivarhealthcarehospital@gmail.com">
                                    &nbsp; parivarhealthcarehospital@gmail.com
                                </a>
                            </li>
                            <li><i class="icon-3"></i><a href="tel:+91 9974981357">+91 9974981357</a></li>
                        </ul>
                    </div>
                    <div class="right-column">
                        <ul class="social-links clearfix d-none d-md-block">
                            <li><a href="https://www.facebook.com/share/1ARpQpWsoZ/" target="_blank"><i class="fab fa-facebook-f"></i></a></li>
                            <li><a href="https://www.instagram.com/parivar_healthcare_hospital?igsh=MWhvZWp1OXhodTBvYw==" target="_blank"><i class="fab fa-instagram"></i></a></li>
                            <li><a href="https://youtube.com/@parivarhealthcarehospital?si=ylF_StKYy32qS-ZH" target="_blank"><i class="fab fa-youtube"></i></a></li>
                        </ul>

                        <!-- PROFESSIONAL GOOGLE TRANSLATE -->
                        <div class="language-selector-professional">
                            <div class="language-btn-wrapper">
                                <button class="language-toggle-btn" id="langToggleBtn">
                                    <svg class="globe-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <circle cx="12" cy="12" r="10"></circle>
                                        <line x1="2" y1="12" x2="22" y2="12"></line>
                                        <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path>
                                    </svg>
                                    <span class="lang-text">EN</span>
                                    <svg class="arrow-icon" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                                        <polyline points="6 9 12 15 18 9"></polyline>
                                    </svg>
                                </button>
                                <div class="language-dropdown" id="langDropdown">
                                    <div class="lang-option selected" data-lang="en">
                                        <!-- <span class="lang-flag">IN</span> -->
                                        <span class="lang-name">English</span>
                                    </div>
                                    <div class="lang-option" data-lang="gu">
                                        <!-- <span class="lang-flag">🇮🇳</span> -->
                                        <span class="lang-name">ગુજરાતી</span>
                                    </div>
                                </div>
                            </div>
                            <div id="google_translate_element" style="display:none;"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Google Translate Script -->
        <script type="text/javascript">
            function googleTranslateElementInit() {
                new google.translate.TranslateElement({
                    pageLanguage: 'en',
                    includedLanguages: 'en,gu',
                    layout: google.translate.TranslateElement.InlineLayout.SIMPLE,
                    autoDisplay: false
                }, 'google_translate_element');
            }

            // Function to change language
            function changeGoogleLanguage(langCode) {
                // Set cookie for Google Translate
                const domain = window.location.hostname;
                document.cookie = `googtrans=/en/${langCode}; path=/; domain=${domain}`;
                document.cookie = `googtrans=/en/${langCode}; path=/`;

                // Reload page to apply translation
                window.location.reload();
            }

            document.addEventListener('DOMContentLoaded', function() {
                const toggleBtn = document.getElementById('langToggleBtn');
                const dropdown = document.getElementById('langDropdown');
                const langOptions = document.querySelectorAll('.lang-option');
                const langText = document.querySelector('.lang-text');

                // Check current language from cookie
                const cookies = document.cookie.split(';');
                let currentLang = 'en';

                for (let cookie of cookies) {
                    const trimmedCookie = cookie.trim();
                    if (trimmedCookie.startsWith('googtrans=')) {
                        const parts = trimmedCookie.split('/');
                        if (parts.length >= 3) {
                            currentLang = parts[2];
                        }
                    }
                }

                // Update UI based on current language
                if (currentLang && currentLang !== 'en') {
                    langText.textContent = currentLang.toUpperCase();
                    langOptions.forEach(opt => {
                        opt.classList.remove('selected');
                        if (opt.getAttribute('data-lang') === currentLang) {
                            opt.classList.add('selected');
                        }
                    });
                }

                // Toggle dropdown
                toggleBtn.addEventListener('click', function(e) {
                    e.stopPropagation();
                    dropdown.classList.toggle('show');
                    toggleBtn.classList.toggle('active');
                });

                // Close dropdown when clicking outside
                document.addEventListener('click', function() {
                    dropdown.classList.remove('show');
                    toggleBtn.classList.remove('active');
                });

                // Change language on option click
                langOptions.forEach(option => {
                    option.addEventListener('click', function(e) {
                        e.stopPropagation();
                        const lang = this.getAttribute('data-lang');

                        // Update UI
                        langText.textContent = lang.toUpperCase();
                        langOptions.forEach(opt => opt.classList.remove('selected'));
                        this.classList.add('selected');

                        // Close dropdown
                        dropdown.classList.remove('show');
                        toggleBtn.classList.remove('active');

                        // Change language
                        changeGoogleLanguage(lang);
                    });
                });
            });
        </script>
        <script type="text/javascript" src="https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>

        <style>
            /* Professional Language Selector */
            .language-selector-professional {
                position: relative;
                margin-left: 20px;
            }

            .language-btn-wrapper {
                position: relative;
            }

            .language-toggle-btn {
                display: flex;
                align-items: center;
                gap: 8px;
                background: #fff;
                border: 1px solid rgba(30, 78, 140, 0.2);
                padding: 9px 16px;
                border-radius: 8px;
                cursor: pointer;
                font-weight: 500;
                font-size: 14px;
                color: #1E4E8C;
                transition: all 0.3s ease;
            }

            .language-toggle-btn:hover {
                border-color: #1E4E8C;
            }

            .language-toggle-btn.active {
                background: #1E4E8C;
                color: #fff;
                border-color: #1E4E8C;
            }

            .globe-icon,
            .arrow-icon {
                stroke: #1E4E8C;
                transition: 0.3s;
            }

            .language-toggle-btn.active .globe-icon,
            .language-toggle-btn.active .arrow-icon {
                stroke: #fff;
            }

            .arrow-icon {
                transition: all 0.3s ease;
            }

            .language-toggle-btn.active .arrow-icon {
                transform: rotate(180deg);
            }

            .lang-text {
                font-weight: 600;
                min-width: 20px;
                text-align: center;
            }

            .language-dropdown {
                position: absolute;
                top: calc(100% + 8px);
                right: 0;
                background: #fff;
                border-radius: 10px;
                box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
                opacity: 0;
                visibility: hidden;
                transform: translateY(-10px);
                transition: all 0.3s ease;
                min-width: 180px;
                z-index: 1000;
                border: 1px solid rgba(30, 78, 140, 0.1);
                overflow: hidden;
            }

            .language-dropdown.show {
                opacity: 1;
                visibility: visible;
                transform: translateY(0);
            }

            .lang-option {
                display: flex;
                align-items: center;
                gap: 12px;
                padding: 12px 16px;
                cursor: pointer;
                border-left: 3px solid transparent;
                background: #fff;
                transition: all 0.2s ease;
            }

            .lang-option:hover {
                background: #f1f5f9;
                border-left-color: #1E4E8C;
            }

            .lang-option.selected {
                background: #e8f0f9;
                border-left-color: #1E4E8C;
            }

            .lang-flag {
                font-size: 20px;
                line-height: 1;
            }

            .lang-name {
                font-weight: 500;
                color: #1e293b;
                font-size: 14px;
            }

            /* Hide Google Translate default elements */
            .goog-te-banner-frame.skiptranslate {
                display: none !important;
            }

            body {
                top: 0px !important;
            }

            .goog-te-gadget {
                color: transparent !important;
            }

            .goog-te-gadget .goog-te-combo {
                display: none !important;
            }

            #google_translate_element {
                display: none !important;
            }

            /* Remove Google Translate top bar */
            .skiptranslate iframe {
                visibility: hidden !important;
                height: 0 !important;
            }

            @media(max-width:768px) {
                .language-selector-professional {
                    /* margin: 10px auto; */
                    display: flex;
                    justify-content: center;
                }

                .language-toggle-btn {
                    width: 100%;
                    justify-content: center;
                }

                .language-dropdown {
                    right: auto;
                    left: 50%;
                    transform: translateX(-50%) translateY(-10px);
                }

                .language-dropdown.show {
                    transform: translateX(-50%) translateY(0);
                }

                .vibrant-footer {
                    border-top-left-radius: 32px !important;
                    border-top-right-radius: 33px !important;
                }

                .footer-social-vibrant {
                    margin-bottom: 40px;
                }

                .mob_center_text {
                    text-align: center;
                }

                .footer-links {
                    margin-bottom: 30px;
                }

                .footer-services {
                    margin-bottom: 30px;
                }

                .menu-outer {
                    margin-top: 10%;
                }

                .mob_bottom {
                    margin-bottom: 15px;
                }


            }
        </style>

        <!-- header-lower -->
        <div class="header-lower">
            <div class="auto-container">
                <div class="outer-box">
                    <div class="logo-box">
                        <figure class="logo"><a href="index.php"><img src="img/parivar_logo.png" style="height: 13vh;margin-left: 80px;" alt=""></a></figure>
                    </div>
                    <div class="menu-area clearfix" id="mob_toggle">
                        <!--Mobile Navigation Toggler-->
                        <div class="mobile-nav-toggler">
                            <i class="icon-bar"></i>
                            <i class="icon-bar"></i>
                            <i class="icon-bar"></i>
                        </div>
                        <nav class="main-menu navbar-expand-md navbar-light">
                            <div class="collapse navbar-collapse show clearfix" id="navbarSupportedContent">
                                <ul class="navigation clearfix">
                                    <?php
                                    $current_page = basename($_SERVER['PHP_SELF'], ".php");
                                    ?>

                                    <li class="<?= $current_page == 'index' ? 'active' : '';  ?> mob_bottom"><a href="index.php">Home</a></li>

                                    <li class="dropdown <?= ($current_page == 'About_Hospital' || $current_page == 'About_Doctor') ? 'active' : ''; ?> mob_bottom">
                                        <a href="#">About Us</a>
                                        <ul>
                                            <li class="<?= $current_page == 'About_Hospital' ? 'active' : ''; ?>"><a href="About_Hospital.php">About Hospital</a></li>
                                            <li class="<?= $current_page == 'About_Doctor' ? 'active' : ''; ?>"><a href="About_Doctor.php">About Doctor</a></li>
                                        </ul>
                                    </li>

                                    <li class="dropdown <?= ($current_page == 'Departments' || $current_page == 'Departments') ? 'active' : ''; ?> mob_bottom">
                                        <a href="all_department.php">Departments</a>
                                        <ul>
                                            <li class="<?= $current_page == 'All Departments' ? 'active' : ''; ?>"><a href="all_department.php">All Departments</a></li>
                                            <li class="<?= $current_page == 'Surgery Department' ? 'active' : ''; ?>"><a href="Surgery_Department.php">Surgery Department</a></li>
                                            <li class="<?= $current_page == 'Pediatrics Department' ? 'active' : ''; ?>"><a href="Pediatrics_Department.php">Pediatrics Department</a></li>
                                            <li class="<?= $current_page == 'Dental Department' ? 'active' : ''; ?>"><a href="Dental_Department.php">Dental Department</a></li>
                                            <li class="<?= $current_page == 'Physician Department' ? 'active' : ''; ?>"><a href="Physician_Department.php">Physician Department</a></li>
                                            <li class="<?= $current_page == 'Orthopedic Department' ? 'active' : ''; ?>"><a href="Orthopedic_Department.php">Orthopedic Department</a></li>
                                            <li class="<?= $current_page == 'Gynecology Department' ? 'active' : ''; ?>"><a href="Gynecology_Department.php">Gynecology Department</a></li>
                                        </ul>
                                    </li>

                                    <li class="<?= $current_page == 'Event' ? 'active' : ''; ?> mob_bottom"><a href="Event.php">Events</a></li>
                                    <li class="<?= $current_page == 'Contact' ? 'active' : ''; ?> mob_bottom"><a href="Contact.php">Contact us</a></li>
                                </ul>
                            </div>
                        </nav>
                    </div>

                    <div class="btn-box desktop-btn d-none d-md-block">
                        <a href="#" class="theme-btn btn-one" style="background-color: #214D8C;"
                            data-bs-toggle="modal" data-bs-target="#appointmentModal">
                            <i class="fas fa-phone-alt"></i> Book Appointment
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!--sticky Header-->
        <div class="sticky-header">
            <div class="auto-container">
                <div class="outer-box">
                    <div class="logo-box">
                        <figure class="logo"><a href="index.php"><img src="img/parivar_logo.png" style="height: 10vh;" alt=""></a></figure>
                    </div>
                    <div class="menu-area clearfix">
                        <nav class="main-menu clearfix">
                            <!--Keep This Empty / Menu will come through Javascript-->
                        </nav>
                    </div>
                    <div class="nav-right">
                        <div class="btn-box">
                            <a href="#" class="theme-btn btn-one" style="background-color: #214D8C;"
                                data-bs-toggle="modal" data-bs-target="#appointmentModal">
                                <i class="fas fa-phone-alt"></i> Book Appointment
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>
    <!-- main-header end -->

    <style>
        /* Demo Button */
        .demo-btn {
            padding: 15px 40px;
            font-size: 18px;
            font-weight: 600;
            background: #fff;
            color: #2c3e50;
            border: none;
            border-radius: 50px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .demo-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.4);
        }

        /* Modal Backdrop */
        .modal-backdrop {
            background-color: rgba(0, 0, 0, 0.7);
        }

        /* Modal Content */
        .modal-content {
            border-radius: 20px;
            overflow: hidden;
            background: #ffffff;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.3);
            border: none;
        }

        /* Modal Header */
        .modal-header {
            padding: 30px 35px;
            border-bottom: 1px solid #e8ecef;
            background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
            color: #fff;
        }

        /* Close Button */
        .close-btn {
            background: rgba(255, 255, 255, 0.15);
            border: none;
            font-size: 24px;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
            line-height: 1;
        }

        .close-btn:hover {
            background: rgba(255, 255, 255, 0.25);
            transform: rotate(90deg);
        }

        /* Modal Title */
        .modal-title {
            font-size: 28px;
            font-weight: 700;
            margin: 0;
            color: white;
        }

        /* Modal Body */
        .modal-body {
            padding: 10px;
            background: #f8f9fa;
        }

        /* Department Cards Grid */
        .department-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
        }

        /* Department Card */
        .dept-card {
            position: relative;
            padding: 30px 25px;
            border-radius: 15px;
            text-align: center;
            background: #ffffff;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            border: 2px solid #e8ecef;
            transition: all 0.4s ease;
            cursor: pointer;
        }

        .dept-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
            border-color: #2c3e50;
        }

        /* Icon Container */
        .icon-wrapper {
            width: 70px;
            height: 70px;
            margin: 0 auto 20px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #214D8C;
            transition: all 0.3s ease;
        }

        .dept-card:hover .icon-wrapper {
            transform: scale(1.1) rotate(5deg);
        }

        /* Icons */
        .dept-icon {
            font-size: 32px;
            color: #ffffff;
        }

        /* Department Name */
        .dept-card h6 {
            font-size: 18px;
            margin-bottom: 15px;
            font-weight: 700;
            color: #2c3e50;
        }

        /* Phone Link */
        .dept-card a {
            font-size: 15px;
            color: #667eea;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s;
            padding: 8px 16px;
            border-radius: 25px;
            background: #f0f3ff;
        }

        .dept-card a:hover {
            background: #667eea;
            color: #ffffff !important;
            transform: scale(1.05);
        }

        .dept-card a i {
            font-size: 14px;
        }

        .mobile-menu .navigation li>a {
            color: black;
        }

        .mobile-menu .contact-info h4 {
            color: black;
        }

        .mobile-menu .menu-box {
            background: whitesmoke;
        }

        .mobile-menu .navigation li.dropdown .dropdown-btn {
            background: black;
        }

        .mobile-menu .contact-info ul li a {
            color: black;
        }

        .close-btn {

            background: #1E4E8C;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .department-cards {
               grid-template-columns: repeat(4, 1fr);
                gap: 15px;
            }

            /* .modal-body {
                padding: 30px 20px;
            } */

            .dept-card {
                padding: 25px 15px;
            }

            .icon-wrapper {
                width: 60px;
                height: 60px;
            }

            .dept-icon {
                font-size: 28px;
            }
        }

        @media (max-width: 480px) {
            .department-cards {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <!-- Mobile Menu  -->
    <div class="mobile-menu">
        <div class="menu-backdrop"></div>
        <div class="close-btn"><i class="fas fa-times"></i></div>

        <nav class="menu-box">
            <div class="nav-logo" style="background-color: white; border-bottom-left-radius: 30px; border-bottom-right-radius: 30px;">
                <!-- <center> -->
                <a href="index.php">
                    <img src="img/parivar_logo.png" style="width: 90px;" alt="" title="">
                </a>
                <!-- </center> -->
            </div>
            <div class="menu-outer"><!--Here Menu Will Come Automatically Via Javascript / Same Menu as in Header--></div>
            <div class="contact-info">
                <h4>Contact Info</h4>
                <ul>
                    <li><a href="https://maps.app.goo.gl/CfhvVUBfa2FsaGRKA" target="_blank"> <i class="fas fa-map-marker-alt"></i> &nbsp;Beside HP Petrol Pump,
                            Ghogha Road, from Shivaji Circle,
                            Bhavnagar, Gujarat 364002 </a></li>
                    <br>
                    <li><a href="tel:+91 9974981357"><i class="fas fa-phone-alt"></i> &nbsp;+91 9974981357</a></li>
                    <br>
                    <li><a href="mailto: parivarhealthcarehospital123@gmail.com"><i class="fas fa-envelope"></i> parivarhealthcarehospital123@gmail.com</a></li>
                </ul>
            </div>
            <!-- <div class="social-links">
                <ul class="clearfix">
                    <li><a href="https://www.facebook.com/share/1ARpQpWsoZ/" target="_blank"><i class="fab fa-facebook-f"></i></a></li>
                  
                    <li><a href="https://www.instagram.com/parivar_healthcare_hospital?igsh=MWhvZWp1OXhodTBvYw==" target="_blank"><i class="fab fa-instagram"></i></a></li>
                    <li><a href="https://youtube.com/@parivarhealthcarehospital?si=ylF_StKYy32qS-ZH" target="_blank"><i class="fab fa-youtube"></i></a></li>
                </ul>
            </div> -->
        </nav>
    </div><!-- End Mobile Menu -->


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>


    <style>
        .department-cards {
            display: grid;
            gap: 15px;
            grid-template-columns: repeat(1, 1fr);
            box-sizing: border-box;
            width: 100%;
            padding: 10px;
        }

        .dept-card {
            text-align: center;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 10px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
            width: 100%;
        }

        .icon-wrapper {
            font-size: 28px;
            margin-bottom: 8px;
        }

        .emergency-notice {
            background: #ffe5e5;
            border-left: 5px solid #ff4d4d;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 15px;
            color: #333;
        }

        .emergency-notice p {
            margin: 5px 0;
        }

        .emergency-notice i {
            color: #ff4d4d;
            margin-right: 5px;
        }


        /* Medium devices (tablets) */
        @media (min-width: 576px) {
            .department-cards {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        /* Larger devices */
        @media (min-width: 768px) {
            .department-cards {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        /* Fix mobile horizontal scroll */
        @media (max-width: 575px) {

            body,
            html {
                overflow-x: hidden !important;
            }

            .department-cards {
                /* grid-template-columns: repeat(2, 1fr) !important; */
                flex-wrap: wrap;
                padding: 10px;
            }

            .dept-card {
                width: 100%;
                margin: 0 auto;
            }
        }
    </style>

    <!-- Appointment Modal -->
    <div class="modal fade" id="appointmentModal" tabindex="-1" aria-labelledby="appointmentModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">

                <!-- Modal Header -->
                <div class="modal-header">
                    <h5 class="modal-title" id="appointmentModalLabel">Book Your Appointment</h5>
                    <button type="button" class="close-btn" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <!-- Modal Body -->
                <!-- Modal Body -->
                <div class="modal-body">
                    <!-- Notice Section -->
                    <!-- Highlighted Emergency Notice -->
                    <div class="emergency-notice text-center">
                        <div class="notice-icon">
                            <i class="fas fa-ambulance"></i>
                        </div>
                        <p class="notice-text">
                            <strong>24X7 ઈમરજન્સીમાં બતાવવા માટે એપોઈન્ટમેન્ટની જરૂર નથી.</strong>
                        </p>
                        <p class="notice-contact">
                            <a href="tel:02782571357" style="color: black; text-decoration: none;">
                                <i class="fas fa-phone-alt"></i> Landline: <strong>0278-2571357</strong>
                            </a>
                        </p>

                    </div>

                    <div class="department-cards">

                        <div class="dept-card">
                            <div class="icon-wrapper">
                                <i class="fas fa-user-md dept-icon"></i>
                            </div>
                            <h6>Physician</h6>
                            <a href="tel:+919974981357">
                                <i class="fas fa-phone-alt"></i> 9974981357
                            </a>
                        </div>

                        <div class="dept-card">
                            <div class="icon-wrapper">
                                <i class="fas fa-female dept-icon"></i>
                            </div>
                            <h6>Gynecology</h6>
                            <a href="tel:+916359226757">
                                <i class="fas fa-phone-alt"></i> 6359226757
                            </a>
                        </div>

                        <div class="dept-card">
                            <div class="icon-wrapper">
                                <i class="fas fa-baby dept-icon"></i>
                            </div>
                            <h6>Pediatrics</h6>
                            <a href="tel:+918460965757">
                                <i class="fas fa-phone-alt"></i> 8460965757
                            </a>
                        </div>

                        <div class="dept-card">
                            <div class="icon-wrapper">
                                <i class="fas fa-ambulance dept-icon"></i>
                            </div>
                            <h6>Emergency</h6>
                            <a href="tel:+919974981357">
                                <i class="fas fa-phone-alt"></i> 9974981357
                            </a>
                        </div>

                        <div class="dept-card">
                            <div class="icon-wrapper">
                                <i class="fas fa-bone dept-icon"></i>
                            </div>
                            <h6>Orthopedic</h6>
                            <a href="tel:+919974981357">
                                <i class="fas fa-phone-alt"></i> 9974981357
                            </a>
                        </div>

                        <div class="dept-card">
                            <div class="icon-wrapper">
                                <i class="fas fa-procedures dept-icon"></i>
                            </div>
                            <h6>Surgery</h6>
                            <a href="tel:+919106662665">
                                <i class="fas fa-phone-alt"></i> 9106662665
                            </a>
                        </div>

                        <div class="dept-card">
                            <div class="icon-wrapper">
                                <i class="fas fa-heartbeat dept-icon"></i>
                            </div>
                            <h6>Physiotherapy</h6>
                            <a href="tel:+919106662665">
                                <i class="fas fa-phone-alt"></i> 9106662665
                            </a>
                        </div>

                        <div class="dept-card">
                            <div class="icon-wrapper">
                                <i class="fas fa-tooth dept-icon"></i>
                            </div>
                            <h6>Dental</h6>
                            <a href="tel:+919106662665">
                                <i class="fas fa-phone-alt"></i> 9106662665
                            </a>
                        </div>


                    </div>
                </div>


            </div>
        </div>
    </div>




</body>

</html>