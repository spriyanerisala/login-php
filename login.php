
<?php

session_start();

require_once "config/db.php";

$message = "";

if (isset($_GET["registered"])) {
    $message = "Registration successful! Please login.";
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Get form values
    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    // Validate empty fields
    if (empty($email) || empty($password)) {

        $message = "All fields are required!";

    } else {

        // Find user using email
        $stmt = $conn->prepare(
            "SELECT id, name, email, password
             FROM users
             WHERE email = ?"
        );

        $stmt->bind_param("s", $email);
        $stmt->execute();

        $result = $stmt->get_result();

        if ($result->num_rows === 1) {

            $user = $result->fetch_assoc();

            // Verify password
            if (password_verify(
                $password,
                $user["password"]
            )) {

                // Regenerate session ID
                session_regenerate_id(true);

                // Store user details in session
                $_SESSION["user_id"] = $user["id"];
                $_SESSION["user_name"] = $user["name"];
                $_SESSION["user_email"] = $user["email"];

                // Redirect
                header("Location: dashboard.php");
                exit();

            } else {

                $message = "Invalid email or password!";

            }

        } else {

            $message = "Invalid email or password!";

        }

        $stmt->close();
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login - AuthSystem</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link rel="stylesheet" href="css/style.css">

</head>

<body>

<div class="container">

    <div class="auth-card">

        <h2 class="text-center mb-2">Welcome Back</h2>

        <p class="text-center text-muted mb-4">
            Login to your account
        </p>

        <?php if (!empty($message)): ?>

            <div class="alert alert-info">
                <?php echo htmlspecialchars($message); ?>
            </div>

        <?php endif; ?>

        <form method="POST" action="login.php">

            <div class="mb-3">

                <label class="form-label">Email Address</label>

                <input
                    type="email"
                    name="email"
                    class="form-control"
                    placeholder="Enter email"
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

            <button type="submit" class="btn btn-primary w-100">
                Login
            </button>

        </form>

        <p class="text-center mt-4">

            Don't have an account?

            <a href="register.php">Register</a>

        </p>

    </div>

</div>

</body>
</html>
