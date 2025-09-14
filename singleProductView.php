<?php
// session_start();

require "connection.php";

if (isset($_GET["id"]))

    $pid = $_GET["id"];

$product_result = Database::search("SELECT products.name, products.description, products.price, products.status,
     products.qty, products.size, products.date,
     products.description AS pd FROM `products`
    WHERE products.id = '" . $pid . "' ");

$product_num = $product_result->num_rows;

if ($product_num == 1) {
    $product_data = $product_result->fetch_assoc();

?>

    <!DOCTYPE html>
    <html lang="en">

    <head>

        <meta charset="UTF-8">
        <meta http-equive="X-UA-Compatible" content="IE-edge">
        <meta name="viewport" content="width=device-width,intial-scale=1.0">
        <title>Swizzard cake and backery</title>
        <!--font awesome cdn link-->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
        <link href="https://fonts.googleapis.com/css2?family=Poppins&family=Roboto+Slab&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="contact.css">
        <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" integrity="sha384-wvfXpqpZZVQGK6TAh5PVlGOfQNHSoD2xbE+QkPxCAFlNEevoEH3Sl0sibVcOQVnN" crossorigin="anonymous">
        <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" integrity="sha384-wvfXpqpZZVQGK6TAh5PVlGOfQNHSoD2xbE+QkPxCAFlNEevoEH3Sl0sibVcOQVnN" crossorigin="anonymous">
        <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">

        <!--custom css file link-->
        <link rel="stylesheet" href="css/single.css">
        <link rel="stylesheet" href="style.css">
        <link rel="stylesheet" href="css/singleproduct.css">
        <link rel="stylesheet" href="css/bootstrap.css">

    </head>

    <body>

        <header class="header">
            <a href="#" class="logo">
                <img src="image/logo.jpg" alt="">
            </a>
            <nav class="navbar">
                <a href="home.php" class="hovr">Home</a>


            </nav>
            <div class="icons">

                <a href="cart.php" class="fas fa-shopping-cart fs-3 px-2" id="cart-btn"></a>


            </div>
        </header>
        <br /><br /><br /><br /><br /><br />

        <div class="container-fluid mt-4 mb-4 p-3 d-flex justify-content-center">
            <?php

            $image_rs = Database::search("SELECT * FROM `product_images` INNER JOIN `products` ON products.id=product_images.p_id WHERE products.id='" . $pid . "'");
            $image_num = $image_rs->num_rows;
            $img = array();

            if ($image_num != 0) {

                for ($x = 0; $x < $image_num; $x++) {
                    $image_data = $image_rs->fetch_assoc();
                    $img[$x] = $image_data["image_link"];
            ?>

                    <div class="card p-4">
                        <!-- <div class=" image d-flex flex-column justify-content-center align-items-center">
                <button class="btn btn-secondary"> <img src="image/cake9.jpg" height="100" width="100" /></button><br />
                <div class="thumbnail text-center"> <img onclick="change_image(this)" src="image/rose1.jpg" width="70">&nbsp;&nbsp;&nbsp;
                    <img onclick="change_image(this)" src="image/rose2.jpg" width="70">
                </div> -->
                        <div class="thumbnail text-center">
                            <img onclick="change_image(this)" src="<?php echo $image_data["image_link"] ?>" width="100%">
                        </div>

                        <span class="name mt-3">Birthday Cake</span>
                        <div class="price d-flex flex-row align-items-center"> <span class="act-price fs-2">Rs. <?php echo $product_data["price"] ?> .00</span>
                            <div class="ml-2"> <small class="dis-price">Rs. 1000 .00</small> <span>10% OFF</span> </div>
                        </div>

                        <div>
                            <h6 class="text-success"><?php echo $product_data["status"] ?></h6>
                            <h6 class="text-secondary">Quantity: <span class="fs-4 text-dark"><?php echo $product_data["qty"] ?></span></h6>
                        </div>

                        <div class="py-2">
                            <!-- <input type="number" class="item-quantity p-1 border" value="1" min="1"> -->
                            <input type="number" class="col-8 border fs-5 text-start rounded-4 bg-light text-dark" style="outline: none;" pattern="[0-9]" value="" onkeyup='check_value(<?php echo $product_data["qty"]; ?>);' onkeypress='(<?php echo $product_data["qty"]; ?>);' onclick="qty_inc(<?php echo $product_data['qty']; ?>);qty_dec();" id="qty_input" />
                        </div>
                        <div class="d-flex mt-2">
                            <a class="btn1 btn-dark text-decoration-none text-center pt-2" id="buyNow" type="submit" onclick="buyNow(<?php echo $pid; ?>);">Buy now</a>
                        </div>&nbsp;&nbsp;&nbsp;
                        <div class="d-flex mt-2">
                            <button class="btn1 btn-dark" onclick="addToCart(<?php echo $pid; ?>);">Add to cart</button>
                        </div>

                        <div class="text mt-3">
                            <h6 class="text-uppercase"><b>Product deatils</b></h6> <span><?php echo $product_data["description"] ?>
                                <br><br> It is often the centerpiece of the celebration, symbolizing joy, festivity,
                                and the marking of another year in the person's life. </span>
                        </div>
                        <div class="sizes mt-5">
                            <h6 class="text-uppercase"><b>Size<b></h6> <label class="radio">
                                <input type="radio" name="size" value="S" checked> <span>250g</span> </label> <label class="radio"> <input type="radio" name="size" value="M"> <span>500g</span> </label> <label class="radio"> <input type="radio" name="size" value="L"> <span>750g</span> </label> <label class="radio"> <input type="radio" name="size" value="XL"> <span>1kg</span> </label> <label class="radio"> <input type="radio" name="size" value="XXL"> <span>1.5kg</span> </label>
                        </div><br />

                    </div>
        </div>

<?php
                }
            } else {
                echo ("no img");
            }
?>

</div>




<!--custom js file link-->
<script src="js/cart.js"></script>
<script src="js/script.js"></script>
<script src="js/bootstrap.js"></script>
<script src="js/bootstrap.bundle.js"></script>
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>




    </body>

    </html>

<?php
} else {
    echo ("Something went wrong");
}
?>