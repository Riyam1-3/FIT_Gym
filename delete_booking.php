<?php
// Added by Nawd: Start session and connect to database
session_start();
include "db_connect.php";

// Added by Nood: Only logged-in members can delete
if (!isset($_SESSION['user_id'])) {
    header("Location: account.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$booking_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Added by Nood: Delete selected booking from database
$query = "DELETE FROM bookings
          WHERE booking_id = ? AND user_id = ?";

$stmt = mysqli_prepare($con, $query);

mysqli_stmt_bind_param($stmt, "ii", $booking_id, $user_id);

mysqli_stmt_execute($stmt);

header("Location: account.php");
exit();
?>
?>
