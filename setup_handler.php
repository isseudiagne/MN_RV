<?php
require_once 'config.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $action = $_GET['action'] ?? '';

    if ($action === 'checkDatabase') {
        checkDatabase();
    } else {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Action invalide']);
    }
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'createAdmin') {
        createAdminUser();
    } else {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Action invalide']);
    }
}

// ==================== CHECK DATABASE ====================
function checkDatabase() {
    global $pdo;
    try {
        $tables = [];
        
        // Check appointments table
        try {
            $result = $pdo->query("SELECT COUNT(*) FROM appointments");
            $tables[] = 'appointments ✓';
        } catch (Exception $e) {
            $tables[] = 'appointments ✗';
        }

        // Check doctors table
        try {
            $result = $pdo->query("SELECT COUNT(*) FROM doctors");
            $tables[] = 'doctors ✓';
        } catch (Exception $e) {
            $tables[] = 'doctors ✗';
        }

        // Check admin_users table
        try {
            $result = $pdo->query("SELECT COUNT(*) FROM admin_users");
            $tables[] = 'admin_users ✓';
        } catch (Exception $e) {
            // Table doesn't exist, create it
            try {
                createAdminUsersTable($pdo);
                $tables[] = 'admin_users ✓ (créée)';
            } catch (Exception $e2) {
                $tables[] = 'admin_users ✗ (impossible à créer)';
            }
        }

        echo json_encode([
            'success' => true,
            'tables' => $tables
        ]);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Erreur: ' . $e->getMessage()
        ]);
    }
}

// ==================== CREATE ADMIN USER ====================
function createAdminUser() {
    global $pdo;
    try {
        $username = $_POST['username'] ?? '';
        $password = $_POST['password'] ?? '';

        // Validation
        if (empty($username) || empty($password)) {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'message' => 'Tous les champs sont obligatoires'
            ]);
            return;
        }

        if (strlen($password) < 6) {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'message' => 'Le mot de passe doit avoir au moins 6 caractères'
            ]);
            return;
        }

        // Create table if it doesn't exist
        createAdminUsersTable($pdo);

        // Check if user already exists
        $sql = "SELECT id FROM admin_users WHERE username = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$username]);

        if ($stmt->fetch()) {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'message' => 'Cet utilisateur existe déjà'
            ]);
            return;
        }

        // Hash password
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // Insert new admin user
        $sql = "INSERT INTO admin_users (username, password, created_at) VALUES (?, ?, NOW())";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$username, $hashedPassword]);

        echo json_encode([
            'success' => true,
            'message' => 'Compte administrateur créé avec succès!'
        ]);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Erreur: ' . $e->getMessage()
        ]);
    }
}

// ==================== CREATE ADMIN USERS TABLE ====================
function createAdminUsersTable($pdo) {
    $sql = "CREATE TABLE IF NOT EXISTS admin_users (
        id INT PRIMARY KEY AUTO_INCREMENT,
        username VARCHAR(100) UNIQUE NOT NULL,
        password VARCHAR(255) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

    $pdo->exec($sql);
}
?>
