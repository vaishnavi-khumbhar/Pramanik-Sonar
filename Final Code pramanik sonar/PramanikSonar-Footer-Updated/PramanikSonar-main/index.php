<?php
include "db.php";
 
// Fetch slider images
$result = $conn->query("SELECT * FROM slider_images ORDER BY id DESC");
$images = $result->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
  <title>Pramanik Sonar</title>

  <link rel="icon" href="images/HQpramaniklogo.png" type="image/gif" />

  <!-- ✅ Bootstrap CSS -->
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  
  <link href="web-css/index.css" rel="stylesheet" />

  <!-- ✅ Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>

  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

  <!-- ✅ jQuery & Bootstrap JS -->
  <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
  <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

  <!-- ✅ Slick Slider CSS & JS -->
  <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css"/>
  <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick-theme.css"/>
  <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>

  <script src="js/index.js"></script>

  <style>
    body {
    font-family: 'Roboto', sans-serif;
  }
    .slider-container{position:relative;overflow:hidden;height:630px;width:100%;}
    .slide{position:absolute;top:0;left:0;width:100%;height:100%;background-size:cover;background-position:center;opacity:0;transition:opacity 1s ease;}
    .slide.active{opacity:1;}
    .slide-content{position:absolute;top:50%;left:80px;transform:translateY(-50%);color:#800000;text-shadow:1px 1px 6px rgba(0,0,0,0.7);max-width:500px;}
    .slide-content h2{ font-family: 'Roboto', sans-serif;
;font-size:50px;font-weight:700;color:#800000;text-transform:uppercase;display:inline-block;position:relative;}
    .slide-content p{max-width:1000px;margin:12px auto 0;  font-family: 'Roboto', sans-serif;
;font-size:25px;line-height:1.8;color:black;}
    .indicators{position:absolute;bottom:20px;left:50%;transform:translateX(-50%);display:flex;gap:8px;}
    .indicator{width:12px;height:12px;border-radius:50%;background:rgba(255,255,255,0.5);cursor:pointer;}
    .indicator.active{background:white;}.progress-bar{position:absolute;bottom:0;left:0;height:4px;background:rgba(255,255,255,0.7);width:0%;transition:width 3s linear;}@media(max-width:992px){
    .slider-container{height:450px;}.slide-content{top:55%;left:40px;font-size:1rem;}}@media(max-width:768px){
    .slider-container{height:380px;}.slide-content{top:50%;left:20px;transform:translateY(-50%);font-size:.9rem;max-width:90%;}
    .slide-content h2{font-size:1.3rem;}.slide-content p{font-size:.85rem;}}@media(max-width:480px){
    .slider-container{height:300px;}.slide-content{top:50%;left:15px;font-size:.8rem;text-align:left;max-width:90%;}
    .slide-content h2{font-size:1.1rem;}.slide-content p{font-size:.75rem;}}
    
    /* Enhanced Featured Categories Styles */
    .featured-categories {
      padding: 70px 0;
      background: linear-gradient(135deg, #f9f2e8 0%, #faf6f0 100%);
      position: relative;
      overflow: hidden;
    }
    
    .featured-categories::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="100" height="100" viewBox="0 0 100 100"><path fill="%23d4af37" opacity="0.1" d="M50,0 L100,50 L50,100 L0,50 Z"></path></svg>');
      background-size: 200px;
      opacity: 0.3;
    }
    
    .section-title {
      text-align: center;
      margin-bottom: 50px;
      position: relative;
    }
    
    .section-title h2 {
  font-family: 'Roboto', sans-serif;
      font-size: 36px;
      font-weight: 700;
      color: #800000;
      position: relative;
      display: inline-block;
      margin-bottom: 15px;
    }
    
    .section-title h2::after {
      content: '';
      position: absolute;
      bottom: -10px;
      left: 50%;
      transform: translateX(-50%);
      width: 80px;
      height: 3px;
      background: linear-gradient(90deg, #d4af37, #800000);
    }
    
    .section-title p {
      color: #666;
      max-width: 600px;
      margin: 0 auto;
      font-size: 16px;
    }
    
    .category-slider {
      margin: 0 -15px;
      position: relative;
    }
    
    .category-item {
      padding: 15px;
      transition: all 0.3s ease;
    }
    
    .category-card {
      background: #fff;
      border-radius: 15px;
      overflow: hidden;
      box-shadow: 0 10px 30px rgba(0,0,0,0.08);
      transition: all 0.4s ease;
      position: relative;
      height: 100%;
    }
    
    .category-card:hover {
      transform: translateY(-10px);
      box-shadow: 0 15px 35px rgba(0,0,0,0.15);
    }
    
    .category-img {
      position: relative;
      overflow: hidden;
      height: 220px;
    }
    
    .category-img img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: transform 0.6s ease;
    }
    
    .category-card:hover .category-img img {
      transform: scale(1.1);
    }
    
    .category-overlay {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: linear-gradient(to bottom, transparent 0%, rgba(0,0,0,0.7) 100%);
      display: flex;
      align-items: flex-end;
      padding: 20px;
      opacity: 0;
      transition: opacity 0.4s ease;
    }
    
    .category-card:hover .category-overlay {
      opacity: 1;
    }
    
    .category-content {
      padding: 20px;
      text-align: center;
    }
    
    .category-title {
  font-family: 'Roboto', sans-serif;
      font-size: 18px;
      font-weight: 700;
      color: #800000;
      margin-bottom: 8px;
    }
    
    .category-count {
      color: #d4af37;
      font-weight: 600;
      font-size: 14px;
      margin-bottom: 15px;
    }
    
    .category-link {
      display: inline-block;
      padding: 8px 20px;
      background: linear-gradient(135deg, #d4af37 0%, #f9e076 100%);
      color: #800000;
      border-radius: 30px;
      font-weight: 600;
      text-decoration: none;
      transition: all 0.3s ease;
      border: none;
      cursor: pointer;
    }
    
    .category-link:hover {
      background: linear-gradient(135deg, #800000 0%, #a52a2a 100%);
      color: #fff;
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(128, 0, 0, 0.3);
    }
    
    .slick-prev, .slick-next {
      width: 40px;
      height: 40px;
      z-index: 10;
      background: rgba(212, 175, 55, 0.9);
      border-radius: 50%;
      transition: all 0.3s ease;
    }
    
    .slick-prev:hover, .slick-next:hover {
      background: #800000;
    }
    
    .slick-prev {
      left: -20px;
    }
    
    .slick-next {
      right: -20px;
    }
    
    .slick-prev:before, .slick-next:before {
      color: #800000;
      font-size: 20px;
    }
    
    .slick-prev:hover:before, .slick-next:hover:before {
      color: #fff;
    }
    
    .slick-dots {
      bottom: -40px;
    }
    
    .slick-dots li button:before {
      font-size: 10px;
      color: #d4af37;
    }
    
    .slick-dots li.slick-active button:before {
      color: #800000;
    }
    
    @media (max-width: 768px) {
      .featured-categories {
        padding: 50px 0;
      }
      
      .section-title h2 {
        font-size: 28px;
      }
      
      .category-img {
        height: 180px;
      }
      
      .slick-prev {
        left: 5px;
      }
      
      .slick-next {
        right: 5px;
      }
    }
  </style>

</head>

<body>

  <!-- Navbar -->
  <header class="header_section">
    <div class="container-fluid">
      <nav class="navbar navbar-expand-lg navbar-dark">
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
            <li class="nav-item"><a class="nav-link" href="offers.php">Offers</a></li>
            <li class="nav-item"><a class="nav-link" href="collection.php">Collection</a></li>
            <li class="nav-item"><a class="nav-link" href="blog.php">Blog</a></li>
            <li class="nav-item"><a class="nav-link" href="contact.html">Contact</a></li>
          </ul>
        </div>
      </nav>
    </div>
  </header>

  <!-- ✅ Dynamic Slider -->
  <div class="slider-container mt-5">
    <div class="progress-bar"></div>
   
    <?php foreach ($images as $i => $img): ?>
    <div class="slide <?php echo $i === 0 ? 'active' : ''; ?>"
         style="background-image: url('<?php echo htmlspecialchars($img['image_url']); ?>');">
      <div class="slide-content">
        <h2>Pramanik Sonar</h2>
        <p>Reliable Transparent Pure Gold Store</p>
      </div>
    </div>
    <?php endforeach; ?>
   
    <!-- Indicators -->
    <div class="indicators">
      <?php foreach ($images as $i => $img): ?>
        <div class="indicator <?php echo $i === 0 ? 'active' : ''; ?>"></div>
      <?php endforeach; ?>
    </div>
  </div>

<!-- Animated Offers Section -->
  <!-- ================= SPECIAL OFFER ================= -->
<section class="special-offer">
  <div class="offer-slider">
    <?php
      $result = $conn->query("SELECT title FROM offers WHERE status = 1 ORDER BY id DESC");
      if ($result->num_rows > 0) {
          while ($row = $result->fetch_assoc()) {
              echo "<h3>" . htmlspecialchars($row['title']) . "</h3>";
          }
      } else {
          echo "<h3>New Offer comming soon... stay tune!</h3>";
      }
    ?>
  </div>
    </section>

  <!-- Enhanced Featured Categories Section -->
  <section class="featured-categories">
    <div class="container">
      <div class="section-title">
        <h2>Featured Collections</h2>
        <p>Explore our exquisite range of handcrafted jewellery pieces, each telling its own unique story</p>
      </div>

    <div class="category-slider">
    <?php
    $conn = new mysqli("localhost", "root", "", "sonar_db");
    if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }

   $sql = "SELECT * FROM featured_categories WHERE status=1 ORDER BY id DESC";

$result = $conn->query($sql);

if ($result->num_rows > 0):
    while($row = $result->fetch_assoc()):
?>
<a href="category.php?category=<?= urlencode($row['jewellery_type']) ?>" class="category-item" style="text-decoration:none;">
    <div class="category-card">
        <div class="category-img">
          <img src="<?= htmlspecialchars($row['image']) ?>" 
     alt="<?= htmlspecialchars($row['jewellery_type']) ?>">
            <div class="category-overlay"></div>
        </div>
        <div class="category-content">
            <h3 class="category-title"><?= htmlspecialchars($row['jewellery_type']) ?></h3>
        </div>
    </div>
</a>
<?php
    endwhile;
endif;
    $conn->close();
    ?>
</div>

    </div>
  </section>

  <!-- Newsletter Section -->

<section style="background:#fdf9f5; padding:50px 20px; text-align:center;">
<h2 style="color:#800000; font-size:32px; font-weight:bold; margin-bottom:15px;">

    💡 Gold HUID Care & Info
</h2>
<p style="font-size:18px; color:#555; margin-bottom:40px;">

    Learn about Hallmark Unique Identification (HUID) for your gold jewelry
</p>
<!-- Flip Card Container -->
<div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(250px, 1fr)); gap:25px; max-width:1100px; margin:0 auto;">
<!-- Card 1 -->
<div class="flip-card" style="background:transparent; perspective:1000px;">
<div class="flip-card-inner" style="position:relative; width:100%; height:250px; text-align:center; transition:transform 0.6s; transform-style:preserve-3d;">
<!-- Front -->
<div class="flip-card-front" style="position:absolute; width:100%; height:115%; backface-visibility:hidden; background:#fff; border-radius:12px; box-shadow:0 4px 12px rgba(0,0,0,0.1); display:flex; justify-content:center; align-items:center; padding:5px;">
<img src="images/HUID.png" alt="Gold HUID Card" style="width:100%; height:100%; object-fit:cover; border-radius:12px;">
</div>
<!-- Back -->
<div class="flip-card-back" style="position:absolute; width:100%; height:100%; backface-visibility:hidden; background:#800000; color:#fff; border-radius:12px; transform:rotateY(180deg); display:flex; justify-content:center; align-items:center; padding:20px; font-size:16px; text-align:center;">

          Each hallmarked gold article will have a unique 6-digit HUID code for authenticity.
</div>
</div>
</div>
<!-- Card 2 -->
<div class="flip-card" style="background:transparent; perspective:1000px;">
<div class="flip-card-inner" style="position:relative; width:100%; height:250px; text-align:center; transition:transform 0.6s; transform-style:preserve-3d;">
<!-- Front -->
<div class="flip-card-front" style="position:absolute; width:100%; height:115%; backface-visibility:hidden; background:#fff; border-radius:12px; box-shadow:0 4px 12px rgba(0,0,0,0.1); display:flex; justify-content:center; align-items:center; padding:5px;">
<img src="images/HUID22.png" alt="Gold Jewelry HUID" style="width:100%; height:100%; object-fit:cover; border-radius:12px;">
</div>
<!-- Back -->
<div class="flip-card-back" style="position:absolute; width:100%; height:100%; backface-visibility:hidden; background:#800000; color:#fff; border-radius:12px; transform:rotateY(180deg); display:flex; justify-content:center; align-items:center; padding:20px; font-size:16px; text-align:center;">

          HUID ensures that your gold jewelry is certified by BIS for purity & trust.
</div>
</div>
</div>
<!-- Card 3 -->
<div class="flip-card" style="background:transparent; perspective:1000px;">
<div class="flip-card-inner" style="position:relative; width:100%; height:250px; text-align:center; transition:transform 0.6s; transform-style:preserve-3d;">
<!-- Front -->
<div class="flip-card-front" style="position:absolute; width:100%; height:115%; backface-visibility:hidden; background:#fff; border-radius:12px; box-shadow:0 4px 12px rgba(0,0,0,0.1); display:flex; justify-content:center; align-items:center; padding:5px;">
<img src="images/huid33.png" alt="HUID Mark on Gold" style="width:100%; height:100%; object-fit:cover; border-radius:12px;">
</div>
<!-- Back -->
<div class="flip-card-back" style="position:absolute; width:100%; height:100%; backface-visibility:hidden; background:#800000; color:#fff; border-radius:12px; transform:rotateY(180deg); display:flex; justify-content:center; align-items:center; padding:20px; font-size:16px; text-align:center;">

          The HUID number is unique to each jewelry piece and linked to BIS database.
</div>
</div>
</div>
</div>
</section>
<script>

  // Flip card hover effect

  document.querySelectorAll(".flip-card").forEach(card => {

    card.addEventListener("mouseenter", () => {

      card.querySelector(".flip-card-inner").style.transform = "rotateY(180deg)";

    });

    card.addEventListener("mouseleave", () => {

      card.querySelector(".flip-card-inner").style.transform = "rotateY(0deg)";

    });

  });
</script>


 

  <!-- Floating WhatsApp & Phone -->
  <a href="https://wa.me/+919579370803?text=Hello%2C%20I%20have%20an%20inquiry%20about%20your%20jewellery%20collection." class="whatsapp-float" target="_blank" title="Chat with us on WhatsApp">
    <img src="https://img.icons8.com/color/48/000000/whatsapp--v1.png" alt="WhatsApp Icon"/>
  </a>
  <a href="tel:+919999999999" class="phone-float" title="Call Us">
    <img src="https://img.icons8.com/color/48/000000/phone.png" alt="Phone Icon"/>
  </a>

  <!-- Footer -->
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
 

  <script>
    // Main slider functionality
    const slides = document.querySelectorAll('.slide');
    const indicators = document.querySelectorAll('.indicator');
    const progressBar = document.querySelector('.progress-bar');
     
    let currentSlide = 0;
    const totalSlides = slides.length;
    const duration = 3000; // 3 seconds
     
    function showSlide(index) {
      slides.forEach((slide, i) => slide.classList.toggle('active', i === index));
      indicators.forEach((ind, i) => ind.classList.toggle('active', i === index));
     
      // Reset progress bar animation
      progressBar.style.transition = 'none';
      progressBar.style.width = '0%';
      void progressBar.offsetWidth; // reflow
      progressBar.style.transition = `width ${duration}ms linear`;
      progressBar.style.width = '100%';
    }
     
    function nextSlide() {
      currentSlide = (currentSlide + 1) % totalSlides;
      showSlide(currentSlide);
    }
     
    // Initial load
    showSlide(currentSlide);
     
    // Auto-slide
    setInterval(nextSlide, duration);
     
    // Allow manual click on indicators
    indicators.forEach((ind, i) => {
      ind.addEventListener('click', () => {
        currentSlide = i;
        showSlide(currentSlide);
      });
    });
    
    // Initialize category slider
    $(document).ready(function(){
      $('.category-slider').slick({
        dots: true,
        infinite: true,
        speed: 500,
        slidesToShow: 4,
        slidesToScroll: 1,
        autoplay: true,
        autoplaySpeed: 3000,
        responsive: [
          {
            breakpoint: 1024,
            settings: {
              slidesToShow: 3,
              slidesToScroll: 1
            }
          },
          {
            breakpoint: 768,
            settings: {
              slidesToShow: 2,
              slidesToScroll: 1
            }
          },
          {
            breakpoint: 480,
            settings: {
              slidesToShow: 1,
              slidesToScroll: 1
            }
          }
        ]
      });
    });
  </script>

</body>
</html>