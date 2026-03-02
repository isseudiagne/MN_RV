<?php
// Test de connexion à la base de données
ob_start();

header('Content-Type: application/json; charset=UTF-8');

$results = [
    'database' => [],
    'tables' => [],
    'php_info' => []
];

// 1. Test de configuration
$results['php_info']['php_version'] = phpversion();
$results['php_info']['os'] = php_uname();

// 2. Test de connexion à la BD
$host = 'localhost';
$dbname = 'clinic_appointments';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host", $username, $password);
    $results['database']['connection'] = 'Succès';
    
    // Vérifier si la base existe
    $stmt = $pdo->query("SHOW DATABASES LIKE '$dbname'");
    $db_exists = $stmt->rowCount() > 0;
    
    if ($db_exists) {
        $results['database']['name'] = "$dbname (existe)";
        
        // Changer de base
        $pdo->selectDB($dbname);
        
        // Lister les tables
        $stmt = $pdo->query("SHOW TABLES");
        $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
        
        $results['tables']['count'] = count($tables);
        $results['tables']['list'] = $tables;
        
        // Vérifier chaque table importante
        foreach (['appointments', 'doctors', 'admin_users'] as $table) {
            if (in_array($table, $tables)) {
                $stmt = $pdo->query("SELECT COUNT(*) FROM $table");
                $count = $stmt->fetchColumn();
                $results['tables'][$table] = "$count enregistrements";
            } else {
                $results['tables'][$table] = "TABLE MANQUANTE ❌";
            }
        }
    } else {
        $results['database']['name'] = "$dbname (N'EXISTE PAS) ❌";
    }
    
} catch (PDOException $e) {
    $results['database']['connection'] = 'ERREUR: ' . $e->getMessage();
} catch (Exception $e) {
    $results['database']['error'] = $e->getMessage();
}

// 3. Test des fichiers importants
$important_files = [
    'config.php',
    'index.php',
    'admin.php',
    'process_appointment.php',
    'api_admin.php',
    'script.js',
    'styles.css'
];

$results['files'] = [];
foreach ($important_files as $file) {
    $path = __DIR__ . '/' . $file;
    $results['files'][$file] = file_exists($path) ? 'OK' : 'MANQUANT ❌';
}

ob_clean();
echo json_encode($results, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
?>
