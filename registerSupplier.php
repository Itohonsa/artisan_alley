<!doctype html>
<html>
<head>
    <title>Register</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" crossorigin="anonymous">
    <style>
        main{
            display: flex;
            border: 2px solid red;
            justify-self: center;
            border-radius: 5px;
            justify-content: center;
            padding: 30px;
        }
    </style>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" defer></script>
</head>
<body>
    <main>
        <form method="post" action="registerSupplierProcess.php" enctype="multipart/form-data" class="form-group">
            
            <h2>Register Your Business</h2>
            
            <label for="businessName">Business Name</label>
            <input type="text" name="business_name" class="form-control" id="businessName" required>
            
            <label for="description">Description</label>
            <textarea name="description" class="form-control" id="description"></textarea>
            
            <label for=>Logo</label>
            <input type="file" name="logo" class="form-control" id="logo" accept="image/*">
            
            <label for="userName">Username</label>
            <input type="text" name="username" class="form-control" id="userName" required>

            <label for="password">Password</label>
            <input type="password" name="password" class="form-control" id="password" required>
            
            <br>
            
            <button class="btn btn-default btn-success">Register</button>
            
        </form>
    </main>
</body>
<html>