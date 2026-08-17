<?php

session_start();

include "db.php";

$result = mysqli_query(
    $conn,
    "SELECT DATE(order_date) AS date,
            COUNT(id) AS orders,
            SUM(total_amount) AS sales
     FROM orders
     GROUP BY DATE(order_date)
     ORDER BY date DESC"
);

?>

<!DOCTYPE html>

<html>

<head>

<title>Sales Report</title>

<link rel="stylesheet" href="../style.css">

</head>

<body>

<div class="navbar">

<div class="logo"> Green Leaf Admin
</div>

<a href="dashboard.php">
Dashboard
</a>

</div>

<div class="container">

<h1 class="title">
Sales Report
</h1>

<table>

<tr>

<th>Date</th>
<th>Total Orders</th>
<th>Total Sales</th>

</tr>

<?php

$grand_total = 0;

while ($row = mysqli_fetch_assoc($result)) {

$grand_total += $row['sales'];

?>

<tr>

<td>
<?php echo $row['date']; ?>
</td>

<td>
<?php echo $row['orders']; ?>
</td>

<td>
<?php echo $row['sales']; ?>
</td>

</tr>

<?php

}

?>

<tr>

<th colspan="2">
Grand Total
</th>

<th>
<?php echo $grand_total; ?>
</th>

</tr>

</table>

</div>

</body>

</html>