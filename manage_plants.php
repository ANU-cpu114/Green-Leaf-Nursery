<?php

session_start();

include "db.php";

$result = mysqli_query(
    $conn,
    "SELECT * FROM plants"
);

?>

<!DOCTYPE html>

<html>

<head>

<title>Manage Inventory</title>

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

</div>

</div>

<div class="container">

<h1 class="title">
Plant Inventory
</h1>

<table>

<tr>

<th>ID</th>
<th>Plant</th>
<th>Category</th>
<th>Price</th>
<th>Stock</th>

</tr>

<?php

while ($plant = mysqli_fetch_assoc($result)) {

?>

<tr>

<td>
<?php echo $plant['id']; ?>
</td>

<td>
<?php echo $plant['name']; ?>
</td>

<td>
<?php echo $plant['category']; ?>
</td>

<td>
<?php echo $plant['price']; ?>
</td>

<td>
<?php echo $plant['quantity']; ?>
</td>

</tr>

<?php

}

?>

</table>

</div>

</body>

</html>