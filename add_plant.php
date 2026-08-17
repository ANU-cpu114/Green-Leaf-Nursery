<?php

session_start();

include "db.php";

if ($_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

if (isset($_POST['add'])) {

    $name = $_POST['name'];
    $category = $_POST['category'];
    $price = $_POST['price'];
    $quantity = $_POST['quantity'];
    $description = $_POST['description'];

    $image = $_FILES['image']['name'];

    // move_uploaded_file(
    //     $_FILES['image']['tmp_name'],
    //     "../images/" . $image
    // );
    
move_uploaded_file(
    $_FILES['image']['tmp_name'],
    __DIR__ . "/" . $image
);

    $sql = "INSERT INTO plants
    (name, category, price, quantity, description, image)
    VALUES
    ('$name','$category','$price','$quantity','$description','$image')";

    mysqli_query($conn, $sql);

    echo "Plant added successfully!";
}

?>

<!DOCTYPE html>

<html>

<head>

<title>Add Plant</title>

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

<div class="form-box">

<h2>Add New Plant</h2>

<form method="POST" enctype="multipart/form-data">

<input
type="text"
name="name"
placeholder="Plant Name"
required
>

<select name="category">

<option>Flowering</option>
<option>Indoor</option>
<option>Medicinal</option>
<option>Outdoor</option>

</select>

<input
type="number"
name="price"
placeholder="Price"
required
>

<input
type="number"
name="quantity"
placeholder="Quantity"
required
>

<textarea
name="description"
placeholder="Plant Description"
></textarea>

<input
type="file"
name="image"
required
>

<button
class="btn"
name="add"
>
Add Plant
</button>

</form>

</div>

</body>

</html>