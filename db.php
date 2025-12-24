<?php
$pdo = new PDO(
    "mysql:host=localhost;dbname=research_app;charset=utf8mb4",
    "dbuser",
    "dbpassword",
    [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]
);
