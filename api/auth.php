<?php
header('Content-Type: application/json');
require_once '../config/database.php';
require_once '../includes/auth.php';

$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? '';

// Check if database is available
if (!$dbConnected && in_array($action, ['signup', 'login', 'me'])) {
    http_response_code(503);
    echo json_encode([
        'message' => 'Database not available. This application requires MySQL to function. Please see README_LOCALHOST.md for setup instructions.'
    ]);
    exit;
}

if ($action === 'signup' && $method === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    $email = $data['email'] ?? '';
    $password = $data['password'] ?? '';
    $fullName = $data['fullName'] ?? '';

    if (empty($email) || empty($password) || empty($fullName)) {
        http_response_code(400);
        echo json_encode(['message' => 'All fields are required']);
        exit;
    }

    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        http_response_code(400);
        echo json_encode(['message' => 'User already exists']);
        exit;
    }

    $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
    $stmt = $pdo->prepare("INSERT INTO users (email, password, full_name) VALUES (?, ?, ?)");
    $stmt->execute([$email, $hashedPassword, $fullName]);
    $userId = $pdo->lastInsertId();

    $stmt = $pdo->prepare("INSERT INTO profiles (user_id) VALUES (?)");
    $stmt->execute([$userId]);

    login($userId, $email, $fullName);

    echo json_encode(['id' => $userId, 'email' => $email, 'fullName' => $fullName]);
    exit;
}

if ($action === 'login' && $method === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    $email = $data['email'] ?? '';
    $password = $data['password'] ?? '';

    if (empty($email) || empty($password)) {
        http_response_code(400);
        echo json_encode(['message' => 'Email and password are required']);
        exit;
    }

    $stmt = $pdo->prepare("SELECT id, email, password, full_name FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if (!$user || !password_verify($password, $user['password'])) {
        http_response_code(401);
        echo json_encode(['message' => 'Invalid credentials']);
        exit;
    }

    login($user['id'], $user['email'], $user['full_name']);

    echo json_encode(['id' => $user['id'], 'email' => $user['email'], 'fullName' => $user['full_name']]);
    exit;
}

if ($action === 'logout' && $method === 'POST') {
    logout();
    echo json_encode(['message' => 'Logged out']);
    exit;
}

if ($action === 'me' && $method === 'GET') {
    if (!isLoggedIn()) {
        http_response_code(401);
        echo json_encode(['message' => 'Not authenticated']);
        exit;
    }

    $userId = getCurrentUserId();
    $stmt = $pdo->prepare("SELECT id, email, full_name FROM users WHERE id = ?");
    $stmt->execute([$userId]);
    $user = $stmt->fetch();

    if (!$user) {
        http_response_code(404);
        echo json_encode(['message' => 'User not found']);
        exit;
    }

    echo json_encode(['id' => $user['id'], 'email' => $user['email'], 'fullName' => $user['full_name']]);
    exit;
}

http_response_code(404);
echo json_encode(['message' => 'Not found']);
