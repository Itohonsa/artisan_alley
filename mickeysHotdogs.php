<?php include 'includes/header.php'; ?>
        <div class="container">

            <!-- Logo -->
            <div class="text-center mt-4">
                <a href = "index.php">
                    <img src="images/hotdog.webp" alt="Mickey's Hotdogs Logo" class="img-fluid" style="max-height: 200px;">
                </a>
            </div>

            <!-- Heading -->
            <div class="text-center mt-4">
                <h1 class="display-4 fw-bold">Mickey's Hotdogs</h1>
                <p class="lead">Hotdogs with love. From Minnie to Pluto(RIP).</p>
            </div>

            <!-- Products -->
             <div class="row mt-5 g-4">

                <!-- Product 1 -->
                 <div class="col-md-4">

                    <div class="card shadow product-card">
                        <img src="images/mickeys-hotdogs/mickey-simple.webp" class="card-img-top product-image" alt="Brookie">
                        <div class="card-body">
                            <h4 class="card-title">Simple hotdog</h4>
                            <p class="card-text">The most basic hotdog in the lands.</p>
                            <h5 class="text-success">£1.00</h5>
                        </div>
                    </div>
                 </div>
                
                <!-- Product 2 -->
                 <div class="col-md-4">

                    <div class="card shadow product-card">
                        <img src="images/mickeys-hotdogs/mickey-relish.webp" class="card-img-top product-image" alt="Brookie">
                        <div class="card-body">
                            <h4 class="card-title">Relish hotdog</h4>
                            <p class="card-text">A little bit of this and that</p>
                            <h5 class="text-success">£4.50</h5>
                        </div>
                    </div>
                 </div>
                
                <!-- Product 3 -->
                 <div class="col-md-4">

                    <div class="card shadow product-card">
                        <img src="images/mickeys-hotdogs/mickey-diy.webp" class="card-img-top product-image" alt="Brookie">
                        <div class="card-body">
                            <h4 class="card-title">DIY hotdog (2)</h4>
                            <p class="card-text">Are my hotdogs not good enough?</p>
                            <h5 class="text-success">£9.00</h5>
                        </div>
                    </div>
                 </div>
             </div>
             
        </div>
<?php include 'includes/footer.php'; ?>