<?php
include "auth.php";
include "../db.php";

$id = $_GET["id"];

$sql = "SELECT * FROM enquiries WHERE id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$row = mysqli_fetch_assoc($result);

if (!$row) {
    die("Appointment not found.");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["name"]);
    $phone = trim($_POST["phone"]);
    $email = trim($_POST["email"]);
    $service = trim($_POST["service"]);
    $message = trim($_POST["message"]);
    $status = trim($_POST["status"]);
    $appointment_date = trim($_POST["appointment_date"]);
    $appointment_time = trim($_POST["appointment_time"]);

    $update = "UPDATE enquiries 
           SET name=?, phone=?, email=?, service=?, message=?, status=?, appointment_date=?, appointment_time=? 
           WHERE id=?";

    $stmt = mysqli_prepare($conn, $update);
    mysqli_stmt_bind_param($stmt, "ssssssssi", $name, $phone, $email, $service, $message, $status, $appointment_date, $appointment_time, $id);
    if (mysqli_stmt_execute($stmt)) {
        header("Location: enquiries.php");
        exit();
    } else {
        echo "Update failed.";
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Edit Appointment</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>


      body {
            background: #321674;
            font-family: Arial, sans-serif;
        }
</style>


</head>

<body class="bglight">

    <div class="container mt-5">
        <div class="card shadow p-4">
            <h3 class="mb-4">Edit Appointment</h3>

            <form method="POST">

                <div class="mb-3">
                    <label>Name</label>
                    <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($row['name']); ?>" required>
                </div>

                <div class="mb-3">
                    <label>Phone</label>
                    <input type="text" name="phone" class="form-control" value="<?php echo htmlspecialchars($row['phone']); ?>" required>
                </div>

                <div class="mb-3">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($row['email']); ?>" required>
                </div>

                <div class="mb-3">
                    <label>Service</label>
                    <select name="service" class="form-select">
                        <option <?php if ($row['service'] == "Threading") echo "selected"; ?>>Threading</option>
                        <option <?php if ($row['service'] == "Waxing") echo "selected"; ?>>Waxing</option>
                        <option <?php if ($row['service'] == "Tints") echo "selected"; ?>>Tints</option>
                        <option <?php if ($row['service'] == "Extensions") echo "selected"; ?>>Extensions</option>
                        <option <?php if ($row['service'] == "Henna Art") echo "selected"; ?>>Henna Art</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label>Message</label>
                    <textarea name="message" class="form-control" rows="4"><?php echo htmlspecialchars($row['message']); ?></textarea>
                </div>

                <div class="mb-3">
                    <label>Status</label>
                    <select name="status" class="form-select">
                        <option <?php if ($row['status'] == "Pending") echo "selected"; ?>>Pending</option>
                        <option <?php if ($row['status'] == "Confirmed") echo "selected"; ?>>Confirmed</option>
                        <option <?php if ($row['status'] == "Cancelled") echo "selected"; ?>>Cancelled</option>
                        <option <?php if ($row['status'] == "Completed") echo "selected"; ?>>Completed</option>
                    </select>

                </div>

                <div class="mb-3">
                    <label>Appointment Date</label>
                    <input type="date" name="appointment_date" class="form-control" value="<?php echo htmlspecialchars($row['appointment_date']); ?>">
                </div>

                <div class="mb-3">
                    <label>Appointment Time</label>
                    <input type="time" name="appointment_time" class="form-control" value="<?php echo htmlspecialchars($row['appointment_time']); ?>">
                </div>

                <button type="submit" class="btn btn-dark">Update Appointment</button>
                <a href="enquiries.php" class="btn btn-secondary">Back</a>

            </form>
        </div>
    </div>

</body>

</html>