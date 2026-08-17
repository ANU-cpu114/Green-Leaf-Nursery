<?php

session_start();

include "db.php";

?>

<!DOCTYPE html>
<html>

<head>

<title>Shopping Cart</title>

<link rel="stylesheet" href="style.css">

</head>

<body>

<div class="navbar">

<div class="logo">Green Leaf Nursery</div>

<div>
<a href="index1.php">Home</a>
<a href="plants.php">Plants</a>
<a href="cart.php">Cart</a>
<a href="orders.php">Orders</a>
</div>

</div>

<div class="container">

<h1 class="title">
My Shopping Cart
</h1>

<table>

<tr>

<th>Plant</th>
<th>Price</th>
<th>Quantity</th>
<th>Total</th>

</tr>

<?php

$total = 0;

if (!empty($_SESSION['cart'])) {

foreach ($_SESSION['cart'] as $id => $quantity) {

$result = mysqli_query(
$conn,
"SELECT * FROM plants WHERE id=$id"
);

$plant = mysqli_fetch_assoc($result);

$item_total = $plant['price'] * $quantity;

$total += $item_total;

?>

<tr>

<td>
<?php echo $plant['name']; ?>
</td>

<td>
<?php echo $plant['price']; ?>
</td>

<td>
<?php echo $quantity; ?>
</td>

<td>
<?php echo $item_total; ?>
</td>

</tr>

<?php

}

}

?>

<tr>

<td colspan="3">
<strong>Grand Total</strong>
</td>

<td>
<strong><?php echo $total; ?></strong>
</td>

</tr>

</table>

<br>

<a href="plants.php" class="btn">
Continue Shopping
</a>

<a href="checkout.php" class="btn">
Checkout
</a>
<footer>
    <p> 2026 Green Leaf Nursery | Grow Green, Live Green </p>
</footer>
</div>

</body>

</html>