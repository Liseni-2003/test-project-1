<?php
session_start();
require "connection.php";

if (isset($_SESSION["u"])) {

    $email = $_SESSION["u"]["id"];

    $total = 0;
    $subtotal = 0;
    $shipping = 0;

    $proid = Database::search("SELECT * FROM `cart` WHERE `user_email`='" . $_SESSION["u"]["id"] . "'");
    $prores = $proid->fetch_assoc();

?>

    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta http-equive="X-UA-Compatible" content="IE-edge">

        <title>Swizzard cake and backery</title>
        <!--font awesome cdn link-->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
        <link href="https://fonts.googleapis.com/css2?family=Poppins&family=Roboto+Slab&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="contact.css">
        <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" integrity="sha384-wvfXpqpZZVQGK6TAh5PVlGOfQNHSoD2xbE+QkPxCAFlNEevoEH3Sl0sibVcOQVnN" crossorigin="anonymous">
        <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" integrity="sha384-wvfXpqpZZVQGK6TAh5PVlGOfQNHSoD2xbE+QkPxCAFlNEevoEH3Sl0sibVcOQVnN" crossorigin="anonymous">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">


        <link rel="stylesheet" href="css/cart.css">
        <link rel="stylesheet" href="style.css">
        <link rel="stylesheet" href="css/bootstrap.css">
        <link rel="stylesheet" href="css/contact.css">
    </head>

    <body>


        <header class="header">
            <a href="#" class="logo">
                <img src="image/logo.jpg" alt="">
            </a>
            <nav class="navbar">
                <a href="home.php" class="hovr">Home</a>
                <a href="about.php" class="hovr">About</a>
                <a href="review.php" class="hovr">Review</a>
                <a href="contact.php" class="hovr">Contact</a>
            </nav>

            <div class="icons">

                <a href="cart.php" class="fas fa-shopping-cart fs-3 px-2" id="cart-btn"></a>


            </div>

        </header>

        <div class="container-fluid">

            <div class="row mt-4">
                <div class="container p-4 col-10 offset-1">
                    <h3>Shopping Cart</h3>

                    <?php

                    $cart_rs = Database::search("SELECT * FROM `cart` WHERE `user_email`='" . $email . "'");
                    $cart_num = $cart_rs->num_rows;

                    if ($cart_num == 0) {

                    ?>

                        <!--empty view-->
                        <div class="col-12">
                            <div class="row">
                                <div class="col-12 emptyCart"></div>
                                <div class="col-12 text-center mb-2">
                                    <label class="form-label fs-1 fw-bold">
                                        You have no items in your cart yet.
                                    </label>
                                </div>
                                <div class="offset-lg-4 col-12 col-lg-4 d-grid mb-3">
                                    <a href="home.php" class="btn btn-outline-dark rounded fs-3 fw-bold">
                                        Start Shopping
                                    </a>
                                </div>
                            </div>
                        </div>
                        <!--empty view-->

                    <?php

                    } else {
                    ?>



                        <div class="cart">
                            <div class="cart-item">

                                <?php

                                for ($x = 0; $x < $cart_num; $x++) {
                                    $cart_data = $cart_rs->fetch_assoc();

                                    $product_rs = Database::search("SELECT * FROM `products` WHERE `id`='" . $cart_data["products_id"] . "'");
                                    $product_data = $product_rs->fetch_assoc();

                                    $total = $total + ($product_data["price"] * $cart_data["qty"]);

                                    $address_rs = Database::search("SELECT district.id AS did FROM `user_has_address` INNER JOIN `city` ON
                        user_has_address.city_id=city.id INNER JOIN `district` ON city.district_id=district_id WHERE 
                        `user_email`='" . $email . "'");

                                    $address_data = $address_rs->fetch_assoc();

                                    $ship = 0;

                                    if ($address_data["did"] == 1) {
                                        $ship = $product_data["delivery_fee"];
                                        $shipping = $shipping + $ship;
                                    } else {
                                        $ship = $product_data["delivery_fee"];
                                        $shipping = $shipping + $ship;
                                    }

                                ?>

                                    <span class="fas fa-times"></span>

                                    <?php

                                    $image_rs = Database::search("SELECT * FROM `product_images` WHERE `p_id`='" . $product_data["id"] . "'");
                                    $image_data = $image_rs->fetch_assoc();

                                    ?>

                                    <a href="cart.php"><img src="<?php echo $image_data["image_link"] ?>" alt="" style="width: 90px;"></a>
                                    <div class="content">
                                        <h3><?php echo $product_data["name"] ?></h3>
                                        <div class="price">Rs. <?php echo $product_data["price"] ?> .00</div>
                                    </div>
                                    <input type="number" class="col-2 border fs-5 text-start rounded p-2 bg-light text-dark" style="outline: none;" pattern="[0-9]" value="" onkeyup='check_value(<?php echo $product_data["qty"]; ?>);' onkeypress='(<?php echo $product_data["qty"]; ?>);' onclick="qty_inc(<?php echo $product_data['qty']; ?>);qty_dec();" id="qty_input" />
                                    <button class="remove-item" onclick="removeFromCart(<?php echo $cart_data['id'] ?>);">Remove</button>

                            </div>
                            <!-- More cart items can go here -->
                        </div>
                        <div class="total">
                            Total: <span id="total-price">Rs. <?php echo $product_data["price"] ?> .00</span>
                        </div>

                    <?php
                                } ?>

                <?php
                    }
                ?>
                </div>
            </div>

            <div class="row mt-4">
                <!--summary-->
                <div class="col-12 reveal">
                    <div class="row">

                        <div class="col-12 col-lg-3"></div>

                        <div class="col-12 col-lg-6">
                            <div class="row">

                                <div class="col-12 bg-grey rounded-4 border border-info" style="background-color:#FFFFFF;">
                                    <div class="p-5">
                                        <h3 class="fw-bold mb-5 mt-2 pt-1">Summary</h3>
                                        <hr class="my-4">

                                        <div class="d-flex justify-content-between mb-4">
                                            <h5 class="text-uppercase">items (<?php echo $cart_num; ?>)</h5>
                                            <span>Rs. <?php echo $total; ?> .00</span>
                                        </div>

                                        <div class="d-flex justify-content-between mb-4">
                                            <h5 class="text-uppercase">Shipping (<?php echo $cart_num; ?>)</h5>
                                            <span>Rs. <?php echo $shipping; ?> .00</span>
                                        </div>

                                        <hr class="my-4">

                                        <div class="d-flex justify-content-between mb-5">
                                            <h5 class="text-uppercase fs-5">Total price</h5>
                                            <span class=" fs-5">Rs. <?php echo ($shipping + $total); ?> .00</span>
                                        </div>



                                        <!-- form -->
                                        <form method="post" action="https://sandbox.payhere.lk/pay/checkout">
                                            <div class="d-none">

                                                <?php
                                                $totalS = ($product_data["price"] * $cart_data["qty"]) + $shipping;
                                                ?>

                                                <?php
                                                $total2 = $total * $cart_data['qty'];
                                                // $total2 = $total * $cart_data['qty'] + $shipping;

                                                $merchant_id = "1222073";
                                                $order_id = $product_data["id"];
                                                $amount = $total2 + $shipping;
                                                $currency =  "LKR";
                                                $payhere_secret = "MzQxNzY1NjIwNDEyMDQyODQwOTc2MTcxNTU2MzIxNjA3Mzg1Mzc3";

                                                $hash = strtoupper(
                                                    md5(
                                                        "1222073" .
                                                            $order_id = $product_data["id"] .
                                                            number_format($amount, 2, '.', '') .
                                                            "LKR" .
                                                            strtoupper(md5("NjkwMzM0MTc3NTQ2MzU2NDAzMzc5OTgzMTA4MzE0NjA5MDk3NDM="))
                                                    )
                                                );

                                                ?>
                                                <input type="hidden" name="merchant_id" value="1222073"> Replace your Merchant ID
                                                <input type="hidden" name="return_url" value="http://localhost/sounds/invoice.php">
                                                <input type="hidden" name="cancel_url" value="http://localhost/sounds/cart.php">
                                                <input type="hidden" name="notify_url" value="http://sample.com/notify">
                                                </br></br>Item Details</br>
                                                <input type="text" name="order_id" value="<?php echo $order_id; ?>">
                                                <input type="text" name="items" value="<?php echo $product_data["title"]; ?>">
                                                <input type="text" name="currency" value="<?php echo $currency; ?>">
                                                <input type="text" name="amount" value="<?php echo $amount; ?>">

                                                </br></br>Customer Details</br>
                                                <input type="text" name="first_name" value="fname">
                                                <input type="text" name="last_name" value="lname">
                                                <input type="text" name="email" value="ashenlalantha453@gmail.com">
                                                <input type="text" name="phone" value="0771234567">
                                                <input type="text" name="address" value="No.1, Galle Road">
                                                <input type="text" name="city" value="Colombo">
                                                <input type="hidden" name="country" value="Sri Lanka">

                                                <input type="hidden" name="hash" value="<?php echo $hash; ?>"> Replace calculated hash

                                            </div>
                                            <div class="col-12 offset-lg-8 col-md-4">
                                                <div class="d-grid">
                                                    <button class="btn btn-info rounded py-3 fs-4 mb-2" onclick="CheckOutBuyNow(<?php echo $pid; ?>);">CHECKOUT</button>
                                                </div>
                                            </div>


                                        </form>

                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

        </div>

    <?php

} else {
    echo ("You must be logged in to checkout.");
}



    ?>







    <script src="js/script.js"></script>
    <script src="js/bootstrap.js"></script>
    <script src="js/bootstrap.bundle.js"></script>
    <script src="js/navbar.js"></script>
    <script src="js/cart.js"></script>
    </body>

    </html>