<?php
include "auth.php";
include "../db.php";

header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment);filename=appointment-report.xls");

$sql = "SELECT * FROM enquiries ORDER BY id ASC";
$result = mysqli_query($conn, $sql);
?>

<table border="1">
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

    <?php while($row = mysqli_fetch_assoc($result)) { ?>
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