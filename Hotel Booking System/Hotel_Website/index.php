<?php 
 session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>complete responsive tour and travel agency website design </title>

    <!-- font awesome cdn link  -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">

    <!-- custom css file link  -->
    <link rel="stylesheet" href="style.css">

</head>

<body>
    
<!-- header section starts  -->

<header>

        <div id="menu-bar" class="fas fa-bars"></div>
 
          <a href="#" class="logo" style="font-family:cursive; "><span style="font-family:cursive;">SkyNest </span>Lodge</a>
  
         <nav class="navbar">
        <a href="#home">home</a>
         <a href="#packages">rooms</a>
        <a href="#services">services</a>
        <a href="#gallery">gallery</a>
        <a href="#review">review</a>
        <a href="http://localhost/Hotel_Website/booking.php">book</a>
        <a href="http://localhost/Hotel_Website/contact.html">contact</a>

    <?php if(isset($_SESSION['user'])): ?>
    <a href="logout.php">logout</a> 

     <?php else:  ?>
     <a href="login.html">login</a> 
 
    <?php endif;  ?>

    <?php if(isset($_SESSION['user'])): ?>
    <a href="http://localhost/Hotel_Website/mybooking.php">Mybookings</a> 

     <?php else:  ?>
     <a href="Register.html">Register</a> 
 
    <?php endif;  ?>


    </nav>

</header>

<!-- header section ends -->

<!-- home section starts  -->

<section class="home" id="home" >

<div class="image-container">
  <img src="home.jpg" alt="Background" />
</div>


    <div class="content">
        <h3><span style="font-size:8.5rem; font-family:cursive;">W</span>here Comfort Meets Elegance</h3>
        <p style="font-family:cursive;">Welcome to Your Perfect Stay</p>
    </div>


</section>

<!-- home section ends -->

<!-- packages section starts  -->

<section class="packages" id="packages">

    <h1 class="heading">
        <span>r</span>
        <span>o</span>
        <span>o</span>
        <span>m</span>
        <span>s</span>
    </h1>

    <div class="box-container">

        <div class="box">
            <img src="single.jpg" alt="">
            <div class="content">
                <h3> <i class="fas fa-map-marker-alt"></i> Single Room</h3>
                <p class="p1">" It usually includes a single bed and essential facilities. It’s the most budget-friendly option      and ideal for solo travelers, business guests, or students.

"</p>
                <div class="stars">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="far fa-star"></i>
                </div>
                <div class="price">Rs.1200 - Rs.1500 / Per Night  </div>
                <a href="SingleRoom.html" class="btn">See Details</a>
            </div>
        </div>

        <div class="box">
            <img src="double.jpg" alt="">
            <div class="content">
                <h3> <i class="fas fa-map-marker-alt"></i> Double Room </h3>
                <p class="p1">" It  is designed to accommodate two person.It typically features one double bed (or sometimes two twin beds) and is ideal for couples, friends, or business colleagues.

"</p>
                <div class="stars">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="far fa-star"></i>
                </div>
                <div class="price">Rs.1800 - Rs.2500 / Per Night </div>
             <a href="doubleRoom.html" class="btn">See Details</a>
            </div>
        </div>

        <div class="box">
            <img src="delux.jpg" alt=""   id="i4">
            <div class="content">
                <h3> <i class="fas fa-map-marker-alt"></i> Delux Room </h3>
               <p>A Deluxe Room offers a perfect blend of comfort, style, and modern amenities, making it an ideal choice for both business and leisure travelers. "</p>     
               <div class="stars">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="far fa-star"></i>
                </div>
                <div class="price">Rs.2500 - Rs.3500 / Per Night </div>
              <a href="deluxRoom.html" class="btn">See Details</a>
            </div>
        </div>

        <div class="box">
            <img src="family.jpg" alt="">
            <div class="content">
                <h3> <i class="fas fa-map-marker-alt"></i> Family Room </h3>
                <p>"A Family Room is designed to comfortably accommodate families or small groups, offering more space, multiple beds, and child-friendly amenities."</p>
               <div class="stars">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="far fa-star"></i>
                </div>
                <div class="price">Rs.3000 - Rs.5000 / Per Night </div>
             <a href="familyRoom.html" class="btn">See Details</a>
            </div>
        </div>

        <div class="box">
            <img src="suite.jpg" alt="">
            <div class="content">
                <h3> <i class="fas fa-map-marker-alt"></i> Suite Room </h3>
                  <p>"A Suite Room offers the perfect blend of luxury, comfort, and privacy. It is significantly larger than standard or deluxe rooms and is ideal for couples, executives, or guests celebrating special occasions.  "</p>
                <div class="stars">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="far fa-star"></i>
                </div>
                <div class="price">Rs.4000 - Rs.6000 / Per Night</div>
                <a href="suiteRoom.html" class="btn">See Details</a>
            </div>
        </div>

        <div class="box">
            <img src="presidential2.jpg" alt="">
            <div class="content">
                <h3> <i class="fas fa-map-marker-alt"></i> Presidential Suit Room </h3>
               <p>"The Presidential Suite is the most luxurious and exclusive room type offered in a hotel. It is designed to provide a premium experience to VIPs, celebrities, executives, and high-end guests." </p>
                <div class="stars">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="far fa-star"></i>
                </div>
                <div class="price">Rs.7000 - Rs.12000 / Per Night </div>
                
            <a href="presidentialSuite.html" class="btn">See Details</a>
            </div>
        </div>

    </div>

</section>

<!-- packages section ends -->


<!-- services section starts  -->

<section class="services" id="services">

    <h1 class="heading">
        <span>s</span>
        <span>e</span>
        <span>r</span>
        <span>v</span>
        <span>i</span>
        <span>c</span>
        <span>e</span>
        <span>s</span>
    </h1>

    <div class="box-container">

        <div class="box">
            <i class="fas fa-hotel"></i>
            <h3>affordable hotel</h3>
            <p>Enjoy a comfortable stay with all essential amenities at a price that suits your budget. Our affordable hotel offers stylish, well-equipped rooms with all essential amenities.
</p>
        </div>

<div class="box">
            <i class="fas fa-leaf"></i>	
           <h3>Peaceful Ambiance</h3>
            <p>Step into a space where elegance meets tranquility.
Our hotel offers a warm, welcoming atmosphere with tastefully designed interiors, soft lighting, and calm surroundings.</p>
        </div>

<div class="box">
<i class="fa fa-users" aria-hidden="true"></i>
            <h3>Expert Team</h3>
            <p>Our dedicated team is here to make your stay seamless and memorable.
From front desk to housekeeping, every member is trained, professional, and ready to assist with a smile.
</p>
        </div>


        <div class="box">
            <i class="fas fa-utensils"></i>
            <h3>food and drinks</h3>
           <P>Savor delicious meals and refreshing beverages without leaving your comfort zone.
Our in-house kitchen serves freshly prepared local and continental dishes, snacks, and drinks.
</p>
        </div>

        <div class="box">
            <i class="fas fa-bullhorn"></i>
            <h3>Travel Assistance</h3>
            <p>Whether you're discovering nearby attractions or planning day trips, we provide expert assistance and local insights.
Let us help you experience the destination like a true traveler.

</p>
        </div>

       
        

        <div class="box">
            <i class="fas fa-concierge-bell"></i>

            <h3>24/7 Front Desk / Support</h3>
            <p>Our 24/7 front desk is always ready to assist with check-ins, queries, bookings, or emergencies.
Enjoy peace of mind knowing help is just a call or step away, round the clock.

</p>
        </div>

    </div>

</section>

<!-- services section ends -->

<!-- gallery section starts  -->

<section class="gallery" id="gallery">

    <h1 class="heading">
        <span>g</span>
        <span>a</span>
        <span>l</span>
        <span>l</span>
        <span>e</span>
        <span>r</span>
        <span>y</span>
    </h1>

    <div class="box-container">

     <div class="box">
            <img src="gal7.jpg" alt=""  id="i1">
      </div>

        <div class="box">
            <img src="gal2.jpg" alt=""  id="i1">
         </div>

        <div class="box">
            <img src="gal3.jpg" alt=""  id="i1">
        </div>

        <div class="box">
            <img src="gal4.jpg" alt=""  id="i1">
        </div>

        <div class="box">
            <img src="gal5.jpg" alt="">
        </div>

        <div class="box">
            <img src="gal6.jpg" alt="">
            
        </div>

        <div class="box">
            <img src="gal10.jpg" alt="">
        </div>

        <div class="box">
            <img src="gal11.jpg" alt="">
         </div>

        <div class="box">
            <img src="gal12.jpg" alt="">
         </div>

    </div>

</section>

<!-- gallery section ends -->

<!-- review section starts  -->

<section class="review" id="review" style="padding:2rem 26rem 5rem 18rem;">

    <h1 class="heading" style="padding:5rem 14rem 0rem 20rem";>
        <span>r</span>
        <span>e</span>
        <span>v</span>
        <span>i</span>
        <span>e</span>
        <span>w</span>
    </h1>
                <div class="box">
                    <img src="feed1.jpg" alt="">
                    <h3>Riya Sharma</h3>
                    <p> Absolutely loved my stay at this hotel! The staff was polite, always ready to help, and made us feel welcome from the moment we arrived. The room was clean, cozy, and well-furnished. The view from the balcony was beautiful, and we enjoyed every moment of our stay. Would definitely come back!”  </p>
                    <div class="stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="far fa-star"></i>
                    </div>
            </div>

                <div class="box">
                    <img src="rev1.jpg" alt="">
                    <h3>Raj Malhotra</h3>
                    <p> Perfect place for a relaxing vacation. The suite was spacious, the bed was incredibly comfortable, and the in-room service was fast and professional. The location is also convenient — close to local attractions and the beach. Worth every penny! </p>
                    <div class="stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="far fa-star"></i>
                    </div>
                </div>

                <div class="box">
                    <img src="feed_3.jpg" alt="">
                    <h3>Drushti Pawar</h3>
                    <p> I booked this hotel for a weekend getaway and was genuinely impressed. The ambiance was peaceful, the lighting was warm, and everything was spotless. Breakfast had a wide variety of options, and the staff made sure we had everything we needed. Highly recommended!.</p>
                    <div class="stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="far fa-star"></i>
                    </div>
                 </div>

                <div class="box">
                    <img src="feed_4.jpg" alt="">
                    <h3>Parth Shukla</h3>
                    <p>This hotel really knows how to treat guests. The welcome drink, quick check-in, and clean rooms made a great first impression. What really stood out was the restaurant — every meal was delicious, especially the continental breakfast. Can’t wait to visit again.</p>
                    <div class="stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="far fa-star"></i>
                    </div>
                </div>
         

    

</section>

<!-- review section ends -->


<!-- footer section  -->

<section class="footer">

    <div class="box-container">

        <div class="box">
            <h3>about us</h3>
            <p style="word-spacing:1rem;">Our holidays are co-created with our customers,
             ensuring suggestion and feedback are the basis of creating magical holidays.
           travel tour promises unbeatable services both in pricing and quality.</p>
        </div>
        <div class="box">
            <h3>branch locations</h3>
            <a href="#">Solapur</a>
            <a href="#">Hydrabad</a>
            <a href="#">Mumbai</a>
            <a href="#">keral</a>
        </div>
        <div class="box">
            <h3>quick links</h3>
            <a href="#home">home</a>
            <a href="http://localhost/Hotel_Website/booking.php">book</a>
            <a href="#packages">packages</a>
            <a href="#services">services</a>
            <a href="#gallery">gallery</a>
            <a href="#review">review</a>
            <a href="http://localhost/Hotel_Website/contact.html">contact</a>
        </div>
        <div class="box">
            <h3>follow us</h3>
            <a href="#">facebook</a>
            <a href="#">instagram</a>
            <a href="#">twitter</a>
            <a href="#">linkedin</a>
        </div>

    </div>

<script src="jquery-3.6.0.js"></script>
<script src="script2.js"></script>


</section>


</body>
</html>