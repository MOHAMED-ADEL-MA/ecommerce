<?php
session_start();

require_once 'config.php';

$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (empty($email) || empty($password)) {

        $error = "All Fields required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error =  "Invalid email";
    } else {
        $sql = "SELECT * FROM users WHERE email = :email";

        $stmt = $conn->prepare($sql);

        $stmt->execute([
            ':email' => $email
        ]);

        $user = $stmt->fetch();

        if ($user) {

            if (password_verify($password, $user['password'])) {

                session_regenerate_id(true);
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];

                header('location: index.php');
                exit;
            } else {
                $error = "Password not correct";
            }
        } else {
            $error = "Email does not match";
        }
    }
}

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login - Simple Store</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container">

        <div class="row justify-content-center align-items-center min-vh-100">

            <div class="col-md-5">

                <div class="card shadow">

                    <div class="card-body p-4">

                        <h2 class="text-center mb-4">Login</h2>

                        <?php if (!empty($error)): ?>
                            <div class="alert alert-danger"><?php echo $error; ?></div>
                        <?php endif ?>

                        <form action="" method="POST">

                            <div class="mb-3">

                                <label class="form-label">Email Address</label>

                                <input
                                    type="email"
                                    name="email"
                                    class="form-control"
                                    placeholder="Enter your email">

                            </div>

                            <div class="mb-3">

                                <label class="form-label">Password</label>

                                <input
                                    type="password"
                                    name="password"
                                    class="form-control"
                                    placeholder="Enter your password">

                            </div>

                            <button type="submit" class="btn btn-primary w-100">
                                Login
                            </button>

                        </form>

                        <p class="text-center mt-3 mb-0">

                            Don't have an account?

                            <a href="register.php">Register</a>

                        </p>

                    </div>

                </div>

            </div>

        </div>

    </div>

</body>

</html>