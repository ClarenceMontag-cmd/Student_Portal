<?php
session_start();
include "link.php";

// Handle login
if (isset($_POST['submit'])) {
    $student_number = $_POST['student_number'];
    $stud_password = $_POST['stud_password']; // fixed name to match the input

    // Use prepared statements for security
    $stmt = $conn->prepare("SELECT * FROM login WHERE student_number = ? AND stud_password = ?");
    $stmt->bind_param("ss", $student_number, $stud_password);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $_SESSION['student_number'] = $row['student_number'];
        header("Location: index.php"); // redirect to your subject page
        exit();
    } else {
        $error_message = "Login Failed: Incorrect Student Number or Password.";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
    <title>Login Page</title>
    <link rel="stylesheet" href="login.css">
</head>

<body>
    <div class="container">
        <div class="login-box">
            <h2>Student Portal</h2>
            <h3>Sign In</h3>
            <?php if (!empty($error_message)): ?>
                <p style="color:red;"><?= htmlspecialchars($error_message) ?></p>
            <?php endif; ?>
            <form action="login.php" method="post">
                <div class="input-field">
                    <input type="text" name="student_number" required>
                    <span class="logo"><ion-icon name="person-circle-outline"></ion-icon></span>
                    <label>Student Number</label>
                </div>
                <div class="input-field">
                    <input type="password" name="stud_password" required>
                    <span class="logo"><ion-icon name="lock-closed"></ion-icon></span>
                    <label>Password</label>
                </div>
                <div class="remember">
                    <label><input type="checkbox">Remember Me</label>
                </div>
                <button type="submit" name="submit" class="button">Enter</button>
            </form>
        </div>
    </div>

    <script src="script.js"></script>
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
</body>
</html>

