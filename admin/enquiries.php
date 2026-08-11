<?php
include "auth.php";
include "../db.php";

$limit = 10;
$page = isset($_GET["page"]) ? (int)$_GET["page"] : 1;
if ($page < 1) {
    $page = 1;
}
$offset = ($page - 1) * $limit;

$search = isset($_GET["search"]) ? trim($_GET["search"]) : "";
$status = isset($_GET["status"]) ? trim($_GET["status"]) : "";
$service = isset($_GET["service"]) ? trim($_GET["service"]) : "";
$from_date = isset($_GET["from_date"]) ? trim($_GET["from_date"]) : "";
$to_date = isset($_GET["to_date"]) ? trim($_GET["to_date"]) : "";
$where = "WHERE 1";

if ($search != "") {
    $searchSafe = mysqli_real_escape_string($conn, $search);
    $where .= " AND (name LIKE '%$searchSafe%' OR phone LIKE '%$searchSafe%' OR email LIKE '%$searchSafe%')";
}

if ($status != "") {
    $statusSafe = mysqli_real_escape_string($conn, $status);
    $where .= " AND status='$statusSafe'";
}

if ($service != "") {
    $serviceSafe = mysqli_real_escape_string($conn, $service);
    $where .= " AND service='$serviceSafe'";
}
if ($from_date != "" && $to_date != "") {
    $where .= " AND DATE(created_at) BETWEEN '$from_date' AND '$to_date'";
}
$countSql = "SELECT COUNT(*) AS total FROM enquiries $where";
$countResult = mysqli_query($conn, $countSql);
$totalRecords = mysqli_fetch_assoc($countResult)["total"];
$totalPages = ceil($totalRecords / $limit);

$sql = "SELECT * FROM enquiries $where ORDER BY id DESC LIMIT $limit OFFSET $offset";
$result = mysqli_query($conn, $sql);


// if ($row['status'] == "Pending") {
//     echo '<span class="badge bg-warning">Pending</span>';
// } elseif ($row['status'] == "Confirmed") {
//     echo '<span class="badge bg-success">Confirmed</span>';
// } else {
//     echo '<span class="badge bg-danger">Cancelled</span>';
// }

?>


<!DOCTYPE html>
<html>

<head>
    <title>Manage Appointments</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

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
            background: linear-gradient(135deg,
                    #e91e63,
                    #9c27b0,
                    #3f51b5);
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

        .topbar,
        .card-box {
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, .07);
            padding: 25px;
        }

        .badge {
            padding: 8px 12px;
        }
    </style>
</head>

<body>

    <div class="sidebar">
       <h4 >
    Elegance
    <br>
    Admin
</h4>
        <a href="dashboard.php">Dashboard</a>
        <a href="enquiries.php" class="active">Appointments</a>
        <a href="customers.php">Customers</a>
    <a href="reports.php">Reports</a>
    <a href="settings.php">Settings</a>
    <a href="logout.php">Logout</a>
    </div>

    <div class="main">

        <div class="topbar d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="mb-0">Manage Appointments</h3>
                <small>Search, filter, confirm, cancel and delete appointments</small>
            </div>

            <a href="dashboard.php" class="btn btn-dark btn-sm">Dashboard</a>
        </div>

        <div class="card-box mb-4">
            <form method="GET" class="row g-3">

                <div class="col-md-4">
                    <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>" class="form-control" placeholder="Search name, phone, email">
                </div>

                <div class="col-md-3">
                    <select name="status" class="form-select">
                        <option value="">All Status</option>
                        <option value="Pending" <?php if ($status == "Pending") echo "selected"; ?>>Pending</option>
                        <option value="Confirmed" <?php if ($status == "Confirmed") echo "selected"; ?>>Confirmed</option>
                        <option value="Cancelled" <?php if ($status == "Cancelled") echo "selected"; ?>>Cancelled</option>
                        <option value="Completed" <?php if ($status == "Completed") echo "selected"; ?>>Completed</option>
                    </select>
                </div>

                <div class="col-md-3">
                    <select name="service" class="form-select">
                        <option value="">All Services</option>

                        <option value="Hair Cut" <?php if ($service == "Hair Cut") echo "selected"; ?>>Hair Cut</option>

                        <option value="Hair Spa" <?php if ($service == "Hair Spa") echo "selected"; ?>>Hair Spa</option>

                        <option value="Hair Coloring" <?php if ($service == "Hair Coloring") echo "selected"; ?>>Hair Coloring</option>

                        <option value="Hair Styling" <?php if ($service == "Hair Styling") echo "selected"; ?>>Hair Styling</option>

                        <option value="Facial" <?php if ($service == "Facial") echo "selected"; ?>>Facial</option>

                        <option value="Clean Up" <?php if ($service == "Clean Up") echo "selected"; ?>>Clean Up</option>

                        <option value="Skin Treatment" <?php if ($service == "Skin Treatment") echo "selected"; ?>>Skin Treatment</option>

                        <option value="Eyebrow Threading" <?php if ($service == "Eyebrow Threading") echo "selected"; ?>>Eyebrow Threading</option>

                        <option value="Upper Lip Threading" <?php if ($service == "Upper Lip Threading") echo "selected"; ?>>Upper Lip Threading</option>

                        <option value="Waxing" <?php if ($service == "Waxing") echo "selected"; ?>>Waxing</option>

                        <option value="Manicure" <?php if ($service == "Manicure") echo "selected"; ?>>Manicure</option>

                        <option value="Pedicure" <?php if ($service == "Pedicure") echo "selected"; ?>>Pedicure</option>

                        <option value="Nail Art" <?php if ($service == "Nail Art") echo "selected"; ?>>Nail Art</option>

                        <option value="Makeup" <?php if ($service == "Makeup") echo "selected"; ?>>Makeup</option>

                        <option value="Bridal Makeup" <?php if ($service == "Bridal Makeup") echo "selected"; ?>>Bridal Makeup</option>

                        <option value="Party Makeup" <?php if ($service == "Party Makeup") echo "selected"; ?>>Party Makeup</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <input type="date" name="from_date" value="<?php echo htmlspecialchars($from_date); ?>" class="form-control" placeholder="From Date">
                </div>

                <div class="col-md-2">
                    <input type="date" name="to_date" value="<?php echo htmlspecialchars($to_date); ?>" class="form-control" placeholder="To Date">
                </div>
                <div class="col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-dark w-100">Filter</button>
                    <a href="enquiries.php" class="btn btn-outline-secondary">Reset</a>
                </div>

            </form>
        </div>

        <div class="card-box">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="mb-0">Appointments List</h5>
                <span class="badge bg-dark"><?php echo $totalRecords; ?> Records</span>
            </div>

            <div class="table-responsive">
                <table class="table table-hover table-bordered align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Customer</th>
                            <th>Contact</th>
                            <th>Service</th>
                            <th>Message</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Appointment Date</th>
                            <th>Appointment Time</th>

                            <th width="260">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if (mysqli_num_rows($result) > 0) { ?>
                            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                                <tr>
                                    <td><?php echo $row["id"]; ?></td>

                                    <td>
                                        <strong><?php echo htmlspecialchars($row["name"]); ?></strong>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($row["phone"]); ?><br>
                                        <small><?php echo htmlspecialchars($row["email"]); ?></small>
                                    </td>

                                    <td><?php echo htmlspecialchars($row["service"]); ?></td>

                                    <td><?php echo htmlspecialchars($row["message"]); ?></td>
                                    <td>
                                        <?php
                                        if ($row["status"] == "Confirmed") {
                                            echo '<span class="badge bg-success">Confirmed</span>';
                                        } elseif ($row["status"] == "Cancelled") {
                                            echo '<span class="badge bg-danger">Cancelled</span>';
                                        } elseif ($row["status"] == "Completed") {
                                            echo '<span class="badge bg-primary">Completed</span>';
                                        } else {
                                            echo '<span class="badge bg-warning text-dark">Pending</span>';
                                        }
                                        ?>
                                    </td>

                                    <td>
                                        <?php echo date("d M Y", strtotime($row["created_at"])); ?>
                                    </td>

                                    <td>
                                        <?php echo date("d M Y", strtotime($row["appointment_date"])); ?>
                                    </td>

                                    <td>
                                        <?php echo date("h:i A", strtotime($row["appointment_time"])); ?>
                                    </td>

                                    <td>
                                        <button type="button" class="btn btn-secondary btn-sm mt-1" data-bs-toggle="modal" data-bs-target="#viewModal<?php echo $row['id']; ?>">
                                            View
                                        </button>
                                        <a href="edit-enquiry.php?id=<?php echo $row['id']; ?>" class="btn btn-info btn-sm mt-1">
                                            Edit
                                        </a>

                                        <a href="update-status.php?id=<?php echo $row['id']; ?>&status=Confirmed" class="btn btn-success btn-sm mt-1">
                                            Confirm
                                        </a>

                                        <a href="update-status.php?id=<?php echo $row['id']; ?>&status=Cancelled" class="btn btn-warning btn-sm mt-1">
                                            Cancel
                                        </a>

                                        <a href="update-status.php?id=<?php echo $row['id']; ?>&status=Completed" class="btn btn-primary btn-sm mt-1">
                                            Done
                                        </a>

                                        <a href="delete-enquiry.php?id=<?php echo $row['id']; ?>"
                                            onclick="return confirm('Are you sure you want to delete this appointment?')"
                                            class="btn btn-danger btn-sm mt-1">
                                            Delete
                                        </a>
                                    </td>
                                    <div class="modal fade" id="viewModal<?php echo $row['id']; ?>" tabindex="-1">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content">

                                                <div class="modal-header bg-dark text-white">
                                                    <h5 class="modal-title">Appointment Details</h5>
                                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                                </div>

                                                <div class="modal-body">
                                                    <p><strong>Name:</strong> <?php echo htmlspecialchars($row["name"]); ?></p>
                                                    <p><strong>Phone:</strong> <?php echo htmlspecialchars($row["phone"]); ?></p>
                                                    <p><strong>Email:</strong> <?php echo htmlspecialchars($row["email"]); ?></p>
                                                    <p><strong>Service:</strong> <?php echo htmlspecialchars($row["service"]); ?></p>
                                                    <p><strong>Message:</strong> <?php echo htmlspecialchars($row["message"]); ?></p>
                                                    <p><strong>Status:</strong> <?php echo htmlspecialchars($row["status"]); ?></p>
                                                    <p><strong>Appointment Date:</strong>
                                                        <?php echo htmlspecialchars($row["appointment_date"] ?? "-"); ?>
                                                    </p>

                                                    <p><strong>Appointment Time:</strong>
                                                        <?php echo htmlspecialchars($row["appointment_time"] ?? "-"); ?>
                                                    </p>
                                                    <p><strong>Date:</strong> <?php echo htmlspecialchars($row["created_at"]); ?></p>
                                                </div>

                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-dark" data-bs-dismiss="modal">Close</button>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </tr>
                            <?php } ?>
                        <?php } else { ?>
                            <tr>
                                <td colspan="8" class="text-center">No appointments found.</td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>

            <?php if ($totalPages > 1) { ?>
                <nav>
                    <ul class="pagination justify-content-center mt-4">
                        <?php for ($i = 1; $i <= $totalPages; $i++) { ?>
                            <li class="page-item <?php if ($page == $i) echo 'active'; ?>">
                                <!-- <a class="page-link" href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>&status=<?php echo urlencode($status); ?>&service=<?php echo urlencode($service); ?>"> -->
                                <a class="page-link" href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>&status=<?php echo urlencode($status); ?>&service=<?php echo urlencode($service); ?>&from_date=<?php echo urlencode($from_date); ?>&to_date=<?php echo urlencode($to_date); ?>">
                                    <?php echo $i; ?>
                                </a>
                            </li>
                        <?php } ?>
                    </ul>
                </nav>
            <?php } ?>

        </div>

    </div>

</body>

</html>