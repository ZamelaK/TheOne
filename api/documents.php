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
        $documents = $demoStorage->getDocumentsByUserId($userId);
        echo json_encode($documents);
        exit;
    }

    $stmt = $pdo->prepare("SELECT * FROM documents WHERE user_id = ? ORDER BY date_uploaded DESC");
    $stmt->execute([$userId]);
    $documents = $stmt->fetchAll();
    echo json_encode($documents);
    exit;
}

if ($method === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    $name = $data['name'] ?? '';
    $type = $data['type'] ?? 'other';
    $filePath = $data['filePath'] ?? null;

    if (empty($name)) {
        http_response_code(400);
        echo json_encode(['message' => 'Document name is required']);
        exit;
    }

    if ($useDemo) {
        $document = $demoStorage->createDocument($userId, $name, $type, $filePath);
        echo json_encode($document);
        exit;
    }

    $stmt = $pdo->prepare("INSERT INTO documents (user_id, name, type, file_path) VALUES (?, ?, ?, ?)");
    $stmt->execute([$userId, $name, $type, $filePath]);
    $id = $pdo->lastInsertId();

    $stmt = $pdo->prepare("SELECT * FROM documents WHERE id = ?");
    $stmt->execute([$id]);
    $document = $stmt->fetch();

    echo json_encode($document);
    exit;
}

if ($method === 'DELETE') {
    $id = $_GET['id'] ?? 0;
    
    if ($useDemo) {
        $deleted = $demoStorage->deleteDocument($id, $userId);
        echo json_encode(['message' => 'Document deleted']);
        exit;
    }

    $stmt = $pdo->prepare("DELETE FROM documents WHERE id = ? AND user_id = ?");
    $stmt->execute([$id, $userId]);
    echo json_encode(['message' => 'Document deleted']);
    exit;
}

http_response_code(404);
echo json_encode(['message' => 'Not found']);
