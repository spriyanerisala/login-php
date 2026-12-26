<?php
$envPath = __DIR__ . "/../.env";
$env = file_exists($envPath) ? parse_ini_file($envPath, false, INI_SCANNER_RAW) : [];

$host     = trim($env["DB_HOST"]     ?? getenv("DB_HOST") ?: "");
$user     = trim($env["DB_USERNAME"] ?? getenv("DB_USERNAME") ?: "");
$password = trim($env["DB_PASSWORD"] ?? getenv("DB_PASSWORD") ?: "");
$database = trim($env["DB_DATABASE"] ?? getenv("DB_DATABASE") ?: "");
$port     = (int)trim((string)($env["DB_PORT"] ?? getenv("DB_PORT") ?: 4000));

$conn = mysqli_init();
$conn->ssl_set(null, null, null, null, null);

if (!$conn->real_connect($host, $user, $password, $database, $port, null, MYSQLI_CLIENT_SSL)) {
    die("Connection failed: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

?>
