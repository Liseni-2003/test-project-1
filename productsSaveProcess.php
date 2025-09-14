<?php

// session_start();
require "connection.php";

// $email = $_SESSION["u"]["email"];

$categoryValue = $_POST["categoryValue"];
$name = $_POST["name"];
$description = $_POST["description"];
$qty = $_POST["qty"];
$price = $_POST["price"];
$size = $_POST["size"];


if($categoryValue == "0"){
    echo ("Please select a Category");
}else if(empty($name)){
    echo ("Please Enter the Product Name");
}else if(strlen($name) >= 50){
    echo ("Name should have lover than 50 characters");
}else if(empty($description)){
    echo ("Please Enter the Product Description");

}else if(empty($qty)){
    echo ("Please Enter the Quantity.");
}else if($qty == "0" | $qty == "e" | $qty < 0){
    echo ("Invalid input for Quantity");
}else if(empty($price)){
    echo ("Please Enter the Price.");
}else if(!is_numeric($price)){
    echo ("Invalid input for Cost");
}else if(empty($size)){
    echo ("Plese Enter Product Size.");
}else{
    


    $d = new DateTime();
    $tz = new DateTimeZone("Asia/Colombo");
    $d->setTimezone($tz);
    $date = $d->format("Y-m-d H:i:s");

    $status = "In Stock";
    Database::iud("INSERT INTO `products`(`category_id`,`name`,`description`,`qty`,`price`,`size`,`status`,`date`) VALUES('".$categoryValue."','".$name."','".$description."','".$qty."','".$price."','".$size."','".$status."','".$date."')");


    echo ("Product saved successfully");

    $product_id = Database::$connection->insert_id;

    echo($product_id);

    $length = sizeof($_FILES);

    if($length <= 3 && $length > 0){

        $allowed_img_extentions = array ("image/jpg","image/jpeg","image/png","image/svg+xml");

        $img_file = $_FILES["image"];
        $file_extention = $img_file["type"];

        if(in_array($file_extention,$allowed_img_extentions)){

            $new_img_extention;

            if($file_extention == "image/jpg"){
                $new_img_extention = ".jpg";
            }else if($file_extention == "image/jpeg"){
                $new_img_extention = ".jpeg";
            }else if($file_extention == "image/png"){
                $new_img_extention = ".png";
            }else if($file_extention == "image/svg+xml"){
                $new_img_extention = ".svg";
            }

            $file_name = "productImages//".uniqid().$new_img_extention;
            move_uploaded_file($img_file["tmp_name"],$file_name);

            Database::iud("INSERT INTO `product_images` (`p_id`,`image_link`) VALUES('".$product_id."','".$file_name."')");

            echo ("Product image saved successfully");

        }else{
            echo ("Invalid Image type");
        }

    }else{
        echo ("Invalid image count");
    }
    
    
    
}

?>