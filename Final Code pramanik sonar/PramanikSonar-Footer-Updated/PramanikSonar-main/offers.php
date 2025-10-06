<?php include "db.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Pramani Sonar</title>
  <link rel="icon" href="images/HQpramaniklogo.png" type="image/gif" />
  <script src="js/offers.js"></script>

  <!-- ✅ Bootstrap CSS -->
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

  <!-- ✅ Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>

  <!-- ✅ Custom CSS -->
   <link href="web-css/offers.css" rel="stylesheet" />

  <!-- ✅ Scripts (Bootstrap needs these) -->
  <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
  <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</head>

<body>
   
  <!-- ✅ Navbar -->
  <header class="header_section">
    <div class="container-fluid">
      <nav class="navbar navbar-expand-lg navbar-dark">
        
       <!--logo-->
      <a class="navbar-brand d-flex align-items-center" href="index.php">
<img src="images/HQpramaniklogo.png" alt="Gold Shop Logo" class="logo-img">
</a>

        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav">
          <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
          <ul class="navbar-nav ml-auto">
            <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
            <li class="nav-item"><a class="nav-link" href="about.html">About Us</a></li>
            <li class="nav-item"><a class="nav-link active" href="offers.php">Offers</a></li>
            <li class="nav-item"><a class="nav-link" href="collection.php">Collection</a></li>
            <li class="nav-item"><a class="nav-link" href="blog.php">Blog</a></li>
            <li class="nav-item"><a class="nav-link" href="contact.html">Contact</a></li>
            <!-- Login Button -->
            <!-- <li class="nav-item">
              <a class="btn btn-outline-light ml-lg-3 mt-2 mt-lg-0" href="login2.html">Login</a>
            </li> -->
          </ul>
        </div>
      </nav>
    </div>
  </header>

  
  <!-- Hero Section -->
  <section class="offer-section">
    <h1 class="section-heading">Special Jewellery Offers!</h1>
    <p class="offer-text">
      Celebrate the culture and elegance of Maharashtra with amazing deals.
    </p>
  </section>

  <!-- ✅ Dynamic Offers Section -->
  <section class="offers">
    <?php
      $result = $conn->query("SELECT * FROM offers WHERE status = 1 ORDER BY id DESC");
      if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
          echo "
         <div class='offer-card' style='background-image: url(uploads/{$row['image']});'>
  <div class='offer-content'>
    <div class='offer-title'>{$row['title']}</div>
    <div class='offer-description'>{$row['description']}</div>
    <div class='offer-price'>
      <p>Valid Until: {$row['valid_until']}</p>
    </div>
    <div class='offer-btn-wrapper'>
      <div class='offer-popup'>
        <h4>🎉 {$row['title']} – Claimed!</h4>
        <p>Thank you for showing interest in our offers!  
        Visit the store to claim your deal.💎</p>
      </div>
    </div>
  </div>
</div>";
        }
      } else {
        echo "<p style='text-align:center; font-size:18px;'>No active offers right now. Please check back later!</p>";
      }
    ?>
  </section>

  <!-- WhatsApp & Call -->
  <a href="https://wa.me/+919579370803?text=Hello%2C%20I%20have%20an%20inquiry%20about%20your%20jewelry%20collection."
      class="whatsapp-float" target="_blank" title="Chat with us on WhatsApp">
      <img src="https://img.icons8.com/color/48/000000/whatsapp--v1.png" alt="WhatsApp Icon"/>
  </a>
  <a href="tel:+919999999999" class="phone-float" title="Call Us">
      <img src="https://img.icons8.com/color/48/000000/phone.png" alt="Phone Icon"/>
  </a>

<!-- Footer -->
  <footer class="footer">
    <div class="footer-container">
      <div class="footer-column">

        <p class="footer-about"> Shop Time</p>
        <ul class="footer-contact">
          <li>🕒 4:00 pm to 8:00 pm</li>
        </ul>
        <div class="footer-social">
          <a href="https://www.facebook.com/share/16SXavGQU3/"><i class="fab fa-facebook-f"></i></a>
          <a href="https://www.instagram.com/p/DODbG8JiL75/?igsh=YmcxNjFtNWJiZmg0"><i class="fab fa-instagram"></i></a>
          <a href="#"><i class="fab fa-whatsapp"></i></a>
        </div>
      </div>
      <div class="footer-column">
        <h4>Our Service</h4>
        <ul>
         <li><a href="Policy/privacypolicy.html">Privacy Policy</a></li>
          <li><a href="Policy/termsuse.html">Terms of Use</a></li>
          <li><a href="Policy/shippingpolicy.html">Shipping Policy</a></li>
          <li><a href="Policy/returnrefund.html">Return & Refund</a></li>

        </ul>
      </div>
      <div class="footer-column">
        <h4>Information</h4>
        <ul>
          <li><a href="about.html">About Us</a></li>
          <li><a href="contact.html">Contact Us</a></li>
          <li><a href="blog.html">Latest News</a></li>
          <li><a href="#">FAQ HUID</a></li>
        </ul>
      </div>

      <div class="footer-column">
        <h4>Location</h4>
        <p>📍 Near World-famous Sadashiv Peth,
Shedge Aali,
 Pune – 411030</p>
        <p>📞 +91 9579370803</p>

      </div>
    </div>

    <div class="footer-bottom">
      <p>© 2025 Pramanik Sonar | All Rights Reserved</p>
    </div>
  </footer>
 

</body>
</html>
