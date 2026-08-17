<?php

include "db.php";

$id = $_POST['id'];

$status = $_POST['status'];

$sql = "UPDATE orders
        SET status='$status'
        WHERE id=$id";

mysqli_query($conn, $sql);

header("Location: admin_order.php");

exit();

?>