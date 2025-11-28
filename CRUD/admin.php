<?php
session_start();
require 'config.php';

// Block access if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Fetch bookings (joined with services)
$bookings = $conn->query("
    SELECT b.id, b.customer_name, b.booking_date, b.booking_time,
           s.name AS service_name, s.price
    FROM bookings b
    JOIN services s ON b.service_id = s.id
    ORDER BY b.booking_date DESC, b.booking_time DESC
");

// Fetch services
$services = $conn->query("SELECT * FROM services ORDER BY name ASC");

// Fetch users
$users = $conn->query("SELECT id, username, role FROM users ORDER BY username ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - Booking System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-primary">
    <div class="container">
        <span class="navbar-brand">Admin Dashboard</span>

        <span class="text-white">
            Logged in as <strong><?= $_SESSION['username'] ?></strong>
            |
            <a href="logout.php" class="text-white text-decoration-underline">Logout</a>
        </span>
    </div>
</nav>

<div class="container mt-4">

        <ul class="nav nav-tabs" id="adminTabs" role="tablist">
        <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#bookings">Bookings</button></li>
        <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#services">Services</button></li>
        <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#payments">Payments</button></li>
        <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#categories">Categories</button></li>
        <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#users">Users</button></li>
    </ul>

    <div class="tab-content mt-3">

        <!-- ================= BOOKING TAB ================= -->
        <div class="tab-pane fade show active" id="bookings">

            <div class="d-flex justify-content-between mb-2">
                <h4>All Bookings</h4>
                <a href="booking_add.php" class="btn btn-primary btn-sm">Add Booking</a>
            </div>

            <div class="card">
                <div class="card-body table-responsive">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Customer</th>
                                <th>Service</th>
                                <th>Price</th>
                                <th>Date</th>
                                <th>Time</th>
                                <th>Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php while ($row = $bookings->fetch_assoc()): ?>
                                <tr>
                                    <td><?= $row['id'] ?></td>
                                    <td><?= $row['customer_name'] ?></td>
                                    <td><?= $row['service_name'] ?></td>
                                    <td>₱<?= number_format($row['price']) ?></td>
                                    <td><?= $row['booking_date'] ?></td>
                                    <td><?= $row['booking_time'] ?></td>
                                    <td>
                                        <a href="booking_edit.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                                        <a href="booking_delete.php?id=<?= $row['id'] ?>" 
                                           class="btn btn-sm btn-danger"
                                           onclick="return confirm('Delete this booking?')">Delete</a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>

                    </table>
                </div>
            </div>

        </div>

        <!-- ================= SERVICES TAB ================= -->
        <div class="tab-pane fade" id="services">
            
            <div class="d-flex justify-content-between mb-2">
                <h4>Services</h4>
                <a href="service_add.php" class="btn btn-primary btn-sm">Add Service</a>
            </div>

            <div class="card">
                <div class="card-body table-responsive">

                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Service Name</th>
                                <th>Price</th>
                                <th>Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php while ($row = $services->fetch_assoc()): ?>
                                <tr>
                                    <td><?= $row['id'] ?></td>
                                    <td><?= $row['name'] ?></td>
                                    <td>₱<?= number_format($row['price']) ?></td>
                                    <td>
                                        <a href="service_edit.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                                        <a href="service_delete.php?id=<?= $row['id'] ?>" 
                                           class="btn btn-sm btn-danger"
                                           onclick="return confirm('Delete this service?')">Delete</a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>

                    </table>

                </div>
            </div>

        </div>

        <!-- ================= USERS TAB ================= -->
        <div class="tab-pane fade" id="users">
            
            <div class="d-flex justify-content-between mb-2">
                <h4>User Accounts</h4>
                <a href="user_add.php" class="btn btn-primary btn-sm">Add User</a>
            </div>

            <div class="card">
                <div class="card-body table-responsive">

                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Username</th>
                                <th>Role</th>
                                <th>Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php while ($row = $users->fetch_assoc()): ?>
                                <tr>
                                    <td><?= $row['id'] ?></td>
                                    <td><?= $row['username'] ?></td>
                                    <td><?= ucfirst($row['role']) ?></td>
                                    <td>
                                        <a href="user_edit.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                                        <a href="user_delete.php?id=<?= $row['id'] ?>" 
                                           class="btn btn-sm btn-danger"
                                           onclick="return confirm('Delete this user?')">Delete</a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>

                    </table>

                </div>
            </div>

        </div>

                <!-- ================= PAYMENTS TAB ================= -->
        <div class="tab-pane fade" id="payments">
            
            <div class="d-flex justify-content-between mb-2">
                <h4>Payment Records</h4>
                <a href="payment_add.php" class="btn btn-primary btn-sm">Add Payment</a>
            </div>

            <div class="card">
                <div class="card-body table-responsive">

                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Booking ID</th>
                                <th>Customer</th>
                                <th>Amount</th>
                                <th>Method</th>
                                <th>Status</th>
                                <th>Payment Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php 
                            $payments = $conn->query("
                                SELECT p.*, b.customer_name 
                                FROM payments p 
                                JOIN bookings b ON p.booking_id = b.id 
                                ORDER BY p.created_at DESC
                            ");
                            while ($row = $payments->fetch_assoc()): ?>
                                <tr>
                                    <td><?= $row['id'] ?></td>
                                    <td>Booking #<?= $row['booking_id'] ?></td>
                                    <td><?= $row['customer_name'] ?></td>
                                    <td>₱<?= number_format($row['amount'], 2) ?></td>
                                    <td><?= ucfirst(str_replace('_', ' ', $row['payment_method'])) ?></td>
                                    <td>
                                        <span class="badge bg-<?= 
                                            $row['payment_status'] == 'paid' ? 'success' : 
                                            ($row['payment_status'] == 'pending' ? 'warning' : 'danger')
                                        ?>">
                                            <?= ucfirst($row['payment_status']) ?>
                                        </span>
                                    </td>
                                    <td><?= $row['payment_date'] ? date('M j, Y g:i A', strtotime($row['payment_date'])) : 'Not paid' ?></td>
                                    <td>
                                        <a href="payment_edit.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                                        <a href="payment_delete.php?id=<?= $row['id'] ?>" 
                                           class="btn btn-sm btn-danger"
                                           onclick="return confirm('Delete this payment record?')">Delete</a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>

                    </table>

                </div>
            </div>

        </div>

        <!-- ================= CATEGORIES TAB ================= -->
        <div class="tab-pane fade" id="categories">
            
            <div class="d-flex justify-content-between mb-2">
                <h4>Service Categories</h4>
                <a href="category_add.php" class="btn btn-primary btn-sm">Add Category</a>
            </div>

            <div class="card">
                <div class="card-body table-responsive">

                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Category Name</th>
                                <th>Description</th>
                                <th>Services Count</th>
                                <th>Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php 
                            $categories = $conn->query("
                                SELECT c.*, COUNT(s.id) as services_count 
                                FROM service_categories c 
                                LEFT JOIN services s ON c.id = s.category_id 
                                GROUP BY c.id 
                                ORDER BY c.name ASC
                            ");
                            while ($row = $categories->fetch_assoc()): ?>
                                <tr>
                                    <td><?= $row['id'] ?></td>
                                    <td><?= $row['name'] ?></td>
                                    <td><?= $row['description'] ?: 'No description' ?></td>
                                    <td><span class="badge bg-primary"><?= $row['services_count'] ?></span></td>
                                    <td>
                                        <a href="category_edit.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                                        <a href="category_delete.php?id=<?= $row['id'] ?>" 
                                           class="btn btn-sm btn-danger"
                                           onclick="return confirm('Delete this category?')">Delete</a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>

                    </table>

                </div>
            </div>

        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
