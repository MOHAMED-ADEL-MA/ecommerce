<?php
session_start();
require_once "config.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);

    $error = "";
    $success = "";

    if (empty($name) || empty($email) || empty($password) || empty($confirm_password)) {

        $error = "All Fields required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error =  "Invalid email";
    } elseif (strlen($password) < 8) {

        $error =  "password must be at least 8 characters";
    } elseif ($password !== $confirm_password) {

        $error =  "password do not match";
    } else {

        $sql = "SELECT id FROM users WHERE email = :email";

        $stmt = $conn->prepare($sql);

        $stmt->execute([
            ':email' => $email
        ]);

        $user = $stmt->fetch();

        if ($user) {
            $error = "Email already exisit";
        } else {
            $sql = "INSERT INTO users (name, email, password) VALUES (:name, :email, :password)";

            $stmt = $conn->prepare($sql);

            $stmt->execute([
                ':name' => $name,
                ':email' => $email,
                ':password' => password_hash($password, PASSWORD_DEFAULT)
            ]);

            session_regenerate_id(true);

            $_SESSION['user_id'] = $conn->lastInsertId();

            $_SESSION['user_name'] = $name;

            header("Location: index.php");
            exit;
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Register - Simple Store</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

    <div class="container mt-5">

        <div class="row justify-content-center">

            <div class="col-md-6 col-lg-5">

                <div class="card shadow">

                    <div class="card-body p-4">

                        <h2 class="text-center mb-4">Create Account</h2>
                        <?php if (!empty($error)): ?>
                            <div class="alert alert-danger"><?php echo $error; ?></div>
                        <?php endif ?>

                        <?php if (!empty($success)): ?>
                            <div class="alert alert-success"><?php echo $success; ?></div>
                        <?php endif ?>

                        <form action="" method="POST">

                            <!-- Name -->
                            <div class="mb-3">

                                <label for="name" class="form-label">
                                    Full Name
                                </label>

                                <input
                                    type="text"
                                    name="name"
                                    id="name"
                                    class="form-control"
                                    placeholder="Enter your name">

                            </div>


                            <!-- Email -->
                            <div class="mb-3">

                                <label for="email" class="form-label">
                                    Email Address
                                </label>

                                <input
                                    type="text"
                                    name="email"
                                    id="email"
                                    class="form-control"
                                    placeholder="Enter your email">

                            </div>


                            <!-- Password -->
                            <div class="mb-3">

                                <label for="password" class="form-label">
                                    Password
                                </label>

                                <input
                                    type="password"
                                    name="password"
                                    id="password"
                                    class="form-control"
                                    placeholder="Enter your password">

                            </div>


                            <!-- Confirm Password -->
                            <div class="mb-3">

                                <label for="confirm_password" class="form-label">
                                    Confirm Password
                                </label>

                                <input
                                    type="password"
                                    name="confirm_password"
                                    id="confirm_password"
                                    class="form-control"
                                    placeholder="Confirm your password">

                            </div>


                            <button type="submit" class="btn btn-primary w-100">
                                Register
                            </button>

                        </form>


                        <p class="text-center mt-3 mb-0">
                            Already have an account?
                            <a href="login.php">Login</a>
                        </p>

                    </div>

                </div>

            </div>

        </div>

    </div>

</body>

</html>