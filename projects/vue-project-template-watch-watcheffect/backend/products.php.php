<?php
require 'db.php';
header('Content-Type: application/json');


$method = $_SERVER['REQUEST_METHOD'];


if ($method === 'GET') {
$search = $_GET['search'] ?? '';
$stmt = $pdo->prepare("SELECT * FROM products WHERE name LIKE ? ORDER BY id DESC");
$stmt->execute(["%$search%"]);
echo json_encode($stmt->fetchAll());
}


if ($method === 'POST') {
$data = json_decode(file_get_contents('php://input'), true);


$stmt = $pdo->prepare(
"INSERT INTO products (name, category, price, stock, status)
VALUES (?, ?, ?, ?, ?)"
);


$stmt->execute([
$data['name'],
$data['category'],
$data['price'],
$data['stock'],
$data['status']
]);


echo json_encode(['success' => true]);
}

?>