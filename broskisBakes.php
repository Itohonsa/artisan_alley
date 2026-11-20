<?php include 'includes/header.php'; ?>
<div class="container">
    <!-- Logo -->
    <div class="text-center mt-4">
        <a href = "index.php">
            <img src="images/sweets.webp" alt="Broski's Bakes Logo" class="img-fluid" style="max-height: 200px;">
        </a>
    </div>
     <!-- Heading -->
    <div class="text-center mt-4">
        <h1 class="display-4 fw-bold">Broski's Bakes</h1>
        <p class="lead">Homemade bakes, sweet treats and delicious desserts.</p>
    </div>
    <!-- Products -->
    <div class="row mt-5 g-4">
        <!-- Product 1 -->
        <div class="col-md-4">

            <div class="card shadow product-card">
                <img src="images/broskis-bakes/broski-bread.webp" class="card-img-top product-image" alt="Brookie">
                <div class="card-body">
                    <h4 class="card-title">Bread</h4>
                    <p class="card-text">Simply bread...</p>
                    <h5 class="text-success">£2.99</h5>
                </div>
            </div>
        </div>
        
        <!-- Product 2 -->
        <div class="col-md-4">

            <div class="card shadow product-card">
                <img src="images/broskis-bakes/broski-cupcakes.webp" class="card-img-top product-image" alt="Brookie">
                <div class="card-body">
                    <h4 class="card-title">Cupcakes</h4>
                        <p class="card-text">Have a bite.</p>
                        <h5 class="text-success">£4.50</h5>
                </div>
            </div>
        </div>
                
        <!-- Product 3 -->
        <div class="col-md-4">

            <div class="card shadow product-card">
                <img src="images/broskis-bakes/broski-pie.webp" class="card-img-top product-image" alt="Brookie">
                <div class="card-body">
                    <h4 class="card-title">Pies</h4>
                    <p class="card-text">Name of pie in mind</p>
                    <h5 class="text-success">£3.50</h5>
                </div>
            </div>
        </div>
    </div>
             
</div>
<?php include 'includes/footer.php'; ?>