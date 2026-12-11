<?php include 'includes/header.php'; ?>
        <div class="card shadow p-4 mt-4">
            <h1 class="text-center">Supplier Registration</h1>
            <p class="text-center">Please fill in the form below to register your business.</p>
        <form method="post" action="registerSupplierProcess.php" enctype="multipart/form-data" class="form-group">
            
            <h2>Register Your Business</h2>
            
            <label for="businessName">Business Name</label>
            <input type="text" name="business_name" class="form-control" id="businessName" required>
            
            <label for="description">Description</label>
            <textarea name="supplier_description" class="form-control" id="description"></textarea>
            
            <label for="logo">Logo</label>
            <input type="file" name="logo" class="form-control" id="logo" accept="image/*" required>
            
            <label for="userName">Username</label>
            <input type="text" name="username" value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>" class="form-control" id="userName" required>

            <label for="password">Password</label>
            <input type="password" name="password" value="<?php echo htmlspecialchars($_POST['password'] ?? ''); ?>" class="form-control" id="password" required>
            
            <br>
            
            <div class='d-flex justify-content-center align-items-center text-center'><button class="btn btn-default btn-success">Register</button>
</div>
        </form>
</div>
<?php include 'includes/footer.php'; ?>