<?php
include "db.php";

$msg = "";

// ----------------------
// Handle Delete
// ----------------------
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);

    // Fetch image path
    $res = $conn->query("SELECT image_url FROM slider_images WHERE id=$id LIMIT 1");
    if ($res && $row = $res->fetch_assoc()) {
        $filePath = $row['image_url'];
        if (file_exists($filePath)) {
            unlink($filePath);
        }
    }

    // Delete DB record
    if ($conn->query("DELETE FROM slider_images WHERE id=$id")) {
        $msg = "✅ Image deleted successfully!";
    } else {
        $msg = "❌ DB Error: " . $conn->error;
    }

    // Redirect to avoid resubmission
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// ----------------------
// Handle Upload
// ----------------------
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_FILES["image"])) {
    $targetDir = "uploads/";
    if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);

    $fileName = basename($_FILES["image"]["name"]);
    $targetFile = $targetDir . time() . "_" . $fileName;
    $imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));

    $allowed = ["jpg","jpeg","png","gif","webp"];
    if (!in_array($imageFileType, $allowed)) {
        $msg = "❌ Only JPG, PNG, GIF, WEBP allowed.";
    } else {
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile)) {
            $alt = $conn->real_escape_string($_POST["alt_text"]);
            $sql = "INSERT INTO slider_images (image_url, caption, status) VALUES ('$targetFile', '$alt', 'inactive')";
            if ($conn->query($sql)) {
                $msg = "✅ Uploaded successfully!";
            } else {
                $msg = "❌ DB Error: " . $conn->error;
            }
        } else {
            $msg = "❌ Upload failed.";
        }
    }
}

// ----------------------
// Fetch Images
// ----------------------
$result = $conn->query("SELECT * FROM slider_images ORDER BY id DESC");
$images = [];
if ($result) {
    $images = $result->fetch_all(MYSQLI_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Slider Images Admin</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
body { font-family: "Segoe UI", Tahoma, sans-serif; background: linear-gradient(135deg, #f8f9fa, #e9ecef); margin:0; padding:0;}
.container { max-width:700px; margin:70px auto; background:#fff; padding:25px 30px; border-radius:12px; box-shadow:0 8px 18px rgba(0,0,0,0.15); text-align:center;}
h2 { margin-bottom:20px; color:#333; }
label { font-weight:bold; display:block; margin:10px 0 6px; text-align:left; }
input[type="file"], input[type="text"] { width:100%; padding:10px; border:1px solid #ddd; border-radius:6px; margin-bottom:15px; }
button, .btn { background:#0d6efd; color:#fff; padding:8px 14px; border:none; border-radius:6px; cursor:pointer; font-size:13px; transition:0.3s; text-decoration:none; display:inline-block; margin:5px 3px;}
button:hover, .btn:hover { background:#0b5ed7; }
.btn-danger { background:#dc3545; }
.btn-danger:hover { background:#bb2d3b; }
.message { margin-top:15px; font-weight:bold; color:#198754; }
.error { color:#dc3545; }
.back-btn { position:absolute; top:20px; left:20px; background:#6c757d; color:white; padding:8px 14px; border-radius:6px; text-decoration:none; font-size:14px; transition:0.3s;}
.back-btn:hover { background:#5a6268; }
.gallery { margin-top:30px; }
.gallery h3 { margin-bottom:15px; text-align:left; color:#444; }
.gallery-grid { display:grid; grid-template-columns:repeat(auto-fill, minmax(200px,1fr)); gap:15px; }
.gallery-item { background:#f8f9fa; border-radius:8px; overflow:hidden; box-shadow:0 4px 10px rgba(0,0,0,0.1); text-align:center; transition:0.3s; padding-bottom:10px; }
.gallery-item:hover { transform:scale(1.03); }
.gallery-item img { width:100%; height:120px; object-fit:cover; }
.gallery-caption { padding:8px; font-size:14px; color:#555; }
</style>
</head>
<body>

<a href="admin-dashboard.php" class="back-btn"><i class="fa fa-arrow-left"></i> Back</a>

<div class="container">
    <h2>Upload Slider Image</h2>

    <?php if(!empty($msg)): ?>
        <div class="message <?php echo strpos($msg,'❌')!==false ? 'error':''; ?>">
            <?php echo $msg; ?>
        </div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <label>Select Image:</label>
        <input type="file" name="image" required>
        <label>Alt Text (optional):</label>
        <input type="text" name="alt_text">
        <button type="submit"><i class="fa fa-upload"></i> Upload</button>
    </form>

    <?php if(!empty($images)): ?>
    <div class="gallery">
        <h3>Current Banner Images</h3>
        <div class="gallery-grid">
            <?php foreach($images as $img): ?>
                <div class="gallery-item">
                    <img src="<?php echo $img['image_url']; ?>" alt="<?php echo htmlspecialchars($img['caption']); ?>">
                    <div class="gallery-caption">
                        <?php echo htmlspecialchars($img['caption']); ?>
                    </div>
                    <a href="<?php echo $_SERVER['PHP_SELF']; ?>?delete=<?php echo $img['id']; ?>" class="btn btn-danger" onclick="return confirm('Delete this image?');">Delete</a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php else: ?>
        <p style="margin-top:20px; color:#555;">No images uploaded yet.</p>
    <?php endif; ?>
</div>

</body>
</html>
