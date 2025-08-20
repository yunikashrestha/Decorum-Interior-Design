<?php
include("database.php");
session_start();

$openModal = false; // Default: Do not open modal
$message = ""; // Message to display in the modal
$isSuccess = false; // Flag to check login success

if (isset($_POST['submit'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Query to check user credentials
    $sql = "SELECT * FROM login WHERE email='$email' AND password='$password'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        // Login successful
        $user = mysqli_fetch_assoc($result);
        $_SESSION['photo'] = $user['photo'];
        $_SESSION['email'] = $user['email'];
        $message = "Login successful! Redirecting...";
        $isSuccess = true; // Set success flag
        $openModal = true; // Trigger modal
    } else {
        // Login failed
        $message = "Invalid email or password!";
        $openModal = true; // Trigger modal
    }
}
?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div style="display: flex; justify-content: center; font-size:2rem; font-weight:bold;padding-top:50px; padding-bottom: 50px;color:blue;">
        <img src="images/logo.png">
    </div>
    <div align="center">
        <form action="loginpage.php" method="POST" style="width: 1000px;">
            <fieldset>
                <legend>Sign In</legend>
                <div align="left" style="width: 500px;">
                    <big><b>Email</b></big><br>
                    <input name="email" type="email" class="login-box" required>
                </div><br><br>
                <div align="left" style="width: 500px;">
                    <big><b>Password</b></big><br>
                    <input name="password" type="password" class="login-box" required>
                </div><br><br>
                <div align="center" style="font-size: 1.2rem">
                    Don't have an account? <a href="signup.php" style="color:blue;">Sign up</a>
                </div><br><br>
                <div align="center">
                    <input type="submit" name="submit" value="Login"
                        style="padding: 10px 30px; background-color: black; color: white; font-size: 1.2rem;">
                </div><br><br>
            </fieldset>
        </form>
    </div>
    <!-- Modal -->
    <div class="modal fade" id="loginModal" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="loginModalLabel">Login Status</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <?php echo $message; ?>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <?php if ($openModal): ?>
        <script>
            // Trigger the modal
            var myModal = new bootstrap.Modal(document.getElementById('loginModal'));
            myModal.show();

            // Redirect after 2 seconds if login is successful
            <?php if ($isSuccess): ?>
                setTimeout(function () {
                    window.location.href = "web.php";
                }, 2000);
            <?php endif; ?>
        </script>
    <?php endif; ?>
</body>
</html>
