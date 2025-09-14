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
      <a href="#home" class="hovr">Home</a>
      <a href="#about" class="hovr">About</a>
      <a href="#menu" class="hovr">Menu</a>
      <a href="#product" class="hovr">Product</a>
      <a href="#review" class="hovr">Review</a>
      <a href="#contact" class="hovr">Contact</a>

    </nav>

    <div class="icons">
      <div class="fas fa-search" id="search-btn"></div>
      <div class="fas fa-bars" id="menu-btn"></div>
      <div class="fas fa-shopping-cart" id="cart-btn"></div>
    </div>

    <div class="search-form" style="border: 1; border-style: solid; border-color:black">
      <input type="search" id="search-box"> <label for="search-box" class="fas fa-search"> </label>
    </div>

    

   






  </header>
  <!--header section ends-->

  <!--home section starts-->

  <section class="home" id="home">


    <div class="homeContent">
      <h3 class="homeHeadr"> Swizzard cake & bakery shop</h3>
      <p class="myPar">Swizzard is a portmantrau of two words, "swirl" and "wizard." the word "swirl"
        refers to a twisting or swirling motion, while "wizard" denotes someone who is skilled and
        knowledgeable in a particular field. Thus, the name swizzard suggests a business that is creative And
        skilled, with a touch of magic or wizardry.</p>
      <a href="signUp.php" class="mybtn">Shop now</a>
    </div>
  </section>






  <!--home section end-->

  <!--about section starts-->

  <section class="about" id="about">
    <h1 class="heading"><span>about</span> us</h1>
    <div class="row">
      <div class="image">
        <img src="image/buger (1).jpg" alt="">

      </div>
      <div class="content">
        <h3>What makes our cake and bakery special</h3>
        <p>The swizzard cake and bakery shop had its beginnings somewhere in 2022,
          when a family friend asked my and I to do a “cookery demonstration” in their newly opened store.
          That little ad-hoc demonstration was followed by a sale of cakes – mainly Love Cake, which was a family favourite.
          The response we received was overwhelming and that gradually led us to the idea of starting our own business.</p>
        <p>We grew up in a large house where our grandmothers’ cooking skills were legendary.
          This paired with the constant flow of guests who came over for lunch,
          tea or dinner, meant that our lives revolved around the large family kitchen, where something was always cooking or baking.</p>
        <a href="about.php" class="mybtn">learn more</a>
      </div>
    </div>
  </section>

  <!--about section end-->


  <!-- menu section starts-->

  <section class="menu" id="menu">

    <h1 class="heading"> Our <span>Menu</span></h1>

    <div class="card-group">
      <div class="card">
        <img src="image/6.png" class="card-img-top" alt="...">
        <div class="card-body">
          <h5 class="card-title">Bento cake Box</h5>
          <p class="card-text"> bento cake, also known as a lunchbox cake,
            is a small, individually-sized cake typically packaged in a simple, portable container, often resembling a bento box.</p>
          <div class="price"><b>Rs.3500</b></div>



        </div>
      </div>
      <div class="card">
        <img src="image/10.png" class="card-img-top" alt="...">
        <div class="card-body">
          <h5 class="card-title">Chiken chesse pizza</h5>
          <p class="card-text">A chicken cheese pizza is a popular type of pizza that features a delicious
            combination of tender chicken and gooey melted cheese as its primary toppings.</p>
          <div class="price"><b>Rs.2480</b></div>

        </div>
      </div>

      <div class="card">
        <img src="image/5.png" class="card-img-top" alt="...">
        <div class="card-body">
          <h5 class="card-title">birthday cake</h5>
          <p class="card-text">A birthday cake is a special dessert prepared or purchased to celebrate someone's birthday.
            It is often the centerpiece of the celebration, symbolizing joy, festivity,
            and the marking of another year in the person's life.</p>
          <div class="price"><b>Rs.4500</b></div>

        </div>
      </div>

      <div class="card">
        <img src="image/7.png" class="card-img-top" alt="...">
        <div class="card-body">
          <h5 class="card-title">Sprinkle cake</h5>
          <p class="card-text">A sprinkle cake is a festive and colorful dessert characterized by
            its decoration with a generous amount of sprinkles.</p>
          <div class="price"><b>Rs.5500</b></div>

        </div>
      </div>

      <div class="card">
        <img src="image/9.png" class="card-img-top" alt="...">
        <div class="card-body">
          <h5 class="card-title">Bugger</h5>
          <p class="card-text">A burger, also known as a hamburger, is a popular type of sandwich that consists of a cooked patty,
            typically made of ground beef, placed inside a sliced bun.</p>
          <div class="price"><b>Rs.1800</b></div>

        </div>
      </div>

      <div class="card">
        <img src="image/8.png" class="card-img-top" alt="...">
        <div class="card-body">
          <h5 class="card-title">sprinkle pattern cake</h5>
          <p class="card-text">A sprinkle pattern cake is a decorative and festive cake that features a deliberate and
            artistic arrangement of sprinkles, creating specific patterns or designs on the cake’s surface</p>
          <div class="price"><b>Rs.4500</b></div>

        </div>
      </div>

      <div class="card">
        <img src="image/18.png" class="card-img-top" alt="...">
        <div class="card-body">
          <h5 class="card-title">Brownise</h5>
          <p class="card-text">Brownies are a beloved dessert known for their rich, chocolatey flavor and dense,
            fudgy texture. They are a type of baked confection that can range from cakey to gooey, depending on the recipe and baking time.
          </p>
          <div class="price"><b>Rs.2000</b></div>

        </div>
      </div>
  </section>
  <!-- menu section end-->

  <!-- product section starts-->
  <section class="product" id="product">

    <h1 class="heading">Our <span>Products</span></h1>
    <div class="row row-cols-1 row-cols-md-3 g-4" style="border-color: black;">
      <div class="col">
        <div class="card h-100">
          <img src="image/brown.png" class="card-img-top" alt="...">
          <div class="card-body">
            <h5 class="card-title">Brownise</h5>
            <p class="card-text">It can be made into the desired shape and taste of the customer.</p>
          </div>

          <div class="stars">
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star-half-alt"></i>
          </div>

        </div>
      </div>
      <div class="col">
        <div class="card h-100">
          <img src="image/cook.png" class="card-img-top" alt="...">
          <div class="card-body">
            <h5 class="card-title">Cokkies</h5>
            <p class="card-text">It can be made into the desired shape and taste of the customer.</p>
          </div>

          <div class="stars">
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star-half-alt"></i>
          </div>

        </div>
      </div>
      <div class="col">
        <div class="card h-100">
          <img src="image/cro.jpg" class="card-img-top" alt="...">
          <div class="card-body">
            <h5 class="card-title">Croissant</h5>
            <p class="card-text">It can be made into the desired shape and taste of the customer.</p>
          </div>

          <div class="stars">
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star-half-alt"></i>
          </div>

        </div>
      </div>
    </div>



  </section>
  <!-- product section ends-->



  <!-- review section starts-->
  <section class="review" id="review">


    <h1 class="heading">Customer's <span>review</span></h1>

    <div class="card mb-3" style="max-width: 540px; border-color:black;">
      <div class="row g-0">
        <div class="col-md-4">
          <img src="image/geni.png" alt="">
        </div>
        <div class="col-md-8">
          <div class="card-body">
            <h5 class="card-title">Geni susanna</h5>
            <p>They are very well packaged and delivered safely and very soft and mature in taste.</p>
            <div class="stars">
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
              <i class="fas fa-star-half-alt"></i>
              <p class="card-text"><small class="text-muted">Last updated 3 mins ago</small></p>
            </div>

          </div>
        </div>
      </div>
    </div>

    <div class="card mb-3" style="max-width: 540px; border-color:black;">
      <div class="row g-0">
        <div class="col-md-4">
          <img src="image/kethi.png" alt="">
        </div>
        <div class="col-md-8">
          <div class="card-body">
            <h5 class="card-title">kethi carolina</h5>
            <p>Swizzard cake is very delicious and soft</p>
            <div class="stars">
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
              <i class="fas fa-star-half-alt"></i>
              <p class="card-text"><small class="text-muted">Last updated 5 month ago</small></p>
            </div>

          </div>
        </div>
      </div>
    </div>
    <div class="card mb-3" style="max-width: 540px; border-color:black;">
      <div class="row g-0">
        <div class="col-md-4">
          <img src="image/john.png" alt="">
        </div>
        <div class="col-md-8">
          <div class="card-body">
            <h5 class="card-title">John Ba</h5>
            <p>super tasty, i recommend this company, you should also buy it.This cake is very soft.</p>
            <div class="stars">
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
              <i class="fas fa-star-half-alt"></i>

              <p class="card-text"><small class="text-muted">Last updated 8 month ago</small></p>
            </div>


          </div>
        </div>
      </div>
    </div>
    <div class="card mb-3" style="max-width: 540px; border-color:black;">
      <div class="row g-0">
        <div class="col-md-4">
          <img src="image/victorry.png" alt="">
        </div>
        <div class="col-md-8">
          <div class="card-body">
            <h5 class="card-title">Victorry</h5>
            <p>you should also buy it.This cake is very soft and supert servise.</p>
            <div class="stars">
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
              <i class="fas fa-star-half-alt"></i>
              <p class="card-text"><small class="text-muted">Last updated 1 yrar ago</small></p>
            </div>

          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- review section ends-->





  <!-- contact us start-->

  <section class="contact" id="contact">
    <div>
      <h1 class="heading">Contact <span>us</span></h1>
      <center>
        <p><b>
            <font size="6" color="pink">Get Your Dream Cake</font>
          </b><br><b>
            <font size="4" color="black">yummy from the first bite</font>
          </b></p>
      </center>
    </div>
    <div class="container">
      <div class="row">
        <div class="col-6 d-flex justify-content-center align-items-center">
          <div class="contactInfo">
            <div class="box">
              <div class="icon"><i class="bi bi-geo-alt"></i></div>
              <div class="text">
                <h3 font color="white">Address</h3>
                <p>347/2,Kananwila,Horana</p>
              </div>
            </div>

            <div class="box">
              <div class="icon"><i class="bi bi-telephone"></i></div>
              <div class="text">
                <h3>Phone</h3>
                <p>+94762784142</p>
              </div>
            </div>

            <div class="box">
              <div class="icon"><i class="bi bi-envelope"></i></div>
              <div class="text">
                <h3>Email</h3>
                <p>lisenihapuarachchi@gmail.com</p>
              </div>
            </div>
          </div>
        </div>


        <div class="container contact-form">
          <div class="contact-image">
            <img src="image/logo.jpg" alt="contact_image" />
          </div>
          <form method="post">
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
                </div><br /><br />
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
  <script src="js/navbar.js"></script>




</body>

</html>