<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Parivar Healthcare Hospital</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <style>
        a:hover {
            color: #F17732 !important;
            text-decoration: none;
        }

        .social-links a:hover {
            color: white !important;
        }

        h3::before {
            content: '';
            width: 60px;
            height: 4px;
            /* background-color: #F17732; */
            position: absolute;
            bottom: -10px;
            left: 0;
        }

        .mob_only {
            display: none;
        }

        @media only screen and (max-width: 915px) {


            .mob_only {
                display: block !important;
            }

            .scroll-top.open {
                bottom: 92px;
            }

            .scroll-top {
                width: 50px;
                height: 50px;
                line-height: 50px;
                position: fixed;
                bottom: 105%;
                right: 13px;
                font-size: 24px;
                z-index: 99;
                color: #ffffff;
                text-align: center;
                cursor: pointer;
                transition: 1s ease;
                border-radius: 50%;
            }
        }
    </style>

</head>

<body>

    <footer class="vibrant-footer" style="border-top-left-radius: 10%; border-top-right-radius: 10%;">
        <div class="footer-top">
            <div class="container">
                <div class="footer-grid row">

                    <div class="col-lg-3">

                        <div class="footer-about" style="text-align: center;">
                            <a href="index.html" class="footer-logo">
                                <img src="parivar_img/logo_bg.png" style="text-align: center;" alt="Parivar Healthcare Hospital">
                            </a>
                            <p>Parivar Healthcare Hospital is a leading healthcare provider dedicated to delivering advanced medical care, trusted treatments, and compassionate patient experiences.</p>
                            <div class="footer-social-vibrant">
                                <a href="https://www.facebook.com/share/1ARpQpWsoZ/" target="_blank" title="Facebook"><i class="fab fa-facebook-f"></i></a>
                                <a href="https://www.instagram.com/parivar_healthcare_hospital?igsh=MWhvZWp1OXhodTBvYw==" target="_blank" title="Instagram"><i class="fab fa-instagram"></i></a>
                                <a href="https://youtube.com/@parivarhealthcarehospital?si=ylF_StKYy32qS-ZH" target="_blank" title="YouTube"><i class="fab fa-youtube"></i></a>
                            </div>
                        </div>

                    </div>

                    <div class="col-lg-1"></div>

                    <div class="col-lg-2">

                        <div class="footer-nav-container">
                            <div class="footer-links">
                                <h3 class="mob_center_text" style="font-weight: bold;"><b> Quick Links </b></h3>
                                <ul>
                                    <li><a href="index.php">Home</a></li>
                                    <li><a href="About_Doctor.php">About Doctor</a></li>
                                    <li><a href="About_Hospital.php">About Hospital</a></li>
                                    <!-- <li><a href="Service.html">Services</a></li> -->
                                    <li><a href="Event.php">Event</a></li>
                                    <li><a href="Contact.php">Contact Us</a></li>
                                </ul>
                            </div>
                        </div>

                    </div>

                    <div class="col-lg-3">

                        <div class="footer-services">
                            <h3 class="mob_center_text"><b> Department </b></h3>
                            <ul>
                                <li><a href="Surgery_Department.php">Surgery Department</a></li>
                                <li><a href="Pediatrics_Department.php">Pediatrics Department</a></li>
                                <li><a href="Dental_Department.php">Dental Department</a></li>
                                <li><a href="Physician_Department.php">Physician Department</a></li>
                                <li><a href="Orthopedic_Department.php">Orthopedic Department</a></li>
                                <li><a href="Gynecology_Department.php">Gynecology Department</a></li>

                            </ul>
                        </div>

                    </div>

                    <div class="col-lg-3">

                        <div class="footer-contact">
                            <h3 class="mob_center_text"><b> Get In Touch </b></h3>
                            <ul class="contact-list">
                                <li><i class="fas fa-map-marker-alt"></i><a target="_blank" href="https://maps.app.goo.gl/CfhvVUBfa2FsaGRKA"> <span>Beside HP Petrol Pump,
                                        Ghogha Road, from Shivaji Circle,
                                        Bhavnagar, Gujarat 364002</span></a></li>
                                <li><i class="fas fa-phone-alt"></i> <a href="tel:+919974981357">+91 9974981357</a></li>
                                <li><i class="fas fa-envelope"></i> <a href="mailto:parivargeneralhospital@gmail.com">parivarhealthcarehospital@gmail.com</a></li>
                            </ul>
                        </div>

                        

                    </div>

                </div>
            </div>
        </div>

        <div class="footer-bottom">
            <div class="container">
                <p>Copyright © <?php echo date('Y'); ?> The Parivar Healthcare Hospital | Designed By <a href="https://www.apexsoftwarehouse.com/" target="_blank">Apex Software House</a></p>
            </div>
        </div>
    </footer>

    <style>
        /* --- Vibrant Light Footer Styling --- */
        :root {
            --primary-blue: #1E4E8E;
            --secondary-orange: #F85B10;
            --light-bg: #f8f9fa;
            --text-color: #495057;
            --heading-font: 'Poppins', sans-serif;
            --body-font: 'Roboto', sans-serif;
        }

        .vibrant-footer {
            background-color: var(--light-bg);
            color: var(--text-color);
            font-family: var(--body-font);
            border-top: 5px solid var(--secondary-orange);
            /* A vibrant line at the top */
        }

        .vibrant-footer a {
            color: var(--primary-blue);
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .vibrant-footer a:hover {
            color: var(--secondary-orange);
        }

        .footer-top {
            padding: 60px 0;
        }

        .footer-grid {
            /* display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 30px; */
        }

        /* --- Brand & Motto Section --- */
        .footer-about .footer-logo img {
            height: 100px;
            margin-bottom: 20px;
        }

        .footer-about p {
            font-size: 15px;
            line-height: 1.7;
            color: #6c757d;
        }

        /* --- Social Icons --- */
        .footer-social-vibrant {
            margin-top: 20px;
        }

        .footer-social-vibrant a {
            width: 40px;
            height: 40px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background-color: var(--primary-blue);
            color: #fff;
            border-radius: 50%;
            margin-right: 12px;
            font-size: 18px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            animation: pulse 2s infinite ease-in-out;
            /* Subtle animation for creativity */
        }

        .footer-social-vibrant a:hover {
            background-color: var(--secondary-orange);
            transform: translateY(-5px) rotate(5deg);
            box-shadow: 0 8px 15px rgba(248, 91, 16, 0.4);
            color: white !important;
        }



        /* --- Link Sections --- */
        .footer-links h3,
        .footer-services h3,
        .footer-contact h3 {
            font-family: var(--heading-font);
            font-size: 20px;
            font-weight: 700;
            color: var(--primary-blue);
            margin-bottom: 20px;
            position: relative;
            padding-bottom: 10px;
        }

        .footer-links h3::after,
        .footer-services h3::after,
        .footer-contact h3::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: 0;
            width: 50px;
            height: 3px;
            background-color: var(--secondary-orange);
            border-radius: 5px;
        }

        .footer-links ul,
        .footer-services ul,
        .footer-contact ul {
            list-style: none;
            padding: 0;
        }

        .footer-links ul li,
        .footer-services ul li,
        .footer-contact ul li {
            margin-bottom: 10px;
        }

        .footer-links ul li a,
        .footer-services ul li a {
            display: flex;
            align-items: center;
            padding: 5px 0;
            font-size: 16px;
            position: relative;
            left: 0;
            transition: all 0.3s ease;
            font-weight: 700;
        }

        .footer-links ul li a:hover,
        .footer-services ul li a:hover {
            color: var(--secondary-orange);
            left: 5px;
            /* Subtle slide-in effect */
        }

        /* --- Contact Section --- */
        .footer-contact .contact-list li {
            display: flex;
            align-items: flex-start;
            gap: 10px;
        }

        .footer-contact .contact-list i {
            color: var(--secondary-orange);
            font-size: 16px;
            flex-shrink: 0;
            margin-top: 3px;
        }

        .footer-contact .contact-list a {
            display: block;
        }

        /* --- Footer Bottom --- */
        .footer-bottom {
            background-color: #f1f1f1;
            padding: 20px 0;
            text-align: center;
            font-size: 14px;
            color: #666;
        }

        .footer-bottom a {
            color: var(--primary-blue);
            font-weight: 500;
        }

        .footer-bottom a:hover {
            color: var(--secondary-orange);
        }

        /* --- Animations --- */
        @keyframes pulse {
            0% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.05);
            }

            100% {
                transform: scale(1);
            }
        }

        /* --- Responsive Design --- */
        @media (max-width: 992px) {
            /* .footer-grid {
                grid-template-columns: repeat(2, 1fr);
            } */
        }

        @media (max-width: 768px) {
            /* .footer-grid {
                grid-template-columns: 1fr;
                text-align: center;
            } */

            .footer-links h3::after,
            .footer-services h3::after,
            .footer-contact h3::after {
                left: 50%;
                transform: translateX(-50%);
            }

            .footer-links ul li a,
            .footer-services ul li a {
                justify-content: center;
                padding: 5px 0;
            }

            .footer-links ul li a:hover,
            .footer-services ul li a:hover {
                left: 0;
                /* Remove side shift on mobile */
            }

            .footer-contact .contact-list li {
                justify-content: center;
            }
        }
    </style>


    <!-- <div class="btn-box d-none d-md-block">
        <a href="#" class="theme-btn btn-one" style="background-color: darkblue;"
            data-bs-toggle="modal" data-bs-target="#appointmentModal">
            <i class="fas fa-phone-alt"></i> Book Appointment
        </a>

    </div> -->

    <style>
        
        /* ===========================
   Desktop / Mobile Visibility
   =========================== */

        /* Hide mobile floating btn on desktop */
        .mob_only {
            display: none;
        }

        /* Desktop button visible only for md+ */
        .desktop-btn {
            display: block;
        }

        /* ========== MOBILE VIEW (max-width: 767px) ========== */
        @media (max-width: 767px) {

            /* Hide Desktop Button */
            .desktop-btn {
                display: none !important;
            }

            /* Show Mobile Floating Button */
            .mob_only {
                display: block !important;
                position: fixed;
                bottom: 22px;
                right: 15px;
                z-index: 9999;
            }

            /* Floating Button Style */
            .mobile-float-btn {
                width: 44px;
                height: 44px;
                background-color: #1786CB;
                border-radius: 50%;
                display: flex;
                justify-content: center;
                align-items: center;
                box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
            }

            /* Your rotate-heading adjustment */
            .rotate-heading {
                left: 0;
                right: 0;
                bottom: 0;
                top: auto;
                justify-content: center;
                transform: rotate(0deg);
                border-radius: 0;
                padding: 15px;
                font-size: 16px;
            }
        }
    </style>

    <!-- Fixed Button on Mobile -->
    <!-- Floating Rotate Button (BOOK APPOINTMENT) -->
    <!-- Floating Rotate Button (Mobile Only) -->
    <a href="#" data-bs-toggle="modal" data-bs-target="#appointmentModal" class="d-block d-md-none">
        <h3 class="rotate-heading" style="letter-spacing: 2px;">
            <i class="icon fas fa-phone-alt mx-3"></i>
            &nbsp;&nbsp; BOOK APPOINTMENT
        </h3>
    </a>


    <style>
        /* Floating Rotated Button (Desktop Default) */
        .rotate-heading {
            position: fixed;
            right: -150px;
            top: 50%;
            transform: rotate(-90deg);
            background: #204D90;
            color: white;
            border: 2px solid #204D90;
            border-top-left-radius: 30px;
            border-top-right-radius: 30px;
            padding: 12px 15px;
            font-size: 18px;
            z-index: 9999;
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.3);
            display: flex;
            align-items: center;
            font-family: 'Segoe UI', sans-serif;
            cursor: pointer;
            transition: all 0.4s ease;
        }

        .rotate-heading:hover {
            background: #05101eff;
            color: #273853;
        }

        .rotate-heading .icon {
            font-size: 20px;
        }

        /* ================================
   📱 MOBILE VIEW ONLY
   Make it full-width bottom bar
   ================================ */
        @media (max-width: 767px) {
            .rotate-heading {
                left: 0;
                right: 0;
                bottom: 0;
                top: auto;
                justify-content: center;
                transform: rotate(0deg);
                /* No rotation */
                width: 100%;
                padding: 15px;
                font-size: 16px;
                border-radius: 0;
            }
        }

        .modal {
            z-index: 999999;
        }
    </style>
    <!-- main-footer end -->



    <!-- scroll to top -->
    <button class="scroll-top scroll-to-target" data-target="html">
        <i class="fal fa-long-arrow-up"></i>
    </button>
</body>

</html>