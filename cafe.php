<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to Colombo Gallery Cafe</title>
    <meta name="description" content="Experience the best of Colombo at Galleria Cafe with a variety of delicious coffee, pastries, and a cozy atmosphere.">
    <link rel="stylesheet" href="cafe.css">
    
</head>
 
<body>
    <!-- Header Section -->
    <header>
        <div class="nav container">
            <div class="logo">
                <img src="images/logo.jpg" alt="Colombo Gallery Cafe Logo">
                <nav>
                    <ul class="nav-links">
                        <li><a href="#home">Home</a></li>

                        <li><a href="table_reservation.php">Reservation</a></li>
                        
                        <li>
                            <select onchange="location = this.value;">
                                <option value="#offers">offers</option>
                                <option value="american express platinum card offers.php">American Express </option>
                                <option value="mastercard world elite offers.php">Mastercard</option>
                                <option value="visa signature card offers.php">Visa Signature</option>
                            </select>
                        </li>
  <br>

                        <li>
                            <select onchange="location = this.value;">
                                <option value="#menu">Menu</option>
                                <option value="breakfast.php">Breakfast</option>
                                <option value="lunch.php">Lunch</option>
                                <option value="dinner.php">Dinner</option>
                                <option value="desserts.php">Desserts</option>
                                <option value="beverages.php">Beverages</option>
                            </select>
                        </li>
                        
                        
                        <li>
                            <select onchange="location = this.value;">
                                <option value="#about">About Us</option>
                                <option value="ourstory.php">Our Story</option>
                                <option value="culinary excellence.php">Culinary Excellence</option>
                                <option value="artistic ambiance.php">Artistic Ambiance</option>
                                <option value="community and culture.php">Community and Culture</option>
                                <option value="visit us.php">Visit Us</option>
                            </select>
                        </li>

                         
    <li>
      <select onchange="location = this.value;">
          <option value="#special events">Special events</option>
          <option value="cultural festivals.php">Cultural Festivals</option>
          <option value="health and wellness events.php">Health and Wellness Events</option>
          <option value="live music nights.php">Live Music Nights</option>
          <option value="wine tasting events.php">Wine Tasting Events</option>
      </select>
  </li>
            
  <li>
    <select onchange="location = this.value;">
        <option value="#promotions">Promotions</option>
        <option value="happy hour specials.php">Happy Hour Specials</option>
        <option value="buy one, get one free.php">Buy One, Get One Free</option>
        <option value="early bird special.php">Early Bird Special</option>
    </select>
</li>
 
                        <li><button class="sign-in"><a href="Login.php">Sign In</a></button></li>
                        <li><button class="log-out"><a href="cafe.php">Log Out</a></button></li>
                    </ul>

                    <ul class="horizontal-selects">
                    <ul class="horizontal-selects">
                      <br>
                      <br>
                     
  <br>
  

  <br>
  <br>
                    <div class="search-container">
                        <div class="search">
                            <form>
                                <input type="text" placeholder="Search...">
                                <button type="submit">Go</button>
                            </form>
                        </div>
                    </div>
                </nav>
        </div>
    </header>

      
   
    <!-- Main Content Section -->
    <main>
        <!-- Home Section -->
         

        <main>
            <section id="gallery cafe" class="hotel-section section">
                <div class="container">
                    <h2>Gallery Cafe Colombo</h2>
                    <p>Old world charm & style combine at the Gallery Cafe in Colombo.</p>
                    <img src="images/bc.jpg" alt="Gallery Cafe Colombo">
                    
                </div>
            </section>

            

            
            <!-- Accommodation Section -->
<section id="accommodation" class="hotel-section section">
    <div class="container">
        <h2>Accommodation</h2>
        <p>Colombo Galleria Cafe offers a cozy and stylish retreat in the heart of Colombo. Our accommodation features comfortable rooms with modern amenities, perfect for both relaxation and work. Each room is thoughtfully designed to provide a tranquil environment, with plush furnishings and high-speed internet access. Whether you’re here for a quick getaway or an extended stay, our attentive service and elegant surroundings will make your visit memorable. Enjoy a seamless blend of comfort and convenience, with easy access to the vibrant city life and local attractions.</p>
    </div>
        
        <!-- Portfolio Gallery Grid -->
        <div class="row">
          <div class="column nature">
            <div class="content">
              <img src="images/suits.jpg" alt="Mountains" style="width:100%">
              <h4>Luxurious Suites</h4>
              <p> Experience ultimate comfort in our elegantly designed suites with modern amenities.</p>
            </div>
          </div>
          <div class="column nature">
            <div class="content">
              <img src="images/deluxe.jpg" alt="Lights" style="width:100%">
              <h4>Deluxe Rooms</h4>
              <p>Spacious and well-appointed rooms offering stunning views of the river.</p>
            </div>
          </div>
          <div class="column nature">
            <div class="content">
              <img src="images/garden view.jpg" alt="Nature" style="width:100%">
              <h4>Garden View Rooms</h4>
              <p>Enjoy tranquil views of our beautifully landscaped gardens.</p>
            </div>
          </div>
        
          <div class="column cars">
            <div class="content">
              <img src="images/balcony.jpg" alt="Car" style="width:100%">
              <h4>Balcony Rooms</h4>
              <p>Private balconies with breathtaking views of the surrounding scenery.</p>
            </div>
          </div>
          <div class="column cars">
            <div class="content">
              <img src="images/mini bar.jpg" alt="Car" style="width:100%">
              <h4>Mini-Bar</h4>
              <p>Stocked with a selection of beverages and snacks.</p>
            </div>
          </div>
          <div class="column cars">
            <div class="content">
              <img src="images/tea and cofee.jpg" alt="Car" style="width:100%">
              <h4>Coffee and Tea Maker</h4>
              <p>Complimentary coffee and tea making facilities.</p>
            </div>
          </div>
        
          <div class="column people">
            <div class="content">
              <img src="images/tv.jpg" alt="People" style="width:100%">
              <h4>Flat-Screen TV</h4>
              <p>Enjoy a variety of international channels and on-demand movies.</p>
            </div>
          </div>
          <div class="column people">
            <div class="content">
              <img src="images/bathroom.jpg" alt="People" style="width:100%">
              <h4>Private Bathroom</h4>
              <p>En-suite bathrooms with a shower or bathtub.</p>
            </div>
          </div>
         
        <!-- END GRID -->
        </div> 

 <!-- Accommodation Section -->
 <section id="experiences" class="hotel-section section">
    <div class="container">
        <h2>Experiences</h2>
        <p>At Colombo Gallery Cafe, we believe in providing more than just a place to stay. Our curated experiences are designed to immerse you in the local culture and enrich your visit. From guided tours of Colombo’s historical landmarks to culinary adventures showcasing local flavors, there’s something for everyone. Engage in a cooking class to learn traditional Sri Lankan recipes, or take a relaxing stroll through nearby parks and markets. We strive to create unforgettable moments and ensure that every guest leaves with cherished memories of their time in Colombo.</p>
    </div>
        
        <!-- Portfolio Gallery Grid -->
        <div class="row">
          <div class="column nature">
            <div class="content">
              <img src="images/culturel.jpg" alt="Mountains" style="width:100%">
              <h4>Cultural Shows</h4>
              <p>Enjoy traditional Sri Lankan dance and music performances.</p>
            </div>
          </div>
          <div class="column nature">
            <div class="content">
              <img src="images/Nature Walks.jpg" alt="Lights" style="width:100%">
              <h4>Nature Walks</h4>
              <p>Discover the local flora and fauna with guided nature walks.</p>
            </div>
          </div>
          <div class="column nature">
            <div class="content">
              <img src="images/Bird Watching.jpg" alt="Nature" style="width:100%">
              <h4>Bird Watching</h4>
              <p>Spot exotic birds in their natural habitat around the hotel grounds.</p>
            </div>
          </div>
        
          <div class="column cars">
            <div class="content">
              <img src="images/craft.jpg" alt="Car" style="width:100%">
              <h4>Local Craft Workshops</h4>
              <p>Participate in workshops to learn traditional crafts like pottery and weaving.</p>
            </div>
          </div>
          <div class="column cars">
            <div class="content">
              <img src="images/Evening Bonfires.jpg" alt="Car" style="width:100%">
              <h4>Evening Bonfires</h4>
              <p>Gather around a bonfire for storytelling and star gazing.</p>
            </div>
          </div>
          <div class="column cars">
            <div class="content">
              <img src="images/horse.jpg" alt="Car" style="width:100%">
              <h4>Horseback Riding</h4>
              <p>Experience the countryside on horseback.</p>
            </div>
          </div>
        
          <div class="column people">
            <div class="content">
              <img src="images/Night Safaris.jpg" alt="People" style="width:100%">
              <h4>Night Safaris</h4>
              <p>Embark on a night safari to see nocturnal wildlife.</p>
            </div>
          </div>
          <div class="column people">
            <div class="content">
              <img src="images/Yoga session.jpg" alt="People" style="width:100%">
              <h4>Yoga Sessions</h4>
              <p>Join our morning yoga sessions for a peaceful start to your day.</p>
            </div>
          </div>
         
        <!-- END GRID -->
        </div> 
        

        <!-- Menu Section -->
        <section id="menu" class="section">
            <div class="container">
                <h2>Seasonal Menus for This Period</h2>
                <div class="menu-items">
                    <!-- Menu Items -->
                    <div class="menu-item">
                        <img src="images/lobester.jpg" width="500px" alt="Lobster Bisque">
                        <h3>Lobster Bisque</h3>
                        <p>A rich, creamy soup made with lobster meat.</p>
                        <button>Add To Cart</button>
                    </div>

                    <div class="menu-item">
                        <img src="images/duck.jpg" width="450px" alt="Duck à l'Orange">
                        <h3>Duck à l'Orange</h3>
                        <p>Roasted duck with a sweet and savory orange sauce.</p>
                        <button>Add To Cart</button>
                    </div>

                    <div class="menu-item">
                        <img src="images/mushroom.jpg" width="500px" height="350px" alt="Mushroom Risotto">
                        <h3>Mushroom Risotto</h3>
                        <p>Creamy risotto with wild mushrooms and truffle oil.</p>
                        <button>Add To Cart</button>
                    </div>

                    <div class="menu-item">
                        <img src="images/cheesee cake.jpg" width="500px" alt="cheesee cake">
                        <h3>Cheesecake</h3>
                        <p>A rich, creamy dessert with a graham cracker crust, available in various flavors like strawberry, chocolate, or plain..</p>
                        <button>Add To Cart</button>
                    </div>

                    <div class="menu-item">
                        <img src="images/mousse.jpg" width="500px" height="350px" alt="mousse">
                        <h3>Dairy-Free Chocolate Mousse</h3>
                        <p>A rich, creamy chocolate dessert made without dairy, often using avocado or coconut milk as a base.</p>
                        <button>Add To Cart</button>
                    </div>

                    <div class="menu-item">
                        <img src="images/lemonade.jpg" width="500px" height="350px" alt="Lemonade">
                        <h3>House-Made Lemonade</h3>
                        <p>Freshly squeezed lemonade with various flavor options like strawberry, mint, or lavender.</p>
                        <button>Add To Cart</button>
                    </div>
        </section>

        
           
        <h2>parking availability</h2>

        <div class="responsive">
          <div class="gallery">
            <a target="_blank" href="img_5terre.jpg">
              <img src="images/On-site Parking.jpg" alt="Cinque Terre">
            </a>
            <h3>On-site Parking</h3>
            <div class="desc">Limited parking spaces are available directly at the cafe premises.</div>
          </div>
        </div>
        
        <div class="responsive">
          <div class="gallery">
            <a target="_blank" href="img_forest.jpg">
              <img src="images/Nearby Parking Lots.jpg" alt="Forest">
            </a>
            <h3>Nearby Parking Lots</h3>
            <div class="desc">Additional parking is available at nearby parking lots within a short walking distance.</div>
          </div>
        </div>
        
        <div class="responsive">
          <div class="gallery">
            <a target="_blank" href="img_lights.jpg">
              <img src="images/Accessibility.jpg" alt="Northern Lights">
            </a>
            <h3>Accessibility</h3>
            <div class="desc">Dedicated accessible parking spots are available for guests with disabilities.</div>
          </div>
        </div>
        
        <div class="responsive">
          <div class="gallery">
            <a target="_blank" href="img_mountains.jpg">
              <img src="images/Valet Service.jpg" alt="Mountains">
            </a>
            <h3>Valet Service</h3>
            <div class="desc">Complimentary valet parking service is offered for all guests.</div>
          </div>
        </div>
        
        <div class="clearfix"></div> 

    
    <!-- Footer Section -->
    <footer>
        <div class="container">
            <p>&copy; 2024 Colombo Gallery Cafe. All Rights Reserved.</p>
            <br>
            <p>Customer Support: +94 11 123 4567</p>
            <br>
            <p>Reservations: +94 11 234 5678</p>
            <br>
            <p>General Inquiries: info@gallerycafecolombo.com</p>
            <br>
            <p>Customer Support: support@gallerycafecolombo.com</p>
            <br>
            <p>Press Inquiries: press@gallerycafecolombo.com</p>
            <br>
            <p>Address: Gallery Cafe, 123 Colombo Road, Colombo, Sri Lanka<p>
            <br>
            <div class="social-media">
                <a href="#" class="social-icon"><img src="images/fd.jpg" alt="Facebook"></a>
                <a href="#" class="social-icon"><img src="images/twitter.jpg" alt="Twitter"></a>
                <a href="#" class="social-icon"><img src="images/ins.jpg" alt="Instagram"></a>
                <a href="#" class="social-icon"><img src="images/Wha.jpg" alt="Whatsapp"></a>
                <a href="#" class="social-icon"><img src="images/youtube.jpg" alt="YouTube"></a>
            </div>
        </div>
    </footer>
</section>

</body>

</html>