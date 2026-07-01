<?php

require_once "config/Database.php";
require_once "config/DatabaseInitializer.php";

$database = new Database();
$db = $database->connect();

$initializer = new DatabaseInitializer($db);
$initializer->initialize();

echo "Database initialized" . PHP_EOL;
