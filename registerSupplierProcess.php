<?php

require 'db.php';

$business_name = $_POST['business_name'];
$supplier_description = $_POST['supplier_description'];
$username = $_POST['username'];

$password_hash = password_hash($_POST['password'], PASSWORD_DEFAULT);
$logo = $_FILES['logo']['name'];

$uploads_check = file_exists('logos');
if (!$uploads_check){mkdir('logos');}

move_uploaded_file($_FILES['logo']['tmp_name'], "logos/" . $logo);
$stmt = $pdo->prepare(
    "INSERT INTO suppliers(
    business_name, supplier_description, logo, username, password_hash
    )VALUES(?, ?, ?, ?, ?)"
);

$stmt->execute([
    $business_name, $supplier_description, $logo, $username, $password_hash
]);

echo"<h1>Supplier Registered Successfully!</h1>";
header("Location: loginSupplier.php");
?>