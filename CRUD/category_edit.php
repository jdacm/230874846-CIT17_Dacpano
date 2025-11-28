<?php
session_start();
require 'config.php';
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }

$id = $_GET['id'];
$category = $conn->query("SELECT * FROM service_categories WHERE id = $id")->fetch_assoc();

if (!$category) die("Category not found!");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $description = $_POST['description'];

    $stmt = $conn->prepare("UPDATE service_categories SET name=?, description=? WHERE id=?");
    $stmt->bind_param("ssi", $name, $description, $id);
    
    if ($stmt->execute()) {
        header("Location: admin.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Category</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="container mt-4">

<h2>Edit Service Category</h2>

<form method="post">
    <div class="mb-3">
        <label class="form-label">Category Name</label>
        <input type="text" name="name" value="<?= $category['name'] ?>" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Description</label>
        <textarea name="description" class="form-control" rows="3"><?= $category['description'] ?></textarea>
    </div>

    <button class="btn btn-warning">Update Category</button>
    <a href="admin.php#categories" class="btn btn-secondary">Cancel</a>
</form>

</body>
</html>
