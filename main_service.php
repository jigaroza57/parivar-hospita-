<?php
include 'admin/connection.php';
?>
<?php


$query = "SELECT id, image, main_english_name, main_gujarati_name, highlight FROM tbl_main_service ORDER BY id DESC";

$result = mysqli_query($con, $query);

?>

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




</head>


<!-- page wrapper -->

<body>

    <div class="boxed_wrapper">



        <?php

        include 'nav.php'; // Include the navigation
        ?>






        <!-- Page Title -->
        <section class="page-title">
            <div class="bg-layer" style="background-image: url(assets/images/background/page-title.jpg);"></div>
            <div class="auto-container">
                <div class="content-box">
                    <h1>Services</h1>
                    <ul class="bread-crumb clearfix">
                        <li><a href="index">Home</a></li>
                        <li>Services</li>
                    </ul>
                </div>
            </div>
        </section>
        <!-- End Page Title -->




        <!-- service-style-two -->
        <section class="service-style-two about-page p_relative">
            <div class="pattern-layer">
                <div class="pattern-1 p_absolute l_20 b_20" style="background-image: url(assets/images/shape/shape-18.png);"></div>
                <div class="pattern-2 p_absolute t_20 r_20" style="background-image: url(assets/images/shape/shape-19.png);"></div>
            </div>
            <div class="auto-container">
                <div class="sec-title centred mb_50">
                    <span class="sub-title">Our Services</span>
                    <h2>A Global Leader, Treatment <br />of eye Disease</h2>
                </div>
                <div class="row clearfix">
                    <?php

                    while ($row = mysqli_fetch_assoc($result)) {
                        $id = $row['id'];
                        $imagePath = "admin/uploads/" . $row['image'];

                    ?>
                        <div class="col-lg-4 col-md-6 col-sm-12 service-block mt-4">
                            <div class="service-block-one wow fadeInUp animated" data-wow-delay="00ms" data-wow-duration="1500ms">
                                <div class="inner-box">
                                    <figure class="image-box">
                                        <img src="<?php echo $imagePath; ?>" style="width: 100%; height: 220px;" alt="Service Image">
                                    </figure>

                                    <div class="lower-content">
                                        <div class="icon-box"><i class="icon-17"></i></div>
                                        <a href="Service.php?main_service_id=<?php echo $row['id']; ?>" style="text-decoration: none;">
                                            <h4 style="margin-bottom: 7px;"><?php echo $row['main_english_name']; ?></h4>
                                            <h5>(<?php echo $row['main_gujarati_name']; ?>)</h5>
                                        </a>

                                        <p class="p_relative d_block mt-3 ">
                                            <?php echo $row['highlight'] ?>




                                        </p>


                                        <a href="Service.php?main_service_id=<?php echo $row['id']; ?>">Read More</a>

                                        <!-- <div class="link p_relative d_block"><a href="surgical-procedures.html">Read More</a></div> -->
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            </div>
        </section>
        <!-- service-style-two end -->

        <!-- <script>
            document.querySelectorAll('.read-more-toggle').forEach(function(toggle) {
                toggle.addEventListener('click', function(e) {
                    e.preventDefault();

                    let content = toggle.previousElementSibling; // The paragraph with the content
                    if (content.style.webkitLineClamp === 'none') {
                        // Collapse the content
                        content.style.webkitLineClamp = '3';
                        toggle.textContent = 'Read More';
                    } else {
                        // Expand the content
                        content.style.webkitLineClamp = 'none';
                        toggle.textContent = 'Read Less';
                    }
                });
            });
        </script> -->
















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