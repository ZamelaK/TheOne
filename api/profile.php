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
        $profile = $demoStorage->getProfileByUserId($userId);

        if (!$profile) {
            http_response_code(404);
            echo json_encode(['message' => 'Profile not found']);
            exit;
        }

        $profile['subjects'] = $demoStorage->getSubjectsByProfileId($profile['id']);
        echo json_encode($profile);
        exit;
    }

    $stmt = $pdo->prepare("SELECT * FROM profiles WHERE user_id = ?");
    $stmt->execute([$userId]);
    $profile = $stmt->fetch();

    if (!$profile) {
        http_response_code(404);
        echo json_encode(['message' => 'Profile not found']);
        exit;
    }

    $stmt = $pdo->prepare("SELECT * FROM subjects WHERE profile_id = ?");
    $stmt->execute([$profile['id']]);
    $subjects = $stmt->fetchAll();

    $profile['subjects'] = $subjects;
    echo json_encode($profile);
    exit;
}

if ($method === 'PUT') {
    $data = json_decode(file_get_contents('php://input'), true);
    
    if ($useDemo) {
        $updateData = [
            'phone' => $data['phone'] ?? null,
            'id_number' => $data['idNumber'] ?? null,
            'preferred_location' => $data['preferredLocation'] ?? null,
            'preferred_program_1' => $data['preferredProgram1'] ?? null,
            'preferred_program_2' => $data['preferredProgram2'] ?? null,
            'preferred_program_3' => $data['preferredProgram3'] ?? null,
        ];

        $profile = $demoStorage->updateProfile($userId, $updateData);

        if (!$profile) {
            http_response_code(404);
            echo json_encode(['message' => 'Profile not found']);
            exit;
        }

        $profile['subjects'] = $demoStorage->getSubjectsByProfileId($profile['id']);
        echo json_encode($profile);
        exit;
    }
    
    $stmt = $pdo->prepare("SELECT id FROM profiles WHERE user_id = ?");
    $stmt->execute([$userId]);
    $profile = $stmt->fetch();

    if (!$profile) {
        http_response_code(404);
        echo json_encode(['message' => 'Profile not found']);
        exit;
    }

    $profileId = $profile['id'];
    
    $stmt = $pdo->prepare("UPDATE profiles SET phone = ?, id_number = ?, preferred_location = ?, preferred_program_1 = ?, preferred_program_2 = ?, preferred_program_3 = ? WHERE user_id = ?");
    $stmt->execute([
        $data['phone'] ?? null,
        $data['idNumber'] ?? null,
        $data['preferredLocation'] ?? null,
        $data['preferredProgram1'] ?? null,
        $data['preferredProgram2'] ?? null,
        $data['preferredProgram3'] ?? null,
        $userId
    ]);

    if (isset($data['subjects']) && is_array($data['subjects'])) {
        $stmt = $pdo->prepare("DELETE FROM subjects WHERE profile_id = ?");
        $stmt->execute([$profileId]);

        $stmt = $pdo->prepare("INSERT INTO subjects (profile_id, period, name, grade) VALUES (?, ?, ?, ?)");
        foreach ($data['subjects'] as $subject) {
            $stmt->execute([
                $profileId,
                $subject['period'],
                $subject['name'],
                $subject['grade']
            ]);
        }
    }

    $stmt = $pdo->prepare("SELECT * FROM profiles WHERE user_id = ?");
    $stmt->execute([$userId]);
    $profile = $stmt->fetch();

    $stmt = $pdo->prepare("SELECT * FROM subjects WHERE profile_id = ?");
    $stmt->execute([$profileId]);
    $subjects = $stmt->fetchAll();

    $profile['subjects'] = $subjects;
    echo json_encode($profile);
    exit;
}

http_response_code(404);
echo json_encode(['message' => 'Not found']);
