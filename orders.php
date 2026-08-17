<?php

session_start();

include "db.php";

if (!isset($_SESSION['user_id'])) {

    header("Location: login.php");

    exit();

}

$user_id = $_SESSION['user_id'];

$result = mysqli_query(
    $conn,
    "SELECT * FROM orders
     WHERE user_id=$user_id
     ORDER BY order_date DESC"
);

?>

<!DOCTYPE html>

<html>

<head>

<title>My Orders</title>

<link rel="stylesheet" href="style.css">

</head>

<body>

<div class="navbar">

<div class="logo">
Green Leaf Nursery
</div>

<a href="plants.php">
Plants
</a>

</div>

<div class="container">

<h1 class="title">
My Orders
</h1>

<table>

<tr>

<th>Order ID</th>
<th>Total</th>
<th>Date</th>
<th>Status</th>

</tr>

<?php

while ($order = mysqli_fetch_assoc($result)) {

?>

<tr>

<td>
<?php echo $order['id']; ?>
</td>

<td>
<?php echo $order['total_amount']; ?>
</td>

<td>
<?php echo $order['order_date']; ?>
</td>

<td>
<?php echo $order['status']; ?>
</td>

</tr>

<?php

}

?>

</table>

</div>

</body>

</html>