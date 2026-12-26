
<?php

require_once "includes/auth.php";

requireLogin();

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard - AuthSystem</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-primary">

    <div class="container">

        <a class="navbar-brand" href="dashboard.php">
            AuthSystem
        </a>

        <a href="logout.php" class="btn btn-light">
            Logout
        </a>

    </div>

</nav>

<div class="container mt-5">

    <div class="card shadow-sm border-0">

        <div class="card-body p-5">

            <h2 class="mb-3">
                Welcome,
                <?php echo htmlspecialchars($_SESSION["user_name"]); ?>!
            </h2>

            <p class="text-muted">
                You have successfully logged into your account.
            </p>

            <hr>

            <h5>User Information</h5>

            <p>
                <strong>User ID:</strong>

                <?php echo htmlspecialchars((string)$_SESSION["user_id"]); ?>
            </p>

            <p>
                <strong>Name:</strong>

                <?php echo htmlspecialchars($_SESSION["user_name"]); ?>
            </p>

            <p>
                <strong>Email:</strong>

                <?php echo htmlspecialchars($_SESSION["user_email"]); ?>
            </p>

            <div class="alert alert-success mt-4">

                Login Authentication Successful!

            </div>

        </div>

    </div>

</div>

</body>
</html>
