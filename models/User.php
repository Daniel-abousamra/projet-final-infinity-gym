<?php
class User {
    private $pdo;

    public function __construct() {
        $this->pdo = Database::connect();
        $this->upgradeUsersTableIfNeeded();
    }

    private function columnExists($column) {
        // MariaDB can fail when placeholders are used inside SHOW ... LIKE.
        // Use INFORMATION_SCHEMA instead so it works reliably in XAMPP/MariaDB.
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

    private function upgradeUsersTableIfNeeded() {
        $this->pdo->exec("CREATE TABLE IF NOT EXISTS users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            first_name VARCHAR(100) NULL,
            last_name VARCHAR(100) NULL,
            email VARCHAR(190) NULL,
            phone VARCHAR(30) NULL,
            username VARCHAR(190) NULL,
            password VARCHAR(255) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            UNIQUE KEY unique_email (email),
            UNIQUE KEY unique_username (username)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

        if (!$this->columnExists('first_name')) {
            $this->pdo->exec("ALTER TABLE users ADD first_name VARCHAR(100) NULL");
        }
        if (!$this->columnExists('last_name')) {
            $this->pdo->exec("ALTER TABLE users ADD last_name VARCHAR(100) NULL");
        }
        if (!$this->columnExists('email')) {
            $this->pdo->exec("ALTER TABLE users ADD email VARCHAR(190) NULL");
        }
        if (!$this->columnExists('phone')) {
            $this->pdo->exec("ALTER TABLE users ADD phone VARCHAR(30) NULL");
        }
        if (!$this->columnExists('username')) {
            // Kept for compatibility with the original project.
            $this->pdo->exec("ALTER TABLE users ADD username VARCHAR(190) NULL");
        }

        // Move old username-as-email accounts into email when possible.
        $this->pdo->exec("UPDATE users SET email = username WHERE (email IS NULL OR email = '') AND username LIKE '%@%'");

        // Try to add indexes, but do not crash if they already exist.
        try { $this->pdo->exec("ALTER TABLE users ADD UNIQUE KEY unique_email (email)"); } catch (Exception $e) {}
        try { $this->pdo->exec("ALTER TABLE users ADD UNIQUE KEY unique_username (username)"); } catch (Exception $e) {}
    }

    public function create($firstName, $lastName, $email, $phone, $password) {
        $firstName = trim($firstName);
        $lastName = trim($lastName);
        $email = strtolower(trim($email));
        $phone = trim($phone);
        $hash = password_hash($password, PASSWORD_DEFAULT);

        $existing = $this->findByEmail($email);
        if ($existing) {
            throw new Exception('This email is already registered. Please login instead.');
        }

        $stmt = $this->pdo->prepare("INSERT INTO users (first_name, last_name, email, phone, username, password)
            VALUES (:first_name, :last_name, :email, :phone, :username, :password)");
        $stmt->execute([
            ':first_name' => $firstName,
            ':last_name' => $lastName,
            ':email' => $email,
            ':phone' => $phone !== '' ? $phone : null,
            ':username' => $email,
            ':password' => $hash
        ]);

        return $this->findByEmail($email);
    }

    public function findByEmail($email) {
        $email = strtolower(trim($email));
        if ($email === '') { return false; }

        $stmt = $this->pdo->prepare('SELECT * FROM users WHERE email = :email OR username = :username LIMIT 1');
        $stmt->execute([':email' => $email, ':username' => $email]);
        return $stmt->fetch();
    }
}
