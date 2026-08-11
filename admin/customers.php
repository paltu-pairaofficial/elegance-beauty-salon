<?php
include "auth.php";
include "../db.php";

$search = isset($_GET["search"]) ? trim($_GET["search"]) : "";

$where = "";
if ($search != "") {
    $s = mysqli_real_escape_string($conn, $search);
    $where = "WHERE name LIKE '%$s%' OR phone LIKE '%$s%' OR email LIKE '%$s%'";
}

$sql = "SELECT name, phone, email, COUNT(*) AS total_appointments, MAX(created_at) AS last_visit
        FROM enquiries
        $where
        GROUP BY phone, email, name
        ORDER BY last_visit DESC";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Customers</title>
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
        .box{background:white;border-radius:16px;box-shadow:0 4px 20px rgba(0,0,0,.07);padding:25px;}
    </style>
</head>
<body>

<div class="sidebar">
    <h4>Elegance<br> Admin</h4>
    <a href="dashboard.php">Dashboard</a>
    <a href="enquiries.php">Appointments</a>
    <a href="customers.php" class="active">Customers</a>
    <a href="reports.php">Reports</a>
    <a href="settings.php">Settings</a>
    <a href="logout.php">Logout</a>
</div>

<div class="main">
    <div class="box mb-4">
        <h3>Customers</h3>
        <form method="GET" class="row g-3 mt-2">
            <div class="col-md-10">
                <input type="text" name="search" class="form-control" value="<?php echo htmlspecialchars($search); ?>" placeholder="Search customer name, phone or email">
            </div>
            <div class="col-md-2">
                <button class="btn btn-dark w-100">Search</button>
            </div>
        </form>
    </div>

    <div class="box">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Name</th>
                    <th>Phone</th>
                    <th>Email</th>
                    <th>Total Appointments</th>
                    <th>Last Visit</th>
                </tr>
            </thead>
            <tbody>
            <?php while($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td><?php echo htmlspecialchars($row["name"]); ?></td>
                    <td><?php echo htmlspecialchars($row["phone"]); ?></td>
                    <td><?php echo htmlspecialchars($row["email"]); ?></td>
                    <td><span class="badge bg-dark"><?php echo $row["total_appointments"]; ?></span></td>
                    <td><?php echo $row["last_visit"]; ?></td>
                </tr>
            <?php } ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>