<?php
include "auth.php";
include "../db.php";

$id = $_GET["id"];

$sql = "DELETE FROM enquiries WHERE id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);

if (mysqli_stmt_execute($stmt)) {
    header("Location: enquiries.php");
    exit();
} else {
    echo "Delete failed.";
}
?>