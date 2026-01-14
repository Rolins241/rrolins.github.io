<?php
try {
    $pdo = new PDO(
        "mysql:host=localhost;dbname=chatbot;charset=utf8mb4",
        "root",
        "",
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
        ]
    );
} catch (PDOException $e) {
    die("Erreur de connexion à la base de données");
}