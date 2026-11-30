<?php
// Added by Maysm: Start PHP session before <html> tag
session_start();
// Added by Nood: Connect to MySQL database
include "db_connect.php";

// Added by Maysm: Destroy session when user clicks Logout (?logout=true)
if (isset($_GET['logout'])) {
    session_unset();
    session_destroy();
    header("Location: account.php");
    exit();
}

// Added by Maysm & Nood: Cancel membership directly in account.php
if (isset($_SESSION['user_id']) && isset($_GET['cancel_membership'])) {
    $membership_id = intval($_GET['cancel_membership']);
    $user_id = $_SESSION['user_id'];

    $stmt = mysqli_prepare($con, "DELETE FROM memberships WHERE membership_id = ? AND user_id = ?");
    mysqli_stmt_bind_param($stmt, "ii", $membership_id, $user_id);
    mysqli_stmt_execute($stmt);

    header("Location: account.php");
    exit();
}

// Added by Maysm & Nood: Delete booking directly in account.php
if (isset($_SESSION['user_id']) && isset($_GET['delete_booking'])) {
    $booking_id = intval($_GET['delete_booking']);
    $user_id = $_SESSION['user_id'];

    $stmt = mysqli_prepare($con, "DELETE FROM bookings WHERE booking_id = ? AND user_id = ?");
    mysqli_stmt_bind_param($stmt, "ii", $booking_id, $user_id);
    mysqli_stmt_execute($stmt);

    header("Location: account.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FIT Gym | Account</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <nav class="main-nav">
    <a href="index.html" class="logo">FIT<span>.</span></a>
    <div class="nav-links">
        <a href="index.html">Home</a>
        <a href="subscription.html">Memberships</a>
        <a href="trainers.html">Personal Trainers</a>
        <a href="classes.html">Classes</a>
        <a href="account.php" class="nav-account active">
            <?php echo isset($_SESSION['user_email']) ? "My Account" : "Login / Sign Up"; ?>
        </a>
    </div>
</nav>


<header class="page-header account-header">
    <p class="eyebrow">MEMBER AREA</p>
    <h2>
        <!-- Added by Maysm: Dynamic welcome message using $_SESSION -->
        <?php 
        if (isset($_SESSION['user_name'])) {
            echo "WELCOME, " . htmlspecialchars($_SESSION['user_name']);
        } else {
            echo "WELCOME To FIT COMMUNITY";
        }
        ?>
    </h2>
    <p>
        Your fitness journey starts with us
    </p>
    </header>

<!-- ACCOUNT SECTION -->
<section class="section account-section">
    <div class="section-heading"></div>
              <div><p class="eyebrow">MEMBER ACCESS</p>
     
    </div>
    <div class="card-grid two account-grid">

<!-- Added by Maysm: Show warning message if user was redirected from booking.php -->
<?php if (isset($_GET['auth_required']) && !isset($_SESSION['user_email'])) { ?>
    <p style="color: #96734F; font-weight: bold; margin-bottom: 15px;">
        Please login or create an account first to complete your booking!
    </p>
<?php } ?>

<!-- Added by Maysm: Show member dashboard and bookings if logged in -->
<?php if (isset($_SESSION['user_email'])) { ?>
    <div class="choice-container">
        <div class="choice-card">
            <span>ACTIVE MEMBER</span>
            <h2><?php echo htmlspecialchars($_SESSION['user_name']); ?></h2>
            <p>Email: <?php echo htmlspecialchars($_SESSION['user_email']); ?></p>
            <a href="booking.php"><strong>BOOK A SESSION →</strong></a>
        </div>

        <a href="account.php?logout=true" class="choice-card">
            <span>SESSION CONTROL</span>
            <h2>LOGOUT</h2>
            <p>End your current session safely.</p>
            <strong>SIGN OUT →</strong>
        </a>
    </div>

    <!-- Added by Maysm: Display member bookings stored in $_SESSION (Student 3 will replace with MySQL SELECT) -->
    <div class="choice-card" style="margin-top: 25px; max-width: 850px;">
        <span>MY BOOKINGS & MEMBERSHIPS</span>
        <h2>YOUR SCHEDULE</h2>

        <?php

// Added by Nawd: Read member bookings from database
$user_id = $_SESSION['user_id'];

$query = "SELECT * FROM bookings
          WHERE user_id = ?
          ORDER BY booking_date";

$stmt = mysqli_prepare($con, $query);

mysqli_stmt_bind_param($stmt, "i", $user_id);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) > 0) {

    while ($row = mysqli_fetch_assoc($result)) {

        echo "<p style='margin-top:10px; border-bottom:1px solid #51463B; padding-bottom:8px;'>";

        echo "<strong>" .
             htmlspecialchars(ucfirst($row['booking_type'])) .
             ":</strong> ";

        echo htmlspecialchars($row['booking_name']);

        echo " | <strong>Date:</strong> " .
             htmlspecialchars($row['booking_date']);

        echo " | <strong>Time:</strong> " .
             htmlspecialchars($row['booking_time']);

        echo " | <a href='edit_booking.php?id=" .
             $row['booking_id'] .
             "' style='color:#E8DFD2;'>Edit</a>";

        echo " | <a href='account.php?delete_booking=" .
             $row['booking_id'] .
             "' style='color:#ff6b6b;' onclick=\"return confirm('Cancel this booking?');\">Cancel</a>";

        echo "</p>";
    }

} else {

    

}


// Added by Nood: Read member memberships from database
$query2 = "SELECT memberships.*, plans.plan_name, plans.price, plans.duration
           FROM memberships
           JOIN plans ON memberships.plan_id = plans.plan_id
           WHERE memberships.user_id = ?";

$stmt2 = mysqli_prepare($con, $query2);

mysqli_stmt_bind_param($stmt2, "i", $user_id);

mysqli_stmt_execute($stmt2);

$result2 = mysqli_stmt_get_result($stmt2);

while ($row = mysqli_fetch_assoc($result2)) {

    echo "<p style='margin-top:10px; border-bottom:1px solid #51463B; padding-bottom:8px;'>";

    echo "<strong>Membership:</strong> " .
         htmlspecialchars($row['plan_name']);

    echo " (" . $row['price'] . " SAR / " .
         htmlspecialchars($row['duration']) . ")";

    echo " | <strong>Start:</strong> " .
         htmlspecialchars($row['start_date']);

    echo " | <strong>Payment:</strong> " .
         htmlspecialchars($row['payment_method']);

    echo " | <a href='account.php?cancel_membership=".
         $row['membership_id'] .
         "' style='color:#ff6b6b;' onclick=\"return confirm('Cancel this membership?');\">Cancel</a>";

    echo "</p>";
}

?>
        
    </div>
<?php } else { ?>
    <p>Choose how you want to continue:</p><br>
    <div class="choice-container">

        <a href="login.php" class="choice-card">
            <span>01 / LOGIN</span>
            <h2>WELCOME BACK</h2>
            <p>Already a member? Sign in to your account.</p>
            <strong>LOGIN NOW →</strong>
        </a>

        <a href="signup.php" class="choice-card">
            <span>02 / JOIN US</span>
            <h2>CREATE ACCOUNT</h2>
            <p>Become a member and start your journey.</p>
            <strong>SIGN UP NOW →</strong>
        </a>

    </div>
<?php } ?>

</section>
     

<footer class="footer">
    <a href="index.html" class="logo">FIT<span>.</span></a>
    <div class="social-links">
        <a href="https://web.whatsapp.com//"
           target="_blank">whatsapp</a>
        <a href="https://www.instagram.com/"
           target="_blank">Instagram</a>
        <a href="https://www.youtube.com/"
           target="_blank">YouTube</a>
        <a href="https://www.tiktok.com/"
           target="_blank">TikTok</a>
        <a href="https://www.snapchat.com/"
           target="_blank">Snapchat</a>
    </div>
    <small>
        © 2026 FIT Gym. All Rights Reserved.
    </small>
</footer>


</body>
</html>
