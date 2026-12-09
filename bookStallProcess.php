<?php

session_start();
require 'db.php';

$stall_reference = $_POST['stall_reference'];
$market_id = $_POST['market_id'];

$stmt = $pdo->prepare("SELECT stall_id FROM stalls WHERE stall_reference = ?");

$stmt->execute(['S' . $stall_reference]);
$stall = $stmt->fetch();
if(!$stall){
    die("Stall not found.");
}
$stall_id = $stall['stall_id'];
if (!isset($_SESSION['supplier_id'])){
    die("Supplier not logged in.");
}
$supplier_id = $_SESSION['supplier_id'];
$stmt = $pdo->prepare(
    "INSERT INTO stall_bookings
    (supplier_id, stall_id, market_id, payment_status)
    VALUES
    (?, ?, ?, 'Pending')"
);
$stmt->execute([$supplier_id, $stall_id, $market_id]);
include 'includes/header.php';
?>
<div class="alert alert-success shadow">
    <h3>Stall Reserved Successfully</h3>
    <p>Your stall has been successfully reserved.</p>
    <p><strong>Payment Status:</strong>Pending</p>
    <p>Please contact Maria within <strong>7 days</strong> to arrange payment</p>
    <p>Your booking will remain pending until payment has been received and confirmed by the organiser.</p>
</div>
<div class="mt-3"><a href="supplierDashboard.php" class="btn btn-primary">
    Return to Dashboard
</a></div>
<?php
include 'includes/footer.php';
?>