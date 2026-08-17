<?php

session_start();

include "db.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {

    header("Location: ../login.php");

    exit();

}

$plants = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM plants")
);

$orders = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM orders")
);

$users = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM users")
);

$sales = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT SUM(total_amount) AS total FROM orders")
);

?>

<!DOCTYPE html>

<html>

<head>

<title>Admin Dashboard</title>

<link rel="stylesheet" href="../style.css">

</head>

<body>

<div class="navbar">

<div class="logo">
 Green Leaf Admin
</div>

<div>

<a href="dashboard.php">Dashboard</a>
<a href="add_plant.php">Add Plant</a>
<a href="manage_plants.php">Inventory</a>
<a href="admin_order.php">Orders</a>
<a href="sales_report.php">Sales Report</a>
<a href="../logout.php">Logout</a>

</div>

</div>

<div class="container">

<h1 class="title">
Admin Dashboard
</h1>

<div class="plant-grid">

<div class="plant-card">

<div class="plant-info">

<h2> Plants</h2>

<h1>
<?php echo $plants['total']; ?>
</h1>

</div>

</div>

<div class="plant-card">

<div class="plant-info">

<h2>Orders</h2>

<h1>
<?php echo $orders['total']; ?>
</h1>

</div>

</div>

<div class="plant-card">

<div class="plant-info">

<h2> Customers</h2>

<h1>
<?php echo $users['total']; ?>
</h1>

</div>

</div>

<div class="plant-card">

<div class="plant-info">

<h2> Sales</h2>

<h1>
<?php  echo isset($sales['total']) ? $sales['total'] : 0; ?>
</h1>

</div>

</div>

</div>

</div>

</body>

</html>