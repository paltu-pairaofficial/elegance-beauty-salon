<?php
include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["name"]);
    $phone = trim($_POST["phone"]);
    $email = trim($_POST["email"]);
    $service = trim($_POST["service"]);
    $message = trim($_POST["message"]);
    $appointment_date = trim($_POST["appointment_date"]);
    $appointment_time = trim($_POST["appointment_time"]);

    // Check if the selected slot is already booked
    $checkSql = "SELECT id
                 FROM enquiries
                 WHERE appointment_date = ?
                 AND appointment_time = ?";

    $checkStmt = mysqli_prepare($conn, $checkSql);

    mysqli_stmt_bind_param(
        $checkStmt,
        "ss",
        $appointment_date,
        $appointment_time
    );

    mysqli_stmt_execute($checkStmt);

    $result = mysqli_stmt_get_result($checkStmt);

    if (mysqli_num_rows($result) > 0) {

        echo "<script>
                alert('Sorry! This appointment time is already booked.');
                window.history.back();
              </script>";

        exit();

    }

    // Save appointment
    $sql = "INSERT INTO enquiries
    (name, phone, email, service, message, appointment_date, appointment_time)
    VALUES (?, ?, ?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "sssssss",
        $name,
        $phone,
        $email,
        $service,
        $message,
        $appointment_date,
        $appointment_time
    );

    if (mysqli_stmt_execute($stmt)) {

        header("Location: thankyou.php");
        exit();

    } else {

        echo "Something went wrong.";

    }

}
?>