<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Configuration - Clinique Médicale</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f8fafc;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .setup-container {
            background: white;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            max-width: 600px;
            width: 100%;
        }

        h1 {
            color: #2563eb;
            margin-bottom: 10px;
        }

        .subtitle {
            color: #64748b;
            margin-bottom: 30px;
        }

        .section {
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 1px solid #e2e8f0;
        }

        .section:last-child {
            border-bottom: none;
        }

        h2 {
            color: #1e293b;
            font-size: 1.3em;
            margin-bottom: 15px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #1e293b;
            font-weight: 500;
        }

        input {
            width: 100%;
            padding: 10px;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            font-size: 1em;
            font-family: inherit;
        }

        input:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        button {
            padding: 10px 20px;
            background-color: #2563eb;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 1em;
            font-weight: 500;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        button:hover {
            background-color: #1d4ed8;
        }

        .error-message {
            background-color: #fee2e2;
            border: 1px solid #dc2626;
            color: #991b1b;
            padding: 15px;
            border-radius: 6px;
            margin-bottom: 20px;
            display: none;
        }

        .error-message.show {
            display: block;
        }

        .success-message {
            background-color: #dcfce7;
            border: 1px solid #16a34a;
            color: #166534;
            padding: 15px;
            border-radius: 6px;
            margin-bottom: 20px;
            display: none;
        }

        .success-message.show {
            display: block;
        }

        .status {
            padding: 10px;
            border-radius: 6px;
            margin-top: 10px;
            font-size: 0.95em;
        }

        .status.pending {
            background-color: #fef3c7;
            color: #92400e;
        }

        .status.success {
            background-color: #dcfce7;
            color: #166534;
        }

        .status.error {
            background-color: #fee2e2;
            color: #991b1b;
        }

        .info-box {
            background-color: #dbeafe;
            border-left: 4px solid #0284c7;
            padding: 15px;
            border-radius: 4px;
            margin-bottom: 15px;
            color: #0c4a6e;
        }

        .button-group {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }

        .button-group button {
            flex: 1;
        }

        .btn-secondary {
            background-color: #64748b;
        }

        .btn-secondary:hover {
            background-color: #475569;
        }

        .btn-success {
            background-color: #16a34a;
        }

        .btn-success:hover {
            background-color: #15803d;
        }
    </style>
</head>
<body>
    <div class="setup-container">
        <h1>🏥 Configuration Clinique</h1>
        <p class="subtitle">Assistant de configuration initial</p>

        <div class="error-message" id="errorMessage"></div>
        <div class="success-message" id="successMessage"></div>

        <!-- Section 1: Vérification Base de Données -->
        <div class="section">
            <h2>1. Vérification de la Base de Données</h2>
            <p>Vérifiez que la base de données et les tables sont créées.</p>
            <button type="button" onclick="checkDatabase()">Vérifier la Base de Données</button>
            <div id="dbStatus"></div>
        </div>

        <!-- Section 2: Configuration Admin -->
        <div class="section">
            <h2>2. Créer un Compte Administrateur</h2>
            
            <div class="info-box">
                ℹ️ Créez un compte administrateur pour accéder au panel d'administration.
            </div>

            <form id="adminForm">
                <div class="form-group">
                    <label for="adminUsername">Nom d'utilisateur *</label>
                    <input type="text" id="adminUsername" name="username" value="admin" required>
                </div>

                <div class="form-group">
                    <label for="adminPassword">Mot de passe *</label>
                    <input type="password" id="adminPassword" name="password" value="admin123" required>
                </div>

                <div class="form-group">
                    <label for="adminPasswordConfirm">Confirmer le mot de passe *</label>
                    <input type="password" id="adminPasswordConfirm" name="passwordConfirm" value="admin123" required>
                </div>

                <button type="submit" class="btn-success">Créer le Compte Admin</button>
                <div id="adminStatus"></div>
            </form>
        </div>

        <!-- Section 3: Finalisation -->
        <div class="section">
            <h2>3. Configuration Terminée</h2>
            <p>Une fois que vous avez complété les étapes ci-dessus, vous pouvez accéder à:</p>
            <div style="margin-top: 15px;">
                <p><strong>📍 Page Client:</strong> <a href="index.php" style="color: #2563eb;">http://localhost/MN_RV/</a></p>
                <p><strong>🔐 Page Admin:</strong> <a href="login.php" style="color: #2563eb;">http://localhost/MN_RV/login.php</a></p>
            </div>
        </div>

        <div class="button-group">
            <button class="btn-secondary" onclick="location.href='index.php'">Aller à l'Accueil</button>
            <button class="btn-secondary" onclick="location.href='login.php'">Aller à la Connexion Admin</button>
        </div>
    </div>

    <script>
        // ==================== CHECK DATABASE ====================
        async function checkDatabase() {
            const statusDiv = document.getElementById('dbStatus');
            statusDiv.innerHTML = '<div class="status pending">⏳ Vérification en cours...</div>';

            try {
                const response = await fetch('setup_handler.php?action=checkDatabase');
                const data = await response.json();

                if (data.success) {
                    let html = '<div class="status success">✅ Base de données OK<br>';
                    html += '- Tables créées: ' + data.tables.join(', ') + '</div>';
                    statusDiv.innerHTML = html;
                } else {
                    statusDiv.innerHTML = '<div class="status error">❌ ' + data.message + '</div>';
                }
            } catch (error) {
                statusDiv.innerHTML = '<div class="status error">❌ Erreur: ' + error.message + '</div>';
            }
        }

        // ==================== CREATE ADMIN ====================
        document.getElementById('adminForm').addEventListener('submit', async function(e) {
            e.preventDefault();

            const username = document.getElementById('adminUsername').value;
            const password = document.getElementById('adminPassword').value;
            const passwordConfirm = document.getElementById('adminPasswordConfirm').value;

            // Validation
            if (password.length < 6) {
                showError('Le mot de passe doit contenir au moins 6 caractères');
                return;
            }

            if (password !== passwordConfirm) {
                showError('Les mots de passe ne correspondent pas');
                return;
            }

            const formData = new FormData();
            formData.append('action', 'createAdmin');
            formData.append('username', username);
            formData.append('password', password);

            try {
                const response = await fetch('setup_handler.php', {
                    method: 'POST',
                    body: formData
                });

                const data = await response.json();
                const statusDiv = document.getElementById('adminStatus');

                if (data.success) {
                    statusDiv.innerHTML = '<div class="status success">✅ Compte administrateur créé!<br>Vous pouvez maintenant vous connecter.</div>';
                    showSuccess(data.message);
                    document.getElementById('adminForm').reset();
                    document.getElementById('adminForm').style.display = 'none';
                } else {
                    statusDiv.innerHTML = '<div class="status error">❌ ' + data.message + '</div>';
                    showError(data.message);
                }
            } catch (error) {
                showError('Erreur: ' + error.message);
            }
        });

        function showError(message) {
            document.getElementById('errorMessage').textContent = message;
            document.getElementById('errorMessage').classList.add('show');
            setTimeout(() => {
                document.getElementById('errorMessage').classList.remove('show');
            }, 5000);
        }

        function showSuccess(message) {
            document.getElementById('successMessage').textContent = message;
            document.getElementById('successMessage').classList.add('show');
            setTimeout(() => {
                document.getElementById('successMessage').classList.remove('show');
            }, 5000);
        }

        // Auto-check database on page load
        window.addEventListener('load', checkDatabase);
    </script>
</body>
</html>
