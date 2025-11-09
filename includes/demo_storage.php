<?php

class DemoStorage {
    private $dataFile = __DIR__ . '/../data/demo_users.json';
    private $profilesFile = __DIR__ . '/../data/demo_profiles.json';
    private $applicationsFile = __DIR__ . '/../data/demo_applications.json';
    private $documentsFile = __DIR__ . '/../data/demo_documents.json';
    
    public function __construct() {
        $dataDir = __DIR__ . '/../data';
        if (!file_exists($dataDir)) {
            mkdir($dataDir, 0755, true);
        }
        
        $this->initFile($this->dataFile, []);
        $this->initFile($this->profilesFile, []);
        $this->initFile($this->applicationsFile, []);
        $this->initFile($this->documentsFile, []);
    }
    
    private function initFile($file, $defaultData) {
        if (!file_exists($file)) {
            file_put_contents($file, json_encode($defaultData, JSON_PRETTY_PRINT));
        }
    }
    
    private function readData($file) {
        $content = file_get_contents($file);
        return json_decode($content, true) ?: [];
    }
    
    private function writeData($file, $data) {
        file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT));
    }
    
    public function getUserByEmail($email) {
        $users = $this->readData($this->dataFile);
        foreach ($users as $user) {
            if ($user['email'] === $email) {
                return $user;
            }
        }
        return null;
    }
    
    public function getUserById($id) {
        $users = $this->readData($this->dataFile);
        foreach ($users as $user) {
            if ($user['id'] == $id) {
                return $user;
            }
        }
        return null;
    }
    
    public function createUser($email, $password, $fullName) {
        $users = $this->readData($this->dataFile);
        
        $userId = count($users) > 0 ? max(array_column($users, 'id')) + 1 : 1;
        
        $user = [
            'id' => $userId,
            'email' => $email,
            'password' => password_hash($password, PASSWORD_BCRYPT),
            'full_name' => $fullName,
            'created_at' => date('Y-m-d H:i:s')
        ];
        
        $users[] = $user;
        $this->writeData($this->dataFile, $users);
        
        $this->createProfile($userId);
        
        return $user;
    }
    
    public function createProfile($userId) {
        $profiles = $this->readData($this->profilesFile);
        
        $profileId = count($profiles) > 0 ? max(array_column($profiles, 'id')) + 1 : 1;
        
        $profile = [
            'id' => $profileId,
            'user_id' => $userId,
            'phone' => null,
            'id_number' => null,
            'profile_picture' => null,
            'preferred_location' => null,
            'preferred_program_1' => null,
            'preferred_program_2' => null,
            'preferred_program_3' => null
        ];
        
        $profiles[] = $profile;
        $this->writeData($this->profilesFile, $profiles);
        
        return $profile;
    }
    
    public function getProfileByUserId($userId) {
        $profiles = $this->readData($this->profilesFile);
        foreach ($profiles as $profile) {
            if ($profile['user_id'] == $userId) {
                return $profile;
            }
        }
        return null;
    }
    
    public function updateProfile($userId, $data) {
        $profiles = $this->readData($this->profilesFile);
        
        foreach ($profiles as &$profile) {
            if ($profile['user_id'] == $userId) {
                $profile = array_merge($profile, $data);
                $this->writeData($this->profilesFile, $profiles);
                return $profile;
            }
        }
        
        return null;
    }
    
    public function getApplicationsByUserId($userId) {
        $applications = $this->readData($this->applicationsFile);
        $userApps = [];
        
        foreach ($applications as $app) {
            if ($app['user_id'] == $userId) {
                $userApps[] = $app;
            }
        }
        
        return $userApps;
    }
    
    public function createApplication($userId, $university, $program, $status = 'In Review') {
        $applications = $this->readData($this->applicationsFile);
        
        $appId = count($applications) > 0 ? max(array_column($applications, 'id')) + 1 : 1;
        
        $application = [
            'id' => $appId,
            'user_id' => $userId,
            'university' => $university,
            'program' => $program,
            'status' => $status,
            'date_submitted' => date('Y-m-d H:i:s'),
            'feedback' => null
        ];
        
        $applications[] = $application;
        $this->writeData($this->applicationsFile, $applications);
        
        return $application;
    }
    
    public function getDocumentsByUserId($userId) {
        $documents = $this->readData($this->documentsFile);
        $userDocs = [];
        
        foreach ($documents as $doc) {
            if ($doc['user_id'] == $userId) {
                $userDocs[] = $doc;
            }
        }
        
        return $userDocs;
    }
    
    public function createDocument($userId, $name, $type, $filePath = null) {
        $documents = $this->readData($this->documentsFile);
        
        $docId = count($documents) > 0 ? max(array_column($documents, 'id')) + 1 : 1;
        
        $document = [
            'id' => $docId,
            'user_id' => $userId,
            'name' => $name,
            'type' => $type,
            'date_uploaded' => date('Y-m-d H:i:s'),
            'file_path' => $filePath
        ];
        
        $documents[] = $document;
        $this->writeData($this->documentsFile, $documents);
        
        return $document;
    }
    
    public function deleteDocument($id, $userId) {
        $documents = $this->readData($this->documentsFile);
        $updated = [];
        $deleted = false;
        
        foreach ($documents as $doc) {
            if ($doc['id'] == $id && $doc['user_id'] == $userId) {
                $deleted = true;
                continue;
            }
            $updated[] = $doc;
        }
        
        if ($deleted) {
            $this->writeData($this->documentsFile, $updated);
        }
        
        return $deleted;
    }
    
    public function getSubjectsByProfileId($profileId) {
        return [];
    }
    
    public function createSubject($profileId, $period, $name, $grade) {
        return ['id' => 1, 'profile_id' => $profileId, 'period' => $period, 'name' => $name, 'grade' => $grade];
    }
}
