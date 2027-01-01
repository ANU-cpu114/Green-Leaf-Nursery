<?php

include "db.php";

$message = "";

if (isset($_POST['register'])) {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if ($name === "" || $password === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Please fill in all fields correctly.";
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);

        try {
            $stmt = mysqli_prepare($conn, "INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
            mysqli_stmt_bind_param($stmt, "sss", $name, $email, $hash);

            if (mysqli_stmt_execute($stmt)) {
                $message = "Registration successful!";
            } else {
                $message = "Registration failed. Please try again.";
            }
        } catch (mysqli_sql_exception $e) {
            $message = $e->getCode() == 1062
                ? "Email already exists!"
                : "Registration failed. Please try again.";
        }
    }
}

    
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Green Leaf Nursery</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="navbar">
    <div class="logo">Green Leaf Nursery</div>
    <div>
        <a href="index1.php">Home</a>
        <a href="plants.php">Plants</a>
        <a href="login.php">Login</a>
    </div>
</div>

<div class="form-box">
    <h2>Create Account</h2>
    <p><?php echo $message; ?></p>

    <form method="POST">
        <input type="text" name="name" placeholder="Full Name" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" class="btn" name="register">Register</button>
    </form>
</div>

</body>
</html>
