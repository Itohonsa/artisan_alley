<?php

session_start();

if(!isset($_SESSION['supplier_id']))
    {
        header("Location: loginSupplier.php");
        exit();
    }

include 'includes/header.php';

?>
<div class="container mt-4">

    <div class="card shadow">

        <div class="card-body">

            <h1 class="text-success">
                Welcome
                <?php echo $_SESSION['business_name']; ?>
            </h1>

            <p class="lead">
                Manage your products below.
            </p>

            <a href = "addProduct.php"
                class="btn btn-success">

                Add Product

            </a>
            <a href="bookStall.php"
                class="btn btn-primary">

                Book a Stall

            </a>

        </div>

    </div>

</div>

<?php include 'includes/footer.php'; ?>