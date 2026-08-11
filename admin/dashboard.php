<!-- <?php
        include "auth.php";
        include "../db.php";

        $total = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM enquiries"))["total"];
        $pending = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM enquiries WHERE status='Pending'"))["total"];
        $confirmed = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM enquiries WHERE status='Confirmed'"))["total"];
        $cancelled = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM enquiries WHERE status='Cancelled'"))["total"];

        $recent = mysqli_query($conn, "SELECT * FROM enquiries ORDER BY id DESC LIMIT 5");
        ?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
    <div class="container-fluid">
        <span class="navbar-brand">Salon Admin Panel</span>
        <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
    </div>
</nav>

<div class="container mt-4">

    <h3>Dashboard</h3>

    <div class="row g-4 mt-2">
        <div class="col-md-3">
            <div class="card shadow p-3 text-center">
                <h5>Total</h5>
                <h2><?php echo $total; ?></h2>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow p-3 text-center">
                <h5>Pending</h5>
                <h2><?php echo $pending; ?></h2>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow p-3 text-center">
                <h5>Confirmed</h5>
                <h2><?php echo $confirmed; ?></h2>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow p-3 text-center">
                <h5>Cancelled</h5>
                <h2><?php echo $cancelled; ?></h2>
            </div>
        </div>
    </div>

    <div class="card shadow mt-5">
        <div class="card-header bg-dark text-white">
            Recent Appointments
        </div>

        <div class="card-body table-responsive">
            <table class="table table-bordered">
                <tr>
                    <th>Name</th>
                    <th>Phone</th>
                    <th>Service</th>
                    <th>Status</th>
                    <th>Date</th>
                </tr>

                <?php while ($row = mysqli_fetch_assoc($recent)) { ?>
                <tr>
                    <td><?php echo $row["name"]; ?></td>
                    <td><?php echo $row["phone"]; ?></td>
                    <td><?php echo $row["service"]; ?></td>
                    <td><?php echo $row["status"]; ?></td>
                    <td><?php echo $row["created_at"]; ?></td>
                </tr>
                <?php } ?>
            </table>
        </div>
    </div>

</div>

</body>
</html> -->


<?php
include "auth.php";
include "../db.php";

// new addition

/* STEP 1 */
$limit = 20;

/* STEP 2 */
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;

if($page < 1){
    $page = 1;
}

/* STEP 3 */
$offset = ($page - 1) * $limit;

/* STEP 4 */
$totalResult = mysqli_query($conn,
"SELECT COUNT(*) AS total FROM enquiries");

$totalRow = mysqli_fetch_assoc($totalResult);

$totalRecords = $totalRow['total'];

/* STEP 5 */
$totalPages = ceil($totalRecords / $limit);

/* STEP 6 */
$recent = mysqli_query($conn,
"SELECT *
FROM enquiries
ORDER BY id DESC
LIMIT $limit OFFSET $offset");
// new addintion 

$total = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM enquiries"))["total"];
$today = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM enquiries WHERE DATE(created_at)=CURDATE()"))["total"];
$pending = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM enquiries WHERE status='Pending'"))["total"];
$confirmed = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM enquiries WHERE status='Confirmed'"))["total"];
$cancelled = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM enquiries WHERE status='Cancelled'"))["total"];
$customers = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(DISTINCT phone) AS total FROM enquiries"))["total"];

$recent = mysqli_query($conn, "SELECT * FROM enquiries ORDER BY id DESC LIMIT 6");

$monthlyData = [];
for ($i = 5; $i >= 0; $i--) {
    $month = date("M", strtotime("-$i month"));
    $monthNum = date("m", strtotime("-$i month"));
    $year = date("Y", strtotime("-$i month"));

    $count = mysqli_fetch_assoc(mysqli_query($conn, "
        SELECT COUNT(*) AS total 
        FROM enquiries 
        WHERE MONTH(created_at)='$monthNum' AND YEAR(created_at)='$year'
    "))["total"];

    $monthlyData[] = ["month" => $month, "count" => $count];
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Advanced Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        body {
            background: #321674;
            font-family: Arial, sans-serif;
        }

        .topbar {
            background: linear-gradient(135deg,
                    #e91e63,
                    #9c27b0,
                    #3f51b5);
            padding: 25px 30px;
            border-radius: 18px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, .15);
            margin-bottom: 25px;
            color: white;
            animation: glowBar 3s infinite alternate;
        }

        @keyframes glowBar {
            from {
                box-shadow: 0 8px 25px rgba(233, 30, 99, .3);
            }

            to {
                box-shadow: 0 8px 35px rgba(156, 39, 176, .6);
            }
        }

        .dashboard-title {
            font-size: 32px;
            font-weight: 800;
            margin: 0;
            color: white;
            animation: slideIn 1.2s ease;
        }

        .dashboard-subtitle {
            font-size: 15px;
            opacity: .95;
            color: white;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(-30px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .logout-btn {
            border-radius: 30px;
            padding: 10px 22px;
            font-weight: 700;
            transition: .3s;
        }

        .logout-btn:hover {
            transform: scale(1.08);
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

        /* 
        .topbar {
            background: white;
            padding: 18px 25px;
            border-radius: 14px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, .06);
            margin-bottom: 25px;
        } */

        .stat-card {
            border: 0;
            border-radius: 18px;
            padding: 25px;
            color: white;
            box-shadow: 0 8px 25px rgba(0, 0, 0, .12);
            transition: .3s;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .stat-card h6 {
            color: white;
            opacity: .9;
            font-weight: 700;
        }

        .stat-card h2 {
            color: white;
            font-size: 32px;
            font-weight: 900;
        }

        /* .card-box {
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(56, 35, 35, 0.07);
            padding: 25px;
        } */
            
.chart-box{
    background: white;
    border-radius: 20px;
    padding: 25px;
    box-shadow: 0 8px 25px rgba(0,0,0,.08);
    transition: .3s;
}

.chart-box:hover{
    transform: translateY(-3px);
}

.chart-header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:20px;
    padding-bottom:15px;
    border-bottom:2px solid #f3f4f6;
}

.chart-subtitle{
    color:#6b7280;
    font-size:14px;
}

.chart-container{
    padding:10px;
    border-radius:15px;
    background:linear-gradient(
        180deg,
        rgba(233,30,99,.03),
        rgba(156,39,176,.03)
    );
}

        .badge {
            padding: 8px 12px;
        }

        .total-card {
            background: linear-gradient(135deg, #667eea, #764ba2);
        }

        .today-card {
            background: linear-gradient(135deg, #00c6ff, #0072ff);
        }

        .pending-card {
            background: linear-gradient(135deg, #f7971e, #ffd200);
        }

        .confirmed-card {
            background: linear-gradient(135deg, #11998e, #38ef7d);
        }

        .cancelled-card {
            background: linear-gradient(135deg, #ff416c, #ff4b2b);
        }

        .customer-card {
            background: linear-gradient(135deg, #8e2de2, #4c14ba);
        }

        /* .color-heading{
    font-size: 30px;
    font-weight: 800;
    background: linear-gradient(
        90deg,
        #e91e63,
        #ff9800,
        #9c27b0,
        #2196f3
    );
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    display: inline-block;
    position: relative;
}

.color-heading::after{
    content: "";
    display: block;
    width: 70%;
    height: 4px;
    margin-top: 5px;
    border-radius: 10px;
    background: linear-gradient(
        90deg,
        #e91e63,
        #ff9800,
        #9c27b0,
        #2196f3
    );
} */

        .color-heading {
            font-size: 30px;
            font-weight: 800;
            background: linear-gradient(90deg,
                    #e91e63,
                    #ff9800,
                    #9c27b0,
                    #2196f3,
                    #974d66);
            background-size: 300% auto;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: headingMove 4s linear infinite;
        }

        @keyframes headingMove {
            0% {
                background-position: 0% center;
            }

            100% {
                background-position: 300% center;
            }
        }


        /* Table Container */
        .table {
            border-radius: 15px;
            overflow: hidden;
        }

        /* Header */
        .table thead {
            background: linear-gradient(135deg,
                    #e91e63,
                    #9c27b0,
                    #3f51b5);
        }

        .table thead th {
            background: transparent !important;
            color: white !important;
            font-size: 16px;
            font-weight: 700;
            letter-spacing: .5px;
            padding: 15px;
            border: none;
        }

        /* Rows */
        .table tbody tr {
            transition: .3s;
            background: white;
        }

        .table tbody tr:nth-child(even) {
            background: #f8f6ff;
        }

        .table tbody tr:hover {
            transform: scale(1.01);
            background: #fff0f6 !important;
            box-shadow: 0 5px 15px rgba(233, 30, 99, .15);
        }

        /* Cells */
        .table tbody td {
            padding: 15px;
            vertical-align: middle;
            font-weight: 500;
        }

        /* Rounded table */
        .table-responsive {
            border-radius: 15px;
            overflow: hidden;
        }

        .btn-view-all {
            background: linear-gradient(135deg, #e91e63, #9c27b0);
            color: white;
            border: none;
            border-radius: 25px;
            padding: 8px 20px;
            font-weight: 700;
            box-shadow: 0 4px 12px rgba(156, 39, 176, .3);
            transition: all .3s ease;
        }

        .btn-view-all:hover {
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(156, 39, 176, .5);
        }

        /* .quick-btn{
    color:white;
    border:none;
    border-radius:15px;
    padding:12px;
    font-weight:700;
    transition:.3s;
    box-shadow:0 4px 12px rgba(0,0,0,.12);
}

.quick-btn:hover{
    color:white;
    transform:translateY(-3px);
    box-shadow:0 8px 20px rgba(0,0,0,.2);
} */

        .quick-btn {
            background: linear-gradient(135deg,
                    #e91e63,
                    #9c27b0,
                    #3f51b5);

            color: white;
            border: none;
            border-radius: 15px;
            padding: 12px;
            font-weight: 700;
            letter-spacing: .5px;
            transition: all .3s ease;
            box-shadow: 0 5px 15px rgba(156, 39, 176, .25);
        }

        .quick-btn:hover {
            color: white;
            transform: translateY(-4px);
            box-shadow: 0 10px 25px rgba(156, 39, 176, .4);
        }

        /* .appointment-btn {
            background: linear-gradient(135deg, #e91e63, #ff4081);
        }

        .reports-btn {
            background: linear-gradient(135deg, #3f51b5, #2196f3);
        }

        .settings-btn {
            background: linear-gradient(135deg, #9c27b0, #673ab7);
        }

        .customers-btn {
            background: linear-gradient(135deg, #00b09b, #96c93d);
        }

        .excel-btn {
            background: linear-gradient(135deg, #11998e, #38ef7d);
        }

        .pdf-btn {
            background: linear-gradient(135deg, #ff416c, #ff4b2b);
        }

        .print-btn {
            background: linear-gradient(135deg, #434343, #000000);
        } */
    </style>
</head>

<body>

    <div class="sidebar">
       <h4 >
    Elegance
    <br>
    Admin
</h4>
        <a href="dashboard.php" class="active">Dashboard</a>
        <a href="enquiries.php">Appointments</a>
        <a href="customers.php">Customers</a>
        <a href="reports.php">Reports</a>
        <a href="settings.php">Settings</a>
        <a href="logout.php">Logout</a>
    </div>

    <div class="main">
        <div class="topbar d-flex justify-content-between align-items-center">

            <div>
                <h2 class="dashboard-title">
                    👋 Welcome, Admin
                </h2>

                <div class="dashboard-subtitle">
                    Manage appointments, customers, reports and salon settings from one place.
                </div>
            </div>

            <a href="logout.php" class="btn btn-light logout-btn">
                🚪 Logout
            </a>

        </div>
        <div class="row g-4">

            <div class="col-md-4 col-lg-2">
                <div class="stat-card total-card">
                    <h6>Total</h6>
                    <h2><?php echo $total; ?></h2>
                </div>
            </div>

            <div class="col-md-4 col-lg-2">
                <div class="stat-card today-card">
                    <h6>Today</h6>
                    <h2><?php echo $today; ?></h2>
                </div>
            </div>

            <div class="col-md-4 col-lg-2">
                <div class="stat-card pending-card">
                    <h6>Pending</h6>
                    <h2><?php echo $pending; ?></h2>
                </div>
            </div>

            <div class="col-md-4 col-lg-2">
                <div class="stat-card confirmed-card">
                    <h6>Confirmed</h6>
                    <h2><?php echo $confirmed; ?></h2>
                </div>
            </div>

            <div class="col-md-4 col-lg-2">
                <div class="stat-card cancelled-card">
                    <h6>Cancelled</h6>
                    <h2><?php echo $cancelled; ?></h2>
                </div>
            </div>

            <div class="col-md-4 col-lg-2">
                <div class="stat-card customer-card">
                    <h6>Customers</h6>
                    <h2><?php echo $customers; ?></h2>
                </div>
            </div>

        </div>

        <div class="row g-4 mt-2">
            <div class="col-lg-8">
                <div class="chart-box">

                    <div class="chart-header">
                        <div>
                            <h3 class="color-heading mb-1">
                                📊 Monthly Appointments
                            </h3>
                            <small class="chart-subtitle">
                                Last 6 Months Performance Overview
                            </small>
                        </div>
                    </div>

                    <div class="chart-container">
                        <canvas id="monthlyChart"></canvas>
                    </div>

                </div>
            </div>

            <div class="col-lg-4">
                <div class="card-box">
         
                    <h5 class="mb-4 color-heading">Quick Actions</h5>

                    <a href="enquiries.php" class="btn quick-btn w-100 mb-3">
                        📅 Manage Appointments
                    </a>

                    <a href="reports.php" class="btn quick-btn w-100 mb-3">
                        📊 View Reports
                    </a>

                    <a href="settings.php" class="btn quick-btn w-100 mb-3">
                        ⚙️ Settings
                    </a>

                    <a href="customers.php" class="btn quick-btn w-100 mb-3">
                        👥 Customers
                    </a>

                    <a href="export-excel.php" class="btn quick-btn w-100 mb-3">
                        📈 Export Excel
                    </a>

                    <a href="export-pdf.php" class="btn quick-btn w-100 mb-3">
                        📄 Export PDF
                    </a>

                    <a href="print-report.php" class="btn quick-btn w-100">
                        🖨️ Print Report
                    </a>
                </div>
            </div>
        </div>

        <div class="card-box mt-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h3 class="color-heading">Recent Appointments</h3>
                <a href="enquiries.php" class="btn btn-view-all">
                    View All
                </a>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <th>Name</th>
                        <th>Phone</th>
                        <th>Service</th>
                        <th>Status</th>
                        <th>Booked On</th>
                        <th>Appointment Date</th>
                        <th>Appointment Time</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php while ($row = mysqli_fetch_assoc($recent)) { ?>
                            <tr>
                                <td><?php echo $row["name"]; ?></td>
                                <td><?php echo $row["phone"]; ?></td>
                                <td><?php echo $row["service"]; ?></td>
                                <td>
                                    <?php if ($row["status"] == "Confirmed") { ?>
                                        <span class="badge bg-success">Confirmed</span>
                                    <?php } elseif ($row["status"] == "Cancelled") { ?>
                                        <span class="badge bg-danger">Cancelled</span>
                                    <?php } else { ?>
                                        <span class="badge bg-warning text-dark">Pending</span>
                                    <?php } ?>
                                </td>
                                <td><?php echo $row["created_at"]; ?></td>
                                <td><?php echo $row["appointment_date"]; ?></td>
                                <td><?php echo $row["appointment_time"]; ?></td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>



        <nav class="mt-3">
<ul class="pagination">

<?php if($page > 1){ ?>
<li class="page-item">
<a class="page-link"
href="?page=<?php echo $page-1; ?>">
Previous
</a>
</li>
<?php } ?>

<?php
for($i=1;$i<=$totalPages;$i++){
?>
<li class="page-item <?php if($i==$page) echo 'active'; ?>">
<a class="page-link"
href="?page=<?php echo $i; ?>">
<?php echo $i; ?>
</a>
</li>
<?php } ?>

<?php if($page < $totalPages){ ?>
<li class="page-item">
<a class="page-link"
href="?page=<?php echo $page+1; ?>">
Next
</a>
</li>
<?php } ?>

</ul>
</nav>
    </div>

    <script>
        const ctx = document.getElementById('monthlyChart');

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: <?php echo json_encode(array_column($monthlyData, "month")); ?>,
                datasets: [{
                    label: 'Appointments',
                    data: <?php echo json_encode(array_column($monthlyData, "count")); ?>,
                    backgroundColor: '#5e2e3e',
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