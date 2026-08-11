<?php
include "db.php";

$result = mysqli_query($conn, "SELECT * FROM settings WHERE id=1");
$settings = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        Contact Us |
        <?php echo htmlspecialchars($settings["salon_name"]); ?>
    </title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"
        rel="stylesheet">

    <style>

        :root {
            --pink: #e91e63;
            --dark: #111827;
            --light-pink: #fff0f6;
            --text: #333;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            color: var(--text);
            background: #fff;
        }

        .navbar {
            background: #fff;
            box-shadow: 0 3px 15px rgba(0,0,0,.08);
        }

        .navbar-brand {
            font-size: 26px;
            font-weight: 800;
            color: var(--pink) !important;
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

        /* HERO */

        .contact-hero {
            min-height: 530px;

            background:
                linear-gradient(
                    rgba(173, 168, 168, 0.55),
                    rgba(0,0,0,.55)
                ),
                url("https://static.wixstatic.com/media/2aa7c4_1dddeed5848b4227af68e4d8f9ea9f41~mv2.png/v1/fill/w_923,h_616,al_c,q_90,usm_0.66_1.00_0.01,enc_auto/2aa7c4_1dddeed5848b4227af68e4d8f9ea9f41~mv2.png")
                center/cover no-repeat;

            display: flex;
            align-items: center;
            justify-content: center;

            text-align: center;
            color: white;
        }

        .contact-hero h1 {
            font-size: clamp(42px, 7vw, 75px);
            font-weight: 800;
            text-transform: uppercase;
        }

        .contact-hero p {
            font-size: 22px;
        }

        /* SECTION */

        .section-title {
            color: var(--pink);
            font-weight: 900;
            text-transform: uppercase;
        }

        /* CONTACT CARD */

        .contact-card {
            background: white;
            border: none;
            border-radius: 18px;
            padding: 30px;

            box-shadow:
                0 8px 30px rgba(0,0,0,.10);

            height: 100%;
        }

        .contact-icon {
            width: 55px;
            height: 55px;

            background: var(--pink);
            color: white;

            border-radius: 50%;

            display: inline-flex;
            align-items: center;
            justify-content: center;

            font-size: 22px;

            flex-shrink: 0;
        }

        .contact-item {
            display: flex;
            align-items: flex-start;
            gap: 15px;

            margin-bottom: 25px;
        }

        .contact-item h5 {
            font-weight: 700;
            margin-bottom: 5px;
        }

        .contact-item p {
            margin: 0;
            color: #666;
        }

        /* FORM */

        .form-control,
        .form-select {
            padding: 12px 15px;
            border-radius: 10px;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--pink);
            box-shadow: 0 0 0 .2rem rgba(233,30,99,.15);
        }

        .btn-pink {
            background: var(--pink);
            color: white;
            border: none;
            border-radius: 30px;
            padding: 12px 30px;
            font-weight: 700;
        }

        .btn-pink:hover {
            background: #c2185b;
            color: white;
        }

        /* HOURS */

        .hours-box {
            background: var(--light-pink);
            border-radius: 18px;
            padding: 30px;
        }

        /* WHY US */

        .feature-card {
            border: none;
            border-radius: 18px;
            padding: 30px;
            text-align: center;

            box-shadow:
                0 6px 20px rgba(0,0,0,.08);

            height: 100%;
        }

        .feature-icon {
            font-size: 40px;
            color: var(--pink);
            margin-bottom: 15px;
        }

        /* FOOTER */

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
    width: 42px;
    height: 42px;
    border: 1px solid #555;
    border-radius: 50%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    color: #ddd;
    text-decoration: none;
    transition: 0.3s;
}

.social-icon:hover {
    background: #e91e63;
    border-color: #e91e63;
    color: #fff;
}

#topBtn {
    position: fixed;
    right: 25px;
    bottom: 25px;
    width: 52px;
    height: 52px;
    display: none;
    align-items: center;
    justify-content: center;
    z-index: 9999;
}

/* .navbar-brand {
      text-decoration: none !important;
    } */

    .navbar-brand img {
      border: none;
      width: 150px;
      height: 70px;
    }
    </style>

</head>

<body>

<!-- NAVBAR  -->

<nav class="navbar navbar-expand-lg sticky-top">

    <div class="container">

       
      <a
        class="navbar-brand d-flex align-items-center"
        href="beauty_salon.php">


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


        <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#navbarMenu">

            <span class="navbar-toggler-icon"></span>

        </button>

        <div
            class="collapse navbar-collapse"
            id="navbarMenu">

            <ul class="navbar-nav ms-auto">

                <li class="nav-item">
                    <a
                        class="nav-link"
                        href="beauty_salon.php">
                        Home
                    </a>
                </li>
                    <li class="nav-item">
                    <a
                        class="nav-link"
                        href="beauty_salon.php#appointments">
                        Appointments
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
                        class="nav-link active"
                        href="contact.php">
                        Contact Us
                    </a>
                </li>

            </ul>

        </div>

    </div>

</nav>


<!-- HERO  -->

<section class="contact-hero">

    <div class="container">

        <h1>
            Contact Us
        </h1>

        <p class="mt-3">

            We'd love to hear from you

        </p>

    </div>

</section>


<!-- INTRODUCTION  -->

<section class="py-5">

    <div class="container">

        <div class="text-center mb-5">

            <h2 class="section-title">
                Get In Touch
            </h2>

            <p class="lead">

                Have a question, need more information about our
                treatments, or want to book an appointment?

                Our friendly team is here to help.

            </p>

        </div>


        <div class="row g-4">

            <!-- CONTACT INFORMATION -->

            <div class="col-lg-5">

                <div class="contact-card">

                    <h3 class="mb-4">
                        Contact Information
                    </h3>


                    <div class="contact-item">

                        <span class="contact-icon">

                            <i class="bi bi-geo-alt-fill"></i>

                        </span>

                        <div>

                            <h5>
                                Visit Us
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


                    <div class="contact-item">

                        <span class="contact-icon">

                            <i class="bi bi-telephone-fill"></i>

                        </span>

                        <div>

                            <h5>
                                Call Us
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


                    <div class="contact-item">

                        <span class="contact-icon">

                            <i class="bi bi-envelope-fill"></i>

                        </span>

                        <div>

                            <h5>
                                Email Us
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


                    <!-- OPENING HOURS -->

                    <div class="hours-box mt-4">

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


            <!-- CONTACT FORM -->

            <div class="col-lg-7">

                <div class="contact-card">

                    <h3 class="mb-4">
                        Send Us A Message
                    </h3>

                    <form
                        action="submit-enquiry.php"
                        method="POST">

                        <div class="row g-3">

                            <div class="col-md-6">

                                <label class="form-label">
                                    Full Name
                                </label>

                                <input
                                    type="text"
                                    name="name"
                                    class="form-control"
                                    placeholder="Enter your name"
                                    required>

                            </div>


                            <div class="col-md-6">

                                <label class="form-label">
                                    Phone Number
                                </label>

                                <input
                                    type="text"
                                    name="phone"
                                    class="form-control"
                                    placeholder="Enter phone number"
                                    required>

                            </div>


                            <div class="col-12">

                                <label class="form-label">
                                    Email
                                </label>

                                <input
                                    type="email"
                                    name="email"
                                    class="form-control"
                                    placeholder="Enter email address"
                                    required>

                            </div>


                            <div class="col-12">

                                <label class="form-label">
                                    Service
                                </label>

                                <select
                                    name="service"
                                    class="form-select"
                                    required>

                                    <option value="">
                                        -- Select a Service --
                                    </option>

                                    <option>
                                        Hair Cut
                                    </option>

                                    <option>
                                        Hair Styling
                                    </option>

                                    <option>
                                        Hair Coloring
                                    </option>

                                    <option>
                                        Hair Spa
                                    </option>

                                    <option>
                                        Facial
                                    </option>

                                    <option>
                                        Skin Treatment
                                    </option>

                                    <option>
                                        Manicure
                                    </option>

                                    <option>
                                        Pedicure
                                    </option>

                                    <option>
                                        Makeup
                                    </option>

                                    <option>
                                        Bridal Makeup
                                    </option>

                                    <option>
                                        Party Makeup
                                    </option>

                                </select>

                            </div>


                            <div class="col-12">

                                <label class="form-label">
                                    Message
                                </label>

                                <textarea
                                    name="message"
                                    rows="5"
                                    class="form-control"
                                    placeholder="How can we help you?"></textarea>

                            </div>


                            <div class="col-12">

                                <button
                                    type="submit"
                                    class="btn btn-pink">

                                    <i class="bi bi-send-fill"></i>

                                    Send Message

                                </button>

                            </div>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</section>



<!--  WHY CHOOSE US  -->

<section class="py-5" style="background:#fff0f6;">

    <div class="container">

        <div class="text-center mb-5">

            <h2 class="section-title">
                Why Choose Us?
            </h2>

            <p class="lead">
                Experience professional beauty care in a comfortable
                and welcoming environment.
            </p>

        </div>

        <div class="row g-4">

            <!-- Professional Team -->

            <div class="col-md-6 col-lg-4">

                <div class="feature-card">

                    <div class="feature-icon">
                        <i class="bi bi-person-check-fill"></i>
                    </div>

                    <h4>
                        Experienced Professionals
                    </h4>

                    <p class="text-muted">
                        Our experienced beauty professionals use
                        modern techniques to provide excellent results.
                    </p>

                </div>

            </div>


            <!-- Premium Products -->

            <div class="col-md-6 col-lg-4">

                <div class="feature-card">

                    <div class="feature-icon">
                        <i class="bi bi-stars"></i>
                    </div>

                    <h4>
                        Premium Products
                    </h4>

                    <p class="text-muted">
                        We use carefully selected, high-quality beauty
                        and hair care products.
                    </p>

                </div>

            </div>


            <!-- Hygiene -->

            <div class="col-md-6 col-lg-4">

                <div class="feature-card">

                    <div class="feature-icon">
                        <i class="bi bi-shield-check"></i>
                    </div>

                    <h4>
                        Clean & Hygienic
                    </h4>

                    <p class="text-muted">
                        Your comfort and hygiene are important to us.
                        We maintain a clean and welcoming environment.
                    </p>

                </div>

            </div>


            <!-- Personalized Service -->

            <div class="col-md-6 col-lg-4">

                <div class="feature-card">

                    <div class="feature-icon">
                        <i class="bi bi-heart-fill"></i>
                    </div>

                    <h4>
                        Personalized Care
                    </h4>

                    <p class="text-muted">
                        Every client receives personalized attention
                        based on their individual beauty needs.
                    </p>

                </div>

            </div>


            <!-- Affordable -->

            <div class="col-md-6 col-lg-4">

                <div class="feature-card">

                    <div class="feature-icon">
                        <i class="bi bi-wallet2"></i>
                    </div>

                    <h4>
                        Affordable Luxury
                    </h4>

                    <p class="text-muted">
                        Enjoy premium salon services at competitive
                        and transparent prices.
                    </p>

                </div>

            </div>


            <!-- Easy Booking -->

            <div class="col-md-6 col-lg-4">

                <div class="feature-card">

                    <div class="feature-icon">
                        <i class="bi bi-calendar-check-fill"></i>
                    </div>

                    <h4>
                        Easy Appointment
                    </h4>

                    <p class="text-muted">
                        Book your preferred beauty service quickly
                        through our online appointment system.
                    </p>

                </div>

            </div>

        </div>

    </div>

</section>


<!-- CONTACT INFORMATION HIGHLIGHTS  -->

<section class="py-5">

    <div class="container">

        <div class="text-center mb-5">

            <h2 class="section-title">
                We're Here For You
            </h2>

            <p class="lead">
                Whether you have a question or want to plan your next
                beauty treatment, our team is ready to assist you.
            </p>

        </div>


        <div class="row g-4">

            <!-- Call -->

            <div class="col-md-4">

                <div class="feature-card">

                    <div class="feature-icon">

                        <i class="bi bi-telephone-fill"></i>

                    </div>

                    <h4>
                        Call Us
                    </h4>

                    <p class="text-muted">
                        Speak directly with our salon team.
                    </p>

                    <a
                        href="tel:<?php echo htmlspecialchars($settings["phone"]); ?>"
                        class="btn btn-pink">

                        Call Now

                    </a>

                </div>

            </div>


            <!-- Email -->

            <div class="col-md-4">

                <div class="feature-card">

                    <div class="feature-icon">

                        <i class="bi bi-envelope-fill"></i>

                    </div>

                    <h4>
                        Email Us
                    </h4>

                    <p class="text-muted">
                        Send us your questions or enquiries.
                    </p>

                    <a
                        href="mailto:<?php echo htmlspecialchars($settings["email"]); ?>"
                        class="btn btn-pink">

                        Send Email

                    </a>

                </div>

            </div>


            <!-- Appointment -->

            <div class="col-md-4">

                <div class="feature-card">

                    <div class="feature-icon">

                        <i class="bi bi-calendar-heart"></i>

                    </div>

                    <h4>
                        Book Appointment
                    </h4>

                    <p class="text-muted">
                        Choose your preferred service and time.
                    </p>

                    <a
                        href="beauty_salon#appointments"
                        class="btn btn-pink">

                        Book Now

                    </a>

                </div>

            </div>

        </div>

    </div>

</section>


<!--  GOOGLE MAP  -->

<section class="py-5" style="background:#f8f9fa;">

    <div class="container">

        <div class="text-center mb-5">

            <h2 class="section-title">
                Find Our Salon
            </h2>

            <p class="lead">
                Visit us and experience the Elegance Beauty Salon difference.
            </p>

        </div>


        <div class="row g-4 align-items-center">

            <!-- Address -->

            <div class="col-lg-4">

                <div class="contact-card">

                    <h3 class="mb-4">
                        Visit Us
                    </h3>

                    <div class="contact-item">

                        <span class="contact-icon">

                            <i class="bi bi-geo-alt-fill"></i>

                        </span>

                        <div>

                            <h5>
                                Salon Address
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


                    <p class="text-muted mt-4">

                        We look forward to welcoming you to
                        <?php echo htmlspecialchars($settings["salon_name"]); ?>.

                    </p>

                </div>

            </div>


            <!-- Map -->

           <div class="col-lg-8">

    <div class="ratio ratio-16x9 rounded shadow overflow-hidden">

        <iframe
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3684.696894105813!2d88.35273710000001!3d22.553024399999998!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3a02770ff3e3b435%3A0x430526a4eaa965c7!2s45%2C%20Park%20St%2C%20Mullick%20Bazar%2C%20Beniapukur%2C%20Kolkata%2C%20West%20Bengal%20700016!5e0!3m2!1sen!2sin!4v1786375806022!5m2!1sen!2sin"
            style="border:0;"
            allowfullscreen
            loading="lazy"
            referrerpolicy="strict-origin-when-cross-origin">
        </iframe>

    </div>

</div>

        </div>

    </div>

</section>


<!-- CTA -->

<section
    class="py-5 text-white text-center"
    style="
        background:
        linear-gradient(
            rgba(233,30,99,.90),
            rgba(194,24,91,.90)
        ),
        url('https://images.unsplash.com/photo-1522337360788-8b13dee7a37e?auto=format&fit=crop&w=1600&q=80')
        center/cover;
    ">

    <div class="container">

        <h2 class="display-5 fw-bold">

            Ready For Your Beauty Experience?

        </h2>

        <p class="lead mt-3">

            Book your appointment today and let our professional
            beauty experts take care of you.

        </p>

        <div class="mt-4">

            <a
                href="beauty_salon.php#appointments"
                class="btn btn-light btn-lg px-5 me-2">

                <i class="bi bi-calendar-check"></i>

                Book Appointment

            </a>

            <a
                href="tel:<?php echo htmlspecialchars($settings["phone"]); ?>"
                class="btn btn-outline-light btn-lg px-5">

                <i class="bi bi-telephone"></i>

                Call Us

            </a>

        </div>

    </div>

</section>


<!--  FOOTER  -->

<footer class="footer pt-5 pb-3">

    <div class="container">

        <div class="row g-4">

            <!-- Salon Information -->

            <div class="col-lg-4 col-md-6">

                <?php if (!empty($settings["logo"])) { ?>

                    <img
                        src="uploads/<?php echo htmlspecialchars($settings["logo"]); ?>"
                        width="75"
                        height="75"
                        class="rounded-circle mb-3"
                        alt="Salon Logo">

                <?php } ?>

                <h4 class="text-white fw-bold">

                    <?php
                    echo htmlspecialchars($settings["salon_name"]);
                    ?>

                </h4>

                <p class="mt-3">

                    Professional beauty, hair, skincare,
                    makeup and wellness services designed
                    to help you look and feel your best.

                </p>

            </div>


            <!-- Contact -->

            <div class="col-lg-4 col-md-6">

                <h5 class="text-white mb-4">
                    Contact Information
                </h5>

                <p>

                    <i class="bi bi-geo-alt-fill text-danger me-2"></i>

                    <?php
                    echo nl2br(
                        htmlspecialchars(
                            $settings["address"]
                        )
                    );
                    ?>

                </p>

                <p>

                    <i class="bi bi-telephone-fill text-danger me-2"></i>

                    <a
                        href="tel:<?php echo htmlspecialchars($settings["phone"]); ?>">

                        <?php
                        echo htmlspecialchars(
                            $settings["phone"]
                        );
                        ?>

                    </a>

                </p>

                <p>

                    <i class="bi bi-envelope-fill text-danger me-2"></i>

                    <a
                        href="mailto:<?php echo htmlspecialchars($settings["email"]); ?>">

                        <?php
                        echo htmlspecialchars(
                            $settings["email"]
                        );
                        ?>

                    </a>

                </p>

            </div>


            <!-- Quick Links -->

            <div class="col-lg-4 col-md-6">

                <h5 class="text-white mb-4">
                    Quick Links
                </h5>

                <ul class="list-unstyled">

                    <li class="mb-2">

                        <a href="beauty_salon.php">
                            Home
                        </a>

                    </li>

                    <li class="mb-2">

                        <a href="gallery.php">
                            Gallery
                        </a>

                    </li>

                    <li class="mb-2">

                        <a href="beauty_salon.php#appointments">
                            Appointments
                        </a>

                    </li>

                    <li class="mb-2">

                        <a href="contact.php">
                            Contact Us
                        </a>

                    </li>

                </ul>

            </div>

        </div>


        <hr class="border-secondary mt-5">


        <!-- Social Media -->

        <div class="text-center">

            <h5 class="text-white mb-3">
                Follow Us
            </h5>

            <a
                href="#"
                class="social-icon me-2"
                aria-label="Facebook">

                <i class="bi bi-facebook"></i>

            </a>

            <a
                href="#"
                class="social-icon me-2"
                aria-label="Instagram">

                <i class="bi bi-instagram"></i>

            </a>

            <a
                href="#"
                class="social-icon me-2"
                aria-label="WhatsApp">

                <i class="bi bi-whatsapp"></i>

            </a>

        </div>


        <hr class="border-secondary">


        <!-- Copyright -->

        <p class="text-center mb-0">

            © <?php echo date("Y"); ?>

            <?php
            echo htmlspecialchars(
                $settings["salon_name"]
            );
            ?>

            . All Rights Reserved.

        </p>

    </div>

</footer>


<!-- BACK TO TOP -->

<button
    id="topBtn"
    type="button"
    class="btn btn-danger rounded-circle"
    aria-label="Back to top">

    <i class="bi bi-arrow-up"></i>

</button>


<!-- BOOTSTRAP JS  -->

<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
</script>


<!-- CUSTOM JAVASCRIPT  -->

<script>

    const topBtn = document.getElementById("topBtn");

    window.addEventListener("scroll", function () {

        if (window.scrollY > 300) {

            topBtn.style.display = "flex";

        } else {

            topBtn.style.display = "none";

        }

    });


    topBtn.addEventListener("click", function () {

        window.scrollTo({

            top: 0,

            behavior: "smooth"

        });

    });

</script>


</body>

</html>
