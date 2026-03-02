<?php
// Vérification de la session - redirection si pas authentifié
session_start();
if (!isset($_SESSION['admin']) || $_SESSION['admin'] !== true) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administration - Clinique Médicale</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="admin-container">
        <header class="admin-header">
            <h1>🏥 Administration Dalal DJAMM</h1>
            <div class="admin-nav">
                <a href="index.php" class="btn-link">Retour à l'accueil</a>
                <a href="#" onclick="logout()" class="btn-link" style="background-color: #dc2626; border-color: #dc2626;">Déconnexion</a>
            </div>
        </header>

        <main class="admin-main">
            <div class="admin-sidebar">
                <nav class="admin-menu">
                    <ul>
                        <li><a href="#dashboard" class="menu-link active" data-tab="dashboard">Tableau de bord</a></li>
                        <li><a href="#appointments" class="menu-link" data-tab="appointments">Rendez-vous</a></li>
                        <li><a href="#doctors" class="menu-link" data-tab="doctors">Médecins</a></li>
                        <li><a href="#statistics" class="menu-link" data-tab="statistics">Statistiques</a></li>
                    </ul>
                </nav>
            </div>

            <div class="admin-content">
                <!-- Tableau de bord -->
                <div id="dashboard" class="admin-tab active">
                    <h2>Tableau de Bord</h2>
                    <div class="stats-grid">
                        <div class="stat-card">
                            <h3>Rendez-vous Total</h3>
                            <p class="stat-number" id="totalAppointments">0</p>
                        </div>
                        <div class="stat-card">
                            <h3>En Attente</h3>
                            <p class="stat-number" id="pendingAppointments">0</p>
                        </div>
                        <div class="stat-card">
                            <h3>Confirmés</h3>
                            <p class="stat-number" id="confirmedAppointments">0</p>
                        </div>
                        <div class="stat-card">
                            <h3>Annulés</h3>
                            <p class="stat-number" id="cancelledAppointments">0</p>
                        </div>
                    </div>

                    <div class="recent-appointments">
                        <h3>Rendez-vous Récents</h3>
                        <table>
                            <thead>
                                <tr>
                                    <th>Patient</th>
                                    <th>Spécialité</th>
                                    <th>Date</th>
                                    <th>Heure</th>
                                    <th>Statut</th>
                                </tr>
                            </thead>
                            <tbody id="recentAppointmentsTable">
                                <tr><td colspan="5" class="text-center">Chargement...</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Gestion des rendez-vous -->
                <div id="appointments" class="admin-tab">
                    <h2>Gestion des Rendez-vous</h2>
                    
                    <div class="filter-section">
                        <input type="text" id="searchAppointment" placeholder="Rechercher par nom, email...">
                        <select id="filterStatus">
                            <option value="">Tous les statuts</option>
                            <option value="En attente">En attente</option>
                            <option value="Confirmé">Confirmé</option>
                            <option value="Complété">Complété</option>
                            <option value="Annulé">Annulé</option>
                        </select>
                    </div>

                    <div class="table-responsive">
                        <table>
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Patient</th>
                                    <th>Email</th>
                                    <th>Téléphone</th>
                                    <th>Spécialité</th>
                                    <th>Médecin</th>
                                    <th>Date</th>
                                    <th>Heure</th>
                                    <th>Statut</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="appointmentsTable">
                                <tr><td colspan="10" class="text-center">Chargement...</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Gestion des médecins -->
                <div id="doctors" class="admin-tab">
                    <h2>Gestion des Médecins</h2>
                    
                    <button class="btn btn-primary" onclick="openDoctorModal()">Ajouter un Médecin</button>

                    <table style="margin-top: 20px;">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nom</th>
                                <th>Spécialité</th>
                                <th>Téléphone</th>
                                <th>Email</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="doctorsTable">
                            <tr><td colspan="6" class="text-center">Chargement...</td></tr>
                        </tbody>
                    </table>
                </div>

                <!-- Statistiques -->
                <div id="statistics" class="admin-tab">
                    <h2>Statistiques</h2>
                    
                    <div class="stats-grid">
                        <div class="stat-card">
                            <h3>Cardiologie</h3>
                            <p class="stat-number" id="cardiologyCount">0</p>
                        </div>
                        <div class="stat-card">
                            <h3>Pédiatrie</h3>
                            <p class="stat-number" id="pediatricsCount">0</p>
                        </div>
                    </div>

                    <div class="chart-container">
                        <h3>Rendez-vous par Mois</h3>
                        <canvas id="appointmentChart"></canvas>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- Modal pour éditer/détails rendez-vous -->
    <div id="appointmentModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal()">&times;</span>
            <h2>Détails du Rendez-vous</h2>
            <form id="appointmentEditForm">
                <input type="hidden" id="appointmentId">
                
                <div class="form-group">
                    <label>Nom du Patient:</label>
                    <p id="modalPatientName"></p>
                </div>

                <div class="form-group">
                    <label>Email:</label>
                    <p id="modalPatientEmail"></p>
                </div>

                <div class="form-group">
                    <label>Téléphone:</label>
                    <p id="modalPatientPhone"></p>
                </div>

                <div class="form-group">
                    <label>Âge:</label>
                    <p id="modalPatientAge"></p>
                </div>

                <div class="form-group">
                    <label>Motif de la consultation:</label>
                    <p id="modalReason"></p>
                </div>

                <div class="form-group">
                    <label for="modalStatus">Statut *</label>
                    <select id="modalStatus" name="status" required>
                        <option value="En attente">En attente</option>
                        <option value="Confirmé">Confirmé</option>
                        <option value="Complété">Complété</option>
                        <option value="Annulé">Annulé</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="modalNotes">Notes supplémentaires</label>
                    <textarea id="modalNotes" name="notes" rows="3"></textarea>
                </div>

                <div class="modal-actions">
                    <button type="submit" class="btn btn-primary">Mettre à jour</button>
                    <button type="button" class="btn btn-danger" onclick="deleteAppointment()">Supprimer</button>
                    <button type="button" class="btn btn-secondary" onclick="closeModal()">Fermer</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal pour ajouter/modifier médecin -->
    <div id="doctorModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeDoctorModal()">&times;</span>
            <h2>Gérer un Médecin</h2>
            <form id="doctorForm">
                <input type="hidden" id="doctorId">
                
                <div class="form-group">
                    <label for="doctorName">Nom *</label>
                    <input type="text" id="doctorName" name="name" required>
                </div>

                <div class="form-group">
                    <label for="doctorSpecialty">Spécialité *</label>
                    <select id="doctorSpecialty" name="specialty" required>
                        <option value="">-- Sélectionner --</option>
                        <option value="Cardiologie">Cardiologie</option>
                        <option value="Pédiatrie">Pédiatrie</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="doctorPhone">Téléphone *</label>
                    <input type="tel" id="doctorPhone" name="phone" required>
                </div>

                <div class="form-group">
                    <label for="doctorEmail">Email *</label>
                    <input type="email" id="doctorEmail" name="email" required>
                </div>

                <div class="modal-actions">
                    <button type="submit" class="btn btn-primary">Enregistrer</button>
                    <button type="button" class="btn btn-secondary" onclick="closeDoctorModal()">Annuler</button>
                </div>
            </form>
        </div>
    </div>

    <script src="admin.js"></script>
</body>
</html>
