<?php
require "connection.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="css/bootstrap.css">
    <title>Products Upload Page</title>
  
</head>
<body>

<header class="header">
        <br /><br /><br /><br /><br /><br /><br /><br />

        <nav class="navbar">
        <a href="Dashboard.php" class="hovr">Dashboard</a>
            <a href="Dashboard.php" class="hovr">User Management</a>
            <a href="productmanagment.php" class="hovr">Product Management</a>
            <a href="product_Upload.php" class="hovr">Product Upload</a>
            <a href="product_Update.php" class="hovr">Product Update</a>
            <a href="stock.php" class="hovr">Stock Management</a>
            <a href="report.php" class="hovr">Reports</a>


        </nav>
    </header>
    <br /><br /><br /><br /> <br /><br /><br /><br />
    <div class="sidebar d-none d-md-block">
        <h2 class="text-center text-light">
            <font color="brown">Admin Panel
        </h2>
        </font>
    </div>

    <!-- Navbar -->

    <nav class="navbar navbar-expand-md navbar-light bg-light fixed-top">
        <a class="navbar-brand" href="#">Product Upload</a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarResponsive">
            <span class="navbar-toggler-icon"></span>
        </button>

    </nav>

<div class="container">
    <div class="row">
        <div class="col-12">
            
<!-- input section start here -->


<!-- id
category_id
name
description
qty
price
size
status (in stock
out stock) -->


<label for="basic-url" class="form-label mt-4">Category</label>
<select class="form-select mb-3 mt-2" aria-label="Default select example" id="categoryValue">
  <option selected value="0">select</option>
  <?php
  $category_rs = Database::search("SELECT * FROM `category`");
  $category_num = $category_rs->num_rows;

for ($x = 0; $x < $category_num; $x++) {
    $category_data = $category_rs->fetch_assoc();
?>
    <option value="<?php echo $category_data["id"]; ?>"><?php echo $category_data["name"]; ?></option>
<?php
}

?>
</select>

<label for="basic-url" class="form-label mt-4">Product Name</label>
<div class="input-group mb-3 ">
  <span class="input-group-text" id="basic-addon1"><i class="bi bi-basket2-fill"></i></span>
  <input type="text" class="form-control" placeholder="Name" id="name">
</div>

<label for="basic-url" class="form-label mt-4">Product Description</label>
<div class="input-group mb-4">
  <span class="input-group-text">With textarea</span>
  <textarea class="form-control" aria-label="With textarea" id="description"></textarea>
</div>

<label for="basic-url" class="form-label mt-4">Product Quentity</label>
<div class="input-group mb-3 ">
  <span class="input-group-text" id="basic-addon1"><i class="bi bi-basket2-fill"></i></span>
  <input type="number" class="form-control" placeholder="Quentity" id="qty">
</div>

<label for="basic-url" class="form-label mt-4">Product Price</label>
<div class="input-group mb-3">
  <span class="input-group-text">Rs.</span>
  <input type="text" class="form-control" aria-label="Amount (to the nearest dollar)" id="price">
  <span class="input-group-text">.00</span>
</div>

<label for="basic-url" class="form-label mt-4">Product size</label>
<div class="input-group mb-3 ">
  <span class="input-group-text" id="basic-addon1"><i class="bi bi-basket2-fill"></i></span>
  <input type="text" class="form-control" placeholder="Size" id="size">
</div>



<div class="input-group mb-3">
  <input type="file" class="form-control" id="imageUploader">
  <span class="input-group-text"><i class="bi bi-card-image"></i></span>
  <input type="button" class="form-control btn-primary"  value="Prodect Save" onclick="productSavingProcess();">
</div>


<!-- input section End here -->

        </div>
    </div>
</div>

    <?php
    include "footer.php";

    ?>

    <script src="js/productUpload.js"></script>
    
</body>
</html>