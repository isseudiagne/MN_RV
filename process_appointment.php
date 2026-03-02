<?php
// Démarrer le buffering d'output AVANT tout include pour capturer les erreurs PHP
ob_start();

require_once 'config.php';

// Nettoyer tout contenu non-JSON avant de retourner une réponse
ob_clean();

// S'assurer que SEUL du JSON est envoyé
header('Content-Type: application/json; charset=UTF-8');
header('X-Content-Type-Options: nosniff');

// Vérifier la connexion DB
if (!isset($pdo) || $pdo === null) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => "Connexion à la base de données indisponible. Veuillez contacter l'administrateur."
    ]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Récupérer les données du formulaire
        $firstName = trim($_POST['firstName'] ?? '');
        $lastName = trim($_POST['lastName'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $age = intval($_POST['age'] ?? 0);
        $gender = trim($_POST['gender'] ?? '');
        $specialty = trim($_POST['specialty'] ?? '');
        $doctor = trim($_POST['doctor'] ?? '');
        $appointmentDate = trim($_POST['appointmentDate'] ?? '');
        $appointmentTime = trim($_POST['appointmentTime'] ?? '');
        $reason = trim($_POST['reason'] ?? '');
        $notes = trim($_POST['notes'] ?? '');

        // Validation
        $errors = [];

        if (empty($firstName)) $errors['firstName'] = 'Le prénom est obligatoire';
        if (empty($lastName)) $errors['lastName'] = 'Le nom est obligatoire';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Email invalide';
        if (!preg_match('/^\+?[0-9\s\-\.]{9,}$/', $phone)) $errors['phone'] = 'Téléphone invalide';
        if ($age < 0 || $age > 150) $errors['age'] = 'Âge invalide';
        if (empty($gender)) $errors['gender'] = 'Le genre est obligatoire';
        if (empty($specialty)) $errors['specialty'] = 'La spécialité est obligatoire';
        if (empty($doctor)) $errors['doctor'] = 'Le médecin est obligatoire';
        if (empty($appointmentDate)) $errors['appointmentDate'] = 'La date est obligatoire';
        if (strtotime($appointmentDate) < strtotime('today')) {
            $errors['appointmentDate'] = 'La date doit être à l\'avenir';
        }
        if (empty($appointmentTime)) $errors['appointmentTime'] = 'L\'heure est obligatoire';
        if (empty($reason)) $errors['reason'] = 'Le motif est obligatoire';

        if (!empty($errors)) {
            http_response_code(400);
            echo json_encode(['success' => false, 'errors' => $errors]);
            exit;
        }

        // Insérer le rendez-vous dans la base de données
        $sql = "INSERT INTO appointments (
                    first_name, last_name, email, phone, age, gender, 
                    specialty, doctor, appointment_date, appointment_time, 
                    reason, notes, status, created_at
                ) VALUES (
                    :firstName, :lastName, :email, :phone, :age, :gender,
                    :specialty, :doctor, :appointmentDate, :appointmentTime,
                    :reason, :notes, 'En attente', NOW()
                )";

        $stmt = $pdo->prepare($sql);
        $result = $stmt->execute([
            ':firstName' => $firstName,
            ':lastName' => $lastName,
            ':email' => $email,
            ':phone' => $phone,
            ':age' => $age,
            ':gender' => $gender,
            ':specialty' => $specialty,
            ':doctor' => $doctor,
            ':appointmentDate' => $appointmentDate,
            ':appointmentTime' => $appointmentTime,
            ':reason' => $reason,
            ':notes' => $notes
        ]);

        if (!$result) {
            throw new Exception('Impossible d\'enregistrer le rendez-vous');
        }

        // Envoyer un email de confirmation (optionnel - ne pas breaking si échoue)
        @mail($email, 
            "Confirmation de votre rendez-vous",
            "Bonjour $firstName $lastName,\n\nVotre rendez-vous a été réservé avec succès!\n\nDétails:\n- Spécialité: $specialty\n- Médecin: $doctor\n- Date: " . date('d/m/Y', strtotime($appointmentDate)) . "\n- Heure: $appointmentTime\n\nCordialement,\nClinic Médicale",
            "From: contact@clinique.com\r\nContent-Type: text/plain; charset=UTF-8\r\n"
        );

        http_response_code(200);
        echo json_encode([
            'success' => true,
            'message' => 'Rendez-vous réservé avec succès! Un email de confirmation a été envoyé.'
        ]);
        exit;

    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Erreur: ' . $e->getMessage()
        ]);
        exit;
    }
} elseif ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['action'])) {
    try {
        // Récupérer les médecins par spécialité
        if ($_GET['action'] === 'getDoctors') {
            $specialty = $_GET['specialty'] ?? '';
            
            $doctors = [
                'Cardiologie' => ['Dr. Jean Dupont', 'Dr. Marie Lefebvre', 'Dr. Pierre Martin'],
                'Pédiatrie' => ['Dr. Sophie Bernard', 'Dr. Luc Rousseau', 'Dr. Emma Dubois']
            ];

            if (isset($doctors[$specialty])) {
                echo json_encode(['success' => true, 'doctors' => $doctors[$specialty]]);
            } else {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'Spécialité invalide']);
            }
        }
        exit;
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        exit;
    }
} else {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Méthode non autorisée']);
    exit;
}
?>
