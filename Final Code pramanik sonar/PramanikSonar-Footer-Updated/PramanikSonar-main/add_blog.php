<?php
include "db.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $content = $_POST['content'];       // HTML formatted content
    $content1 = $_POST['content1'];     // HTML formatted content1
    $banner = $_FILES['banner']['name'];

    // Upload banner image
    $targetDir = "uploads/";
    $targetFile = $targetDir . basename($_FILES["banner"]["name"]);
    move_uploaded_file($_FILES["banner"]["tmp_name"], $targetFile);

    // Insert into DB
    $stmt = $conn->prepare("INSERT INTO blog_posts (title, content, content1, banner, created_at) VALUES (?, ?, ?, ?, NOW())");
    $stmt->bind_param("ssss", $title, $content, $content1, $targetFile);
    $stmt->execute();
    $stmt->close();

    echo "Blog added successfully!";
}
?>

<form method="POST" enctype="multipart/form-data">
    <input type="text" name="title" placeholder="Blog Title" required><br><br>

    <label>Content Part 1:</label><br>
    <textarea id="content" name="content"></textarea><br><br>

    <label>Content Part 2:</label><br>
    <textarea id="content1" name="content1"></textarea><br><br>

    <label>Banner Image:</label><br>
    <input type="file" name="banner" accept="image/*" required><br><br>

    <button type="submit">Add Blog</button>
</form>

<!-- TinyMCE Integration -->
<script src="https://cdn.tiny.cloud/1/no-api-key/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
<script>
tinymce.init({
  selector: 'textarea',
  plugins: 'lists link image code table',
  toolbar: 'undo redo | styles | bold italic underline | forecolor backcolor | alignleft aligncenter alignright | bullist numlist | link image | code',
  menubar: false,
  height: 300
});
</script>
