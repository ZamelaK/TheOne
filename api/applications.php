<?php
header('Content-Type: application/json');
require_once '../config/database.php';
require_once '../includes/auth.php';

if (!isLoggedIn()) {
    http_response_code(401);
    echo json_encode(['message' => 'Not authenticated']);
    exit;
}

// Use demo storage if database is not available (Replit demo mode)
$useDemo = false;
$demoStorage = null;
if (!$dbConnected) {
    require_once '../includes/demo_storage.php';
    $demoStorage = new DemoStorage();
    $useDemo = true;
}

$method = $_SERVER['REQUEST_METHOD'];
$userId = getCurrentUserId();

if ($method === 'GET') {
    if ($useDemo) {
        $applications = $demoStorage->getApplicationsByUserId($userId);
        echo json_encode($applications);
        exit;
    }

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

    if ($useDemo) {
        $application = $demoStorage->createApplication($userId, $university, $program, $status);
        echo json_encode($application);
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
