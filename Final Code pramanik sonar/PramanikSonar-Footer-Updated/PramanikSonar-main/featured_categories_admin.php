<?php
include "db.php"; // ✅ connect to DB

$msg = "";

// Handle form submission - Add or Update Category
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['jewellery_type'])) {
    $type = $_POST['jewellery_type'];

    // Upload image
    $targetDir = "uploads/featured_categories/";
    if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);

    $fileName = time() . "_" . basename($_FILES["image"]["name"]);
    $targetFile = $targetDir . $fileName;

    if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile)) {
        // Check if category exists
        $stmt = $conn->prepare("SELECT id FROM featured_categories WHERE jewellery_type=?");
        $stmt->bind_param("s", $type);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            // Update existing category
            $stmt->bind_result($cat_id);
            $stmt->fetch();
            $stmt->close();

            $update = $conn->prepare("UPDATE featured_categories SET image=? WHERE id=?");
            $update->bind_param("si", $targetFile, $cat_id);
            $update->execute();
            $update->close();

            $msg = "✅ Category updated successfully!";
        } else {
            // Insert new category
            $stmt->close();
            $insert = $conn->prepare("INSERT INTO featured_categories (jewellery_type, image, status) VALUES (?, ?, 1)");
            $insert->bind_param("ss", $type, $targetFile);
            $insert->execute();
            $insert->close();

            $msg = "✅ Category added successfully!";
        }
    } else {
        $msg = "❌ Error uploading image.";
    }
}

// Handle delete request
if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);

    // Delete image file first
    $res = $conn->query("SELECT image FROM featured_categories WHERE id=$delete_id");
    if ($res->num_rows > 0) {
        $row = $res->fetch_assoc();
        if (file_exists($row['image'])) unlink($row['image']);
    }

    // Delete from DB
    $conn->query("DELETE FROM featured_categories WHERE id=$delete_id");
    header("Location: " . $_SERVER['PHP_SELF']); // refresh page
    exit;
}

// Handle status toggle (AJAX)
if (isset($_GET['toggle_id'])) {
    $toggle_id = intval($_GET['toggle_id']);
    $res = $conn->query("SELECT status FROM featured_categories WHERE id=$toggle_id");
    if ($res->num_rows > 0) {
        $row = $res->fetch_assoc();
        $newStatus = $row['status'] ? 0 : 1; // Toggle
        $conn->query("UPDATE featured_categories SET status=$newStatus WHERE id=$toggle_id");
        echo $newStatus;
        exit;
    }
}

// Fetch all featured categories
$categories = $conn->query("SELECT * FROM featured_categories ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Featured Categories</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>

    <style>
        body { background: #f8f9fa; font-family: "Poppins", sans-serif; }
        .card { border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); padding: 25px; margin-bottom: 30px; }
        .btn-maroon { background-color: #800000; color: white; border-radius: 8px; padding: 10px 20px; font-size: 16px; transition: 0.3s; border: none; }
        .btn-maroon:hover { background-color: #600000; color: #fff; }
        .btn-toggle { font-size:14px; padding:5px 12px; border:none; border-radius:6px; cursor:pointer; transition:0.3s; }
        .btn-active { background:#28a745; color:#fff; }
        .btn-inactive { background:#dc3545; color:#fff; }
        h2 { color: #800000; font-weight: 600; margin-bottom: 25px; text-align: center; }
        .msg { text-align: center; font-weight: bold; margin-bottom: 15px; }
        .back-btn { position: absolute; top: 20px; left: 20px; background: #6c757d; color: white; padding: 8px 14px; border-radius: 6px; text-decoration: none; font-size: 14px; transition: 0.3s; }
        .back-btn:hover { background: #5a6268; color: #fff; }
        .cat-img { width: 100%; max-height: 220px; object-fit: cover; border-radius: 8px; margin-bottom: 15px; }
        .delete-btn { background:#dc3545; color:#fff; border:none; padding:5px 12px; border-radius:6px; font-size:14px; transition:0.3s; float:right; }
        .delete-btn:hover { background:#a71d2a; color:#fff; }
        .category-card { transition: transform 0.2s; }
        .category-card:hover { transform: translateY(-3px); box-shadow: 0 10px 20px rgba(0,0,0,0.15); }
        .form-card { margin-bottom: 40px; }
        .delete-btn {
    background: #dc3545;
    color: #fff;
    border: none;
    padding: 5px 12px;
    border-radius: 6px;
    font-size: 14px;
    transition: 0.3s;
    float: right;
    margin-left: 10px; /* <-- added space between buttons */
}
    </style>
</head>
<body class="p-5">

<a href="admin-dashboard.php" class="back-btn"><i class="fa fa-arrow-left"></i> Back</a>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">

            <!-- ADD/UPDATE CATEGORY FORM -->
            <div class="card form-card">
                <h2>🏆 Add / Update Featured Category</h2>
                <?php if ($msg): ?>
                    <p class="msg" style="color:<?= (strpos($msg, '✅') !== false) ? 'green' : 'red'; ?>"><?= $msg; ?></p>
                <?php endif; ?>
                <form method="post" enctype="multipart/form-data">
                    <div class="form-group">
                        <label><strong>Category Name</strong></label>
                        <input type="text" name="jewellery_type" class="form-control" placeholder="e.g., Rings" required>
                    </div>
                    <div class="form-group">
                        <label><strong>Category Image</strong></label>
                        <input type="file" name="image" class="form-control-file" required>
                    </div>
                    <div class="text-center">
                        <button type="submit" class="btn btn-maroon">➕ Add / Update</button>
                    </div>
                </form>
            </div>

            <!-- EXISTING CATEGORIES -->
            <?php if ($categories->num_rows > 0): ?>
                <div class="row">
                    <?php while ($cat = $categories->fetch_assoc()): ?>
                        <div class="col-md-6">
                            <div class="card category-card">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <h4><?= htmlspecialchars($cat['jewellery_type']) ?></h4>
                                    <div>
                                        <button class="btn-toggle <?= $cat['status'] ? 'btn-active' : 'btn-inactive' ?>" 
                                                data-id="<?= $cat['id'] ?>">
                                            <?= $cat['status'] ? 'Active' : 'Inactive' ?>
                                        </button>
                                        <a href="?delete_id=<?= $cat['id'] ?>" class="delete-btn" 
                                           onclick="return confirm('Are you sure you want to delete this category?');">
                                           <i class="fa fa-trash"></i> Delete
                                        </a>
                                    </div>
                                </div>
                                <img src="<?= htmlspecialchars($cat['image']) ?>" alt="<?= htmlspecialchars($cat['jewellery_type']) ?>" class="cat-img">
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php else: ?>
                <p style="text-align:center; color:#555;">No featured categories added yet.</p>
            <?php endif; ?>

        </div>
    </div>
</div>

<script>
$(document).ready(function(){
    $('.btn-toggle').click(function(){
        let btn = $(this);
        let id = btn.data('id');

        $.get('<?= $_SERVER['PHP_SELF'] ?>', { toggle_id: id }, function(newStatus){
            newStatus = parseInt(newStatus);
            if(newStatus){
                btn.removeClass('btn-inactive').addClass('btn-active').text('Active');
            } else {
                btn.removeClass('btn-active').addClass('btn-inactive').text('Inactive');
            }
        });
    });
});
</script>

</body>
</html>
