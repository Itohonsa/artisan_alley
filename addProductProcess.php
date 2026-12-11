<?php

session_start();

require 'db.php';

$product_code = $_POST['product_code'];
$product_name = $_POST['product_name'];
$product_description = $_POST['product_description'];
$price = $_POST['price'];
$stock = $_POST['stock'];

$image = $_FILES['image']['name'];

$uploads_check = file_exists('uploads');
if (!$uploads_check){mkdir('product_images');}
move_uploaded_file(
    $_FILES['image']['tmp_name'],
    "product_images/" . $image
);

$stmt = $pdo->prepare(
    "INSERT INTO products
    (supplier_id, product_code, product_name, product_description, price, stock, image)
    VALUES (?, ?, ?, ?, ?, ?, ?)"
);

$stmt->execute([
    $_SESSION['supplier_id'],
    $product_code,
    $product_name,
    $product_description,
    $price,
    $stock,
    $image
]);

include 'includes/header.php';

echo "<div class='container mt-4'>

        <div class='alert alert-success'>

            <h4>
                Product Added Successfully!
            </h4>

            <p>
                Your product has been saved.
            </p>

            <a href='supplierDashboard.php'
                class='btn btn-success'>

                Return to Dashboard

            </a>

        </div>

    </div>

";

include 'includes/footer.php';
?>