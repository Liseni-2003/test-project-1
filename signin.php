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
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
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
      <input type="search"  id="search-box" placeholder="search here..."><label for="search-box" class="fas fa-search"> </label>
    </div>
  </header>


  <div class="container-fluid">
    <div class="row" style="background-image: url('image/choco.jpg'); width: 100%; background-repeat: no-repeat; background-position: center; background-size: cover;">
      <div class="col-3"></div>
      <div class="col-8 col-sm-8 col-lg-8 col-xl-8 col-xxl-8">
        <div class="row">
          <div class="col-12 d-flex justify-content-center align-items-center vh-100">

          <div class="login">
    <div class="col-8 col-sm-8 col-lg-8 col-xl-8 col-xxl-8 border-1">
      <div class="row">
        <div class="col-12 d-flex justify-content-center align-items-center vh-100">
          <div class="row g-4" style="border: 1; border-style: solid; border-color: brown; border-width: 1; ">

            <label for="chk" style="font-size: 25px; color:white; text-align: center;" aria-hidden="true">Sign In</label>



            <?php
            $email = "";
            $password = "";

            if (isset($_COOKIE["email"])) {
              $email = $_COOKIE["email"];
            }

            if (isset($_COOKIE["password"])) {
              $password = $_COOKIE["password"];
            }
            ?>
            <h6 style="font-size: 12px; color:white;">Email</h6>
            <input type="email"  class="form-control" id="email2" name="email" value="<?php echo $email; ?>"
               placeholder="Enter Your email Address" required="">
            <h6 style="font-size: 12px; color:white;">Password</h6>
            <input type="password" class="form-control" id="password2" value="<?php echo $password; ?>" name="pswd"
               placeholder="Enter Your Password" required="">
            <div class="col-6">
              <div class="form-check">
                <input class="form-check-input" type="checkbox" id="rememberme" />
                <p class="form-check-label" style="font-size: 12px; color:white;">Remember Me</p><br/>
                <a href="#" onclick="forgotPassword();" class="link-primary" style="font-size: 12px;">Forgot Password</a>

              </div>
            </div>
            <div >
              <button type="submit" class="btn btn-primary  " onclick="signin();">Sign In</button>
              <button type="submit" class="btn btn-primary  "><a href="signup.php" class="text-decoration-none text-white">Sign Up</a></button>
            </div>

          </div>

        </div>

        <!-- Model Box -->
        <div class="modal" tabindex="-1" id="PasswordModel">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Password Reset</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">

                    <div class="row g-0">
                        <div class="col-12">
                            <!-- <label class="form-label">New Password</label> -->
                            <div class="input-group mb-3">
                                <input type="password" class="form-control rounded-0" placeholder="New Password" id="np" />
                                <button class="btn btn-outline-light border text-secondary" type="button" id="npb"
                                    onclick="showPassword1();">Show</button>
                            </div>
                        </div>

                        <div class="col-12">
                            <!-- <label class="form-label">Re-Type Password</label> -->
                            <div class="input-group mb-3">
                                <input type="password" class="form-control rounded-0" placeholder="Confirm Password" id="rnp" />
                                <button class="btn btn-outline-light border text-secondary" type="button" id="rnpb"
                                    onclick="showPassword2();">Show</button>
                            </div>
                        </div>

                        <div class="col-12">
                            <label class="form-label">Verification Code</label>
                            <div class="input-group mb-3">
                                <input type="text" class="form-control rounded-4" id="vc" />
                            </div>
                        </div>

                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary rounded-4" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-dark rounded-4" onclick="resetPassword();">Reset</button>
                </div>
            </div>
        </div>
    </div>
    <!-- Model Box -->


      </div>
    </div>
  </div>
  <!--custom js file link-->
  <script src="js/script.js"></script>
  <script src="js/bootstrap.js"></script>
  <script src="js/bootstrap.bundle.js"></script>
  <script src="js/navbar.js"></script>




</body>

</html>