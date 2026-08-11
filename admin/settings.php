<?php
include "auth.php";
include "../db.php";

$success = "";

$settings = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM settings WHERE id=1"));

if ($_SERVER["REQUEST_METHOD"] == "POST") {


    $salon_name = trim($_POST["salon_name"]);
    $phone = trim($_POST["phone"]);
    $email = trim($_POST["email"]);
    $address = trim($_POST["address"]);
    $opening_hours = trim($_POST["opening_hours"]);
    // Logo Upload
    $logo = $settings["logo"];

    if (!empty($_FILES["logo"]["name"])) {

    $extension = pathinfo(
    $_FILES["logo"]["name"],
    PATHINFO_EXTENSION
);

$logo = time() . "." . $extension;
$allowed = ["jpg","jpeg","png","webp"];

$extension = strtolower(pathinfo(
    $_FILES["logo"]["name"],
    PATHINFO_EXTENSION
));

if(!in_array($extension,$allowed)){

    die("Only JPG, JPEG, PNG and WEBP allowed.");

}
    }
    $sql = "UPDATE settings
SET
salon_name=?,
phone=?,
email=?,
address=?,
opening_hours=?,
logo=?
WHERE id=1";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param(
        $stmt,
        "ssssss",
        $salon_name,
        $phone,
        $email,
        $address,
        $opening_hours,
        $logo
    );



    if (mysqli_stmt_execute($stmt)) {
        $success = "Settings updated successfully.";
    }
}

$settings = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM settings WHERE id=1"));


?>

<!DOCTYPE html>
<html>

<head>
    <title>Settings</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #321674;
            font-family: Arial, sans-serif;
        }


        .sidebar {
            width: 280px;
            min-height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            padding: 30px 20px;
            background: linear-gradient(180deg, #2d3f66, #3a1a66);
        }

        .table-hover tbody tr:hover {
            background: #fff0f6;
        }

        .sidebar h4 {
            font-weight: 800;

            font-size: 37px;
            margin-bottom: 30px;
            animation: colorChange 4s infinite linear;
            font-family: Arial, Helvetica, sans-serif;
        }

        @keyframes colorChange {
            0% {
                color: #ff4b2b;
            }

            25% {
                color: #ffd200;
            }

            50% {
                color: #38ef7d;
            }

            75% {
                color: #00c6ff;
            }

            100% {
                color: #ff4b2b;
            }
        }

        .sidebar a {
            display: block;
            color: #d1d5db;
            text-decoration: none;
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 8px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #e91e63;
            color: white;
        }

        .main {
            margin-left: 270px;
            padding: 20px;
        }

        .box {
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, .07);
            padding: 25px;
        }
    </style>
</head>

<body>

    <div class="sidebar">
        <h4>
            Elegance
            <br>
            Admin
        </h4>
        <a href="dashboard.php">Dashboard</a>
        <a href="enquiries.php">Appointments</a>
        <a href="customers.php">Customers</a>
        <a href="reports.php">Reports</a>
        <a href="settings.php" class="active">Settings</a>
        <a href="logout.php">Logout</a>
    </div>

    <div class="main">
        <div class="box">
            <div class="d-flex justify-content-between align-items-center mb-4">

                <div>

                    <h3>Salon Settings</h3>

                    <p class="text-muted">
                        Manage your salon information
                    </p>

                </div>

                <a href="dashboard.php"
                    class="btn btn-dark">

                    Dashboard

                </a>

            </div>

            <?php if ($success != "") { ?>
                <div class="alert alert-success mt-3"><?php echo $success; ?></div>
            <?php } ?>

            <form method="POST" enctype="multipart/form-data" class="mt-4">
                <div class="mb-3">
                    <label>Salon Name</label>
                    <input type="text" name="salon_name" class="form-control" value="<?php echo htmlspecialchars($settings["salon_name"]); ?>">
                </div>

                <div class="mb-3">
                    <label>Phone</label>
                    <input type="text" name="phone" class="form-control" value="<?php echo htmlspecialchars($settings["phone"]); ?>">
                </div>

                <div class="mb-3">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($settings["email"]); ?>">
                </div>

                <div class="mb-3">
                    <label>Address</label>
                    <textarea name="address" class="form-control" rows="3"><?php echo htmlspecialchars($settings["address"]); ?></textarea>
                </div>

                <div class="mb-3">
                    <label>Opening Hours</label>
                    <textarea name="opening_hours" class="form-control" rows="3"><?php echo htmlspecialchars($settings["opening_hours"]); ?></textarea>
                </div>


                <div class="mb-3">
                    <label class="form-label">Salon Logo</label>

                    <input
                        type="file"
                        name="logo"
                        class="form-control"
                        accept=".jpg,.jpeg,.png,.webp">

                    <?php if (!empty($settings["logo"])) { ?>
                        <div class="mt-3">
                            <img src="../uploads/<?php echo $settings["logo"]; ?>"
                                width="150"
                                class="img-thumbnail">
                        </div>
                    <?php } ?>
                </div>
                <button type="submit" class="btn btn-success">Save Settings</button>
            </form>
        </div>
    </div>

</body>

</html>