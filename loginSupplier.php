<?php include 'includes/header.php'; ?>

<div class="container mt-5">

    <h1>Supplier Login</h1>

    <form method="POST"
        action="loginSupplierProcess.php">

        <div class="mb-3">

            <label class="form-label">
                Username
            </label>

            <input type="text"
                name="username"
                class="form-control"
                autocomplete
                required>

        </div>

        <div class="mb-3">

            <label class="form-label">
                    Password
            </label>

            <input type="password"
                    name="password"
                    class="form-control"
                    autocomplete
                    required>

        </div>

        <button type="submit"
                class="btn btn-success">

                Login

        </button>

    </form>

</div>

<?php include 'includes/footer.php'; ?>