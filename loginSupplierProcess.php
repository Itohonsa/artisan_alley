<?php

session_start();

require 'db.php';

$username = $_POST['username'];
$password = $_POST['password'];

$stmt = $pdo->prepare(
    "
    SELECT *
    FROM suppliers
    WHERE username = ?
    "
);

$stmt->execute([$username]);

$supplier = $stmt->fetch();

if (
    $supplier &&
    password_verify(
        $password,
        $supplier['password_hash']
    )
)
{
    $_SESSION['supplier_id']
        = $supplier['supplier_id'];

    $_SESSION['business_name']
        = $supplier['business_name'];

    header(
        "Location: supplierDashboard.php"
    );

    exit();
}
else
{
    echo "<h1>Login Failed</h1>";
    echo "<form method='post' action='registerSupplier.php'>
            <input type='hidden' name='username' value='" . htmlspecialchars($username) . "'>
            <input type='hidden' name='password' value='" . htmlspecialchars($password) . "'>
        </form>";
    header("Location: registerSupplier.php");
}