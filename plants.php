<!-- <?php

//include "db.php";

//$result = mysqli_query($conn, "SELECT * FROM plants");

?>

<!---<!DOCTYPE html>
<html>

<head>

<title>Browse Plants</title>

<link rel="stylesheet" href="style.css">

</head>

<body>

<div class="navbar">

<div class="logo"> Green Leaf Nursery</div>

<div>

<a href="index1.php">Home</a>
<a href="plants.php">Plants</a>
<a href="cart.php">Cart</a>
<a href="orders.php">My Orders</a>
<a href="logout.php">Logout</a>

</div>

</div>

<div class="container">

<h1 class="title">
Our Plants
</h1>

<div class="plant-grid">

<?php

//while ($plant = mysqli_fetch_assoc($result)) {

?>

<div class="plant-card">

<img
src="images/<?php// echo $plant['image']; ?>"
alt="Plant"
>

<div class="plant-info">

<h3>
<?php //echo $plant['name']; ?>
</h3>

<p>
<?php// echo $plant['category']; ?>
</p>

<p class="price">
₹<?php //echo $plant['price']; ?>
</p>

<p>
Available:
<?php //echo $plant['quantity']; ?>
</p>

<a
href="add_to_cart.php?id=<?php echo $plant['id']; ?>"
class="btn"
>
Add to Cart
</a>

</div>

</div>

<?php

//}

?>

</div>

</div>

</body>

</html>-->

<?php

include "db.php";

$result = mysqli_query($conn, "SELECT * FROM plants");

?>

<!DOCTYPE html>
<html>

<head>

    <title>Green Leaf Nursery - Plants</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

<!-- Navigation Bar -->

<div class="navbar">

    <div class="logo">
         Green Leaf Nursery
    </div>

    <div>

        <a href="index1.php">Home</a>

        <a href="plants.php">Plants</a>

        <a href="cart.php">Cart</a>

        <a href="orders.php">My Orders</a>

        <a href="logout.php">Logout</a>

    </div>

</div>


<!-- Plants Section -->

<div class="container">

    <h1 class="title">
        Our Plants 
    </h1>


    <div class="plant-grid">

        <?php

        while ($plant = mysqli_fetch_assoc($result)) {

        ?>

        <div class="plant-card">


            <!-- Plant Image -->

            <img
                src="../<?php echo htmlspecialchars($plant['image']); ?>"
                alt="<?php echo htmlspecialchars($plant['name']); ?>"
            >


            <!-- Plant Information -->

            <div class="plant-info">

                <h3>
                    <?php echo htmlspecialchars($plant['name']); ?>
                </h3>


                <p>
                    Category:
                    <?php echo htmlspecialchars($plant['category']); ?>
                </p>


                <p class="price">
                    <?php echo ($plant['price']); ?>
                </p>


                <p>
                    Available:
                    <?php echo htmlspecialchars($plant['quantity']); ?>
                </p>


                <?php

                if ($plant['quantity'] > 0) {

                ?>

                    <a
                        href="add_to_cart.php?id=<?php echo $plant['id']; ?>"
                        class="btn"
                    >
                         Add to Cart
                    </a>

                <?php

                } else {

                ?>

                    <p style="color:red; font-weight:bold;">
                        Out of Stock
                    </p>

                <?php

                }

                ?>

            </div>

        </div>

        <?php

        }

        ?>

    </div>

</div>


<!-- Footer -->

<footer>
    <p> 2026 Green Leaf Nursery | Grow Green, Live Green </p>
</footer>

</body>

</html>

