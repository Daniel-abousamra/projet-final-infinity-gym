<?php
class Gym {
    private $pdo;

    public function __construct() {
        $this->pdo = Database::connect();
    }

    private function columnExists($column) {
        $stmt = $this->pdo->prepare("
            SELECT COUNT(*)
            FROM INFORMATION_SCHEMA.COLUMNS
            WHERE TABLE_SCHEMA = DATABASE()
              AND TABLE_NAME = 'users'
              AND COLUMN_NAME = :column
        ");
        $stmt->execute([':column' => $column]);
        return (int)$stmt->fetchColumn() > 0;
    }



    private function ensureCoachTables() {
        $this->pdo->exec("CREATE TABLE IF NOT EXISTS coaches (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(120) NOT NULL,
            specialty VARCHAR(160) NOT NULL,
            experience VARCHAR(80) NOT NULL,
            description TEXT NOT NULL,
            image VARCHAR(255) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

        $this->pdo->exec("CREATE TABLE IF NOT EXISTS user_coaches (
            user_id INT NOT NULL PRIMARY KEY,
            coach_id INT NOT NULL,
            selected_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            UNIQUE KEY unique_user_coach (user_id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

        $coaches = [
            1 => ['Camille Laurent', 'Strength & Body Toning', '7 years experience', 'Specialized in strength training, body shaping and safe beginner programs.', 'assets/img/coaches/maya.svg'],
            2 => ['Thomas Janssens', 'Cardio & Fat Loss', '9 years experience', 'Focused on endurance, weight loss plans and high-energy functional workouts.', 'assets/img/coaches/karim.svg'],
            3 => ['Laura Peeters', 'Yoga, Mobility & Wellness', '6 years experience', 'Helps members improve flexibility, posture, breathing and recovery.', 'assets/img/coaches/lina.svg']
        ];

        $stmt = $this->pdo->prepare('
            INSERT INTO coaches (id, name, specialty, experience, description, image)
            VALUES (:id, :name, :specialty, :experience, :description, :image)
            ON DUPLICATE KEY UPDATE
                name = VALUES(name),
                specialty = VALUES(specialty),
                experience = VALUES(experience),
                description = VALUES(description),
                image = VALUES(image)
        ');
        foreach ($coaches as $id => $coach) {
            $stmt->execute([
                ':id' => $id,
                ':name' => $coach[0],
                ':specialty' => $coach[1],
                ':experience' => $coach[2],
                ':description' => $coach[3],
                ':image' => $coach[4]
            ]);
        }
    }

    private function userId($email) {
        $email = strtolower($email);
        if ($this->columnExists('email') && $this->columnExists('username')) {
            $stmt = $this->pdo->prepare('SELECT id FROM users WHERE email = :email OR username = :username LIMIT 1');
        } else {
            $stmt = $this->pdo->prepare('SELECT id FROM users WHERE email = :email LIMIT 1');
        }
        if ($this->columnExists('email') && $this->columnExists('username')) {
            $stmt->execute([':email' => $email, ':username' => $email]);
        } else {
            $stmt->execute([':email' => $email]);
        }
        $user = $stmt->fetch();
        return $user ? (int)$user['id'] : null;
    }

    public function choosePlan($email, $plan) {
        $allowed = ['Basic', 'Standard', 'Premium'];
        if (!in_array($plan, $allowed, true)) { return false; }
        $userId = $this->userId($email);
        if (!$userId) { return false; }
        $stmt = $this->pdo->prepare('INSERT INTO user_memberships (user_id, plan_name) VALUES (:user_id, :plan_name) ON DUPLICATE KEY UPDATE plan_name = VALUES(plan_name), selected_at = CURRENT_TIMESTAMP');
        return $stmt->execute([':user_id' => $userId, ':plan_name' => $plan]);
    }

    public function getPlan($email) {
        $userId = $this->userId($email);
        if (!$userId) { return null; }
        $stmt = $this->pdo->prepare('SELECT plan_name, selected_at FROM user_memberships WHERE user_id = :user_id LIMIT 1');
        $stmt->execute([':user_id' => $userId]);
        return $stmt->fetch();
    }

    public function bookClass($email, $className) {
        $allowed = ['Strength Training', 'Cardio Burn', 'Yoga Stretch'];
        if (!in_array($className, $allowed, true)) { return false; }
        $userId = $this->userId($email);
        if (!$userId) { return false; }
        $stmt = $this->pdo->prepare('INSERT INTO class_bookings (user_id, class_name) VALUES (:user_id, :class_name)');
        return $stmt->execute([':user_id' => $userId, ':class_name' => $className]);
    }

    public function getBookings($email) {
        $userId = $this->userId($email);
        if (!$userId) { return []; }
        $stmt = $this->pdo->prepare('SELECT class_name, booked_at FROM class_bookings WHERE user_id = :user_id ORDER BY booked_at DESC');
        $stmt->execute([':user_id' => $userId]);
        return $stmt->fetchAll();
    }



    public function getCoaches() {
        $this->ensureCoachTables();
        $stmt = $this->pdo->query('SELECT id, name, specialty, experience, description, image FROM coaches ORDER BY id ASC');
        return $stmt->fetchAll();
    }

    public function selectCoach($email, $coachId) {
        $this->ensureCoachTables();
        $coachId = (int)$coachId;
        if ($coachId <= 0) { return false; }
        $userId = $this->userId($email);
        if (!$userId) { return false; }
        $check = $this->pdo->prepare('SELECT id FROM coaches WHERE id = :id LIMIT 1');
        $check->execute([':id' => $coachId]);
        if (!$check->fetch()) { return false; }
        $stmt = $this->pdo->prepare('INSERT INTO user_coaches (user_id, coach_id) VALUES (:user_id, :coach_id) ON DUPLICATE KEY UPDATE coach_id = VALUES(coach_id), selected_at = CURRENT_TIMESTAMP');
        return $stmt->execute([':user_id' => $userId, ':coach_id' => $coachId]);
    }

    public function getSelectedCoach($email) {
        $this->ensureCoachTables();
        $userId = $this->userId($email);
        if (!$userId) { return null; }
        $stmt = $this->pdo->prepare('SELECT c.id, c.name, c.specialty, c.experience, c.description, c.image, uc.selected_at
            FROM user_coaches uc
            INNER JOIN coaches c ON c.id = uc.coach_id
            WHERE uc.user_id = :user_id
            LIMIT 1');
        $stmt->execute([':user_id' => $userId]);
        return $stmt->fetch();
    }

    public function addProgress($email, $note) {
        $note = trim($note);
        if ($note === '') { return false; }
        $userId = $this->userId($email);
        if (!$userId) { return false; }
        $stmt = $this->pdo->prepare('INSERT INTO progress_notes (user_id, note) VALUES (:user_id, :note)');
        return $stmt->execute([':user_id' => $userId, ':note' => $note]);
    }

    public function getProgress($email) {
        $userId = $this->userId($email);
        if (!$userId) { return []; }
        $stmt = $this->pdo->prepare('SELECT note, created_at FROM progress_notes WHERE user_id = :user_id ORDER BY created_at DESC');
        $stmt->execute([':user_id' => $userId]);
        return $stmt->fetchAll();
    }
}
