<?php
session_start();

if (!isset($_SESSION['otp'])) {
    echo "Session expired. Login again.";
    exit();
}

if (isset($_POST['verify'])) {

    $entered_otp = $_POST['otp'];

    // DEBUG PRINT (very important)
    echo "Entered OTP: " . $entered_otp . "<br>";
    echo "Session OTP: " . $_SESSION['otp'] . "<br><br>";

    if ($entered_otp == $_SESSION['otp']) {

        $_SESSION['user_id'] = $_SESSION['temp_user_id'];

        unset($_SESSION['otp']);
        unset($_SESSION['temp_user_id']);

        header("Location: dashboard.php");
        exit();

    } else {
        echo "Invalid OTP!";
    }
}
?>

<h2>Verify OTP</h2>
<form method="POST">
    <input type="text" name="otp" required><br><br>
    <button type="submit" name="verify">Verify OTP</button>
</form>