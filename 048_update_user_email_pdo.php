<?php
try {
    $pdo = new PDO("mysql:host=localhost;dbname=test", "root", "");
    $stmt = $pdo->prepare("UPDATE users SET email = ? WHERE id = ?");
    $stmt->execute(["newemail@example.com", 1]);
    echo "User email updated";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
