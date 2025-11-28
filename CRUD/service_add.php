<?php
session_start();
require 'config.php';
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }

// Fetch categories
$categories = $conn->query("SELECT * FROM service_categories ORDER BY name ASC");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $category_id = $_POST['category_id'];
    $name = $_POST['name'];
    $price = $_POST['price'];
    $duration = $_POST['duration_minutes'];
    $description = $_POST['description'];

    $stmt = $conn->prepare("INSERT INTO services (category_id, name, price, duration_minutes, description) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("isdis", $category_id, $name, $price, $duration, $description);
    
    if ($stmt->execute()) {
        header("Location: admin.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Service</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="container mt-4">

<h2>Add Service</h2>

<form method="post">
    <div class="mb-3">
        <label class="form-label">Category</label>
        <select name="category_id" class="form-control" required>
            <option value="">Select Category</option>
            <?php while ($row = $categories->fetch_assoc()): ?>
                <option value="<?= $row['id'] ?>"><?= $row['name'] ?></option>
            <?php endwhile; ?>
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Service Name</label>
        <input type="text" name="name" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Price (₱)</label>
        <input type="number" name="price" step="0.01" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Duration (minutes)</label>
        <input type="number" name="duration_minutes" value="60" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Description</label>
        <textarea name="description" class="form-control" rows="3"></textarea>
    </div>

    <button class="btn btn-success">Save Service</button>
    <a href="admin.php#services" class="btn btn-secondary">Cancel</a>
</form>

</body>
</html>