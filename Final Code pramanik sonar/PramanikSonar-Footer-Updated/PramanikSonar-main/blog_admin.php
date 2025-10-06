<?php
include "db.php"; // ✅ connect to DB

$msg = "";

// Handle form submission - Add Blog
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['title'])) {
    $title = $_POST["title"];
    $content = $_POST["content"];
    $content1 = $_POST["content1"];
    


    // Upload banner
    $targetDir = "uploads/blog/";
    if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);

    $fileName = time() . "_" . basename($_FILES["banner"]["name"]);
    $targetFile = $targetDir . $fileName;

    if (move_uploaded_file($_FILES["banner"]["tmp_name"], $targetFile)) {
        $sql = "INSERT INTO blog_posts (title, banner, content, content1) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssss", $title, $targetFile, $content ,$content1);
        if ($stmt->execute()) {
            $msg = "✅ Blog post added successfully!";
        } else {
            $msg = "❌ Error: " . $stmt->error;
        }
    } else {
        $msg = "❌ Error uploading image.";
    }
}

// Handle delete request
if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);
    
    // Delete banner file first
    $res = $conn->query("SELECT banner FROM blog_posts WHERE id=$delete_id");
    if ($res->num_rows > 0) {
        $row = $res->fetch_assoc();
        if(file_exists($row['banner'])) unlink($row['banner']);
    }
    
    // Delete from DB
    $conn->query("DELETE FROM blog_posts WHERE id=$delete_id");
    header("Location: ".$_SERVER['PHP_SELF']); // refresh page
    exit;
}

// Fetch all blogs
$blogs = $conn->query("SELECT * FROM blog_posts ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Manage Blogs</title>
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
body { background: #f8f9fa; font-family: "Poppins", sans-serif; }
.card { border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); padding: 25px; margin-bottom: 30px; }
.btn-maroon { background-color: #800000; color: white; border-radius: 8px; padding: 10px 20px; font-size: 16px; transition: 0.3s; border: none; }
.btn-maroon:hover { background-color: #600000; color: #fff; }
h2 { color: #800000; font-weight: 600; margin-bottom: 25px; text-align: center; }
.msg { text-align: center; font-weight: bold; margin-bottom: 15px; }
.back-btn { position: absolute; top: 20px; left: 20px; background: #6c757d; color: white; padding: 8px 14px; border-radius: 6px; text-decoration: none; font-size: 14px; transition: 0.3s; }
.back-btn:hover { background: #5a6268; color: #fff; }
.blog-img { width: 100%; max-height: 250px; object-fit: cover; border-radius: 8px; margin-bottom: 15px; }
.delete-btn { background:#dc3545; color:#fff; border:none; padding:5px 12px; border-radius:6px; font-size:14px; transition:0.3s; float:right; }
.delete-btn:hover { background:#a71d2a; color:#fff; }
.blog-content { margin-bottom: 10px; color: #555; line-height: 1.6; }
.blog-title { display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px; }
.blog-card { transition: transform 0.2s; }
.blog-card:hover { transform: translateY(-3px); box-shadow: 0 10px 20px rgba(0,0,0,0.15); }
.form-card { margin-bottom: 40px; }
</style>
</head>
<body class="p-5">

<a href="admin-dashboard.php" class="back-btn"><i class="fa fa-arrow-left"></i> Back</a>

<div class="container">
  <div class="row justify-content-center">
    <div class="col-md-8">

      <!-- ADD BLOG FORM -->
      <div class="card form-card">
        <h2>📝 Add New Blog</h2>
        <?php if($msg): ?>
          <p class="msg" style="color:<?php echo (strpos($msg,'✅')!==false)?'green':'red'; ?>"><?php echo $msg; ?></p>
        <?php endif; ?>
        <form method="post" enctype="multipart/form-data">
          <div class="form-group">
            <label><strong>Blog Title</strong></label>
            <input type="text" name="title" class="form-control" required>
          </div>
          <div class="form-group">
            <label><strong>Banner Image</strong></label>
            <input type="file" name="banner" class="form-control-file" required>
          </div>
          <div class="form-group">
            <label><strong>Blog Content</strong></label>
            <textarea name="content" class="form-control" rows="6" required></textarea>
          </div>
          <div class="form-group">
            <label><strong>Blog Content</strong></label>
            <textarea name="content1" class="form-control" rows="6" required></textarea>
          </div>
          <div class="text-center">
            <button type="submit" class="btn btn-maroon">➕ Add Blog</button>
          </div>
        </form>
      </div>

      <!-- EXISTING BLOGS -->
      <?php if($blogs->num_rows > 0): ?>
        <?php while($blog = $blogs->fetch_assoc()): ?>
          <div class="card blog-card">
            <div class="blog-title">
              <h4><?php echo htmlspecialchars($blog['title']); ?></h4>
              <a href="?delete_id=<?php echo $blog['id']; ?>" class="delete-btn" onclick="return confirm('Are you sure you want to delete this blog?');"><i class="fa fa-trash"></i> Delete</a>
            </div>
            <img src="<?php echo $blog['banner']; ?>" alt="Banner" class="blog-img">
            <p class="blog-content">
              <?php 
                $maxLen = 200; 
                $content = htmlspecialchars($blog['content']); 
                if(strlen($content) > $maxLen) {
                  echo substr($content,0,$maxLen).'...'; 
                } else { 
                  echo $content; 
                }
              ?>
              <?php 
                $maxLen = 200; 
                $content1 = htmlspecialchars($blog['content']); 
                if(strlen($content1) > $maxLen) {
                  echo substr($content1,0,$maxLen).'...'; 
                } else { 
                  echo $content1; 
                }
              ?>
            </p>
          </div>
        <?php endwhile; ?>
      <?php else: ?>
        <p style="text-align:center; color:#555;">No blogs added yet.</p>
      <?php endif; ?>

    </div>
  </div>
</div>

</body>
</html>
