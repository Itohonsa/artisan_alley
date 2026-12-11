<?php
include 'includes/header.php';
$stmt = $pdo->prepare(
"
SELECT *
FROM products as p
INNER JOIN suppliers as s
ON p.supplier_id = s.supplier_id
WHERE s.username = ?
"
);
$stmt2 = $pdo->prepare(
    "
    SELECT *
    FROM suppliers
    WHERE username = ?
    ");

session_start();
$supplier_name = $_SESSION['supplier_name'];
session_abort();
$stmt ->execute([$supplier_name]);
$stmt2->execute([$supplier_name]);

$products = $stmt->fetchAll();
$supplier = $stmt2->fetchAll();
?>
<div class="text-center">
    <img src="uploads/<?php echo htmlspecialchars($supplier[0]['logo']); ?>" alt="Broski's Bakes Logo" class="img-fluid" style="max-height: 200px;">
    <h1 class="display-4 fw-bold"><?php echo htmlspecialchars($supplier['business_name']); ?></h1>
    <p class="lead"><?php echo htmlspecialchars($supplier[0]['supplier_description']); ?></p>
</div>
<div class="row mt-5 g-4 container-md justify-content-center mx-auto">
    <?php foreach ($products as $product): ?>
        <div class="col-md-4 product-card-container">
            <div class="card shadow product-card">
                <img src="uploads/<?php echo htmlspecialchars($product['image']); ?>" class="card-img-top product-image" alt="<?php echo htmlspecialchars($product['product_name']); ?>">
                <div class="card-body">
                    <h4 class="card-title"><?php echo htmlspecialchars($product['product_name']); ?></h4>
                    <p class="card-text"><?php echo htmlspecialchars($product['product_description']); ?></p>
                    <p class="text-muted"><?php echo htmlspecialchars($product['product_code']); ?></p>
                    <h5 class="text-success">£<?php echo htmlspecialchars($product['price']); ?></h5>
                    <span class="badge bg-success">Stock: <?php echo $product['stock'];?></span>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>
<?php include 'includes/footer.php'; ?>