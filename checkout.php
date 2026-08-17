<?php

session_start();

if (!isset($_SESSION['user_id'])) {

    header("Location: login.php");

    exit();

}

?>

<!DOCTYPE html>
<html>

<head>

<title>Checkout</title>

<link rel="stylesheet" href="style.css">

</head>

<body>

<div class="form-box">

<h2>Place Your Order</h2>

<form action="place_order.php" method="POST">

<input
type="text"
name="address"
placeholder="Delivery Address"
required
>

<input
type="text"
name="phone"
placeholder="Phone Number"
required
>

<select name="payment">

<option>Cash on Delivery</option>
<option>UPI</option>
<option>Card</option>

</select>

<button class="btn">
Place Order
</button>

</form>

</div>

</body>

</html>