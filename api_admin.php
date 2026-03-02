<?php
require_once 'config.php';
header('Content-Type: application/json');

// Vérification de l'accès administrateur
session_start();
if (!isset($_SESSION['admin']) || $_SESSION['admin'] !== true) {
    http_response_code(401);
    die(json_encode(['success' => false, 'message' => 'Non autorisé. Veuillez vous connecter.']));
}

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $action = $_GET['action'] ?? '';

    switch($action) {
        case 'getStatistics':
            getStatistics();
            break;
        case 'getRecentAppointments':
            getRecentAppointments();
            break;
        case 'getAppointments':
            getAppointments();
            break;
        case 'getAppointmentDetail':
            getAppointmentDetail();
            break;
        case 'getDoctors':
            getDoctors();
            break;
        case 'getDoctorDetail':
            getDoctorDetail();
            break;
        default:
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Action invalide']);
    }
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    switch($action) {
        case 'updateAppointment':
            updateAppointment();
            break;
        case 'deleteAppointment':
            deleteAppointment();
            break;
        case 'saveDoctor':
            saveDoctor();
            break;
        case 'deleteDoctor':
            deleteDoctor();
            break;
        default:
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Action invalide']);
    }
}

// ==================== GET STATISTICS ====================
function getStatistics() {
    global $pdo;
    try {
        $total = $pdo->query("SELECT COUNT(*) as count FROM appointments")->fetch()['count'];
        $pending = $pdo->query("SELECT COUNT(*) as count FROM appointments WHERE status = 'En attente'")->fetch()['count'];
        $confirmed = $pdo->query("SELECT COUNT(*) as count FROM appointments WHERE status = 'Confirmé'")->fetch()['count'];
        $cancelled = $pdo->query("SELECT COUNT(*) as count FROM appointments WHERE status = 'Annulé'")->fetch()['count'];
        $cardiology = $pdo->query("SELECT COUNT(*) as count FROM appointments WHERE specialty = 'Cardiologie'")->fetch()['count'];
        $pediatrics = $pdo->query("SELECT COUNT(*) as count FROM appointments WHERE specialty = 'Pédiatrie'")->fetch()['count'];

        echo json_encode([
            'success' => true,
            'total' => $total,
            'pending' => $pending,
            'confirmed' => $confirmed,
            'cancelled' => $cancelled,
            'cardiology' => $cardiology,
            'pediatrics' => $pediatrics
        ]);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
}

// ==================== GET RECENT APPOINTMENTS ====================
function getRecentAppointments() {
    global $pdo;
    try {
        $limit = $_GET['limit'] ?? 10;
        $sql = "SELECT * FROM appointments ORDER BY created_at DESC LIMIT ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$limit]);
        $appointments = $stmt->fetchAll(PDO::FETCH_ASSOC);

        echo json_encode([
            'success' => true,
            'appointments' => $appointments
        ]);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
}

// ==================== GET ALL APPOINTMENTS ====================
function getAppointments() {
    global $pdo;
    try {
        $search = $_GET['search'] ?? '';
        $status = $_GET['status'] ?? '';

        $sql = "SELECT * FROM appointments WHERE 1=1";
        $params = [];

        if (!empty($search)) {
            $sql .= " AND (first_name LIKE ? OR last_name LIKE ? OR email LIKE ?)";
            $searchTerm = '%' . $search . '%';
            $params[] = $searchTerm;
            $params[] = $searchTerm;
            $params[] = $searchTerm;
        }

        if (!empty($status)) {
            $sql .= " AND status = ?";
            $params[] = $status;
        }

        $sql .= " ORDER BY appointment_date DESC";

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $appointments = $stmt->fetchAll(PDO::FETCH_ASSOC);

        echo json_encode([
            'success' => true,
            'appointments' => $appointments
        ]);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
}

// ==================== GET APPOINTMENT DETAIL ====================
function getAppointmentDetail() {
    global $pdo;
    try {
        $id = $_GET['id'] ?? 0;
        $sql = "SELECT * FROM appointments WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id]);
        $appointment = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$appointment) {
            http_response_code(404);
            echo json_encode(['success' => false, 'message' => 'Rendez-vous non trouvé']);
            return;
        }

        echo json_encode([
            'success' => true,
            'appointment' => $appointment
        ]);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
}

// ==================== UPDATE APPOINTMENT ====================
function updateAppointment() {
    global $pdo;
    try {
        $id = $_POST['id'] ?? 0;
        $status = $_POST['status'] ?? '';
        $notes = $_POST['notes'] ?? '';

        $sql = "UPDATE appointments SET status = ?, notes = ? WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$status, $notes, $id]);

        echo json_encode([
            'success' => true,
            'message' => 'Rendez-vous mis à jour avec succès'
        ]);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
}

// ==================== DELETE APPOINTMENT ====================
function deleteAppointment() {
    global $pdo;
    try {
        $id = $_POST['id'] ?? 0;
        $sql = "DELETE FROM appointments WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id]);

        echo json_encode([
            'success' => true,
            'message' => 'Rendez-vous supprimé avec succès'
        ]);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
}

// ==================== GET ALL DOCTORS ====================
function getDoctors() {
    global $pdo;
    try {
        $sql = "SELECT * FROM doctors ORDER BY name";
        $stmt = $pdo->prepare($sql);
        $stmt->execute();
        $doctors = $stmt->fetchAll(PDO::FETCH_ASSOC);

        echo json_encode([
            'success' => true,
            'doctors' => $doctors
        ]);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
}

// ==================== GET DOCTOR DETAIL ====================
function getDoctorDetail() {
    global $pdo;
    try {
        $id = $_GET['id'] ?? 0;
        $sql = "SELECT * FROM doctors WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id]);
        $doctor = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$doctor) {
            http_response_code(404);
            echo json_encode(['success' => false, 'message' => 'Médecin non trouvé']);
            return;
        }

        echo json_encode([
            'success' => true,
            'doctor' => $doctor
        ]);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
}

// ==================== SAVE DOCTOR ====================
function saveDoctor() {
    global $pdo;
    try {
        $id = $_POST['id'] ?? '';
        $name = $_POST['name'] ?? '';
        $specialty = $_POST['specialty'] ?? '';
        $phone = $_POST['phone'] ?? '';
        $email = $_POST['email'] ?? '';

        // Validation
        if (empty($name) || empty($specialty) || empty($phone) || empty($email)) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Tous les champs sont obligatoires']);
            return;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Email invalide']);
            return;
        }

        if (empty($id)) {
            // Insert new doctor
            $sql = "INSERT INTO doctors (name, specialty, phone, email, created_at) VALUES (?, ?, ?, ?, NOW())";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$name, $specialty, $phone, $email]);
            $message = 'Médecin ajouté avec succès';
        } else {
            // Update existing doctor
            $sql = "UPDATE doctors SET name = ?, specialty = ?, phone = ?, email = ? WHERE id = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$name, $specialty, $phone, $email, $id]);
            $message = 'Médecin mis à jour avec succès';
        }

        echo json_encode([
            'success' => true,
            'message' => $message
        ]);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
}

// ==================== DELETE DOCTOR ====================
function deleteDoctor() {
    global $pdo;
    try {
        $id = $_POST['id'] ?? 0;
        $sql = "DELETE FROM doctors WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id]);

        echo json_encode([
            'success' => true,
            'message' => 'Médecin supprimé avec succès'
        ]);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
}
?>
