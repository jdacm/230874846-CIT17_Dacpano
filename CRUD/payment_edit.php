<?php
session_start();
require 'config.php';
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }

$id = $_GET['id'];

// Fetch payment details
$payment = $conn->query("
    SELECT p.*, b.customer_name, s.price as service_price 
    FROM payments p 
    JOIN bookings b ON p.booking_id = b.id 
    JOIN services s ON b.service_id = s.id 
    WHERE p.id = $id
")->fetch_assoc();

if (!$payment) die("Payment not found!");

// Fetch bookings
$bookings = $conn->query("SELECT id, customer_name FROM bookings ORDER BY id DESC");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $booking_id = $_POST['booking_id'];
    $amount = $_POST['amount'];
    $payment_method = $_POST['payment_method'];
    $payment_status = $_POST['payment_status'];
    $transaction_id = $_POST['transaction_id'];
    $notes = $_POST['notes'];
    
    $payment_date = ($payment_status == 'paid' && $payment['payment_status'] != 'paid') ? date('Y-m-d H:i:s') : $payment['payment_date'];

    $stmt = $conn->prepare("UPDATE payments SET booking_id=?, amount=?, payment_method=?, payment_status=?, payment_date=?, transaction_id=?, notes=? WHERE id=?");
    $stmt->bind_param("idsssssi", $booking_id, $amount, $payment_method, $payment_status, $payment_date, $transaction_id, $notes, $id);
    
    if ($stmt->execute()) {
        header("Location: admin.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Payment</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="container mt-4">

<h2>Edit Payment Record</h2>

<form method="post">
    <div class="mb-3">
        <label class="form-label">Booking</label>
        <select name="booking_id" class="form-control" required>
            <?php while ($row = $bookings->fetch_assoc()): ?>
                <option value="<?= $row['id'] ?>" <?= $row['id'] == $payment['booking_id'] ? 'selected' : '' ?>>
                    #<?= $row['id'] ?> - <?= $row['customer_name'] ?>
                </option>
            <?php endwhile; ?>
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Amount (₱)</label>
        <input type="number" name="amount" value="<?= $payment['amount'] ?>" step="0.01" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Payment Method</label>
        <select name="payment_method" class="form-control" required>
            <option value="cash" <?= $payment['payment_method'] == 'cash' ? 'selected' : '' ?>>Cash</option>
            <option value="gcash" <?= $payment['payment_method'] == 'gcash' ? 'selected' : '' ?>>GCash</option>
            <option value="credit_card" <?= $payment['payment_method'] == 'credit_card' ? 'selected' : '' ?>>Credit Card</option>
            <option value="bank_transfer" <?= $payment['payment_method'] == 'bank_transfer' ? 'selected' : '' ?>>Bank Transfer</option>
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Payment Status</label>
        <select name="payment_status" class="form-control" required>
            <option value="pending" <?= $payment['payment_status'] == 'pending' ? 'selected' : '' ?>>Pending</option>
            <option value="paid" <?= $payment['payment_status'] == 'paid' ? 'selected' : '' ?>>Paid</option>
            <option value="failed" <?= $payment['payment_status'] == 'failed' ? 'selected' : '' ?>>Failed</option>
            <option value="refunded" <?= $payment['payment_status'] == 'refunded' ? 'selected' : '' ?>>Refunded</option>
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Transaction ID</label>
        <input type="text" name="transaction_id" value="<?= $payment['transaction_id'] ?>" class="form-control">
    </div>

    <div class="mb-3">
        <label class="form-label">Notes</label>
        <textarea name="notes" class="form-control" rows="3"><?= $payment['notes'] ?></textarea>
    </div>

    <button class="btn btn-warning">Update Payment</button>
    <a href="admin.php#payments" class="btn btn-secondary">Cancel</a>
</form>

</body>
</html>