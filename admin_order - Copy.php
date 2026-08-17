<?php

session_start();

include "db.php";

$sql = "SELECT orders.*, users.name
        FROM orders
        JOIN users ON orders.user_id = users.id
        ORDER BY orders.order_date DESC";

$result = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>

<html>

<head>

<title>Manage Orders</title>

<link rel="stylesheet" href="../style.css">

</head>

<body>

<div class="navbar">

<div class="logo">
 Green Leaf Admin
</div>

<a href="dashboard.php">
Dashboard
</a>

</div>

<div class="container">

<h1 class="title">
Customer Orders
</h1>

<table>

<tr>

<th>Order ID</th>
<th>Customer</th>
<th>Amount</th>
<th>Date</th>
<th>Status</th>
<th>Update</th>

</tr>

<?php

while ($order = mysqli_fetch_assoc($result)) {

?>

<tr>

<td>
<?php echo $order['id']; ?>
</td>

<td>
<?php echo $order['name']; ?>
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

<td>

<form action="update_order.php" method="POST">

<input
type="hidden"
name="id"
value="<?php echo $order['id']; ?>"
>

<select name="status">

<option>Order Placed</option>
<option>Packed</option>
<option>Shipped</option>
<option>Out for Delivery</option>
<option>Delivered</option>
<option>Cancelled</option>

</select>

<button class="btn">
Update
</button>

</form>

</td>

</tr>

<?php

}

?>

</table>

</div>

</body>

</html>