<?php
header('Content-Type: application/json');
require 'condb.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
	http_response_code(405);
	exit(json_encode(['error' => 'Method not allowed']));
}

// accept JSON body or form data
$data = json_decode(file_get_contents('php://input'), true) ?: $_POST;
$id = trim($data['id'] ?? '');
$name = $data['name'] ?? null;
$age = $data['age'] ?? null;
$password = $data['password'] ?? '';

if ($id === '' || $password === '' || ($age !== null && filter_var($age, FILTER_VALIDATE_INT) === false)) {
	http_response_code(400);
	exit(json_encode(['error' => 'id and password required; age must be an integer']));
}

try {
	$stmt = $conn->prepare('INSERT INTO tb_member (id, name, age, password) VALUES (?, ?, ?, ?)');
	$stmt->execute([$id, $name, $age, password_hash($password, PASSWORD_DEFAULT)]);
	http_response_code(201);
	echo json_encode(['message' => 'Member created', 'id' => $id]);
} catch (PDOException $e) {
	$dup = $e->errorInfo[1] == 1062;
	http_response_code($dup ? 409 : 500);
	echo json_encode(['error' => $dup ? 'id already exists' : 'Insert failed']);
}