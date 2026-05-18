<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

header('Content-Type: application/json');

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    echo json_encode(['success' => false, 'error' => 'Access Denied: Administrative privileges required.']);
    exit;
}

require_once __DIR__ . '/../models/UserModel.php';

$data = json_decode(file_get_contents('php://input'), true);
$userId = intval($data['user_id'] ?? 0);

if ($userId <= 0) {
    echo json_encode(['success' => false, 'error' => 'Invalid or missing User ID value reference.']);
    exit;
}

try {
    $userModel = new UserModel();
    $userModel->promoteToAuthor($userId);
    echo json_encode(['success' => true]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => 'Database update transaction failed: ' . $e->getMessage()]);
}
exit;