<?php
$host = 'db';
$db   = 'dev';
$user = 'dev';
$pass = 'dev';

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die('<p style="color:red">Błąd połączenia: ' . $conn->connect_error . '</p>');
}

$sql = "CREATE TABLE IF NOT EXISTS tasks (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    task VARCHAR(255) NOT NULL,
    is_completed TINYINT(1) NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($sql) === TRUE) {
    echo '<p style="color:green">Tabela users została utworzona.</p>';
} else {
    echo '<p style="color:red">Błąd tworzenia tabeli: ' . $conn->error . '</p>';
}

$conn->close();

// include_once "partials/header.php";
// include_once "partials/notifications.php";
// // include_once "partials/main.php";
// include_once "partials/footer.php";
