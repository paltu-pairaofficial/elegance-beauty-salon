<?php
include "auth.php";
include "../db.php";

$id = $_GET["id"];
$status = $_GET["status"];

$allowed = ["Pending", "Confirmed", "Cancelled", "Completed"];

if (!in_array($status, $allowed)) {
    die("Invalid status.");
}

$sql = "UPDATE enquiries SET status = ? WHERE id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "si", $status, $id);

if (mysqli_stmt_execute($stmt)) {
    header("Location: enquiries.php");
    exit();
} else {
    echo "Status update failed.";
}
?>