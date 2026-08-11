<?php

include "db.php";

$date = $_GET['date'] ?? '';

if(empty($date)){
    echo json_encode([]);
    exit;
}

$sql = "SELECT appointment_time
        FROM enquiries
        WHERE appointment_date = ?";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param($stmt, "s", $date);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

$booked = [];

while($row = mysqli_fetch_assoc($result)){

    $booked[] = substr($row['appointment_time'],0,5);

}

header("Content-Type: application/json");

echo json_encode($booked);


