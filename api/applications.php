<?php
header('Content-Type: application/json');
require_once '../config/database.php';
require_once '../includes/auth.php';

if (!isLoggedIn()) {
    http_response_code(401);
    echo json_encode(['message' => 'Not authenticated']);
    exit;
}

// Check if database is available
if (!$dbConnected) {
    http_response_code(503);
    echo json_encode([
        'message' => 'Database not available. This application requires MySQL to function. Please see README_LOCALHOST.md for setup instructions.'
    ]);
    exit;
}

$method = $_SERVER['REQUEST_METHOD'];
$userId = getCurrentUserId();

if ($method === 'GET') {
    $stmt = $pdo->prepare("SELECT * FROM applications WHERE user_id = ? ORDER BY date_submitted DESC");
    $stmt->execute([$userId]);
    $applications = $stmt->fetchAll();
    echo json_encode($applications);
    exit;
}

if ($method === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    $university = $data['university'] ?? '';
    $program = $data['program'] ?? '';
    $status = $data['status'] ?? 'Pending';

    if (empty($university) || empty($program)) {
        http_response_code(400);
        echo json_encode(['message' => 'University and program are required']);
        exit;
    }

    $stmt = $pdo->prepare("INSERT INTO applications (user_id, university, program, status) VALUES (?, ?, ?, ?)");
    $stmt->execute([$userId, $university, $program, $status]);
    $id = $pdo->lastInsertId();

    $stmt = $pdo->prepare("SELECT * FROM applications WHERE id = ?");
    $stmt->execute([$id]);
    $application = $stmt->fetch();

    echo json_encode($application);
    exit;
}

http_response_code(404);
echo json_encode(['message' => 'Not found']);
