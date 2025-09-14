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
    <link rel="stylesheet" href="css/profile.css">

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
    </header>
    <br/><br/></br><br/><br/></br>

    <?php
    session_start();
  require "connection.php"; 

if (isset($_SESSION["u"])) {

    $uid = $_SESSION["u"]["email"];

    $details_rs = Database::search("SELECT * FROM `user` WHERE `email`='" . $uid . "'");

    // $image_rs = Database::search("SELECT * FROM `profile_image` WHERE `user_email`='" . $email . "'");

    $address_rs = Database::search("SELECT * FROM `user_has_address` 
    INNER JOIN `city` ON user_has_address.city_id=city.id 
    INNER JOIN `district` ON city.district_id=district.id 
    INNER JOIN `province` ON district.province_id=province.id WHERE `user_email`='" . $uid . "'");

    $udata = $details_rs->fetch_assoc();
    $address_data = $address_rs->fetch_assoc();

?>

    <!--profile strat-->

    
    <div class="container rounded bg-white mt-5 mb-5">
        <div class="row">
            <div class="col-md-3 border-right">
                <div class="d-flex flex-column align-items-center text-center p-3 py-5">
                    <img class="rounded-circle mt-5" width="150px" src="image/sahan.jpg"><span class="font-weight-bold">Sahan perera</span><span class="text-black-50">sahan@gmail.com</span><span> </span></div>
            </div>
            <div class="col-md-5 border-right">
                <div class="p-3 py-5">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h4 class="text-right">Profile Settings</h4>
                    </div>
                    <div class="row mt-6">
                        <div class="col-md-6"><label class="labels"> First Name</label>
                            <input type="text" class="form-control" placeholder="first name" value="<?php echo $udata["fname"] ?>"></div>
                        <div class="col-md-6"><label class="labels">Last Name</label>
                            <input type="text" class="form-control" value="<?php echo $udata["lname"] ?>" placeholder="Last name"></div>
                    </div>
                    <br/><br/>

                    <!--  -->
                    <div class="row mt-3">
                        <div class="col-md-12"><label class="labels">Mobile Number</label><input type="text" class="form-control rounded-4" 
                        value="<?php echo $udata["mobile"]; ?>" id="mobile"></div>
                        <div class="col-md-12"><label class="labels">Password</label><input type="password" class="form-control rounded-4" readonly 
                        value="<?php echo $udata["password"]; ?>"></div>
                        <div class="col-md-12"><label class="labels">Email</label><input type="text" class="form-control rounded-4" readonly 
                        value="<?php echo $udata["email"]; ?>"></div>

                        <?php

                            if (!empty($address_data["line1"])) {

                        ?>
                        <div class="col-md-12">
                            <label class="labels">Address Line 1</label>
                            <input type="text" class="form-control rounded-4" 
                            value="<?php echo $address_data["line1"]; ?>" id="line1">
                        </div>
                        <?php

                            } else {
                        ?>

                            <div class="col-12">
                                <label class="labels">Address Line 1</label>
                                <input type="text" class="form-control rounded-4" id="line1">
                            </div>

                        <?php
                            }

                                if (!empty($address_data["line2"])) {

                        ?>
                        <div class="col-md-12"><label class="labels">Address Line 2</label><input type="text" class="form-control rounded-4" 
                            value="<?php echo $address_data["line2"]; ?>" id="line2"></div>
                        <?php

                            } else {
                        ?>
                                <div class="col-md-12">
                                    <label class="labels">Address Line 2</label>
                                    <input type="text" class="form-control rounded-4" id="line2"/>
                                </div>
                        <?php
                                }
                        ?>

                        <?php

                            if (!empty($address_data["postal_code"])) {
                        ?>
                            <div class="col-6">
                            <div class="col-md-12">
                                <label class="labels">Postcode</label>
                                <input type="text" class="form-control rounded-4" 
                                value="<?php echo $address_data["postal_code"]; ?>" id="pcode">
                            </div>
                            </div>
                        <?php
                            } else {
                        ?>
                            <div class="col-md-12">
                                <label class="labels">Postcode</label>
                                <input type="text" class="form-control rounded-4" id="pcode">
                            </div>
                        <?php
                            }

                            $province_rs = Database::search("SELECT * FROM `province`");
                            $district_rs = Database::search("SELECT * FROM `district`");
                            ?>

                        <div class="col-md-12">
                            <label class="labels">Province</label>
                            <select class="form-select rounded-4" id="province">
                                    <option value="0" class="fs-7">Select Province</option>
                                    <?php
                                    $province_num = $province_rs->num_rows;
                                    for ($x = 0; $x < $province_num; $x++) {
                                    $province_data = $province_rs->fetch_assoc();
                                    ?>
                                    <option value="<?php echo $province_data["id"]; ?>" <?php
                                        if (!empty($address_data["province_id"])) {

                                            if ($province_data["id"] == $address_data["province_id"]) {
                                    ?>selected<?php
                                                }
                                            }

                                    ?>><?php echo $province_data["name"]; ?></option>
                                    <?php
                                    }
                                    ?>
                            </select>
                        </div>
                        <div class="col-md-12">
                            <label class="labels">District</label>
                            <select class="form-select rounded-4" id="district">
                                <option value="0">Select District</option>
                                <?php
                                    $district_num = $district_rs->num_rows;
                                        for ($x = 0; $x < $district_num; $x++) {
                                        $district_data = $district_rs->fetch_assoc();
                                ?>
                                    <option value="<?php echo $district_data["id"]; ?>" <?php
                                        if (!empty($address_data["district_id"])) {
                                            if ($district_data["id"] == $address_data["district_id"]) {
                                    ?>selected<?php
                                                }
                                            }
                                        ?>><?php echo $district_data["name"]; ?></option>
                                    <?php
                                    }
                                    ?>
                            </select>
                        </div>
                        <div class="col-md-12">
                            <label class="labels">City</label>
                            <select class="form-select rounded-4" id="city">
                                <option value="0">Select City</option>
                                    <?php
                                    $city_rs = Database::search("SELECT * FROM `city`");
                                    $city_num = $city_rs->num_rows;
                                        for ($x = 0; $x < $city_num; $x++) {
                                        $city_data = $city_rs->fetch_assoc();
                                    ?>
                                    <option value="<?php echo $city_data["id"]; ?>" <?php
                                        if (!empty($address_data["city_id"])) {
                                            if ($city_data["id"] == $address_data["city_id"]) {
                                    ?>selected<?php
                                            }
                                        }
                                    ?>><?php echo $city_data["name"]; ?></option>
                                    <?php
                                    }
                                    ?>
                            </select>
                        </div>
                    </div>
                    <!--  -->

                    <!-- <div class="row mt-12">
                    
                        <div class="col-md-12"><label class="labels">Mobile Number</label><input type="text" class="form-control" placeholder="enter phone number" value=""></div>
                        <br/><br/><br/><br/>
                        <div class="col-md-12"><label class="labels">Address Line 1</label><input type="text" class="form-control" placeholder="enter address line 1" value=""></div>
                        <br/><br/><br/><br/>
                        <div class="col-md-12"><label class="labels">Address Line 2</label><input type="text" class="form-control" placeholder="enter address line 2" value=""></div>
                        <br/><br/><br/><br/>
                        <div class="col-md-12"><label class="labels">Postcode</label><input type="text" class="form-control" placeholder="enter address line 2" value=""></div>
                        <br/><br/><br/><br/>
                        <div class="col-md-12"><label class="labels">State</label><input type="text" class="form-control" placeholder="enter address line 2" value=""></div>
                        <br/><br/><br/><br/>
                        <div class="col-md-12"><label class="labels">Area</label><input type="text" class="form-control" placeholder="enter address line 2" value=""></div>
                        <br/><br/><br/><br/>
                        <div class="col-md-12"><label class="labels">Email</label><input type="text" class="form-control" placeholder="enter your email" value=""></div>
                        
                    </div> -->
                    <br/><br/>
                    <!-- <div class="row mt-6">
                        <div class="col-md-6"><label class="labels">Country</label><input type="text" class="form-control" placeholder="country" value=""></div>
                        
                    </div> -->
                    <div class="mt-5 text-center">
                        <button class="btn btn-primary profile-button" onclick="updateProfile();" type="button">Save Profile</button>
                    </div>
                </div>
            </div>
            
        </div>
    </div>
    </div>
    </div>




    <!--profile end-->


    <?php
    include "footer.php";



    ?>



    <!--custom js file link-->
    <script src="js/script.js"></script>
    <script src="js/bootstrap.js"></script>
    <script src="js/bootstrap.bundle.js"></script>

    <?php

} else {

    header("Location:home.php");
}

?>


</body>

</html>