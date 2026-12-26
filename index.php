
<?php

session_start();

if (isset($_SESSION["user_id"])) {

    header("Location: dashboard.php");
    exit();

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>AuthSystem</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

</head>

<body class="bg-light">

<div class="container min-vh-100 d-flex justify-content-center align-items-center">

    <div class="text-center bg-white p-5 rounded-4 shadow-sm">

        <h1 class="fw-bold">Welcome to AuthSystem</h1>

        <p class="text-muted mt-3">
            Secure Login and Registration Website
        </p>

        <div class="mt-4">

            <a href="register.php" class="btn btn-primary px-4">
                Get Started
            </a>

            <a href="login.php" class="btn btn-outline-primary px-4">
                Login
            </a>

        </div>

    </div>

</div>

</body>
</html>
