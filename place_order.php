<?php

session_start();

include "db.php";

if (!isset($_SESSION['user_id'])) {

    header("Location: login.php");

    exit();

}

$user_id = $_SESSION['user_id'];

$total = 0;

foreach ($_SESSION['cart'] as $id => $quantity) {

    $result = mysqli_query(
        $conn,
        "SELECT * FROM plants WHERE id=$id"
    );

    $plant = mysqli_fetch_assoc($result);

    $total += $plant['price'] * $quantity;
}

$sql = "INSERT INTO orders
        (user_id, total_amount)
        VALUES
        ($user_id, $total)";

mysqli_query($conn, $sql);

$order_id = mysqli_insert_id($conn);

foreach ($_SESSION['cart'] as $id => $quantity) {

    $result = mysqli_query(
        $conn,
        "SELECT * FROM plants WHERE id=$id"
    );

    $plant = mysqli_fetch_assoc($result);

    $price = $plant['price'];

    mysqli_query(
        $conn,
        "INSERT INTO order_items
        (order_id, plant_id, quantity, price)
        VALUES
        ($order_id, $id, $quantity, $price)"
    );

    mysqli_query(
        $conn,
        "UPDATE plants
        SET quantity = quantity - $quantity
        WHERE id=$id"
    );
}

unset($_SESSION['cart']);

echo "<h2>Order Placed Successfully!</h2>";

echo "<p>Your Order ID is: $order_id</p>";

echo "<a href='orders.php'>Track Order</a>";

?>