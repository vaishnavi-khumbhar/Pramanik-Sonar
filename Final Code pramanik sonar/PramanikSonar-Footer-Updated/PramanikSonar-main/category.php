<?php
// Database connection
$host = "localhost";
$user = "root";
$pass = "";
$db   = "sonar_db";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

// Map URL-friendly category names to database values
$category_map = [
    'Bangles'    => 'Bangals',
    'Rings'      => 'Ring',
    'Necklaces'  => 'Necklace',
    'Mangalsutras'=> 'Mangalsutra',
    'Coins'      => 'Coin'
    // add more mappings as needed
];

// Get category from URL
$categoryFromUrl = $_GET['category'] ?? 'all';
$category = $category_map[$categoryFromUrl] ?? $categoryFromUrl;

// Fetch products safely
if ($category === 'all') {
    $stmt = $conn->prepare("SELECT * FROM jewellery WHERE available = 1");
} else {
    $stmt = $conn->prepare("SELECT * FROM jewellery WHERE available = 1 AND jewellery_type = ?");
    $stmt->bind_param("s", $category);
}

$stmt->execute();
$result = $stmt->get_result();

$products = [];
while ($row = $result->fetch_assoc()) {
    $products[] = $row;
}

$stmt->close();
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= htmlspecialchars($categoryFromUrl) ?> - Pramanik Sonar</title>
<link rel="icon" href="images/logo.png" type="image/gif" />
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
<style>
/* ===== GENERAL STYLES ===== */
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: #f9f7f6;
    color: #333;
}
.header_section {
    background: #800000;
}
.navbar-brand img {
    height: 60px;
}

/* ===== PAGE TITLE ===== */
h2 {
    text-align: center;
    margin-bottom: 40px;
    font-weight: 700;
    color: #800000;
}

/* ===== PRODUCTS GRID ===== */
.card {
    border: none;
    border-radius: 15px;
    overflow: hidden;
    transition: transform 0.3s, box-shadow 0.3s;
    cursor: pointer;
    position: relative;
    background: #fff;
}
.card:hover {
    transform: translateY(-10px);
    box-shadow: 0 20px 35px rgba(0,0,0,0.2);
}

/* ===== IMAGE ===== */
.card img {
    transition: transform 0.4s ease, filter 0.4s ease;
    width: 100%;
    height: 250px;
    object-fit: cover;
}
.card:hover img {
    transform: scale(1.05) rotate(1deg);
    filter: brightness(1.1);
}

/* ===== CARD BODY ===== */
.card-body {
    text-align: center;
    padding: 15px;
}
.card-title {
    font-size: 1.1rem;
    font-weight: 600;
    margin-bottom: 5px;
    color: #800000;
}
.card-text {
    font-size: 0.9rem;
    color: #555;
}

/* ===== NO PRODUCTS ===== */
.no-products {
    text-align: center;
    font-size: 1.2rem;
    color: #555;
    margin-top: 40px;
}

/* ===== ANIMATION ON SCROLL ===== */
@keyframes fadeInUp {
    from { opacity: 0; transform: translateY(30px); }
    to { opacity: 1; transform: translateY(0); }
}
.animate-card {
    animation: fadeInUp 0.6s ease forwards;
    opacity: 0;
}
</style>
</head>
<body>

<!-- Header (Navbar) -->
<header class="header_section">
  <div class="container-fluid">
    <nav class="navbar navbar-expand-lg navbar-dark">
      <a class="navbar-brand d-flex align-items-center" href="index.php">
        <img src="images/logo.png" alt="Gold Shop Logo" class="logo-img">
      </a>
      <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ml-auto align-items-lg-center">
          <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="about.html">About Us</a></li>
          <li class="nav-item"><a class="nav-link" href="offers.php">Offers</a></li>
          <li class="nav-item"><a class="nav-link active" href="collection.php">Collection</a></li>
          <li class="nav-item"><a class="nav-link" href="blog.php">Blog</a></li>
          <li class="nav-item"><a class="nav-link" href="contact.html">Contact</a></li>
        </ul>
      </div>
    </nav>
  </div>
</header>

<!-- Page Title -->
<div class="container mt-5">
  <h2><?= htmlspecialchars($categoryFromUrl) ?> Collection</h2>

  <!-- Products Grid -->
  <div class="row">
    <?php if(count($products) > 0): ?>
      <?php foreach($products as $index => $p): ?>
      <div class="col-lg-3 col-md-4 col-sm-6 mb-4 animate-card" style="animation-delay: <?= $index * 0.1 ?>s;">
        <a href="details.php?id=<?= $p['id'] ?>">
          <div class="card h-100">
            <img src="uploads/<?= htmlspecialchars($p['image']) ?>" alt="<?= htmlspecialchars($p['name']) ?>">
            <div class="card-body">
              <h5 class="card-title"><?= htmlspecialchars($p['name']) ?></h5>
              <p class="card-text"><?= htmlspecialchars($p['weight']) ?> | <?= htmlspecialchars($p['purity']) ?></p>
            </div>
          </div>
        </a>
      </div>
      <?php endforeach; ?>
    <?php else: ?>
      <div class="col-12 no-products">
        <p>No products found in this category.</p>
      </div>
    <?php endif; ?>
  </div>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
