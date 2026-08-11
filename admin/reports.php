<?php
include "auth.php";
include "../db.php";

$total = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM enquiries"))["total"];
$pending = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM enquiries WHERE status='Pending'"))["total"];
$confirmed = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM enquiries WHERE status='Confirmed'"))["total"];
$cancelled = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM enquiries WHERE status='Cancelled'"))["total"];
$completed = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM enquiries WHERE status='Completed'"))["total"];

$services = mysqli_query($conn, "SELECT service, COUNT(*) AS total FROM enquiries GROUP BY service ORDER BY total DESC");

$monthlyLabels = [];
$monthlyCounts = [];

for ($i = 5; $i >= 0; $i--) {
    $month = date("M", strtotime("-$i month"));
    $monthNum = date("m", strtotime("-$i month"));
    $year = date("Y", strtotime("-$i month"));

    $count = mysqli_fetch_assoc(mysqli_query($conn, "
        SELECT COUNT(*) AS total FROM enquiries
        WHERE MONTH(created_at)='$monthNum' AND YEAR(created_at)='$year'
    "))["total"];

    $monthlyLabels[] = $month;
    $monthlyCounts[] = $count;
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Reports</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
            background: #a95b7a;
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

        .stat {
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, .07);
            padding: 20px;
            text-align: center;
        }

        .stat h2 {
            font-weight: 900;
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
        <a href="reports.php" class="active">Reports</a>
        <a href="settings.php">Settings</a>
        <a href="logout.php">Logout</a>
    </div>

    <div class="main">
        <h3 class="mb-4 text-white">Reports & Analytics</h3>

        <div class="row g-4 mb-4">
            <div class="col-md">
                <div class="stat">
                    <h6>Total</h6>
                    <h2><?php echo $total; ?></h2>
                </div>
            </div>
            <div class="col-md">
                <div class="stat">
                    <h6>Pending</h6>
                    <h2><?php echo $pending; ?></h2>
                </div>
            </div>
            <div class="col-md">
                <div class="stat">
                    <h6>Confirmed</h6>
                    <h2><?php echo $confirmed; ?></h2>
                </div>
            </div>
            <div class="col-md">
                <div class="stat">
                    <h6>Cancelled</h6>
                    <h2><?php echo $cancelled; ?></h2>
                </div>
            </div>
            <div class="col-md">
                <div class="stat">
                    <h6>Completed</h6>
                    <h2><?php echo $completed; ?></h2>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="box">
                    <h5>Monthly Appointments</h5>
                    <canvas id="monthlyChart"></canvas>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="box">
                    <h5>Service-wise Report</h5>
                    <table class="table table-bordered mt-3">
                        <tr>
                            <th>Service</th>
                            <th>Total</th>
                        </tr>
                        <?php while ($row = mysqli_fetch_assoc($services)) { ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row["service"]); ?></td>
                                <td><?php echo $row["total"]; ?></td>
                            </tr>
                        <?php } ?>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
        new Chart(document.getElementById('monthlyChart'), {
            type: 'bar',
            data: {
                labels: <?php echo json_encode($monthlyLabels); ?>,
                datasets: [{
                    label: 'Appointments',
                    data: <?php echo json_encode($monthlyCounts); ?>,
                    backgroundColor: '#e91e63',
                    borderRadius: 8
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0
                        }
                    }
                }
            }
        });
    </script>

</body>

</html>