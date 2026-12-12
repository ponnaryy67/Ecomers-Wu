<?php
$host     = getenv('DB_HOST') ?: "localhost";
$port     = getenv('DB_PORT') ?: "3306";
$username = getenv('DB_USER') ?: "root";
$password = getenv('DB_PASS') ?: "";
$dbname   = getenv('DB_NAME') ?: "ecomers_id";

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

// SSL សម្រាប់ database online
if (getenv('DB_HOST')) {
    $options[PDO::MYSQL_ATTR_SSL_CA] = '/etc/ssl/certs/ca-certificates.crt';
}

try {
    $conn = new PDO("mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4", $username, $password, $options);
} catch (PDOException $e) {
    error_log($e->getMessage());
    die("Connection failed");
}
?>



