<?php
session_start();
require 'config.php';
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }

$id = $_GET['id'];

// Check if category has services
$check = $conn->query("SELECT COUNT(*) as count FROM services WHERE category_id = $id")->fetch_assoc();

if ($check['count'] > 0) {
    echo "<script>alert('Cannot delete category: It has services linked to it!'); window.history.back();</script>";
    exit;
}

$stmt = $conn->prepare("DELETE FROM service_categories WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

header("Location: admin.php");
exit;
?>