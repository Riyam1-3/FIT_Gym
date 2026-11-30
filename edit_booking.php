<?php

// Added by Nood: Start session and connect to database
session_start();
include "db_connect.php";
// Added by Nood: Only logged-in members can edit
if (!isset($_SESSION['user_id'])) {
    header("Location: account.php");
    exit();

}

$user_id = $_SESSION['user_id'];
$booking_id = isset($_GET['id'])
    ? intval($_GET['id'])
    : intval($_POST['booking_id']);

$error_message = "";

// Added by Nood: Get booking data from database

$query = "SELECT * FROM bookings

          WHERE booking_id = ? AND user_id = ?";

$stmt = mysqli_prepare($con, $query);
mysqli_stmt_bind_param($stmt, "ii", $booking_id, $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$booking = mysqli_fetch_assoc($result);
if (!$booking) {
    header("Location: account.php");
    exit();

}

// Added by Nood: Update booking date and time

if (isset($_POST['update_submit'])) {
    $new_date = $_POST['booking_date'];
    $new_time = $_POST['booking_time'];
    if (empty($new_date) || empty($new_time)) {

        $error_message = "Please choose a date and time!";

    } else {

        $query = "UPDATE bookings
                  SET booking_date = ?, booking_time = ?
                  WHERE booking_id = ? AND user_id = ?";

        $stmt = mysqli_prepare($con, $query);

        mysqli_stmt_bind_param(
            $stmt,
            "ssii",
            $new_date,
            $new_time,
            $booking_id,
            $user_id

        );

        mysqli_stmt_execute($stmt);
        header("Location: account.php");
        exit();

    }

}

$times = array(

    "09:00 AM",
    "10:00 AM",
    "12:00 PM",
    "02:00 PM",
    "04:00 PM",
    "06:00 PM",
    "08:00 PM"

);

?>

<link rel="stylesheet" href="style.css">

<div class="booking-box">

    <h1>EDIT YOUR BOOKING</h1>

    <p>Change the date or time of your session.</p>

    <div class="booking-details">

        <p>Booking Type:

            <strong><?php echo htmlspecialchars(ucfirst($booking['booking_type'])); ?></strong>

        </p>
        <p>Selected:
            <strong><?php echo htmlspecialchars($booking['booking_name']); ?></strong>

        </p>
    </div>

    <?php if (!empty($error_message)) { ?>

        <p style="color:#ff6b6b;">

            <?php echo $error_message; ?>

        </p>

    <?php } ?>

    <!-- Added by Nood: Edit form filled with old booking data -->
    <form method="post" action="edit_booking.php">
        <input type="hidden" name="booking_id"
               value="<?php echo $booking['booking_id']; ?>">
        <label>Select Date</label>
        <input type="date" name="booking_date"
               value="<?php echo $booking['booking_date']; ?>"
               required>

        <label>Select Time</label>

        <select name="booking_time" required>

            <?php

            foreach ($times as $t) {

                $selected = ($t == $booking['booking_time'])
                    ? "selected"
                    : "";
                echo "<option value='$t' $selected>$t</option>";

            }
            ?>

        </select>
        <button type="submit" name="update_submit">
            SAVE CHANGES
        </button>
    </form>
    <a href="account.php" class="back-link">
        ← BACK TO MY ACCOUNT

    </a>

</div>
