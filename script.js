/* ==========================================================================
   Added by Maysm: JavaScript Form Validation
   Description: Client-side validation for Signup, Login, and Booking forms
   ========================================================================== */

    //Validate Create Account (Signup) form
function validateSignup() {
    var fullName = document.getElementById("signup_name").value;
    var email = document.getElementById("signup_email").value;
    var password = document.getElementById("signup_password").value;
    var confirmPassword = document.getElementById("signup_confirm").value;

    // Check if any field is empty
    if (fullName == "" || email == "" || password == "" || confirmPassword == "") {
        alert("Please fill in all required fields.");
        return false;
    }

    // Check email format
    if (email.indexOf("@") == -1 || email.indexOf(".") == -1) {
        alert("Please enter a valid email address.");
        return false;
    }

    // Check password length
    if (password.length < 6) {
        alert("Password must be at least 6 characters long.");
        return false;
    }

    // Check password confirmation match
    if (password != confirmPassword) {
        alert("Passwords do not match!");
        return false;
    }

    return true;
}

    //Validate Login form
function validateLogin() {
    var email = document.getElementById("login_email").value;
    var password = document.getElementById("login_password").value;

    if (email == "" || password == "") {
        alert("Please enter both your email and password.");
        return false;
    }

    return true;
}

    //Validate Booking form
function validateBooking() {
    var fullName = document.getElementById("book_name").value;
    var email = document.getElementById("book_email").value;
    var date = document.getElementById("bookingDate").value;
    var time = document.getElementById("bookingTime").value;

    if (fullName == "" || email == "" || date == "" || time == "") {
        alert("Please complete all booking details.");
        return false;
    }

    return true;
}
// Validate Membership Subscription form
function validateSubscription() {
    var fullName = document.getElementById("sub_name").value;
    var email = document.getElementById("sub_email").value;
    var phone = document.getElementById("sub_phone").value;
    var startDate = document.getElementById("sub_date").value;
    var payment = document.getElementById("sub_payment").value;

    if (fullName == "" || email == "" || phone == "" || startDate == "" || payment == "") {
        alert("Please fill in all membership subscription fields.");
        return false;
    }

    // Check Saudi phone number length (10 digits)
    if (phone.length < 10) {
        alert("Please enter a valid 10-digit phone number (e.g. 05XXXXXXXX).");
        return false;
    }

    return true;
}
