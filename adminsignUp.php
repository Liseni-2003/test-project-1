<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta http-equive="X-UA-Compatible" content="IE-edge">

  <title>Swizzard cake and backery</title>
  <!--font awesome cdn link-->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
  <!--custom css file link-->
  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="css/bootstrap.css">
</head>

<body>
  <header class="header">
    <a href="#" class="logo">
      <img src="image/logo.jpg" alt="">
    </a>
    <nav class="navbar">
      <a href="index.php" class="hovr">Home</a>
      <a href="index.php.#about" class="hovr">About</a>
      <a href="index.php.#menu" class="hovr">Menu</a>
      <a href="index.php.#product" class="hovr">Product</a>
      <a href="index.php.#review" class="hovr">Review</a>
      <a href="index.php.#contact" class="hovr">Contact</a>
    </nav>
    <div class="icons">
      <div class="fas fa-search" id="search-btn"></div>
      <div class="fas fa-bars" id="menu-btn"></div>
  
    </div>
    <div class="search-form" style="border: 1; border-style: solid; border-color:black">
      <input type="search" id="search-box" placeholder="search here..."><label for="search-box" class="fas fa-search"> </label>
    </div>
  </header>

  <div class="container-fluid">
    <div class="row" style="background-image: url('image/background2.jpg'); width: 100%; background-repeat: no-repeat; background-position: center; background-size: cover;">
      <div class="col-2"></div>
      <div class="col-8 col-sm-8 col-lg-8 col-xl-8 col-xxl-8">
        <div class="row">
          <div class="col-12 d-flex justify-content-center align-items-center vh-100">


            <div class="row g-3" style="border: 1; border-style: solid; border-color: white; border-width: 1; ">
              <h2 style="text-align: center; color: white;">Admin Sign Up</h2>
              <div class="col-md-6">
                <label for="inputEmail4" class="form-label text-white">First Name</label>
                <input type="text" class="form-control" id="fname" placeholder="Enter first name" aria-label="Recipient's username" aria-describedby="basic-addon2">
              </div>
              <div class="col-md-6">
                <label for="inputPassword4" class="form-label text-white">Last Name</label>
                <input type="text" class="form-control" id="lname" placeholder="Enter Last name" aria-label="Recipient's username" aria-describedby="basic-addon2">
              </div>
              <div class="col-6">
                <label for="inputAddress" class="form-label text-white">Email</label>
                <input type="email" class="form-control" id="email" placeholder="Enter Email">
              </div>
              <div class="col-6">
                <label for="inputAddress2" class="form-label text-white">Password</label>
                <input type="password" class="form-control" id="password" placeholder="Enter Password">
              </div>
              <div class="col-6">
                <label for="inputAddress2" class="form-label text-white"> User name</label>
                <input type="text" class="form-control" id="username" placeholder="Enter user name">
              </div>
              <div class="col-md-6">
                <label for="inputCity" class="form-label text-white">Mobile</label>
                <input type="mobile" class="form-control" id="mobile" placeholder="Enter Mobile" aria-label="Recipient's username" aria-describedby="basic-addon2">
              </div>

              <div class="col-12">
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" id="gridCheck">
                  <label class="form-check-label text-white" for="gridCheck">
                    Remember Me
                  </label>
                </div>
              </div>

              <div class="col-12">
                <div class="d-none" id="msgdiv">
                  <div class="msg" id="msg"></div>
                </div>
                <button type="submit" class="btn btn-primary mb-2" onclick="adminsignUp();">Sign Up</button>
                <button type="submit" class="btn btn-primary mb-2"><a href="adminlogin.php" class="text-decoration-none text-white">Sign In</a></button>

              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-2"></div>

    </div>
  </div>



  <!--custom js file link-->
  <script src="js/script.js"></script>
  <script src="js/bootstrap.js"></script>
  <script src="js/bootstrap.bundle.js"></script>
  <script src="js/scriptprocess.js"></script>
  <script src="js/navbar.js"></script>

</body>

</html>