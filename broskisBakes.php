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
$stmt->execute(['Broseph Brostar']);
$products = $stmt->fetchAll();
?>
<div class="text-center">
    <img src="images/sweets.webp" alt="Broski's Bakes Logo" class="img-fluid" style="max-height: 200px;">
    <h1 class="display-4 fw-bold">Broski's Bakes</h1>
    <p class="lead">Homemade bakes, sweet treats and delicious desserts.</p>
</div>
<div class="row mt-5 g-4 container-md justify-content-center mx-auto">
    <?php foreach ($products as $product): ?>
        <div class="col-md-4 product-card-container">
            <div class="card shadow product-card">
                <img src="product_images/<?php echo htmlspecialchars($product['image']); ?>" class="card-img-top product-image" alt="<?php echo htmlspecialchars($product['product_name']); ?>">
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