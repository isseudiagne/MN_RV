<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prise de Rendez-vous - Clinique Médicale Dalal DJAMM</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="ISSEUUUUU">
    </div>
    <div class="container">
        <header>
            <h1>🏥 Clinique Médicale Dalal DJAMM</h1>
            <p>Prise de Rendez-vous en Ligne</p>
        </header>

        <main>
            <div class="form-container">
                <h2>Réserver Votre Rendez-vous</h2>
                <form id="appointmentForm" method="POST" action="process_appointment.php">
                    
                    <div class="form-section">
                        <h3>Informations Personnelles</h3>
                        
                        <div class="form-group">
                            <label for="firstName">Prénom *</label>
                            <input type="text" id="firstName" name="firstName" required>
                            <span class="error-message" id="firstNameError"></span>
                        </div>

                        <div class="form-group">
                            <label for="lastName">Nom *</label>
                            <input type="text" id="lastName" name="lastName" required>
                            <span class="error-message" id="lastNameError"></span>
                        </div>

                        <div class="form-group">
                            <label for="email">Email *</label>
                            <input type="email" id="email" name="email" required>
                            <span class="error-message" id="emailError"></span>
                        </div>

                        <div class="form-group">
                            <label for="phone">Téléphone *</label>
                            <input type="tel" id="phone" name="phone" required>
                            <span class="error-message" id="phoneError"></span>
                        </div>

                        <div class="form-group">
                            <label for="age">Âge *</label>
                            <input type="number" id="age" name="age" min="0" max="150" required>
                            <span class="error-message" id="ageError"></span>
                        </div>

                        <div class="form-group">
                            <label for="gender">Genre *</label>
                            <select id="gender" name="gender" required>
                                <option value="">-- Sélectionner --</option>
                                <option value="M">Homme</option>
                                <option value="F">Femme</option>
                                <option value="Autre">Autre</option>
                            </select>
                            <span class="error-message" id="genderError"></span>
                        </div>
                    </div>
                    

                    <div class="form-section">
                        <h3>Informations du Rendez-vous</h3>
                        
                        <div class="form-group">
                            <label for="specialty">Spécialité *</label>
                            <select id="specialty" name="specialty" required>
                                <option value="">-- Sélectionner une spécialité --</option>
                                <option value="Cardiologie">Cardiologie</option>
                                <option value="Pédiatrie">Pédiatrie</option>
                            </select>
                            <span class="error-message" id="specialtyError"></span>
                        </div>

                        <div class="form-group">
                            <label for="doctor">Médecin *</label>
                            <select id="doctor" name="doctor" required>
                                <option value="">-- Sélectionner un médecin --</option>
                            </select>
                            <span class="error-message" id="doctorError"></span>
                        </div>

                        <div class="form-group">
                            <label for="appointmentDate">Date du rendez-vous *</label>
                            <input type="date" id="appointmentDate" name="appointmentDate" required>
                            <span class="error-message" id="appointmentDateError"></span>
                        </div>

                        <div class="form-group">
                            <label for="appointmentTime">Heure du rendez-vous *</label>
                            <select id="appointmentTime" name="appointmentTime" required>
                                <option value="">-- Sélectionner une heure --</option>
                                <option value="08:00">08:00</option>
                                <option value="08:30">08:30</option>
                                <option value="09:00">09:00</option>
                                <option value="09:30">09:30</option>
                                <option value="10:00">10:00</option>
                                <option value="10:30">10:30</option>
                                <option value="11:00">11:00</option>
                                <option value="11:30">11:30</option>
                                <option value="14:00">14:00</option>
                                <option value="14:30">14:30</option>
                                <option value="15:00">15:00</option>
                                <option value="15:30">15:30</option>
                                <option value="16:00">16:00</option>
                                <option value="16:30">16:30</option>
                                <option value="17:00">17:00</option>
                            </select>
                            <span class="error-message" id="appointmentTimeError"></span>
                        </div>

                        <div class="form-group">
                            <label for="reason">Motif de la consultation *</label>
                            <textarea id="reason" name="reason" rows="4" required></textarea>
                            <span class="error-message" id="reasonError"></span>
                        </div>

                        <div class="form-group">
                            <label for="notes">Notes supplémentaires</label>
                            <textarea id="notes" name="notes" rows="3"></textarea>
                        </div>
                    </div>

                    <div class="form-group checkbox">
                        <input type="checkbox" id="consent" name="consent" required>
                        <label for="consent">J'accepte la politique de confidentialité et les conditions d'utilisation *</label>
                        <span class="error-message" id="consentError"></span>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Confirmer le rendez-vous</button>
                        <button type="reset" class="btn btn-secondary">Réinitialiser</button>
                    </div>
                </form>
            </div>

            <div class="info-section">
                <h2>Horaires d'ouverture</h2>
                <div class="hours">
                    <p><strong>Lundi - Vendredi:</strong> 08:00 - 18:00</p>
                    <p><strong>Samedi:</strong> 08:00 - 13:00</p>
                    <p><strong>Dimanche & Jours fériés:</strong> Fermé</p>
                </div>
                <div class="contact">
                    <h3>Nous Contacter</h3>
                    <p>📞 Téléphone: +33 (0)1 23 45 67 89</p>
                    <p>📧 Email: contact@clinique.com</p>
                    <p>📍 Adresse: 123 Rue de la Santé, 75000 Paris</p>
                </div>
            </div>
        </main>

        <footer>
            <p>&copy; 2026 Clinique Médicale. Tous droits réservés.</p>
        </footer>
    </div>

    <script src="script.js"></script>
</body>
</html>
