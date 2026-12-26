

<?php

require_once "config/db.php";

$message = "";
$messageType = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // 1. Get form data
    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirmPassword = $_POST["confirm_password"] ?? "";

    // 2. Validate empty fields
    if (
        empty($name) ||
        empty($email) ||
        empty($password) ||
        empty($confirmPassword)
    ) {

        $message = "All fields are required!";
        $messageType = "danger";

    }

    // 3. Validate email
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $message = "Invalid email format!";
        $messageType = "danger";

    }

    // 4. Validate password
    elseif (strlen($password) < 2) {

        $message = "Password must contain at least 8 characters!";
        $messageType = "danger";

    }

    // 5. Confirm password
    elseif ($password !== $confirmPassword) {

        $message = "Passwords do not match!";
        $messageType = "danger";

    }

    else {

        try {

            // 6. Hash password
            $hashedPassword = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            // 7. Prepare INSERT query
            $stmt = $conn->prepare(
                "INSERT INTO users (name, email, password)
                 VALUES (?, ?, ?)"
            );

            // 8. Bind parameters
            $stmt->bind_param(
                "sss",
                $name,
                $email,
                $hashedPassword
            );

            // 9. Execute query
            $stmt->execute();

            $message = "Registration successful!";
            $messageType = "success";

            $stmt->close();

        } catch (mysqli_sql_exception $e) {

            // Duplicate email error
            if ($e->getCode() == 1062) {

                $message = "Email already registered!";
                $messageType = "danger";

            } else {

                $message = "Something went wrong. Please try again.";
                $messageType = "danger";

                error_log($e->getMessage());
            }

        }

    }

}

?>

<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Register - AuthSystem</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

    <link rel="stylesheet" href="css/style.css">

</head>

<body>

<div class="container">

    <div class="auth-card">

        <h2 class="text-center mb-2">Create Account</h2>

        <p class="text-center text-muted mb-4">
            Register to get started
        </p>

        <?php if (!empty($message)): ?>

            <div class="alert alert-<?php echo $messageType; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>

        <?php endif; ?>

        <form method="POST" action="register.php">

            <div class="mb-3">

                <label class="form-label">Full Name</label>

                <input
                    type="text"
                    name="name"
                    class="form-control"
                    placeholder="Enter your name"
                    required
                >

            </div>

            <div class="mb-3">

                <label class="form-label">Email Address</label>

                <input
                    type="email"
                    name="email"
                    class="form-control"
                    placeholder="Enter your email"
                    required
                >

            </div>

            <div class="mb-3">

                <label class="form-label">Password</label>

                <input
                    type="password"
                    name="password"
                    class="form-control"
                    placeholder="Enter password"
                    required
                >

            </div>

            <div class="mb-3">

                <label class="form-label">Confirm Password</label>

                <input
                    type="password"
                    name="confirm_password"
                    class="form-control"
                    placeholder="Confirm password"
                    required
                >

            </div>

            <button type="submit" class="btn btn-primary w-100">
                Register
            </button>

        </form>

        <p class="text-center mt-4">

            Already have an account?

            <a href="login.php">Login</a>

        </p>

    </div>

</div>

</body>
</html>
