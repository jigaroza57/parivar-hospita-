
<!DOCTYPE html>
<html lang="en">

<!-- Mirrored from azim.commonsupport.com/Optcare/contact.html by HTTrack Website Copier/3.x [XR&CO'2014], Fri, 08 Nov 2024 05:44:43 GMT -->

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
    <link href="assets/css/nice-select.css" rel="stylesheet">
    <link href="assets/css/jquery-ui.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
    <link href="assets/css/responsive.css" rel="stylesheet">


    <style>
        .form-inner {
            background: rgba(255, 255, 255, 0.8);
            /* Transparent white background */
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
            /* Box shadow for depth */
            backdrop-filter: blur(10px);
            /* Background blur effect */
            border-radius: 10px;
            /* Rounded corners */
            padding: 30px;
            transition: all 0.3s ease;
        }

        /* Success & Error Box */
        .success-box,
        .error-box {
            max-width: 450px;
            margin: 20px auto;
            padding: 25px;
            border-radius: 25px;
            /* Curved Box */
            text-align: center;
            box-shadow: 0px 6px 18px rgba(0, 0, 0, 0.15);
            animation: fadeIn 0.8s ease-in-out;
            font-family: 'Poppins', sans-serif;
            position: relative;
            overflow: hidden;
        }

        /* Add Curved Side Lines */
        .success-box::before,
        .success-box::after,
        .error-box::before,
        .error-box::after {
            content: "";
            position: absolute;
            top: 10px;
            bottom: 10px;
            width: 6px;
            border-radius: 20px;
        }

        .success-box::before,
        .success-box::after {
            background: linear-gradient(to bottom, #1786CB, #1786CB);
            /* Darker Blue Gradient */
        }

        .error-box::before,
        .error-box::after {
            background: linear-gradient(to bottom, #B71C1C, #E53935);
            /* Darker Red Gradient */
        }

        .success-box::before,
        .error-box::before {
            left: 10px;
        }

        .success-box::after,
        .error-box::after {
            right: 10px;
        }

        /* Success Box - Darker Blue */
        .success-box {
            background-color: #BBDEFB;
            /* Slightly Darker Blue */
            color: #0D47A1;
            /* Deep Blue */
        }

        /* Error Box - Darker Red */
        .error-box {
            background-color: #FFCDD2;
            /* Slightly Darker Red */
            color: #B71C1C;
            /* Deep Red */
        }

        /* Icon Styling */
        .icon-container {
            font-size: 50px;
            margin-bottom: 10px;
        }

        /* Icon Colors */
        .success-box i {
            color: #0D47A1;
            /* Dark Blue */
        }

        .error-box i {
            color: #B71C1C;
            /* Dark Red */
        }

        /* Fade-In Animation */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .form-inner:hover {
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.3);
            /* Increase shadow on hover */
        }

        .form-inner h2 {
            font-size: 28px;
            font-weight: bold;
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }

        input,
        textarea {
            width: 100%;
            padding: 12px;
            border-radius: 6px;
            border: 1px solid #ddd;
            background: #fff;
            box-shadow: inset 0 2px 5px rgba(0, 0, 0, 0.05);
            transition: border-color 0.3s ease;
        }

        input:focus,
        textarea:focus {
            border-color: #19AC5C;
            /* Highlight border on focus */
        }

        textarea {
            min-height: 120px;
        }

        .theme-btn {
            background-color: #19AC5C;
            /* Button color */
            border: none;
            padding: 12px 25px;
            border-radius: 6px;
            color: white;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .theme-btn:hover {
            background-color: #13562B;
            /* Darker on hover */
        }

        @media (max-width: 768px) {
            .form-inner {
                padding: 20px;
            }

            input,
            textarea {
                padding: 10px;
            }

            .theme-btn {
                width: 100%;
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
                    <h1>Contact Us</h1>
                    <ul class="bread-crumb clearfix">
                        <li><a href="index.php">Home</a></li>
                        <li>Contact Us</li>
                    </ul>
                </div>
            </div>
        </section>
        <!-- End Page Title -->


        <!-- contact-info-section -->
        <section class="contact-info-section centred">
            <div class="auto-container">
                <div class="row clearfix">
                    <div class="col-lg-4 col-md-6 col-sm-12 info-column">
                        <div class="single-item">
                            <div class="icon-box"><i class="icon-57"></i></div>
                            <h3> Location</h3>
                            <a href="https://maps.app.goo.gl/CfhvVUBfa2FsaGRKA" target="_blank">

                                <p>Beside HP Petrol Pump,
                                        Ghogha Road, from Shivaji Circle,
                                        Bhavnagar, Gujarat 364002</p>
                            </a>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-sm-12 info-column">
                        <div class="single-item">
                            <div class="icon-box"><i class="icon-58"></i></div>
                            <h3> Email</h3>
                            <p><a href="mailto:parivarhealthcarehospital123@gmail.com">parivarhealthcarehospital123@gmail.com</a></p>
                            <br>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-sm-12 info-column">
                        <div class="single-item">
                            <div class="icon-box"><i class="icon-59"></i></div>
                            <h3>Contact Us</h3>
                            <p><a href="tel: +91 +91 9974981357"> +91 9974981357</a></p>
                            <br>

                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- contact-info-section end -->


        <!-- contact-style-two -->
        <section class="contact-style-two p_relative">
            <div class="pattern-layer">
                <div class="pattern-1" style="background-image: url(assets/images/shape/shape-55.png);"></div>
                <div class="pattern-2" style="background-image: url(assets/images/shape/shape-56.png);"></div>
            </div>

            <div class="auto-container">
                <div class="row clearfix">
                    <div class="col-lg-8 col-md-12 col-sm-12 big-column offset-lg-2">
                        <div class="form-inner">
                            <h2>Leave a Comment</h2>
                            <form method="post">
                                <div class="row clearfix">
                                    <div class="col-lg-6 col-md-6 col-sm-12 form-group">
                                        <input type="text" name="username" placeholder="Your Name" required="">
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-12 form-group">
                                        <input type="email" name="email" placeholder="Your email" required="">
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-12 form-group">
                                        <input type="text" name="phone" required="" placeholder="Phone">
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-12 form-group">
                                        <input type="text" name="subject" required="" placeholder="Subject">
                                    </div>
                                    <div class="col-lg-12 col-md-12 col-sm-12 form-group">
                                        <textarea name="message" placeholder="Message"></textarea>
                                    </div>
                                    <div class="col-lg-12 col-md-12 col-sm-12 form-group message-btn mr-0 centred" >
                                        <button class="theme-btn btn-one" style="background: #214D8C;" type="submit" name="submit-form">Submit Now</button>
                                    </div>
                                </div>
                            </form>
                            
                     
                        </div>
                    </div>
                </div>
            </div>


        </section>
        <!-- contact-style-two end -->

        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3706.667134811313!2d72.21014487478759!3d21.71564746383356!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x395f59885dd93555%3A0x9ced590778b68b34!2sParivar%20Healthcare%20Hospital-%20Trusted%20Multispeciality%20Care%20in%20Bhavnagar!5e0!3m2!1sen!2sin!4v1764400984084!5m2!1sen!2sin" width="100%" height="500" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>

        <!-- <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3705.6735833838025!2d72.1596055747886!3d21.75417676246956!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x395f5b042f169b6b%3A0x8b311fd52e81664b!2sParivar%20General%20Hospital!5e0!3m2!1sen!2sin!4v1763368520638!5m2!1sen!2sin" width="100%" height="500" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe> -->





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
    <script src="assets/js/product-filter.js"></script>
    <script src="assets/js/jquery.bootstrap-touchspin.js"></script>

    <!-- map script -->
    <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyA-CE0deH3Jhj6GN4YvdCFZS7DpbXexzGU"></script>
    <script src="assets/js/gmaps.js"></script>
    <script src="assets/js/map-helper.js"></script>

    <!-- main-js -->
    <script src="assets/js/script.js"></script>

</body><!-- End of .page_wrapper -->

<!-- Mirrored from azim.commonsupport.com/Optcare/contact.html by HTTrack Website Copier/3.x [XR&CO'2014], Fri, 08 Nov 2024 05:44:44 GMT -->

</html>