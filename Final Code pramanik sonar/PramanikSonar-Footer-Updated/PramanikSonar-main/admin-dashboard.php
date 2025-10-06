<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Luxury Admin Dashboard</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    /* ===== GENERAL ===== */
    body {
      margin: 0;
      font-family: "Poppins", sans-serif;
      background: linear-gradient(135deg, #f4f4f4, #ece9e6);
      color: #222;
    }

    /* ===== TOPBAR ===== */
    .topbar {
      display: flex;
      justify-content: space-between;
      align-items: center;
      background: #fff;
      padding: 15px 25px;
      box-shadow: 0 3px 12px rgba(0,0,0,0.1);
      position: sticky;
      top: 0;
      z-index: 90;
      flex-wrap: wrap;
    }
    .topbar h1 {
      font-size: 22px;
      font-weight: 600;
      color: #333;
    }

    /* Buttons container */
    .topbar-buttons {
      display: flex;
      gap: 10px;
    }

    /* Logout Button */
    .logout-btn {
      background: #ff4444;
      color: #fff;
      border: none;
      padding: 10px 16px;
      border-radius: 8px;
      font-size: 14px;
      cursor: pointer;
      transition: background 0.3s ease;
    }
    .logout-btn:hover {
      background: #e63c3c;
    }

    /* View Changes Button */
    .changes-btn {
      background: #4b0082; /* deep purple */
      color: #fff;
      border: none;
      padding: 10px 16px;
      border-radius: 8px;
      font-size: 14px;
      cursor: pointer;
      transition: background 0.3s ease;
    }
    .changes-btn:hover {
      background: #3a0066;
    }

    /* ===== CONTENT ===== */
    .content {
      padding: 25px;
    }
    .welcome {
      margin-bottom: 25px;
    }
    .welcome h2 {
      font-size: 26px;
      margin-bottom: 8px;
    }
    .welcome p {
      color: #555;
    }

    /* ===== CARDS ===== */
    .cards {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
      gap: 20px;
    }
    .card {
      background: #fff;
      border-radius: 14px;
      padding: 20px;
      box-shadow: 0 6px 18px rgba(0,0,0,0.08);
      transition: transform 0.3s ease;
      text-align: center;
      min-height: 180px;
      display: flex;
      flex-direction: column;
      justify-content: center;
    }
    .card:hover {
      transform: translateY(-6px);
      box-shadow: 0 10px 22px rgba(0,0,0,0.15);
    }
    .card i {
      font-size: 32px;
      color: #d4af37;
      margin-bottom: 12px;
    }
    .card h3 {
      margin-bottom: 8px;
      font-size: 18px;
    }
    .card p {
      color: #666;
      font-size: 14px;
    }

    /* ===== RESPONSIVE ===== */
    @media (max-width: 768px) {
      .topbar {
        padding: 12px 18px;
      }
      .topbar h1 {
        font-size: 18px;
      }
      .logout-btn, .changes-btn {
        font-size: 12px;
        padding: 8px 12px;
      }
      .welcome h2 {
        font-size: 22px;
      }
    }

    @media (max-width: 480px) {
      .topbar {
        flex-direction: column;
        align-items: flex-start;
        gap: 10px;
      }
      .welcome h2 {
        font-size: 20px;
      }
      .welcome p {
        font-size: 14px;
      }
    }
  </style>
</head>
<body>

  <!-- Top Navbar -->
  <div class="topbar">
    <h1>Pramanik Sonar Admin Dashboard</h1>
    <div class="topbar-buttons">
      <button class="logout-btn" onclick="logout()">Logout</button>
      <button class="changes-btn" onclick="viewChanges()">Go Live</button>
    </div>
  </div>

  <!-- Page Content -->
  <div class="content">
    <div class="welcome">
      <h2>✨ Welcome back, Admin!</h2>
      <p>Here’s an overview of your jewelry store today.</p>
    </div>

    <!-- Dashboard Cards -->
    <div class="cards">
      <div class="card">
        <i class="fas fa-image"></i>
        <a href="image_banner.php">
          <h3>Image Slider</h3>
        </a>
        <p>Add images.</p>
      </div>

      <div class="card">
        <i class="fas fa-tags"></i>
        <a href="offers_admin.php">
          <h3>Offers</h3>
        </a>
        <p>Manage discounts & promotions.</p>
      </div>

      <div class="card">
        <i class="fas fa-gem"></i>
        <a href="products.html">
          <h3>Collection</h3>
        </a>
        <p>Organize your jewelry collections.</p>
      </div>

      <!-- ✅ Blog card placed inside grid -->
      <div class="card">
        <i class="fas fa-blog"></i>
        <a href="blog_admin.php">
          <h3>Blog</h3>
        </a>
        <p>Manage blog posts & banners.</p>
      </div>

      <div class="card">
    <i class="fas fa-star"></i>
    <a href="featured_categories_admin.php">
      <h3>Featured Categories</h3>
    </a>
    <p>Change images for featured collections.</p>
  </div>
    </div>
  </div>

  <script>
    function logout() {
      if(confirm("Are you sure you want to logout?")) {
        window.location.href = "index.php"; // adjust path if needed
      }
    }

    function viewChanges() {
      // Opens a new tab showing previous changes
      window.open("index.php", "_blank");
    }
  </script>
</body>
</html>
