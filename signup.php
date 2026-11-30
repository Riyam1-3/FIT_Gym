<?php
// Added by Maysm: Start session to store user information after registration
session_start();

// Added by Nood: Connect to MySQL database
require_once 'db_connect.php';

$error_message = "";

// Added by Maysm: Server-side validation when form is submitted via POST
if (isset($_POST['signup_submit'])) {
    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Check if inputs are empty using PHP empty()
    if (empty($full_name)  empty($email)  empty($password) || empty($confirm_password)) {
        $error_message = "All fields are required!";
    } 
    elseif ($password != $confirm_password) {
        $error_message = "Passwords do not match!";
    } 
    else {

        /* -------------------------------------------------------------------
           Note for نوض (Database - MySQL):
           Insert $full_name, $email, $password into 'users' table here.
           ------------------------------------------------------------------- */

        // Added by Nood: Hash password before storing it in database
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Added by Nood: Insert new user into users table
        $stmt = mysqli_prepare($con, "INSERT INTO users (full_name, email, password) VALUES (?, ?, ?)");

        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "sss", $full_name, $email, $hashed_password);

            if (mysqli_stmt_execute($stmt)) {

                // Added by Maysm: Save user data in $_SESSION
                $_SESSION['user_name'] = $full_name;
                $_SESSION['user_email'] = $email;

                // Added by Nood: Store the new user's ID in session
                $_SESSION['user_id'] = mysqli_insert_id($con);

                // Added by Maysm: Return user to booking/subscription page if redirected from there, otherwise go to account.php
                if (isset($_SESSION['redirect_after_login'])) {
                    $target = $_SESSION['redirect_after_login'];
                    unset($_SESSION['redirect_after_login']);
                    header("Location: " . $target);
                } else {
                    header("Location: account.php");
                }
                exit();

            } else {
                // Added by Nood: Check if email already exists
                if (mysqli_errno($con) == 1062) {
                    $error_message = "This email is already registered!";
                } else {
                    $error_message = "Registration failed. Please try again.";
                }
            }

            mysqli_stmt_close($stmt);

        } else {
            $error_message = "Database error. Please try again.";
        }
    }
}
?>
<!-- Added by Maysm: Updated navigation link from account.html to account.php -->
<a href="account.php" class="back-link">← BACK</a>
 <link rel="stylesheet" href="style.css">
<div class="form-box">

    <h1>CREATE ACCOUNT.</h1>
    <p>Start building a stronger version of yourself.</p>

    <!-- Added by Maysm: Display PHP validation error message if any -->
    <?php if (!empty($error_message)) { ?>
        <p style="color: #ff6b6b; font-weight: bold;"><?php echo $error_message; ?></p>
    <?php } ?>

    <!-- Added by Maysm: Added method="post", action, and JS onsubmit validation -->
    <form method="post" action="signup.php" onsubmit="return validateSignup()">
        <label>Full Name</label>
        <!-- Added by Maysm: Added id (for JS) and name (for PHP $_POST) -->
        <input type="text" id="signup_name" name="full_name" placeholder="Enter your name" required>
        
        <label>Email Address</label>
        <!-- Added by Maysm: Added id (for JS) and name (for PHP $_POST) -->
        <input type="email" id="signup_email" name="email" placeholder="Enter your email" required>
        
        <label>Password</label>
        <!-- Added by Maysm: Added id (for JS) and name (for PHP $_POST) -->
        <input type="password" id="signup_password" name="password" placeholder="Create a password" required>
        
        <label>Confirm Password</label>
        <!-- Added by Maysm: Added id (for JS) and name (for PHP $_POST) -->
        <input type="password" id="signup_confirm" name="confirm_password" placeholder="Confirm your password" required>
        
        <!-- Added by Maysm: Added name attribute to submit button -->
        <button type="submit" name="signup_submit">CREATE ACCOUNT</button>
    </form>

    <p>Already a member?
        <!-- Added by Maysm: Updated link from login.html to login.php -->
        <a href="login.php">Login</a>
    </p>
</div>
<a href="account.php" class="back-link">← BACK</a>
<p>Already have an account?
    <a href="login.php">Login</a>
</p>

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

<!-- Added by Maysm: Link external JavaScript validation file -->
<script src="script.js"></script>
