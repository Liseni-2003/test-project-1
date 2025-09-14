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

  

  <!--custom css file link-->
  <link rel="stylesheet" href="css/contact.css">
  <link rel="stylesheet" href="css/bootstrap.css">
  <link rel="stylesheet" href="style.css">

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




  <!--header section ends-->




  </br></br></br></br><br/>





  <!-- contact us start-->
  <section class="contact" id="contact">
    <div>
      <h1 class="heading"><font color="white">Contact</font> <span>us</span></h1>
      <center>
        <p><b>
            <font size="6" color="pink">Get Your Dream Cake</font>
          </b><br><b>
            <font size="4" color="yellow">yummy from the first bite</font>
          </b></p>
      </center>
    </div>
    <div class="container">
      <div class="row">
        <div class="col-6 d-flex justify-content-center align-items-center">
          <div class="contactInfo">
            <div class="box">
              <div class="icon"><font color="white"><i class="bi bi-geo-alt"></i></div></font>
              <div class="text">
                <h3><font color="white">Address</h3></font>
                <p><font color="white">347/2,Kananwila,Horana</p></font>
              </div>
            </div>

            <div class="box">
              <div class="icon"><font color="white"><i class="bi bi-telephone"></i></div></font>
              <div class="text">
                <h3><font color="white">Phone</h3></font>
                <p><font color="white">+94762784142</p></font>
              </div>
            </div>

            <div class="box">
              <div class="icon"><font color="white"><i class="bi bi-envelope"></i></div></font>
              <div class="text">
                <h3><font color="white">Email</h3></font>
                <p><font color="white">lisenihapuarachchi@gmail.com</p></font>
              </div>
            </div>
          </div>
        </div>


        <div class="container contact-form">
          <div class="contact-image">
            <img src="image/logo.jpg" alt="">
          </div>
          <form>
            <h3>Drop Us a Message</h3>
            <div class="row">
              <div class="col-md-6">
                <div class="form-group">
                  <input type="text" name="name" class="form-control" placeholder="Your Name *" value="" />
                </div><br /><br />
                <div class="form-group">
                  <input type="text" name="email" class="form-control" placeholder="Your Email *" value="" />
                </div><br /><br />
                <div class="form-group">
                  <input type="text" name="phone" class="form-control" placeholder="Your Phone Number *" value="" />
                </div><br /><br />
                <div class="form-group">
                  <input type="submit" name="btnSubmit" class="btnContact" value="Send Message" />
                </div><br/><br/>
              </div>
              <div class="col-md-6">
                <div class="form-group">
                  <textarea name="message" class="form-control" placeholder="Your Message *" style="width: 100%; height: 150px;"></textarea>
                </div>
              </div>
            </div>
          </form>
        </div>
  </section>


  <?php
  include "footer.php";



  ?>



  <!-- contact us ends-->









  <!--custom js file link-->
  <script src="js/script.js"></script>
  <script src="js/bootstrap.js"></script>
  <script src="js/bootstrap.bundle.js"></script>
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>




</body>

</html>