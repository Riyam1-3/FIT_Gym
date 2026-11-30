<?php
// Added by Maysm: Start PHP session before any HTML tag
session_start();
// Added by Nood: Connect to MySQL database
include "db_connect.php";

// Added by Maysm: Require login or signup before subscribing to a membership
if (!isset($_SESSION['user_email'])) {
    $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
    header("Location: account.php?auth_required=1");
    exit();
}

$error_message = "";
$success_message = "";

// Added by Maysm: Read selected membership plan from URL ($_GET) or form ($_POST)
$plan_name = isset($_GET['plan']) ? $_GET['plan'] : (isset($_POST['plan_name']) ? $_POST['plan_name'] : 'Basic');

// Added by Maysm: Determine plan price and duration automatically
$plan_details = "199 SAR / month";
if ($plan_name == "Premium") {
    $plan_details = "499 SAR / 3 months";
} elseif ($plan_name == "VIP") {
    $plan_details = "899 SAR / 6 months";
}

// Added by Maysm: Server-side validation when Membership form is submitted via POST
if (isset($_POST['subscribe_submit'])) {
    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $start_date = $_POST['start_date'];
    $payment_method = $_POST['payment_method'];

    // Check if any field is empty using PHP empty() function
    if (empty($full_name) || empty($email) || empty($phone) || empty($start_date) || empty($payment_method)) {
        $error_message = "Please fill in all membership details!";
    } 
    else {
        // Added by Maysm: Store membership subscription in $_SESSION so it appears in account.php
        if (!isset($_SESSION['bookings'])) {
            $_SESSION['bookings'] = array();
        }
        $_SESSION['bookings'][] = array(
            'type' => 'Membership',
            'name' => $plan_name . " (" . $plan_details . ")",
            'date' => $start_date,
            'time' => "Payment: " . $payment_method
        );

        /* -------------------------------------------------------------------
           TODO for نوض (Database - MySQL):
           Insert membership subscription into 'memberships' or 'bookings' table:
           $query = "INSERT INTO memberships (full_name, email, phone, plan_name, start_date, payment_method) 
                     VALUES ('$full_name', '$email', '$phone', '$plan_name', '$start_date', '$payment_method')";
           mysqli_query($con, $query) or die(mysqli_connect_error());
           ------------------------------------------------------------------- */
        // Added by Nood: Get plan ID from plans table
$user_id = $_SESSION['user_id'];

$plan_query = "SELECT plan_id FROM plans WHERE plan_name = ?";

$stmt = mysqli_prepare($con, $plan_query);

mysqli_stmt_bind_param($stmt, "s", $plan_name);

mysqli_stmt_execute($stmt);

$plan_result = mysqli_stmt_get_result($stmt);

$plan = mysqli_fetch_assoc($plan_result);

if ($plan) {

$plan_id = $plan['plan_id'];

// Added by Nood: Insert membership into memberships table
$query = "INSERT INTO memberships
          (user_id, plan_id, phone, start_date, payment_method)
          VALUES (?, ?, ?, ?, ?)";

$stmt2 = mysqli_prepare($con, $query);

mysqli_stmt_bind_param(
    $stmt2,
    "iisss",
    $user_id,
    $plan_id,
    $phone,
    $start_date,
    $payment_method
);

mysqli_stmt_execute($stmt2);
}

        // Added by Maysm: Display confirmation message
        $success_message = "Welcome! Your " . htmlspecialchars($plan_name) . " Membership (" . $plan_details . 
                           ") starts on " . htmlspecialchars($start_date) . ".";
    }
}
?>
<!-- Added by Maysm: Separate Membership Subscription Form reusing Student 1's CSS classes -->
<div class="booking-box">
 <link rel="stylesheet" href="style.css">

    <h1>JOIN MEMBERSHIP</h1>
    <p>Complete your details to activate your fitness plan.</p>

    <div class="booking-details">
        <!-- Added by Maysm: Display selected plan and price -->
        <p>Selected Plan:
            <strong><?php echo htmlspecialchars($plan_name); ?></strong>
        </p>
        <p>Plan Price:
            <strong><?php echo htmlspecialchars($plan_details); ?></strong>
        </p>
    </div>

    <!-- Added by Maysm: Display PHP validation error or confirmation message -->
    <?php if (!empty($error_message)) { ?>
        <p style="color: #ff6b6b; font-weight: bold; margin-bottom: 15px;"><?php echo $error_message; ?></p>
    <?php } ?>

    <?php if (!empty($success_message)) { ?>
        <p style="color: #8ce99a; font-weight: bold; margin-bottom: 15px;">
            <?php echo $success_message; ?>
            <br><a href="account.php" style="color: #E8DFD2; text-decoration: underline;">View in My Account →</a>
        </p>
    <?php } ?>

    <!-- Added by Maysm: Membership subscription form with POST and JS validation -->
    <form id="subscribeForm" method="post" action="subscribe.php" onsubmit="return validateSubscription()">

        <!-- Hidden input to preserve plan name on submit -->
        <input type="hidden" name="plan_name" value="<?php echo htmlspecialchars($plan_name); ?>">

        <label>Full Name</label>
        <input type="text" id="sub_name" name="full_name" placeholder="Enter your name" 
               value="<?php echo isset($_SESSION['user_name']) ? htmlspecialchars($_SESSION['user_name']) : ''; ?>" required>

        <label>Email Address</label>
        <input type="email" id="sub_email" name="email" placeholder="Enter your email" 
               value="<?php echo isset($_SESSION['user_email']) ? htmlspecialchars($_SESSION['user_email']) : ''; ?>" required>

        <label>Phone Number</label>
        <input type="tel" id="sub_phone" name="phone" placeholder="05XXXXXXXX" required>

        <label>Membership Start Date</label>
        <input type="date" id="sub_date" name="start_date" required>

        <label>Payment Method</label>
        <select id="sub_payment" name="payment_method" required>
            <option value="">Choose payment method</option>
            <option>Mada / Credit Card</option>
            <option>Apple Pay</option>
            <option>Pay at Gym Reception</option>
        </select>

        <button type="submit" name="subscribe_submit">CONFIRM MEMBERSHIP</button>

    </form>

    <a href="subscription.html" class="back-link">
        ← BACK TO PLANS
    </a>

</div>

<!-- Added by Maysm: Link external JavaScript validation file -->
<script src="script.js"></script>
