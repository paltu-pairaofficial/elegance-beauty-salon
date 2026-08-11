<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

include "db.php";

/* Get salon settings */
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
        Appointment | <?php echo htmlspecialchars($settings["salon_name"]); ?>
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
            box-shadow: 0 2px 15px rgba(0, 0, 0, .08);
        }


        .navbar-brand {
            font-weight: 800;
            color: var(--pink) !important;
            font-size: 26px;
        }


        .navbar-brand img {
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


        /* ================= PAGE HEADER ================= */

        .page-header {

            min-height: 530px;

            background:
                linear-gradient(
                    rgba(0, 0, 0, .45),
                    rgba(0, 0, 0, .55)
                ),
                url("https://static.wixstatic.com/media/2aa7c4_1dddeed5848b4227af68e4d8f9ea9f41~mv2.png/v1/fill/w_923,h_616,al_c,q_90,usm_0.66_1.00_0.01,enc_auto/2aa7c4_1dddeed5848b4227af68e4d8f9ea9f41~mv2.png")
                center/cover no-repeat;

            color: white;

            display: flex;
            align-items: center;

            text-align: center;

            padding: 80px 20px;
        }


        .page-header h1 {
            font-size: clamp(40px, 6vw, 70px);
            font-weight: 800;
        }


        .page-header p {
            font-size: 20px;
            max-width: 700px;
            margin: auto;
        }


        /* ================= SECTION TITLE ================= */

        .section-title {
            color: var(--pink);
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: .5px;
        }


        /* ================= APPOINTMENT BOX ================= */

        .appointment-box {
            background: #ffffff;
            padding: 40px;
            border-radius: 18px;
            box-shadow: 0 8px 35px rgba(0, 0, 0, .10);
        }


        .form-label {
            font-weight: 700;
        }


        .form-control,
        .form-select {
            min-height: 48px;
            border-radius: 8px;
        }


        .form-control:focus,
        .form-select:focus {
            border-color: var(--pink);

            box-shadow:
                0 0 0 .2rem rgba(233, 30, 99, .15);
        }


        /* ================= PINK BUTTON ================= */

        .btn-pink {
            background: var(--pink);
            color: #fff;
            border-radius: 30px;
            padding: 13px 32px;
            font-weight: 700;
            border: 2px solid var(--pink);
        }


        .btn-pink:hover {
            background: #c2185b;
            border-color: #c2185b;
            color: #fff;
        }


        /* ================= INFORMATION CARDS ================= */

        .info-card {

            background: var(--light-pink);

            padding: 30px;

            border-radius: 16px;

            /* IMPORTANT:
               Do NOT use height:100% here.
            */
        }


        .info-icon {

            width: 55px;
            height: 55px;

            background: var(--pink);

            color: white;

            border-radius: 50%;

            display: inline-flex;

            align-items: center;
            justify-content: center;

            font-size: 24px;

            margin-bottom: 15px;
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

            .appointment-box {
                padding: 25px;
            }


            .page-header {
                min-height: 420px;
                padding: 65px 20px;
            }


            .navbar-brand {
                font-size: 21px;
            }

        }


          .navbar-brand img {
      border: none;
      width: 150px;
      height: 70px;
    }

    </style>

</head>


<body>


    <!-- ================= NAVBAR ================= -->

    <nav class="navbar navbar-expand-lg sticky-top">

        <div class="container">


            <!-- Logo + Salon Name -->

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

            <!-- Mobile Button -->

            <button
                class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarMenu">

                <span class="navbar-toggler-icon"></span>

            </button>


            <!-- Navigation -->

            <div
                class="collapse navbar-collapse"
                id="navbarMenu">


                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">


                    <li class="nav-item">

                        <a
                            class="nav-link"
                            href="beauty_salon.php">

                            Home

                        </a>

                    </li>


                    <li class="nav-item">

                        <a
                            class="nav-link active"
                            href="appointment.php">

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
                            class="nav-link"
                            href="contact.php">

                            Contact Us

                        </a>

                    </li>


                </ul>

            </div>

        </div>

    </nav>



    <!-- ================= PAGE HEADER ================= -->

    <section class="page-header">

        <div class="container">

            <h1>
                Book Your Appointment
            </h1>


            <p class="mt-3">

                Relax, refresh and feel your best.
                Choose your preferred beauty service
                and appointment time.

            </p>

        </div>

    </section>



    <!-- ================= APPOINTMENT SECTION ================= -->

    <section class="py-5">

        <div class="container">


            <!-- Section Heading -->

            <div class="text-center mb-5">

                <h2 class="section-title">
                    Make An Appointment
                </h2>


                <p class="lead">

                    Fill in your details below and
                    choose your preferred service.

                </p>

            </div>



            <!-- FORM + INFORMATION -->

            <div class="row g-5">


                <!-- ================= FORM ================= -->

                <div class="col-lg-8">

                    <div class="appointment-box">


                        <form
                            action="submit-enquiry.php"
                            method="POST">


                            <div class="row g-4">


                                <!-- Full Name -->

                                <div class="col-md-6">

                                    <label class="form-label">
                                        Full Name
                                    </label>


                                    <input
                                        type="text"
                                        name="name"
                                        class="form-control"
                                        placeholder="Enter your full name"
                                        required>

                                </div>



                                <!-- Phone -->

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



                                <!-- Email -->

                                <div class="col-md-6">

                                    <label class="form-label">
                                        Email Address
                                    </label>


                                    <input
                                        type="email"
                                        name="email"
                                        class="form-control"
                                        placeholder="Enter email address"
                                        required>

                                </div>



                                <!-- Service -->

                                <div class="col-md-6">

                                    <label class="form-label">
                                        Select Service
                                    </label>


                                    <select
                                        name="service"
                                        class="form-select"
                                        required>


                                        <option value="">
                                            -- Select a Service --
                                        </option>


                                        <optgroup label="Hair Services">

                                            <option>Hair Cut</option>
                                            <option>Hair Styling</option>
                                            <option>Hair Coloring</option>
                                            <option>Hair Spa</option>

                                        </optgroup>


                                        <optgroup label="Skin Care">

                                            <option>Facial</option>
                                            <option>Clean Up</option>
                                            <option>Skin Treatment</option>

                                        </optgroup>


                                        <optgroup label="Beauty Services">

                                            <option>
                                                Eyebrow Threading
                                            </option>

                                            <option>
                                                Upper Lip Threading
                                            </option>

                                            <option>
                                                Full Face Threading
                                            </option>

                                            <option>
                                                Waxing
                                            </option>

                                            <option>
                                                Eyelash Extensions
                                            </option>

                                        </optgroup>


                                        <optgroup label="Nail Care">

                                            <option>Manicure</option>
                                            <option>Pedicure</option>
                                            <option>Nail Art</option>

                                        </optgroup>


                                        <optgroup label="Makeup">

                                            <option>Makeup</option>
                                            <option>Bridal Makeup</option>
                                            <option>Party Makeup</option>

                                        </optgroup>


                                        <optgroup label="Spa & Wellness">

                                            <option>
                                                Massage Therapy
                                            </option>

                                            <option>
                                                Spa Package
                                            </option>

                                        </optgroup>


                                        <optgroup label="Others">

                                            <option>
                                                Henna (Mehndi)
                                            </option>

                                        </optgroup>


                                    </select>

                                </div>



                                <!-- Date -->

                                <div class="col-md-6">

                                    <label class="form-label">
                                        Appointment Date
                                    </label>


                                    <input
                                        type="date"
                                        id="appointment_date"
                                        name="appointment_date"
                                        class="form-control"
                                        required>

                                </div>



                                <!-- Time -->

                                <div class="col-md-6">

                                    <label class="form-label">
                                        Appointment Time
                                    </label>


                                    <select
                                        name="appointment_time"
                                        id="appointment_time"
                                        class="form-select"
                                        required>


                                        <option value="">
                                            -- Select Time --
                                        </option>


                                    </select>

                                </div>



                                <!-- Message -->

                                <div class="col-12">

                                    <label class="form-label">
                                        Message
                                    </label>


                                    <textarea
                                        name="message"
                                        class="form-control"
                                        rows="5"
                                        placeholder="Tell us if you have any special request..."></textarea>

                                </div>



                                <!-- Submit -->

                                <div class="col-12 text-center">

                                    <button
                                        type="submit"
                                        class="btn btn-pink">

                                        <i
                                            class="bi bi-calendar-check me-2">
                                        </i>

                                        Book Appointment

                                    </button>

                                </div>


                            </div>

                        </form>

                    </div>

                </div>



                <!-- ================= INFORMATION ================= -->

                <div class="col-lg-4">


                    <!-- Opening Hours -->

                    <div class="info-card mb-4">

                        <div class="info-icon">

                            <i class="bi bi-clock"></i>

                        </div>


                        <h4>
                            Opening Hours
                        </h4>


                        <p>

                            <?php

                            echo nl2br(
                                htmlspecialchars(
                                    $settings["opening_hours"]
                                )
                            );

                            ?>

                        </p>

                    </div>



                    <!-- Address -->

                    <div class="info-card mb-4">

                        <div class="info-icon">

                            <i class="bi bi-geo-alt-fill"></i>

                        </div>


                        <h4>
                            Visit Us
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



                    <!-- Contact -->

                    <div class="info-card">

                        <div class="info-icon">

                            <i class="bi bi-telephone-fill"></i>

                        </div>


                        <h4>
                            Contact Us
                        </h4>


                        <p class="mb-1">

                            <strong>
                                Phone:
                            </strong>

                            <br>

                            <?php

                            echo htmlspecialchars(
                                $settings["phone"]
                            );

                            ?>

                        </p>


                        <p>

                            <strong>
                                Email:
                            </strong>

                            <br>

                            <?php

                            echo htmlspecialchars(
                                $settings["email"]
                            );

                            ?>

                        </p>

                    </div>


                </div>


            </div>

        </div>

    </section>



    <!-- ================= WHY BOOK WITH US ================= -->

    <section
        class="py-5"
        style="background:#fff0f6;">

        <div class="container">


            <div class="text-center mb-5">

                <h2 class="section-title">
                    Why Book With Us?
                </h2>


                <p class="lead">

                    Experience professional beauty care
                    in a comfortable environment.

                </p>

            </div>



            <div class="row g-4 text-center">


                <!-- Professional Services -->

                <div class="col-md-4">

                    <div class="p-4">

                        <i
                            class="bi bi-stars"
                            style="font-size:45px;color:#e91e63;">
                        </i>


                        <h4 class="mt-3">
                            Professional Services
                        </h4>


                        <p>

                            Our beauty professionals provide
                            quality treatments with attention
                            to detail.

                        </p>

                    </div>

                </div>



                <!-- Personalised Care -->

                <div class="col-md-4">

                    <div class="p-4">

                        <i
                            class="bi bi-heart"
                            style="font-size:45px;color:#e91e63;">
                        </i>


                        <h4 class="mt-3">
                            Personalised Care
                        </h4>


                        <p>

                            Every appointment is designed
                            around your beauty needs
                            and preferences.

                        </p>

                    </div>

                </div>



                <!-- Quality Products -->

                <div class="col-md-4">

                    <div class="p-4">

                        <i
                            class="bi bi-shield-check"
                            style="font-size:45px;color:#e91e63;">
                        </i>


                        <h4 class="mt-3">
                            Quality Products
                        </h4>


                        <p>

                            We focus on quality products
                            and professional beauty
                            techniques.

                        </p>

                    </div>

                </div>


            </div>

        </div>

    </section>



    <!-- ================= FOOTER ================= -->

    <footer class="footer py-5 pb-3">

        <div class="container">


            <div class="row g-4 text-center">


                <!-- Salon -->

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



                <!-- Social Links -->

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



                <!-- Useful Links -->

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
                            <a href="appointment.php">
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

                Copyright ©
                <?php echo date("Y"); ?>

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



    <!-- ================= APPOINTMENT TIME SCRIPT ================= -->

    <script>

        document.addEventListener(
            "DOMContentLoaded",
            function () {


                const dateInput =
                    document.getElementById(
                        "appointment_date"
                    );


                const timeSelect =
                    document.getElementById(
                        "appointment_time"
                    );


                if (!dateInput || !timeSelect) {
                    return;
                }



                /* ================= TODAY ================= */

                const today = new Date();

                today.setHours(
                    0,
                    0,
                    0,
                    0
                );


                const yyyy =
                    today.getFullYear();


                const mm =
                    String(
                        today.getMonth() + 1
                    ).padStart(2, "0");


                const dd =
                    String(
                        today.getDate()
                    ).padStart(2, "0");


                dateInput.min =
                    `${yyyy}-${mm}-${dd}`;



                /* ================= LOAD TIME SLOTS ================= */

                async function loadTimeSlots() {


                    if (!dateInput.value) {
                        return;
                    }


                    try {


                        const response =
                            await fetch(
                                "get-booked-slots.php?date="
                                +
                                encodeURIComponent(
                                    dateInput.value
                                )
                            );


                        if (!response.ok) {

                            throw new Error(
                                "Could not load booked slots."
                            );

                        }


                        const bookedSlots =
                            await response.json();


                        const selectedDate =
                            new Date(
                                dateInput.value
                                +
                                "T00:00:00"
                            );


                        const day =
                            selectedDate.getDay();


                        let startHour;
                        let endHour;



                        /* Sunday */

                        if (day === 0) {

                            startHour = 10;
                            endHour = 17;

                        }



                        /* Saturday */

                        else if (day === 6) {

                            startHour = 9;
                            endHour = 19;

                        }



                        /* Monday-Friday */

                        else {

                            startHour = 9;
                            endHour = 20;

                        }



                        timeSelect.innerHTML =
                            '<option value="">-- Select Time --</option>';



                        const now =
                            new Date();


                        const isToday =
                            selectedDate.getFullYear()
                            ===
                            now.getFullYear()

                            &&

                            selectedDate.getMonth()
                            ===
                            now.getMonth()

                            &&

                            selectedDate.getDate()
                            ===
                            now.getDate();



                        /* Generate slots */

                        for (
                            let hour = startHour;
                            hour < endHour;
                            hour++
                        ) {


                            [
                                "00",
                                "30"
                            ].forEach(
                                function (minute) {


                                    /* Skip past times */

                                    if (isToday) {


                                        const slot =
                                            new Date(
                                                selectedDate
                                            );


                                        slot.setHours(
                                            hour
                                        );


                                        slot.setMinutes(
                                            parseInt(
                                                minute
                                            )
                                        );


                                        slot.setSeconds(0);


                                        if (
                                            slot <= new Date()
                                        ) {

                                            return;

                                        }

                                    }



                                    const slotValue =
                                        String(
                                            hour
                                        ).padStart(
                                            2,
                                            "0"
                                        )
                                        +
                                        ":"
                                        +
                                        minute;



                                    const displayHour =
                                        hour % 12 || 12;



                                    const ampm =
                                        hour >= 12
                                            ? "PM"
                                            : "AM";



                                    const option =
                                        document.createElement(
                                            "option"
                                        );


                                    option.value =
                                        slotValue;



                                    /* Booked */

                                    if (
                                        Array.isArray(
                                            bookedSlots
                                        )
                                        &&
                                        bookedSlots.includes(
                                            slotValue
                                        )
                                    ) {


                                        option.textContent =
                                            displayHour
                                            +
                                            ":"
                                            +
                                            minute
                                            +
                                            " "
                                            +
                                            ampm
                                            +
                                            " (Booked)";


                                        option.disabled =
                                            true;

                                    }



                                    /* Available */

                                    else {


                                        option.textContent =
                                            displayHour
                                            +
                                            ":"
                                            +
                                            minute
                                            +
                                            " "
                                            +
                                            ampm;

                                    }



                                    timeSelect.appendChild(
                                        option
                                    );

                                }
                            );

                        }


                    }


                    catch (error) {


                        console.error(error);


                        timeSelect.innerHTML =
                            '<option value="">Unable to load time slots</option>';

                    }

                }



                /* Date changed */

                dateInput.addEventListener(
                    "change",
                    loadTimeSlots
                );


            }
        );

    </script>


</body>

</html>