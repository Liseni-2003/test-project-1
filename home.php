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

    <!--custom css file link-->
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="css/bootstrap.css">

</head>

<body>

<?php include "connection.php" ?>

    <header class="header">
        <a href="#" class="logo">
            <img src="image/logo.jpg" alt="">
        </a>
        <nav class="navbar">
            <a href="home.php" class="hovr">Home</a>
            <a href="about.php" class="hovr">About</a>
            <a href="review.php" class="hovr">Review</a>
            <a href="contact.php" class="hovr">Contact</a>
            <a href="profile.php" class="hovr">User Profile</a>
            <a href="Dashboard.php" class="hovr">Admin Panel</a>
        
        </nav>

        <div class="icons">
            <div class="fas fa-search" id="search-btn"></div>&nbsp;&nbsp;
            <a href="cart.php" class="fas fa-shopping-cart fs-3 px-2" id="cart-btn"></a>
            <div class="fas fa-bars" id="menu-btn"></div>
            
        </div>

        <div class="search-form" style="border: 1; border-style: solid; border-color:black">
            <input type="search" id="search-box" placeholder="search here..."><label for="search-box" class="fas fa-search"> </label>
        </div>

           




    </header>
    <!--header section ends-->

    <!--home section starts-->

    <section class="home1" id="home1">


        <div class="homeContent">
            <h3 class="homeHeadr"> Swizzard cake & <span>bakery shop</span></h3>
            <p class="myPar"><b>Swizzard is a portmantrau of two words, "swirl" and "wizard." the word "swirl"
                    refers to a twisting or swirling motion, while "wizard" denotes someone who is skilled and
                    knowledgeable in a particular field. Thus, the name swizzard suggests a business that is creative And
                    skilled, with a touch of magic or wizardry.</b></p>

        </div>
    </section>






    <!--home section end-->



    <!-- menu section starts-->

    <section class="menu" id="menu">
        <br /><br /><br /><br /><br /><br />

        <h1 class="heading"> Our <span>Menu</span></h1>

        <!-- <div class="card-group"> -->
            <!-- <div class="card-group"> -->

                <div class="col-12 d-flex justify-content-center">
                    <div class="row">

                        <div class="col-xl-2 col-lg-2 col-md-4 col-sm-4 col-6">
                            <div class="row p-2">
                                <div class="" style="width: 100%;">
                                    <a href="category1.php"><img src="image/10.png" style="width:100%;"
                                    class="card-img-top rounded mb-2" alt="..."></a>
                                        <div class="card-body">
                                        <h5 class="card-title">Pizza</h5>
                                        <p class="card-text">A chicken cheese pizza is a popular type of pizza that features a delicious
                                        combination of tender chicken and gooey melted cheese as its primary toppings.</p>
                                        <!-- <a href="#" class="btn btn-primary">Go somewhere</a> -->
                                        </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-2 col-lg-2 col-md-4 col-sm-4 col-6">
                            <div class="row p-2">
                                <div class="" style="width: 100%;">
                                    <a href="category2.php"><img src="image/18.png" style="width:100%;"
                                    class="card-img-top rounded mb-2" alt="..."></a>
                                        <div class="card-body">
                                        <h5 class="card-title">brownies</h5>
                                        <p class="card-text">Brownies are a classic dessert that combines the rich, dense texture of a chocolate cake with a fudgy, 
                                            almost chewy consistency.</p>
                                        <!-- <a href="#" class="btn btn-primary">Go somewhere</a> -->
                                        </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-2 col-lg-2 col-md-4 col-sm-4 col-6">
                            <div class="row p-2">
                                <div class="" style="width: 100%;">
                                    <a href="#"><img src="image/7.png" style="width:100%;"
                                    class="card-img-top rounded mb-2" alt="..."></a>
                                        <div class="card-body">
                                        <h5 class="card-title">Brithday cake</h5>
                                        <p class="card-text">A birthday cake is a celebratory dessert that often serves as the centerpiece of a birthday celebration. </p>
                                        <!-- <a href="#" class="btn btn-primary">Go somewhere</a> -->
                                        </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-2 col-lg-2 col-md-4 col-sm-4 col-6">
                            <div class="row p-2">
                                <div class="" style="width: 100%;">
                                    <a href="#"><img src="image/6.png" style="width:100%;"
                                    class="card-img-top rounded mb-2" alt="..."></a>
                                        <div class="card-body">
                                        <h5 class="card-title">Bento Cake</h5>
                                        <p class="card-text">A bento cake is a small, minimalist cake typically packaged in a simple, compact box, 
                                            similar to those used for bento meals in Japan.</p>
                                        <!-- <a href="#" class="btn btn-primary">Go somewhere</a> -->
                                        </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-2 col-lg-2 col-md-4 col-sm-4 col-6">
                            <div class="row p-2">
                                <div class="" style="width: 100%;">
                                    <a href="#"><img src="image/8.png" style="width:100%;"
                                    class="card-img-top rounded mb-2" alt="..."></a>
                                        <div class="card-body">
                                        <h5 class="card-title">wedding cake</h5>
                                        <p class="card-text">A wedding cake is a grand, multi-tiered confection that serves as a centerpiece at wedding receptions,
                                             symbolizing the couple's union and the sweetness of their future together.</p>
                                        <!-- <a href="#" class="btn btn-primary">Go somewhere</a> -->
                                        </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-2 col-lg-2 col-md-4 col-sm-4 col-6">
                            <div class="row p-2">
                                <div class="" style="width: 100%;">
                                    <a href="#"><img src="image/9.png" style="width:100%;"
                                    class="card-img-top rounded mb-2" alt="..."></a>
                                        <div class="card-body">
                                        <h5 class="card-title">Burger</h5>
                                        <p class="card-text">A burger is a hearty sandwich that typically consists of a ground meat patty, usually beef, 
                                            nestled between two halves of a soft, slightly toasted bun</p>
                                        <!-- <a href="#" class="btn btn-primary">Go somewhere</a> -->
                                        </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
                
                    

            <!-- </div> -->

        <!-- </div> -->
            
    </section>
    <!-- menu section end-->

    <!-- product section starts-->

    <br /><br /><br /><br /><br /><br />
    <section class="product" id="product">


        <h1 class="heading">Our <span>Products</span></h1>

        <?php
            $c_rs = Database::search("SELECT * FROM `category`");
            $c_num = $c_rs->num_rows;

            for ($y = 0; $y < $c_num; $y++) {
                $cdata = $c_rs->fetch_assoc();

            ?>

        <div class="row justify-content-center gap-1" style="border-color: black;">
            
        <!--  -->
            <?php

            $product_rs = Database::search("SELECT * FROM `products` WHERE `category_id`='" . $cdata["id"] . "' AND 
            `status`='In Stock' ORDER BY `id` DESC LIMIT 3 OFFSET 0");

            $product_num = $product_rs->num_rows;

            for ($z = 0; $z < $product_num; $z++) {
                $product_data = $product_rs->fetch_assoc();
            ?>
            <!--  -->

            <div class="col-6 col-lg-4">
            <?php

            $image_rs = Database::search("SELECT * FROM `product_images` WHERE `p_id`='" . $product_data["id"] . "'");
            $image_data = $image_rs->fetch_assoc();

            ?>
                <div class="card p-2">
                    <a href='<?php echo "singleProductView.php?id=". ($product_data["id"]);?>'><img src="<?php echo $image_data["image_link"]; ?>" class="card-img-top" alt="..."></a>
                    <div class="card-body">
                        <h5 class="card-title"><?php echo $product_data["name"] ?></h5>
                        <p class="card-text"><?php echo $product_data["description"] ?></p>
                    </div>
                    <!-- <div class="icon">
                        <a href="cart.php" class="fas fa-shopping-cart"></a>
                        <a href="#" class="fas fa-heart"></a>
                        <a href="#" class="fas fa-eye"></a>
                    </div> -->
                    <div class="stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star-half-alt"></i>
                    </div>
                    <div>
                        <h6 class="text-success"><?php echo $product_data["status"] ?></h6>
                        <h5 class="text-secondary"><span class="fs-3">Rs. <?php echo $product_data["price"] ?> .00</span></h5>
                    </div>
                    <!-- <div class="card-footer">
                        <a href="#" class="btn btn-primary">Buy Now</a>
                    </div> -->
                </div>
            </div>

            <?php
            }}
            ?>

            




    </section>
    <?php
    include "footer.php";



    ?>
    <!-- product section ends-->


    <!--custom js file link-->
    <script src="js/script.js"></script>
    <script src="js/bootstrap.js"></script>
    <script src="js/bootstrap.bundle.js"></script>
    <script src="js/navbar.js"></script>




</body>

</html>