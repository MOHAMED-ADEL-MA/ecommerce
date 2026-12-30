<?php

session_start();

header("Cache-Control: no-store");

if (!isset($_SESSION['user_id'])) {

    header("Location: login.php");
    exit;
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Simple Store</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

</head>

<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">

            <a class="navbar-brand" href="index.php">Simple Store</a>

            <div>
                <div class="dropdown d-flex align-items-center">

                    <span class="text-white me-2">
                        <?php echo htmlspecialchars($_SESSION['user_name']); ?>
                    </span>

                    <button
                        class="btn btn-link text-white p-0"
                        type="button"
                        data-bs-toggle="dropdown"
                        aria-expanded="false">
                        <i class="bi bi-chevron-down"></i>
                    </button>

                    <ul class="dropdown-menu dropdown-menu-end">

                        <li>
                            <a class="dropdown-item text-danger" href="logout.php">
                                Logout
                            </a>
                        </li>

                    </ul>

                </div>
            </div>

        </div>
    </nav>


    <!-- Main Content -->
    <div class="container mt-5">

        <div class="text-center mb-5">
            <h1>Welcome to Simple Store</h1>
            <p class="text-muted">
                Discover our latest products.
            </p>
        </div>


        <!-- Products -->
        <div class="row">

            <!-- Product 1 -->
            <div class="col-md-4 mb-4">
                <div class="card">

                    <img src="assets/images/photo-1779422471717-9802a7dfe759.avif"
                        class="card-img-top"
                        alt="Product 1">

                    <div class="card-body">
                        <h5 class="card-title">Product One</h5>

                        <p class="card-text">
                            This is a simple description for product one.
                        </p>

                        <h5 class="text-primary">$100</h5>
                    </div>

                </div>
            </div>


            <!-- Product 2 -->
            <div class="col-md-4 mb-4">
                <div class="card">

                    <img src="assets/images/premium_photo-1661726457110-c43a88d74567.avif"
                        class="card-img-top"
                        alt="Product 2">

                    <div class="card-body">
                        <h5 class="card-title">Product Two</h5>

                        <p class="card-text">
                            This is a simple description for product two.
                        </p>

                        <h5 class="text-primary">$150</h5>
                    </div>

                </div>
            </div>


            <!-- Product 3 -->
            <div class="col-md-4 mb-4">
                <div class="card">

                    <img src="assets/images/premium_photo-1684407616442-8d5a1b7c978e.avif"
                        class="card-img-top"
                        alt="Product 3">

                    <div class="card-body">
                        <h5 class="card-title">Product Three</h5>

                        <p class="card-text">
                            This is a simple description for product three.
                        </p>

                        <h5 class="text-primary">$200</h5>
                    </div>

                </div>
            </div>

        </div>



    </div>


    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>