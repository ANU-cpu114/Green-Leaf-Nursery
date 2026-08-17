<?php

include "db.php";

$message = "";

if (isset($_POST['register'])) {

    $name = $_POST['name'];
    $email = $_POST['email'];
    #$password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $password = $_POST['password'];

    $sql = "INSERT INTO users (name, email, password)
            VALUES ('$name', '$email', '$password')";

    if (mysqli_query($conn, $sql)) {
        $message = "Registration successful!";
    } else {
        $message = "Email already exists!";
    }
}

?>

<!DOCTYPE html>
<html>

<head>

<title>Register - Green Leaf Nursery</title>

<link rel="stylesheet" href="style.css">

</head>

<body>

<div class="navbar">

<div class="logo"> Green Leaf Nursery</div>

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

<input
type="text"
name="name"
placeholder="Full Name"
required
>

<input
type="email"
name="email"
placeholder="Email"
required
>

<input
type="password"
name="password"
placeholder="Password"
required
>

<button class="btn" name="register">
Register
</button>

</form>

</div>

</body>
</html>