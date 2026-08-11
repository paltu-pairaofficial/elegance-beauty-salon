<?php

include "db.php";

$result = mysqli_query($conn, "SELECT * FROM settings WHERE id=1");

if (!$result) {
    die("Settings query failed: " . mysqli_error($conn));
}

$settings = mysqli_fetch_assoc($result);

if (!$settings) {
    die("No settings found. Check whether settings table contains id=1.");
}

?>

<!doctype html>
<html lang="en">

<head>

    <meta charset="utf-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>
        <?php echo htmlspecialchars($settings["salon_name"]); ?>
    </title>

    <!-- Bootstrap CSS -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"
        rel="stylesheet">


    <style>

        :root {
            --pink: #e91e63;
            --dark: #111111;
            --light-pink: #fff0f6;
            --text: #333333;
        }


        body {
            font-family: Arial, Helvetica, sans-serif;
            color: var(--text);
            background: #ffffff;
        }


        /* ================= NAVBAR ================= */

        .navbar {
            background: #ffffff;
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.08);
        }


        .navbar-brand {
            font-weight: 800;
            color: var(--pink) !important;
            font-size: 26px;
        }


        .navbar-brand img {
            width: 55px;
            height: 55px;
            object-fit: cover;
            border: 2px solid var(--pink);
        }


        .nav-link {
            color: #222 !important;
            font-weight: 600;
            margin-left: 12px;
        }


        .nav-link:hover,
        .nav-link.active {
            color: var(--pink) !important;
        }


        /* ================= HERO ================= */

        .hero-slide {
            min-height: 530px;
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;

            display: flex;
            align-items: center;

            color: white;
            text-align: center;

            position: relative;
        }


        .hero-slide::before {
            content: "";
            position: absolute;
            inset: 0;

            background: rgba(0, 0, 0, .45);
        }


        .hero-slide .container {
            position: relative;
            z-index: 2;
        }


        .hero-slide h1 {
            font-size: clamp(30px, 7vw, 82px);
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
        }


        .hero-slide p {
            font-size: 22px;
            max-width: 760px;
            margin: auto;
        }


        .carousel-control-prev,
        .carousel-control-next {
            z-index: 3;
        }


        /* ================= BUTTON ================= */

        .btn-pink {
            background: var(--pink);
            color: #fff;

            border-radius: 30px;

            padding: 12px 28px;

            font-weight: 700;

            border: 2px solid var(--pink);
        }


        .btn-pink:hover {
            background: #c2185b;
            border-color: #c2185b;
            color: #fff;
        }


        /* ================= SECTION TITLE ================= */

        .section-title {
            color: var(--pink);

            font-weight: 900;

            text-transform: uppercase;

            letter-spacing: .5px;
        }


        /* ================= SERVICE CARDS ================= */

        .treatment-card {
            border: 0;

            border-radius: 0;

            overflow: hidden;

            background: #fff;

            box-shadow: 0 7px 24px rgba(0, 0, 0, .10);

            height: 100%;

            transition: .3s;
        }


        .treatment-card:hover {
            transform: translateY(-8px);
        }


        .treatment-card img {
            height: 230px;

            width: 100%;

            object-fit: cover;
        }


        .treatment-card h4 {
            color: var(--pink);

            font-weight: 800;
        }


        /* ================= ABOUT ================= */

        .about-section {
            background: var(--light-pink);
        }


        /* ================= CONTACT BOX ================= */

        .contact-box {
            background: #fff;

            box-shadow: 0 5px 25px rgba(0, 0, 0, .09);

            padding: 30px;

            height: 100%;
        }


        .contact-icon {
            width: 42px;
            height: 42px;

            background: var(--pink);

            color: #fff;

            border-radius: 50%;

            display: inline-flex;

            align-items: center;

            justify-content: center;

            margin-right: 12px;

            flex-shrink: 0;
        }


        /* ================= FOOTER ================= */

        .footer {
            background: #111;

            color: #ddd;
        }


        .footer a {
            color: #ddd;

            text-decoration: none;
        }


        .footer a:hover {
            color: var(--pink);
        }


        .social-icon {
            width: 38px;
            height: 38px;

            border-radius: 50%;

            border: 1px solid #555;

            display: inline-flex;

            align-items: center;

            justify-content: center;

            margin: 0 4px;
        }


        .social-icon:hover {
            background: var(--pink);

            border-color: var(--pink);

            color: white !important;
        }


        /* ================= MOBILE ================= */

        @media (max-width: 768px) {

            .navbar-brand {
                font-size: 21px;
            }


            .navbar-brand img {
                width: 48px;
                height: 48px;
            }


            .hero-slide {
                min-height: 500px;
            }


            .hero-slide h1 {
                font-size: 42px;
            }


            .hero-slide p {
                font-size: 18px;
            }

        }


.navbar-brand {
    text-decoration: none !important;
}

.navbar-brand img {
    border: none;
     width: 150px;
    height: 70px;
}
    </style>

</head>


<body>


<!-- =====================================================
     NAVBAR
===================================================== -->

<nav class="navbar navbar-expand-lg sticky-top">

    <div class="container">


        <!-- LOGO -->

        <a
    class="navbar-brand d-flex align-items-center"
    href="beauty_salon.php"
   >


    <?php if (!empty($settings["logo"])) { ?>

        <img
            src="uploads/<?php echo htmlspecialchars($settings["logo"]); ?>"
            class="me-2"
         
            alt="<?php echo htmlspecialchars($settings["salon_name"]); ?> Logo">

    <?php } ?>

    <span>
        <?php echo htmlspecialchars($settings["salon_name"]); ?>
    </span>

</a>


        <!-- MOBILE MENU -->

        <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#navbarMenu">

            <span class="navbar-toggler-icon"></span>

        </button>


        <!-- NAVIGATION -->

        <div
            class="collapse navbar-collapse"
            id="navbarMenu">

            <ul class="navbar-nav ms-auto mb-2 mb-lg-0">


                <li class="nav-item">

                    <a
                        class="nav-link active"
                        href="beauty_salon.php">

                        Home

                    </a>

                </li>


                <li class="nav-item">

                    <a
                        class="nav-link"
                        href="appointments.php">

                        Appointments

                    </a>

                </li>


                <li class="nav-item">

                    <a
                        class="nav-link"
                        href="#faq">

                        FAQ

                    </a>

                </li>


                <li class="nav-item">

                    <a
                        class="nav-link"
                        href="gallery.php">

                        Gallery

                    </a>

                </li>


                <li class="nav-item">

                    <a
                        class="nav-link"
                        href="contact.php">

                        Contact Us

                    </a>

                </li>


            </ul>

        </div>

    </div>

</nav>



<!-- =====================================================
     HERO SLIDER
===================================================== -->

<div
    id="heroCarousel"
    class="carousel slide"
    data-bs-ride="carousel">


    <div class="carousel-inner">


        <!-- SLIDE 1 -->

        <div class="carousel-item active">

            <section
                class="hero-slide"
                style="
                background-image:
                url('https://images.unsplash.com/photo-1580618672591-eb180b1a973f?q=80&w=1600&auto=format&fit=crop');
                ">

                <div class="container">

                    <h1>
                        Elegance Beauty Salon
                    </h1>

                    <p class="mt-3">

                        Premium beauty, hair, skincare,
                        nail and makeup services designed
                        to make you look and feel your best.

                    </p>

                    <a
                        href="appointments.php"
                        class="btn btn-pink mt-4">

                        Book Appointment

                    </a>

                </div>

            </section>

        </div>



        <!-- SLIDE 2 -->

        <div class="carousel-item">

            <section
                class="hero-slide"
                style="
                background-image:
                url('https://images.unsplash.com/photo-1614838280822-4fdea45dc3c3?q=80&w=1600&auto=format&fit=crop');
                ">

                <div class="container">

                    <h1>
                        Beauty Treatments
                    </h1>

                    <p class="mt-3">

                        Threading, waxing, tints
                        and extensions by experienced therapists.

                    </p>

                    <a
                        href="#treatments"
                        class="btn btn-pink mt-4">

                        View Treatments

                    </a>

                </div>

            </section>

        </div>



        <!-- SLIDE 3 -->

        <div class="carousel-item">

            <section
                class="hero-slide"
                style="
                background-image:
                url('https://images.unsplash.com/photo-1753285311550-154917dab783?q=80&w=1600&auto=format&fit=crop');
                ">

                <div class="container">

                    <h1>
                        Book Your Appointment
                    </h1>

                    <p class="mt-3">

                        Send your enquiry and
                        choose your preferred treatment.

                    </p>

                    <a
                        href="appointments.php"
                        class="btn btn-pink mt-4">

                        Book Now

                    </a>

                </div>

            </section>

        </div>



        <!-- SLIDE 4 -->

        <div class="carousel-item">

            <section
                class="hero-slide"
                style="
                background-image:
                url('https://plus.unsplash.com/premium_photo-1676677522880-639b99b1f27b?q=80&w=1600&auto=format&fit=crop');
                ">

                <div class="container">

                    <h1>
                        Feel Beautiful
                    </h1>

                    <p class="mt-3">

                        Professional beauty care
                        in a comfortable environment.

                    </p>

                    <a
                        href="appointments.php"
                        class="btn btn-pink mt-4">

                        Book Now

                    </a>

                </div>

            </section>

        </div>


    </div>



    <!-- PREVIOUS -->

    <button
        class="carousel-control-prev"
        type="button"
        data-bs-target="#heroCarousel"
        data-bs-slide="prev">

        <span class="carousel-control-prev-icon"></span>

    </button>



    <!-- NEXT -->

    <button
        class="carousel-control-next"
        type="button"
        data-bs-target="#heroCarousel"
        data-bs-slide="next">

        <span class="carousel-control-next-icon"></span>

    </button>


</div>



<!-- =====================================================
     BEAUTY SERVICES
===================================================== -->

<section
    class="py-5"
    id="treatments">


    <div class="container">


        <div class="text-center mb-5">

            <h2 class="section-title">
                Our Beauty Services
            </h2>

            <p class="lead">

                Professional beauty treatments
                for hair, skin, nails and makeup.

            </p>

        </div>



        <div class="row g-4">


            <!-- HAIR CUT -->

            <div class="col-md-6 col-lg-4">

                <div class="card treatment-card">

                    <img
                        src="https://images.unsplash.com/photo-1562322140-8baeececf3df?auto=format&fit=crop&w=700&q=80"
                        alt="Hair Cut">

                    <div class="card-body text-center">

                        <h4>
                            Hair Cut
                        </h4>

                        <p>
                            Professional haircuts and styling
                            for a fresh new look.
                        </p>

                    </div>

                </div>

            </div>



            <!-- HAIR SPA -->

            <div class="col-md-6 col-lg-4">

                <div class="card treatment-card">

                    <img
                        src="https://images.unsplash.com/photo-1521590832167-7bcbfaa6381f?auto=format&fit=crop&w=700&q=80"
                        alt="Hair Spa">

                    <div class="card-body text-center">

                        <h4>
                            Hair Spa
                        </h4>

                        <p>
                            Nourishing hair spa treatments
                            for healthy and shiny hair.
                        </p>

                    </div>

                </div>

            </div>



            <!-- HAIR COLORING -->

            <div class="col-md-6 col-lg-4">

                <div class="card treatment-card">

                    <img
                        src="https://images.unsplash.com/photo-1560066984-138dadb4c035?auto=format&fit=crop&w=700&q=80"
                        alt="Hair Coloring">

                    <div class="card-body text-center">

                        <h4>
                            Hair Coloring
                        </h4>

                        <p>
                            Premium hair coloring and
                            highlights with quality products.
                        </p>

                    </div>

                </div>

            </div>



            <!-- FACIAL -->

            <div class="col-md-6 col-lg-4">

                <div class="card treatment-card">

                    <img
                        src="https://images.unsplash.com/photo-1515377905703-c4788e51af15?auto=format&fit=crop&w=700&q=80"
                        alt="Facial">

                    <div class="card-body text-center">

                        <h4>
                            Facial
                        </h4>

                        <p>
                            Refreshing facial treatments
                            for glowing and healthy skin.
                        </p>

                    </div>

                </div>

            </div>



            <!-- MANICURE -->

            <div class="col-md-6 col-lg-4">

                <div class="card treatment-card">

                    <img
                        src="https://images.unsplash.com/photo-1604654894610-df63bc536371?auto=format&fit=crop&w=700&q=80"
                        alt="Manicure">

                    <div class="card-body text-center">

                        <h4>
                            Manicure & Pedicure
                        </h4>

                        <p>
                            Complete nail care to keep
                            your hands and feet beautiful.
                        </p>

                    </div>

                </div>

            </div>



            <!-- BRIDAL MAKEUP -->

            <div class="col-md-6 col-lg-4">

                <div class="card treatment-card">

                    <img
                        src="https://images.unsplash.com/photo-1487412947147-5cebf100ffc2?auto=format&fit=crop&w=700&q=80"
                        alt="Bridal Makeup">

                    <div class="card-body text-center">

                        <h4>
                            Bridal Makeup
                        </h4>

                        <p>
                            Professional bridal and party
                            makeup for every special occasion.
                        </p>

                    </div>

                </div>

            </div>


        </div>

    </div>

</section>



<!-- =====================================================
     ABOUT US
===================================================== -->

<section
    class="about-section py-5"
    id="about">


    <div class="container">


        <div class="row align-items-center g-5">


            <div class="col-lg-6">

                <img
                    src="https://images.unsplash.com/photo-1522337360788-8b13dee7a37e?auto=format&fit=crop&w=900&q=80"
                    class="img-fluid shadow rounded"
                    alt="Beauty Salon">

            </div>



            <div class="col-lg-6">

                <h2 class="section-title">
                    About Us
                </h2>


                <p class="mt-3 fs-5">

                    Welcome to
                    <strong>Elegance Beauty Salon</strong>,
                    where beauty meets excellence.

                    We are dedicated to providing premium
                    beauty and wellness services in a relaxing,
                    comfortable, and luxurious environment.

                </p>


                <p>

                    Our experienced beauty professionals
                    specialize in threading, facials, waxing,
                    hair care, skincare, makeup, and other
                    personalized beauty treatments.

                    Using high-quality products and the latest
                    techniques, we focus on delivering
                    exceptional results with outstanding
                    customer service.

                </p>


                <a
                    href="contact.php"
                    class="btn btn-pink mt-2">

                    Contact Us

                </a>

            </div>


        </div>

    </div>

</section>



<!-- =====================================================
     FAQ
===================================================== -->

<section
    class="py-5 about-section"
    id="faq">


    <div class="container">


        <div class="text-center mb-5">

            <h2 class="section-title">
                FAQ
            </h2>

        </div>



        <div
            class="accordion"
            id="faqAccordion">


            <!-- FAQ 1 -->

            <div class="accordion-item">

                <h2 class="accordion-header">

                    <button
                        class="accordion-button"
                        type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#faq1">

                        Do I need an appointment?

                    </button>

                </h2>


                <div
                    id="faq1"
                    class="accordion-collapse collapse show"
                    data-bs-parent="#faqAccordion">

                    <div class="accordion-body">

                        You can book an appointment
                        or contact the salon before visiting.

                    </div>

                </div>

            </div>



            <!-- FAQ 2 -->

            <div class="accordion-item">

                <h2 class="accordion-header">

                    <button
                        class="accordion-button collapsed"
                        type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#faq2">

                        What treatments are available?

                    </button>

                </h2>


                <div
                    id="faq2"
                    class="accordion-collapse collapse"
                    data-bs-parent="#faqAccordion">

                    <div class="accordion-body">

                        We offer professional hair,
                        skincare, nail, makeup and beauty
                        treatments including haircuts,
                        hair spa, hair coloring, facials,
                        manicures, pedicures, bridal makeup
                        and more.

                    </div>

                </div>

            </div>


        </div>

    </div>

</section>



<!-- =====================================================
     GALLERY
===================================================== -->

<section
    class="py-5"
    id="gallery">


    <div class="container">


        <div class="text-center mb-5">

            <h2 class="section-title">
                Gallery
            </h2>

            <p>
                Our beauty treatment and salon photos.
            </p>

        </div>



        <div class="row g-4">


            <div class="col-md-4">

                <img
                    src="https://images.unsplash.com/photo-1560066984-138dadb4c035?auto=format&fit=crop&w=800&q=80"
                    class="img-fluid shadow rounded"
                    alt="Salon">

            </div>


            <div class="col-md-4">

                <img
                    src="https://images.unsplash.com/photo-1521590832167-7bcbfaa6381f?auto=format&fit=crop&w=800&q=80"
                    class="img-fluid shadow rounded"
                    alt="Beauty Salon">

            </div>


            <div class="col-md-4">

                <img
                    src="https://images.unsplash.com/photo-1512496015851-a90fb38ba796?auto=format&fit=crop&w=800&q=80"
                    class="img-fluid shadow rounded"
                    alt="Makeup">

            </div>


            <div class="col-md-4">

                <img
                    src="https://images.unsplash.com/photo-1522337660859-02fbefca4702?auto=format&fit=crop&w=800&q=80"
                    class="img-fluid shadow rounded"
                    alt="Hair Salon">

            </div>


            <div class="col-md-4">

                <img
                    src="https://images.unsplash.com/photo-1516975080664-ed2fc6a32937?auto=format&fit=crop&w=800&q=80"
                    class="img-fluid shadow rounded"
                    alt="Beauty Treatment">

            </div>


            <div class="col-md-4">

                <img
                    src="https://images.unsplash.com/photo-1487412947147-5cebf100ffc2?auto=format&fit=crop&w=800&q=80"
                    class="img-fluid shadow rounded"
                    alt="Cosmetics">

            </div>


        </div>

    </div>

</section>



<!-- =====================================================
     CONTACT
===================================================== -->

<section
    class="py-5 about-section"
    id="contact">


    <div class="container">


        <div class="text-center mb-5">

            <h2 class="section-title">
                Contact Us
            </h2>

        </div>



        <div class="row g-4">


            <!-- CONTACT DETAILS -->

            <div class="col-lg-6">

                <div class="contact-box">


                    <div class="d-flex mb-4">

                        <span class="contact-icon">

                            <i class="bi bi-geo-alt-fill"></i>

                        </span>


                        <div>

                            <h5>
                                Address
                            </h5>

                            <p>

                                <?php
                                echo nl2br(
                                    htmlspecialchars(
                                        $settings["address"]
                                    )
                                );
                                ?>

                            </p>

                        </div>

                    </div>



                    <div class="d-flex mb-4">

                        <span class="contact-icon">

                            <i class="bi bi-envelope-fill"></i>

                        </span>


                        <div>

                            <h5>
                                Email
                            </h5>

                            <p>

                                <?php
                                echo htmlspecialchars(
                                    $settings["email"]
                                );
                                ?>

                            </p>

                        </div>

                    </div>



                    <div class="d-flex">

                        <span class="contact-icon">

                            <i class="bi bi-telephone-fill"></i>

                        </span>


                        <div>

                            <h5>
                                Phone
                            </h5>

                            <p>

                                <?php
                                echo htmlspecialchars(
                                    $settings["phone"]
                                );
                                ?>

                            </p>

                        </div>

                    </div>


                </div>

            </div>



            <!-- OPENING HOURS -->

            <div class="col-lg-6">

                <div class="contact-box text-center">

                    <h4 class="mb-3">
                        Opening Hours
                    </h4>


                    <p class="mb-0">

                        <?php
                        echo nl2br(
                            htmlspecialchars(
                                $settings["opening_hours"]
                            )
                        );
                        ?>

                    </p>

                </div>

            </div>


        </div>

    </div>

</section>



<!-- =====================================================
     FOOTER
===================================================== -->

<footer class="footer py-5 pb-3">


    <div class="container">


        <div class="row g-4 text-center">


            <!-- SALON -->

            <div class="col-md-4">

                <h4>

                    <?php
                    echo htmlspecialchars(
                        $settings["salon_name"]
                    );
                    ?>

                </h4>


                <p>

                    <?php
                    echo nl2br(
                        htmlspecialchars(
                            $settings["address"]
                        )
                    );
                    ?>

                </p>

            </div>



            <!-- SOCIAL -->

            <div class="col-md-4">

                <h5>
                    Social Links
                </h5>


                <a
                    class="social-icon"
                    href="#">

                    <i class="bi bi-facebook"></i>

                </a>


                <a
                    class="social-icon"
                    href="#">

                    <i class="bi bi-instagram"></i>

                </a>


                <a
                    class="social-icon"
                    href="#">

                    <i class="bi bi-whatsapp"></i>

                </a>

            </div>



            <!-- USEFUL LINKS -->

            <div class="col-md-4">

                <h5>
                    Useful Links
                </h5>


                <ul class="list-unstyled">


                    <li>

                        <a href="beauty_salon.php">
                            Home
                        </a>

                    </li>


                    <li>

                        <a href="appointments.php">
                            Appointments
                        </a>

                    </li>


                    <li>

                        <a href="beauty_salon.php#faq">
                            FAQ
                        </a>

                    </li>


                    <li>

                        <a href="gallery.php">
                            Gallery
                        </a>

                    </li>


                    <li>

                        <a href="contact.php">
                            Contact Us
                        </a>

                    </li>


                </ul>

            </div>


        </div>



        <hr class="border-secondary">



        <p class="text-center mb-0">

            Copyright © <?php echo date("Y"); ?>

            <?php
            echo htmlspecialchars(
                $settings["salon_name"]
            );
            ?>

            . All Rights Reserved.

        </p>


    </div>

</footer>



<!-- Bootstrap JS -->

<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
</script>


</body>

</html>