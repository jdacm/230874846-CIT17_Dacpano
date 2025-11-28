<?php
session_start();
require 'config.php';
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }

// Fetch bookings for dropdown
$bookings = $conn->query("
    SELECT b.id, b.customer_name, s.name as service_name, s.price 
    FROM bookings b 
    JOIN services s ON b.service_id = s.id 
    WHERE b.status IN ('confirmed', 'completed')
    ORDER BY b.booking_date DESC
");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $booking_id = $_POST['booking_id'];
    $amount = $_POST['amount'];
    $payment_method = $_POST['payment_method'];
    $payment_status = $_POST['payment_status'];
    $transaction_id = $_POST['transaction_id'];
    $notes = $_POST['notes'];
    
    $payment_date = ($payment_status == 'paid') ? date('Y-m-d H:i:s') : NULL;

    $stmt = $conn->prepare("INSERT INTO payments (booking_id, amount, payment_method, payment_status, payment_date, transaction_id, notes) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("idsssss", $booking_id, $amount, $payment_method, $payment_status, $payment_date, $transaction_id, $notes);
    
    if ($stmt->execute()) {
        header("Location: admin.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Payment</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="container mt-4">

<h2>Add Payment Record</h2>

<form method="post">
    <div class="mb-3">
        <label class="form-label">Booking</label>
        <select name="booking_id" class="form-control" required onchange="updateAmount(this)">
            <option value="">Select Booking</option>
            <?php while ($row = $bookings->fetch_assoc()): ?>
                <option value="<?= $row['id'] ?>" data-price="<?= $row['price'] ?>">
                    #<?= $row['id'] ?> - <?= $row['customer_name'] ?> (<?= $row['service_name'] ?>)
                </option>
            <?php endwhile; ?>
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Amount (₱)</label>
        <input type="number" name="amount" step="0.01" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Payment Method</label>
        <select name="payment_method" class="form-control" required>
            <option value="cash">Cash</option>
            <option value="gcash">GCash</option>
            <option value="credit_card">Credit Card</option>
            <option value="bank_transfer">Bank Transfer</option>
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Payment Status</label>
        <select name="payment_status" class="form-control" required>
            <option value="pending">Pending</option>
            <option value="paid">Paid</option>
            <option value="failed">Failed</option>
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Transaction ID (Optional)</label>
        <input type="text" name="transaction_id" class="form-control">
    </div>

    <div class="mb-3">
        <label class="form-label">Notes</label>
        <textarea name="notes" class="form-control" rows="3"></textarea>
    </div>

    <button class="btn btn-success">Save Payment</button>
    <a href="admin.php#payments" class="btn btn-secondary">Cancel</a>
</form>

<script>
function updateAmount(select) {
    const selectedOption = select.options[select.selectedIndex];
    const price = selectedOption.getAttribute('data-price');
    if (price) {
        document.querySelector('input[name="amount"]').value = price;
    }
}
</script>

</body>
</html>