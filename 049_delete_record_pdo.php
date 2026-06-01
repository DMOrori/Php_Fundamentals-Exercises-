<?php
try {
    $pdo = new PDO("mysql:host=localhost;dbname=test", "root", "");
    $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
    $stmt->execute([1]);
    echo "Record deleted";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
