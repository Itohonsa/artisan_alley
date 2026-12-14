<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Artisan Alley</title>

    <style>
        .navbar{
            background-color: #7A7A61;
        }

        .navbar-brand {
            font-weight: bold;
        }

        .market-image{
            height: 250px;
            object-fit:cover;
        }
    </style>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
     
</head>
<body>
    <?php require 'db.php';
    $stmt = $pdo->prepare(
    "
    SELECT *
    FROM suppliers
    ");
$stmt->execute();
$suppliers = $stmt->fetchAll();
    ?>
        <!-- Navigation Bar -->
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand" href="index.php">
            Artisan Alley
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link" href="index.php">Home</a>
                </li>

                <!-- Dropdown Menu -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        Artisans
                    </a>

                    <ul class="dropdown-menu">
                        <?php $anyArtisans = 0; ?>
                        <?php foreach($suppliers as $supplier): $anyArtisans++?>
                        <li><a href = "art_page.php?supplier_name=<?php echo htmlspecialchars($supplier_home['supplier_id']);?>">
                            <?php echo htmlspecialchars($supplier['business_name']); ?>
                        </a></li>
                        <?php endforeach; ?>
                        <?php if ($anyArtisans == 0): ?>
                            <li><a style = "pointer-events: unresponsive; text-decoration: none; display: flex; justify-content: center;">Non available</a></li>
                        <?php endif ?>
                    </ul>
                </li>
            </ul>

            <ul class="navbar-nav">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        Supplier
                    </a><ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="registerSupplier.php">Register</a></li>
                        <li><a class="dropdown-item" href="loginSupplier.php">Login</a></li>
                    </ul>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        Customer
                    </a><ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="registerSupplier.php">Register</a></li>
                        <li><a class="dropdown-item" href="loginSupplier.php">Login</a></li>
                    </ul>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="organiserLogin.php">Organiser Login</a>
                </li>
            </ul>
        </div>
    </div>
</nav>
<main>
