<?php
// Configuration de la base de données
$host = 'localhost';
$dbname = 'clinic_appointments';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    // Ne pas afficher d'erreur HTML directement (empêche les réponses JSON propres).
    // Enregistrer l'erreur dans le log et définir $pdo à null pour que les scripts
    // consommateurs puissent renvoyer un message JSON approprié.
    error_log("Erreur de connexion à la base de données: " . $e->getMessage());
    $pdo = null;
}
?>
