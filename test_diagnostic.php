<?php
require_once 'config.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $action = $_GET['action'] ?? '';

    switch($action) {
        case 'testConnection':
            testConnection();
            break;
        case 'testTables':
            testTables();
            break;
        default:
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Action invalide']);
    }
}

function testConnection() {
    global $pdo;
    try {
        $result = $pdo->query('SELECT 1');
        echo json_encode([
            'success' => true,
            'message' => 'Connexion réussie'
        ]);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => $e->getMessage()
        ]);
    }
}

function testTables() {
    global $pdo;
    try {
        $tables = [];

        // Check appointments
        $result = $pdo->query("SELECT COUNT(*) as count FROM appointments");
        if ($result) {
            $tables[] = 'appointments';
        }

        // Check doctors
        $result = $pdo->query("SELECT COUNT(*) as count FROM doctors");
        if ($result) {
            $tables[] = 'doctors';
        }

        // Check admin_users
        try {
            $result = $pdo->query("SELECT COUNT(*) as count FROM admin_users");
            if ($result) {
                $tables[] = 'admin_users';
            }
        } catch (Exception $e) {
            // Table might not exist yet
        }

        echo json_encode([
            'success' => true,
            'tables' => $tables
        ]);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => $e->getMessage()
        ]);
    }
}
?>
