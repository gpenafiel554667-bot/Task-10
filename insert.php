<?php
require 'config.php';

if (isset($_POST['add'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $product = $_POST['product'];
    $amount = $_POST['amount'];

    // Insert into users
    $stmt = $pdo->prepare("INSERT INTO users (name, email) VALUES (?, ?)");
    $stmt->execute([$name, $email]);

    // Get the new user's ID
    $users_id = $pdo->lastInsertId();

    // Insert into orders
    $stmt2 = $pdo->prepare("INSERT INTO orders (users_id, product, amount) VALUES (?, ?, ?)");
    $stmt2->execute([$users_id, $product, $amount]);

    header("Location: landing.php");
    exit;
}
?>