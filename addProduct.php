<?php include 'includes/header.php'; ?>

<div class="container">
    
    <h1>Add Product</h1>

    <form method="post"
        action = "addProductProcess.php"
        enctype="multipart/form-data">

        <div class="mb-3">
            <label class="form-label">Product Code</label>
            <input type="text"
                name="product_code"
                class="form-control"
                required>
        </div>

        <div class="mb-3">
            <label class="form-label">Product Name</label>
            <input type="text"
                name="product_name"
                class="form-control"
                required>
        </div>

        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="product_description"
                class="form-control"
                required></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Price</label>
            <input type="number"
                    step="0.01"
                    name="price"
                    class="form-control"
                    required>
        </div>

        <div class="mb-3">
            <label>Stock</label>
            <input type="number"
                    name="stock"
                    class="form-control"
                    required>
        </div>

        <div class="mb-3">
            <label class="form-label">Product Image</label>
            <input type="file"
                name="image"
                class="form-control">
        </div>

        <button class="btn btn-success">
            Save Product
        </button>

        </form>

    </div>

<?php include 'includes/footer.php'; ?>