<?php
// Database connection
$host = "localhost";
$user = "root";
$pass = "";
$db   = "sonar_db";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

// Get product id from URL
$id = $_GET['id'] ?? 0;
$id = $conn->real_escape_string($id);

// Fetch main product
$sql = "SELECT * FROM jewellery WHERE id='$id' AND available=1 LIMIT 1";
$result = $conn->query($sql);

if ($result->num_rows == 0) {
    header("Location: collection.php");
    exit;
}

$product = $result->fetch_assoc();

// Fetch similar products (same category, excluding current product)
$similar_products = [];
$category = $product['jewellery_type'] ?? '';
if(!empty($category)){
    $stmt = $conn->prepare("SELECT * FROM jewellery WHERE jewellery_type=? AND available=1 AND id != ? ORDER BY RAND() LIMIT 4");
    $stmt->bind_param("si", $category, $id);
    $stmt->execute();
    $res = $stmt->get_result();
    while($row = $res->fetch_assoc()){
        $similar_products[] = $row;
    }
    $stmt->close();
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($product['name']) ?> - Product Detail</title>
<link rel="stylesheet" href="web-css/dstyle.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
/* Main image zoom */
.image img {
  width: 100%;
  max-width: 400px;
  transition: transform 0.4s ease;
  cursor: zoom-in;
}
.image img:hover { transform: scale(1.2); }

/* Purity / Weight styling */
.content .purity, .content .weight {
  font-size: 16px;
  margin-bottom: 8px;
}

/* Buttons */
.buttons button {
  padding: 10px 20px;
  margin-right: 10px;
  border: none;
  border-radius: 5px;
  background: #800000;
  color: gold;
  cursor: pointer;
  transition: all 0.3s;
}
.buttons button:hover {
  background: gold;
  color: #800000;
}

/* Similar products */
.similar-products { margin-top: 50px; }
.similar-products h3 { color: #800000; margin-bottom: 20px; }
.similar-products .card { border-radius: 15px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); transition: transform 0.3s, box-shadow 0.3s; cursor: pointer; }
.similar-products .card:hover { transform: translateY(-5px); box-shadow: 0 15px 30px rgba(0,0,0,0.2); }
.similar-products img { width: 100%; border-radius: 15px; }

/* Container */
.detail { display: flex; flex-wrap: wrap; gap: 20px; margin-top: 30px; }
.detail .image { flex: 1 1 400px; }
.detail .content { flex: 1 1 400px; }
@media(max-width:768px){ .detail { flex-direction: column; } }
</style>
</head>
<body>

<div class="container">

  <!-- Back Button -->
  <a href="collection.php" class="back-btn">← Back</a>

  <!-- Main Product Detail -->
  <div class="detail">
    <div class="image">
      <img src="uploads/<?= htmlspecialchars($product['image'] ?? 'default.png') ?>" alt="<?= htmlspecialchars($product['name']) ?>">
    </div>
    <div class="content">
      <h1><?= htmlspecialchars($product['name']) ?></h1>

      <?php if (!empty($product['purity'])): ?>
        <div class="purity"><strong>Purity:</strong> <?= htmlspecialchars($product['purity']) ?></div>
      <?php endif; ?>

      <?php if (!empty($product['weight'])): ?>
        <div class="weight"><strong>Weight:</strong> <?= htmlspecialchars($product['weight']) ?> gm</div>
      <?php endif; ?>

      <div class="buttons">
        <button class="checkout">Check Out</button>
        <button class="add-cart">

<a href="https://wa.me/919579370803?text=Hello,%20I%20am%20interested%20in%20the%20product%20<?= urlencode($product['name']) ?>" 
   target="_blank" 
   class="add-cart"
   style="text-decoration:none; display:inline-block;">
   Enquiry for Order
</a></button>

      </div>

      <div class="description"><?= nl2br(htmlspecialchars($product['description'])) ?></div>
    </div>
  </div>

  <!-- Similar Products -->
  <?php if(!empty($similar_products)): ?>
  <div class="similar-products">
    <h3>Similar Products</h3>
    <div class="row">
      <?php foreach($similar_products as $sp): ?>
      <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
        <div class="card" onclick="window.location.href='details.php?id=<?= $sp['id'] ?>'">
          <img src="uploads/<?= htmlspecialchars($sp['image']) ?>" alt="<?= htmlspecialchars($sp['name']) ?>">
          <div class="card-body">
            <h5><?= htmlspecialchars($sp['name']) ?></h5>
            <p><?= htmlspecialchars($sp['weight']) ?> gm | <?= htmlspecialchars($sp['purity']) ?></p>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
  <?php endif; ?>

</div>

</body>
</html>
