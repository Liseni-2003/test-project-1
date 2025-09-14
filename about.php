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




  <header class="header">
    <a href="#" class="logo">
      <img src="image/logo.jpg" alt="">
    </a>
    <nav class="navbar">
      <a href="index.php" class="hovr">Home</a>
      <a href="about.php" class="hovr">About</a>
      <a href="review.php" class="hovr">Review</a>
      <a href="contact.php" class="hovr">Contact</a>

    </nav>

    <div class="icons">
      <div class="fas fa-search" id="search-btn"></div>
      <div class="fas fa-shopping-cart" id="cart-btn"></div>
      <div class="fas fa-bars" id="menu-btn"></div>
    </div>

    <div class="search-form" style="border: 1; border-style: solid; border-color:black">
      <input type="search" id="search-box" placeholder="search here..."><label for="search-box" class="fas fa-search"> </label>
    </div>


  </header>
  <br /><br /><br /><br /><br />
  <!--about section starts-->

  <section class="about" id="about">
    <h1 class="heading"><span>about</span> us</h1>
    <div class="row">
      <div class="image">
        <img src="image/buger (1).jpg" alt="">

      </div>
      <div class="content">
        <h3 style="color:indianred" ;>What makes our cake and bakery special</h3>
        <p style="font-size:16px" ;><b>Welcome to Swizzard and Cake Bakery!<b><br/><br/>

        <p style="font-size:16px" ;>At Swizzard and Cake, we believe that every celebration deserves a touch of magic, 
          and our bakery is dedicated to crafting that magic in every bite. 
          Founded with a passion for baking and a love for creativity, 
          our bakery has been a sweet spot for dessert lovers since day one.</p>

          <p style="font-size:16px" ;>The swizzard cake and bakery shop had its beginnings somewhere in 2022,
          when a family friend asked my and I to do a “cookery demonstration” in their newly opened store.
          That little ad-hoc demonstration was followed by a sale of cakes – mainly Love Cake, which was a family favourite.
          The response we received was overwhelming and that gradually led us to the idea of starting our own business.</p>

          <b><p style="font-size:16px"; > <h4 style="color:lightgreen" ;>Our Story</h4></p></b>
          <p style="font-size:16px" ;> Our journey began with a simple idea: to blend the whimsical with the traditional, 
          creating cakes and pastries that are not only delicious but also a feast for the eyes. 
          With a team of skilled bakers and artists, we pour our hearts into every creation, 
          ensuring that each cake and pastry is a masterpiece in both taste and design.</p>

          <b><p style="font-size:16px" ;><h4 style="color:lightgreen" ;>What We Offer</h4></p></b>
          <p style="font-size:16px" ;>From custom cakes and pastries to everyday indulgences, 
          Swizzard and Cake Bakery offers a wide range of baked goods to satisfy your sweet tooth.
           Whether you’re looking for a show-stopping cake for a special occasion, delicate pastries for an afternoon treat, 
           or something unique that blends the magic of fantasy with classic flavors, we have something for everyone.</p>

          <b><p style="font-size:16px" ;><h4 style="color:lightgreen" ;>Our Commitment</h4></p></b>
          <p style="font-size:16px" ;>We are committed to using the finest ingredients, 
          ensuring that every bite is as fresh and flavorful as it is beautiful.
           Our team takes pride in providing exceptional customer service, 
           working closely with each client to bring their vision to life.</p>

          <b><p style="font-size:16px" ;><h4 style="color:lightgreen" ;>Why Choose Us?</h4></p></b>

          <p style="font-size:16px" ;>Unique Designs: specialize in creating custom cakes that tell your story,
             blending your ideas with our creativity.<br/><br/>
          Quality Ingredients: We believe that great taste starts with great ingredients, which is why we use only the best.<br/><br/>
          Passionate Bakers: Our team is passionate about baking, and it shows in every product we make.<br/><br/>
          Community Focused: We love being a part of the community and strive to bring a little sweetness to every event.</p>

          <b><p style="font-size:16px" ;><h4 style="color:lightgreen" ;>Visit Us</h4></p></b>
        
          <p style="font-size:16px" ;>Come visit our bakery and experience the magic of Swizzard and Cake.
           Whether you’re picking up a treat for yourself or planning a special event,
            we’re here to make your day a little sweeter.</p>

          <b><p style="font-size:16px" ;>Thank you for choosing Swizzard and Cake Bakery.
             We look forward to creating something sweet for you!</p></b>

          
        

      </div>
    </div>
  </section>

  <!--about section end-->


  <?php
  include "footer.php";



  ?>
  <!-- product section ends-->


  <!--custom js file link-->
  <script src="js/script.js"></script>
  <script src="js/bootstrap.js"></script>
  <script src="js/bootstrap.bundle.js"></script>




</body>

</html>