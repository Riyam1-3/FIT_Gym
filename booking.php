<?php
// Added by Maysm: Start PHP session before any HTML tag
session_start();
// Added by Nood: Connect to MySQL database
include "db_connect.php";

// Added by Maysm: Require login or signup before accessing booking page (for trainers, classes, and memberships)
if (!isset($_SESSION['user_email'])) {
    // Save the requested booking URL to return the user after login/signup
    $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
    header("Location: account.php?auth_required=1");
    exit();
}

$error_message = "";
$success_message = "";

// Added by Maysm: Read booking type and name from URL ($_GET) or form submission ($_POST)
$booking_type = isset($_GET['type']) ? $_GET['type'] : (isset($_POST['booking_type']) ? $_POST['booking_type'] : 'General');
$booking_name = isset($_GET['name']) ? $_GET['name'] : (isset($_POST['booking_name']) ? $_POST['booking_name'] : 'Session');

// Added by Maysm: Server-side validation when Booking form is submitted via POST
if (isset($_POST['booking_submit'])) {
    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $booking_date = $_POST['booking_date'];
    $booking_time = $_POST['booking_time'];

    // Check if any field is empty using PHP empty() function
    if (empty($full_name) || empty($email) || empty($booking_date) || empty($booking_time)) {
        $error_message = "Please fill in all booking fields!";
    } 
    else {
        // Added by Maysm: Store booking temporarily in $_SESSION so it appears in account.php
        if (!isset($_SESSION['bookings'])) {
            $_SESSION['bookings'] = array();
        }
        $_SESSION['bookings'][] = array(
            'type' => $booking_type,
            'name' => $booking_name,
            'date' => $booking_date,
            'time' => $booking_time
        );

        /* -------------------------------------------------------------------
           TODO for نوض (Database - MySQL):
           Insert booking record into 'bookings' table:
           $query = "INSERT INTO bookings (full_name, email, booking_type, booking_name, booking_date, booking_time) 
                     VALUES ('$full_name', '$email', '$booking_type', '$booking_name', '$booking_date', '$booking_time')";
           mysqli_query($con, $query) or die(mysqli_connect_error());
           ------------------------------------------------------------------- */
        // Added by Nood: Insert booking into bookings table
$user_id = $_SESSION['user_id'];

$query = "INSERT INTO bookings
          (user_id, booking_type, booking_name, booking_date, booking_time)
          VALUES (?, ?, ?, ?, ?)";

$stmt = mysqli_prepare($con, $query);

mysqli_stmt_bind_param(
    $stmt,
    "issss",
    $user_id,
    $booking_type,
    $booking_name,
    $booking_date,
    $booking_time
);

mysqli_stmt_execute($stmt);

        // Added by Student 2: Display confirmation message with link to view in account
        $success_message = "Booking confirmed for " . htmlspecialchars($full_name) . 
                           " (" . htmlspecialchars($booking_type) . ": " . htmlspecialchars($booking_name) . 
                           ") on " . htmlspecialchars($booking_date) . " at " . htmlspecialchars($booking_time) . ".";
    }
}
?>
<div class="booking-box">
 <link rel="stylesheet" href="style.css">

    <h1>BOOK YOUR SESSION</h1>
    <p>Choose your preferred date and time.</p>

    <div class="booking-details">

        <!-- Added by Maysm: Display dynamic type and selected trainer/class/membership using PHP -->
        <p>Booking Type:
            <strong id="bookingType"><?php echo htmlspecialchars($booking_type); ?></strong>
        </p>

        <p>Selected:
            <strong id="bookingName"><?php echo htmlspecialchars($booking_name); ?></strong>
        </p>

    </div>

    <!-- Added by Maysm: Display PHP validation error or booking confirmation message -->
    <?php if (!empty($error_message)) { ?>
        <p style="color: #ff6b6b; font-weight: bold; margin-bottom: 15px;"><?php echo $error_message; ?></p>
    <?php } ?>

    <?php if (!empty($success_message)) { ?>
        <p style="color: #8ce99a; font-weight: bold; margin-bottom: 15px;">
            <?php echo $success_message; ?>
            <br><a href="account.php" style="color: #E8DFD2; text-decoration: underline;">View in My Account →</a>
        </p>
    <?php } ?>

    <!-- Added by Maysm: Added method="post", action, and JS onsubmit validation -->
    <form id="bookingForm" method="post" action="booking.php" onsubmit="return validateBooking()">

        <!-- Added by Maysm: Hidden inputs to keep booking type and name after POST submit -->
        <input type="hidden" name="booking_type" value="<?php echo htmlspecialchars($booking_type); ?>">
        <input type="hidden" name="booking_name" value="<?php echo htmlspecialchars($booking_name); ?>">

        <label>Full Name</label>
        <!-- Added by Maysm: Auto-fill logged-in member name from $_SESSION -->
        <input type="text" id="book_name" name="full_name" placeholder="Enter your name" 
               value="<?php echo isset($_SESSION['user_name']) ? htmlspecialchars($_SESSION['user_name']) : ''; ?>" required>

        <label>Email Address</label>
        <!-- Added by Maysm: Auto-fill logged-in member email from $_SESSION -->
        <input type="email" id="book_email" name="email" placeholder="Enter your email" 
               value="<?php echo isset($_SESSION['user_email']) ? htmlspecialchars($_SESSION['user_email']) : ''; ?>" required>

        <label>Select Date</label>
        <input type="date" id="bookingDate" name="booking_date" required>

        <label>Select Time</label>
        <select id="bookingTime" name="booking_time" required>
            <option value="">Choose a time</option>
            <option>09:00 AM</option>
            <option>10:00 AM</option>
            <option>12:00 PM</option>
            <option>02:00 PM</option>
            <option>04:00 PM</option>
            <option>06:00 PM</option>
            <option>08:00 PM</option>
        </select>

        <button type="submit" name="booking_submit">CONFIRM BOOKING</button>

    </form>

    <a href="index.html" class="back-link">
        ← BACK TO HOME
    </a>

</div>

<!-- Added by Maysm: Link external JavaScript validation file -->
<script src="script.js"></script>
