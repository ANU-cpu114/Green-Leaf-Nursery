<?php

$conn = mysqli_connect("localhost", "root", "", "green_leaf_nursery");

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

?>