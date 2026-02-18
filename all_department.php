<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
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

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --primary: #FF5733;
            --secondary: #1256A3;
            --text-dark: #111;
            --text-light: #555;
            --bg: #eef3ff;
            --white: #ffffff;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: var(--bg);
        }

        /* GRID WRAPPER */
        .dept-section {
            max-width: 1400px;
            margin: 60px auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(330px, 1fr));
            gap: 40px;
            padding: 20px;
        }

        /* CARD */
        .dept-box {
            background: var(--white);
            border-radius: 22px;
            padding: 35px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 10px 35px rgba(0, 0, 0, 0.1);
            transition: .4s ease;
        }

        .dept-box:hover {
            transform: translateY(-10px);
            box-shadow: 0 22px 45px rgba(0, 0, 0, 0.15);
        }

        .dept-logo {
            width: 90px;
            height: 90px;
            background: var(--secondary);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            color: white;
            margin-bottom: 20px;
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.15);
        }

        .dept-box h2 {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--text-dark);
        }

        .dept-box p {
            color: var(--text-light);
            margin-top: 10px;
            line-height: 1.6;
        }

        .dept-services {
            margin-top: 20px;
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .dept-services span {
            background: var(--bg);
            padding: 10px 15px;
            border-radius: 10px;
            font-size: .9rem;
            font-weight: 600;
            border-left: 4px solid var(--primary);
            transition: .3s ease;
        }

        .dept-services span:hover {
            background: var(--primary);
            color: white;
            border-color: var(--secondary);
        }

        .dept-btn {
            display: inline-block;
            margin-top: 25px;
            background: var(--primary);
            color: white;
            padding: 14px 26px;
            border-radius: 12px;
            font-weight: 600;
            text-decoration: none;
            transition: .3s ease;
        }

        .dept-btn:hover {
            background: var(--secondary);
        }

        /* RESPONSIVE FIXES */
        @media (max-width: 768px) {
            .dept-box {
                padding: 20px;
            }

            .dept-logo {
                width: 70px;
                height: 70px;
                font-size: 1.8rem;
            }

            .dept-box h2 {
                font-size: 1.3rem;
            }
        }

        @media (max-width: 480px) {
            .dept-section {
                padding: 10px;
                gap: 20px;
            }

            .dept-box {
                padding: 18px;
            }

            .dept-btn {
                width: 100%;
                text-align: center;
                padding: 14px;
            }
        }
    </style>


</head>

<body>

    <?php

    include 'nav.php'; // Include the navigation
    ?>






    <!-- Page Title -->
    <section class="page-title">
        <div class="bg-layer" style="background-image: url(assets/images/background/back4.png);"></div>
        <div class="auto-container">
            <div class="content-box">
                <h1>All Departments</h1>
                <ul class="bread-crumb clearfix">
                    <li><a href="index.php">Home</a></li>
                    <li>All Departments</li>
                </ul>
            </div>
        </div>
    </section>
    <!-- End Page Title -->


    <section class="dept-section">

        <!-- Surgery -->
        <div class="dept-box">
            <div class="dept-logo"><i class="fas fa-stethoscope"></i></div>
            <h2>Surgery</h2>
            <p>Advanced surgical facilities using the latest minimally invasive technologies.</p>

            <div class="dept-services">
                <span>General Surgery</span>
                <span>Laparoscopic</span>
                <span>Trauma Care</span>
                <span>Minor Procedures</span>
            </div>

            <a href="Surgery_Department.php" class="dept-btn">Read More</a>
        </div>

        <!-- Pediatrics -->
        <div class="dept-box">
            <div class="dept-logo"><i class="fas fa-baby"></i></div>
            <h2>Pediatrics</h2>
            <p>Complete medical care for infants, toddlers, and growing children.</p>

            <div class="dept-services">
                <span>Newborn Care</span>
                <span>Vaccination</span>
                <span>Child Emergencies</span>
            </div>

            <a href="Pediatrics_Department.php" class="dept-btn">Read More</a>
        </div>

        <!-- Dental -->
        <div class="dept-box">
            <div class="dept-logo"><i class="fas fa-tooth"></i></div>
            <h2>Dental</h2>
            <p>Modern dental care including preventive, cosmetic, and surgical treatments.</p>

            <div class="dept-services">
                <span>Root Canal</span>
                <span>Braces</span>
                <span>Whitening</span>
                <span>Cosmetic Dental</span>
            </div>

            <a href="Dental_Department.php" class="dept-btn">Read More</a>
        </div>

        <!-- Orthopedics -->
        <div class="dept-box">
            <div class="dept-logo"><i class="fas fa-bone"></i></div>
            <h2>Orthopedics</h2>
            <p>Specialized in bone, joint, and spine treatments with modern orthopedic solutions.</p>

            <div class="dept-services">
                <span>Joint Pain</span>
                <span>Sports Injury</span>
                <span>Fracture</span>
                <span>Arthroscopy</span>
            </div>

            <a href="Orthopedic_Department.php" class="dept-btn">Read More</a>

            <!-- <a href="Orthopedic_Department.php" class="btn-more">Explore</a> -->
        </div>

        <!-- Physician -->
        <div class="dept-box">
            <div class="dept-logo"><i class="fas fa-user-md"></i></div>
            <h2>Physician</h2>
            <p>Comprehensive medical care including diagnosis, treatment, and preventive health services.</p>

            <div class="dept-services">
                <span>General Medicine</span>
                <span>Diabetes Care</span>
                <span>Blood Pressure</span>
                <span>Fever & Infections</span>
            </div>

            <a href="Physician_Department.php" class="dept-btn">Read More</a>
        </div>

        <!-- Gynecology -->
        <div class="dept-box">
            <div class="dept-logo"><i class="fas fa-female"></i></div>
            <h2>Gynecology</h2>
            <p>Comprehensive women’s healthcare including pregnancy, fertility, and reproductive health services.</p>


            <div class="dept-services">
                <span>Pregnancy Care</span>
                <span>Menstrual Issues</span>
                <span>Infertility</span>
                <span>Women's Health</span>
            </div>

            <a href="Gynecology_Department.php" class="dept-btn">Read More</a>
        </div>

    </section>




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

</body>

</html>