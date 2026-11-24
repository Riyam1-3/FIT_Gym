<?php
// Added by Maysm: Start PHP session before <html> tag
session_start();

// Added by Maysm: Destroy session when user clicks Logout (?logout=true)
if (isset($_GET['logout'])) {
    session_unset();
    session_destroy();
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
    <p style="color: #ffd43b; font-weight: bold; margin-bottom: 15px;">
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
        /* -------------------------------------------------------------------
           TODO for نوض (Database - MySQL):
           Fetch user bookings from database instead of $_SESSION:
           $user_email = $_SESSION['user_email'];
           $result = mysqli_query($con, "SELECT * FROM bookings WHERE email='$user_email'");
           while ($row = mysqli_fetch_array($result)) { ... }
           ------------------------------------------------------------------- */
        if (isset($_SESSION['bookings']) && count($_SESSION['bookings']) > 0) {
            foreach ($_SESSION['bookings'] as $item) {
                echo "<p style='margin-top:10px; border-bottom:1px solid #51463B; padding-bottom:8px;'>" .
                     "<strong>" . htmlspecialchars(ucfirst($item['type'])) . ":</strong> " . htmlspecialchars($item['name']) .
                     " | <strong>Date:</strong> " . htmlspecialchars($item['date']) .
                     " | <strong>Time:</strong> " . htmlspecialchars($item['time']) . "</p>";
            }
        } else {
            echo "<p>You have no bookings yet. Explore our Trainers, Classes, or Memberships!</p>";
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
