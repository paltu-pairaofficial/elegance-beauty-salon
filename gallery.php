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

    <title>Gallery | <?php echo htmlspecialchars($settings["salon_name"]); ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root {

            --pink: #e91e63;
            --dark: #111827;
            --light: #fff5f8;

        }

        body {

            font-family: Arial, Helvetica, sans-serif;
            background: #ffffff;

        }

        .navbar {

            box-shadow: 0 3px 12px rgba(0, 0, 0, .08);

        }

        .navbar-brand {

            font-size: 28px;
            font-weight: 700;
            color: var(--pink) !important;

        }

        .nav-link {

            font-weight: 600;
            margin-left: 12px;

        }

        .hero {

            height: 530px;

            background:

                linear-gradient(rgba(0, 0, 0, .45), rgba(0, 0, 0, .45)),

                url("https://images.unsplash.com/photo-1560066984-138dadb4c035?auto=format&fit=crop&w=1600&q=80") center/cover no-repeat;

            display: flex;

            align-items: center;

            justify-content: center;

            text-align: center;

            color: white;

        }

        .hero h1 {

            font-size: 60px;
            font-weight: 800;

        }

        .hero p {

            font-size: 22px;

        }

        .section-title {

            font-weight: 800;

            color: var(--pink);

        }

        .gallery-img {

            height: 300px;

            width: 100%;

            object-fit: cover;

            border-radius: 15px;

            transition: .4s;

            box-shadow: 0 6px 18px rgba(0, 0, 0, .12);

        }

        .gallery-img:hover {

            transform: scale(1.05);

        }


        .navbar-brand img {
            border: none;
            width: 150px;
            height: 70px;
        }
    </style>

</head>

<body>

    <nav class="navbar navbar-expand-lg bg-white sticky-top">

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

                data-bs-toggle="collapse"

                data-bs-target="#menu">

                <span class="navbar-toggler-icon"></span>

            </button>

            <div class="collapse navbar-collapse" id="menu">

                <ul class="navbar-nav ms-auto">

                    <li class="nav-item">

                        <a class="nav-link" href="beauty_salon.php">

                            Home

                        </a>

                    </li>

                    <li class="nav-item">

                        <a class="nav-link active" href="gallery.php">

                            Gallery

                        </a>

                    </li>

                    <li class="nav-item">

                        <a class="nav-link" href="beauty_salon.php#appointments">

                            Appointments

                        </a>

                    </li>

                    <li class="nav-item">

                        <a class="nav-link" href="contact.php">

                            Contact Us

                        </a>

                    </li>

                </ul>

            </div>

        </div>

    </nav>

    <section class="hero">

        <div class="container">

            <h1>Our Gallery</h1>

            <p>

                Experience Beauty, Luxury & Elegance

            </p>

        </div>

    </section>

    <section class="py-5">

        <div class="container">

            <div class="text-center mb-5">

                <h2 class="section-title">

                    Welcome To Our Gallery

                </h2>

                <p class="lead">

                    Explore our premium beauty salon, luxurious interiors,

                    professional hair styling, skincare treatments,

                    bridal makeup, nail care, and satisfied clients.

                    Every image reflects our commitment to beauty,

                    quality, hygiene and customer satisfaction.

                </p>

            </div>

            <div class="row g-4">
                <!-- Image 1 -->
                <div class="col-md-6 col-lg-4">
                    <div class="card border-0 shadow-sm">
                        <img src="https://images.unsplash.com/photo-1560066984-138dadb4c035?auto=format&fit=crop&w=800&q=80"
                            class="gallery-img"
                            alt="Hair Styling">
                        <div class="card-body text-center">
                            <h5>Hair Styling</h5>
                            <p class="text-muted mb-0">Professional hair styling for every occasion.</p>
                        </div>
                    </div>
                </div>

                <!-- Image 2 -->
                <div class="col-md-6 col-lg-4">
                    <div class="card border-0 shadow-sm">
                        <img src="https://images.unsplash.com/photo-1521590832167-7bcbfaa6381f?auto=format&fit=crop&w=800&q=80"
                            class="gallery-img"
                            alt="Hair Spa">
                        <div class="card-body text-center">
                            <h5>Hair Spa</h5>
                            <p class="text-muted mb-0">Healthy and nourishing hair spa treatment.</p>
                        </div>
                    </div>
                </div>

                <!-- Image 3 -->
                <div class="col-md-6 col-lg-4">
                    <div class="card border-0 shadow-sm">
                        <img src="https://images.unsplash.com/photo-1515377905703-c4788e51af15?auto=format&fit=crop&w=800&q=80"
                            class="gallery-img"
                            alt="Facial">
                        <div class="card-body text-center">
                            <h5>Facial Treatment</h5>
                            <p class="text-muted mb-0">Deep cleansing facial for glowing skin.</p>
                        </div>
                    </div>
                </div>

                <!-- Image 4 -->
                <div class="col-md-6 col-lg-4">
                    <div class="card border-0 shadow-sm">
                        <img src="https://images.unsplash.com/photo-1487412947147-5cebf100ffc2?auto=format&fit=crop&w=800&q=80"
                            class="gallery-img"
                            alt="Makeup">
                        <div class="card-body text-center">
                            <h5>Professional Makeup</h5>
                            <p class="text-muted mb-0">Party and event makeup by experts.</p>
                        </div>
                    </div>
                </div>

                <!-- Image 5 -->
                <div class="col-md-6 col-lg-4">
                    <div class="card border-0 shadow-sm">
                        <img src="https://images.unsplash.com/photo-1604654894610-df63bc536371?auto=format&fit=crop&w=800&q=80"
                            class="gallery-img"
                            alt="Nail Care">
                        <div class="card-body text-center">
                            <h5>Manicure & Pedicure</h5>
                            <p class="text-muted mb-0">Complete nail care and beauty services.</p>
                        </div>
                    </div>
                </div>

                <!-- Image 6 -->
                <div class="col-md-6 col-lg-4">
                    <div class="card border-0 shadow-sm">
                        <img src="https://tse3.mm.bing.net/th/id/OIP.411OPKoCE2eU_LLI7qrZvgHaHa?r=0&rs=1&pid=ImgDetMain&o=7&rm=3"
                            class="gallery-img"
                            alt="Salon Interior">
                        <div class="card-body text-center">
                            <h5>Salon Interior</h5>
                            <p class="text-muted mb-0">Modern, luxurious and hygienic environment.</p>
                        </div>
                    </div>
                </div>

                <!-- Image 7 -->
                <div class="col-md-6 col-lg-4">
                    <div class="card border-0 shadow-sm">
                        <img src="https://tse3.mm.bing.net/th/id/OIP.5hw5h-IO88zH2NmkU_nJUwHaE8?r=0&w=1536&h=1026&rs=1&pid=ImgDetMain&o=7&rm=3"
                            class="gallery-img"
                            alt="Hair Coloring">
                        <div class="card-body text-center">
                            <h5>Hair Coloring</h5>
                            <p class="text-muted mb-0">Beautiful colors and premium highlights.</p>
                        </div>
                    </div>
                </div>

                <!-- Image 8 -->
                <div class="col-md-6 col-lg-4">
                    <div class="card border-0 shadow-sm">
                        <img src="https://images.unsplash.com/photo-1519415387722-a1c3bbef716c?auto=format&fit=crop&w=800&q=80"
                            class="gallery-img"
                            alt="Hair Cut">
                        <div class="card-body text-center">
                            <h5>Hair Cut</h5>
                            <p class="text-muted mb-0">Stylish haircuts for men and women.</p>
                        </div>
                    </div>
                </div>

                <!-- Image 9 -->
                <div class="col-md-6 col-lg-4">
                    <div class="card border-0 shadow-sm">
                        <img src="https://images.unsplash.com/photo-1580618672591-eb180b1a973f?auto=format&fit=crop&w=800&q=80"
                            class="gallery-img"
                            alt="Beauty Care">
                        <div class="card-body text-center">
                            <h5>Beauty Care</h5>
                            <p class="text-muted mb-0">Professional beauty and wellness services.</p>
                        </div>
                    </div>
                </div>

                <!-- Image 10 -->
                <div class="col-md-6 col-lg-4">
                    <div class="card border-0 shadow-sm">
                        <img src="https://koala.sh/api/image/v2-o8qzo-djxvf.jpg?width=1216&height=832&dream"
                            class="gallery-img"
                            alt="Bridal Makeup">
                        <div class="card-body text-center">
                            <h5>Bridal Makeup</h5>
                            <p class="text-muted mb-0">Elegant bridal makeup for your special day.</p>
                        </div>
                    </div>
                </div>

                <!-- Image 11 -->
                <div class="col-md-6 col-lg-4">
                    <div class="card border-0 shadow-sm">
                        <img src="https://beyousalons.com/wp-content/uploads/2025/05/Skin-Care-Beauty-Services.jpg"
                            class="gallery-img"
                            alt="Skin Care">
                        <div class="card-body text-center">
                            <h5>Skin Care</h5>
                            <p class="text-muted mb-0">Healthy skin treatments for every skin type.</p>
                        </div>
                    </div>
                </div>

                <!-- Image 12 -->
                <div class="col-md-6 col-lg-4">
                    <div class="card border-0 shadow-sm">
                        <img src="https://images.unsplash.com/photo-1522337360788-8b13dee7a37e?auto=format&fit=crop&w=800&q=80"
                            class="gallery-img"
                            alt="Beauty Experts">
                        <div class="card-body text-center">
                            <h5>Beauty Experts</h5>
                            <p class="text-muted mb-0">Experienced professionals delivering quality service.</p>
                        </div>
                    </div>
                </div>

            </div>
    </section>
    <!-- ================= Beauty Tips ================= -->

    <section class="py-5 bg-light">

        <div class="container">

            <div class="text-center mb-5">

                <h2 class="section-title">

                    Beauty Tips

                </h2>

                <p class="lead">

                    Healthy beauty starts with healthy habits.

                </p>

            </div>

            <div class="row g-4">

                <div class="col-md-6">

                    <div class="card border-0 shadow-sm h-100">

                        <div class="card-body">

                            <h4 class="text-danger mb-3">

                                Daily Beauty Care

                            </h4>

                            <ul class="list-group list-group-flush">

                                <li class="list-group-item">
                                    💧 Drink at least 2 litres of water every day.
                                </li>

                                <li class="list-group-item">
                                    🌞 Always apply sunscreen before going outside.
                                </li>

                                <li class="list-group-item">
                                    🧴 Moisturize your skin every morning and night.
                                </li>

                                <li class="list-group-item">
                                    😴 Sleep 7–8 hours daily for glowing skin.
                                </li>

                                <li class="list-group-item">
                                    🥗 Eat fresh fruits and vegetables regularly.
                                </li>

                            </ul>

                        </div>

                    </div>

                </div>

                <div class="col-md-6">

                    <div class="card border-0 shadow-sm h-100">

                        <div class="card-body">

                            <h4 class="text-danger mb-3">

                                Hair Care Tips

                            </h4>

                            <ul class="list-group list-group-flush">

                                <li class="list-group-item">
                                    💇 Trim your hair every 6–8 weeks.
                                </li>

                                <li class="list-group-item">
                                    🧴 Use sulphate-free shampoo whenever possible.
                                </li>

                                <li class="list-group-item">
                                    🌿 Oil your hair once or twice a week.
                                </li>

                                <li class="list-group-item">
                                    🔥 Avoid excessive heat styling.
                                </li>

                                <li class="list-group-item">
                                    💆 Enjoy a professional Hair Spa every month.
                                </li>

                            </ul>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>

    <!-- ================= Why Choose Us ================= -->

    <section class="py-5">

        <div class="container">

            <div class="text-center mb-5">

                <h2 class="section-title">

                    Why Choose Elegance Beauty Salon?

                </h2>

                <p class="lead">

                    Experience beauty, luxury and professional care under one roof.

                </p>

            </div>

            <div class="row g-4">

                <div class="col-md-4">

                    <div class="card h-100 border-0 shadow-sm text-center">

                        <div class="card-body">

                            <h1>💇</h1>

                            <h4>

                                Experienced Stylists

                            </h4>

                            <p>

                                Our certified professionals deliver premium beauty and hair services using the latest techniques.

                            </p>

                        </div>

                    </div>

                </div>

                <div class="col-md-4">

                    <div class="card h-100 border-0 shadow-sm text-center">

                        <div class="card-body">

                            <h1>✨</h1>

                            <h4>

                                Premium Products

                            </h4>

                            <p>

                                We use trusted international beauty brands to ensure safe, healthy and long-lasting results.

                            </p>

                        </div>

                    </div>

                </div>

                <div class="col-md-4">

                    <div class="card h-100 border-0 shadow-sm text-center">

                        <div class="card-body">

                            <h1>❤️</h1>

                            <h4>

                                Customer Satisfaction

                            </h4>

                            <p>

                                Our priority is making every client feel confident, relaxed and beautiful after every visit.

                            </p>

                        </div>

                    </div>

                </div>

                <div class="col-md-4">

                    <div class="card h-100 border-0 shadow-sm text-center">

                        <div class="card-body">

                            <h1>🏆</h1>

                            <h4>

                                Affordable Luxury

                            </h4>

                            <p>

                                Luxury salon experiences at competitive and transparent prices.

                            </p>

                        </div>

                    </div>

                </div>

                <div class="col-md-4">

                    <div class="card h-100 border-0 shadow-sm text-center">

                        <div class="card-body">

                            <h1>🧼</h1>

                            <h4>

                                Clean & Hygienic

                            </h4>

                            <p>

                                Our salon follows strict hygiene standards for your comfort and safety.

                            </p>

                        </div>

                    </div>

                </div>

                <div class="col-md-4">

                    <div class="card h-100 border-0 shadow-sm text-center">

                        <div class="card-body">

                            <h1>📅</h1>

                            <h4>

                                Easy Online Booking

                            </h4>

                            <p>

                                Book appointments online quickly and conveniently from anywhere.

                            </p>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>

    <!-- Statistics  -->

    <section class="py-5 bg-dark text-white">

        <div class="container">

            <div class="row text-center">

                <div class="col-md-3 mb-4">

                    <h1 class="display-4 fw-bold text-warning">

                        5000+

                    </h1>

                    <h5>

                        Happy Clients

                    </h5>

                </div>

                <div class="col-md-3 mb-4">

                    <h1 class="display-4 fw-bold text-warning">

                        12+

                    </h1>

                    <h5>

                        Years Experience

                    </h5>

                </div>

                <div class="col-md-3 mb-4">

                    <h1 class="display-4 fw-bold text-warning">

                        20+

                    </h1>

                    <h5>

                        Beauty Services

                    </h5>

                </div>

                <div class="col-md-3 mb-4">

                    <h1 class="display-4 fw-bold text-warning">

                        4.9★

                    </h1>

                    <h5>

                        Customer Rating

                    </h5>

                </div>

            </div>

        </div>

    </section>

    <!-- ================= Call To Action ================= -->

    <section class="py-5" style="background:#fff0f6;">

        <div class="container text-center">

            <h2 class="section-title mb-4">

                Ready For Your Beauty Transformation?

            </h2>

            <p class="lead">

                Whether you're preparing for a wedding, party, professional event,
                or simply want to refresh your look, our beauty experts are here
                to help you look and feel your best.

                Book your appointment today and enjoy a premium salon experience.

            </p>

            <a href="beauty_salon.php#appointments"



                class="btn btn-lg btn-danger px-5 mt-3">

                <i class="bi bi-calendar-check"></i>

                Book Appointment

            </a>

        </div>

    </section>



    <!-- Footer -->

    <footer class="bg-dark text-white pt-5 pb-3">

        <div class="container">

            <div class="row">

                <div class="col-lg-4 mb-4">

                    <?php if (!empty($settings["logo"])) { ?>

                        <img

                            src="uploads/<?php echo htmlspecialchars($settings["logo"]); ?>"

                            width="80"

                            height="80"

                            class="rounded-circle mb-3">

                    <?php } ?>

                    <h4>

                        <?php echo htmlspecialchars($settings["salon_name"]); ?>

                    </h4>

                    <p>

                        <?php echo nl2br(htmlspecialchars($settings["address"])); ?>

                    </p>

                </div>

                <div class="col-lg-4 mb-4">

                    <h5 class="mb-3">

                        Contact Information

                    </h5>

                    <p>

                        <i class="bi bi-envelope-fill"></i>

                        <?php echo htmlspecialchars($settings["email"]); ?>

                    </p>

                    <p>

                        <i class="bi bi-telephone-fill"></i>

                        <?php echo htmlspecialchars($settings["phone"]); ?>

                    </p>

                </div>

                <div class="col-lg-4 mb-4">

                    <h5 class="mb-3">

                        Opening Hours

                    </h5>

                    <p>

                        <?php echo nl2br(htmlspecialchars($settings["opening_hours"])); ?>

                    </p>

                </div>

            </div>

            <hr class="border-secondary">

            <div class="text-center">

                <a href="https://facebook.com" class="text-white me-3">

                    <i class="bi bi-facebook fs-4"></i>

                </a>

                <a href="https://instagram.com" class="text-white me-3">

                    <i class="bi bi-instagram fs-4"></i>

                </a>

                <a href="https://wa.me/" class="text-white">

                    <i class="bi bi-whatsapp fs-4"></i>

                </a>

                <p class="mt-4 mb-0">

                    © <?php echo date("Y"); ?>

                    <?php echo htmlspecialchars($settings["salon_name"]); ?>

                    All Rights Reserved.

                </p>

            </div>

        </div>

    </footer>

    <!-- ================= Back To Top ================= -->

    <button

        id="topBtn"

        class="btn btn-danger rounded-circle"

        style="position:fixed;
bottom:25px;
right:25px;
display:none;
width:55px;
height:55px;
z-index:999;">

        <i class="bi bi-arrow-up"></i>

    </button>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        const topBtn = document.getElementById("topBtn");

        window.onscroll = function() {

            if (document.documentElement.scrollTop > 300) {

                topBtn.style.display = "block";

            } else {

                topBtn.style.display = "none";

            }

        };

        topBtn.onclick = function() {

            window.scrollTo({

                top: 0,

                behavior: "smooth"

            });

        };
    </script>

</body>

</html>