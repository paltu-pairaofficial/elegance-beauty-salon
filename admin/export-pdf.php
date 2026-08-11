<?php
include "auth.php";
include "../db.php";

$sql = "SELECT * FROM enquiries ORDER BY id ASC";
$result = mysqli_query($conn, $sql);
$sql = "Select * FROM enquiries ORDER BY id ASc";
$result = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html>

<head>
    <title>PDF Report</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 30px;
            background: #fff0f6;
        }

        h2 {
            text-align: center;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
        }

        th,
        td {
            border: 1px solid #333;
            padding: 8px;
            font-size: 13px;
        }

        th {
            background: #eee;
        }

        .btn {
            padding: 10px 20px;
            background: #111;
            color: white;
            border: 0;
            cursor: pointer;
            margin-bottom: 20px;
        }

        @media print {
            .btn {
                display: none;
            }
        }
    </style>
</head>

<body>

    <button class="btn" onclick="window.print()">Save as PDF</button>

    <h2>Salon Appointment PDF Report</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Phone</th>
            <th>Email</th>
            <th>Service</th>
            <th>Status</th>
            <th>Booked On</th>
            <th>Appointment Date</th>
            <th>Appointment Time</th>

        </tr>

        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td><?php echo $row["id"]; ?></td>
                <td><?php echo $row["name"]; ?></td>
                <td><?php echo $row["phone"]; ?></td>
                <td><?php echo $row["email"]; ?></td>
                <td><?php echo $row["service"]; ?></td>
                <td><?php echo $row["status"]; ?></td>
                <td><?php echo $row["created_at"]; ?></td>
                <td><?php echo $row["appointment_date"]; ?></td>
                <td><?php echo $row["appointment_time"]; ?></td>

            </tr>
        <?php } ?>
    </table>



</body>

</html>