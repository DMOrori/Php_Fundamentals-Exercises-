<?php
try {
    $pdo = new PDO("mysql:host=localhost;dbname=test", "root", "");
    $stmt = $pdo->prepare("INSERT INTO users (name, email) VALUES (?, ?)");
    $stmt->execute(["John Doe", "john@example.com"]);
    echo "User inserted";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
