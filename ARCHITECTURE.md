# Architecture Système - Documentation Détaillée

## 🏗️ Vue d'ensemble de l'Architecture

```
┌─────────────────────────────────────────────────────────────────┐
│                      CLIENT (Browser)                            │
│                                                                   │
│  ┌─────────────────────────────────────────────────────────┐   │
│  │ HTML (index.php / admin.php / login.php)                │   │
│  │ CSS  (style.css / admin_style.css)                      │   │
│  │ JS   (script.js / admin.js)                             │   │
│  └─────────────────────────────────────────────────────────┘   │
└─────────────────────────────────────────────────────────────────┘
                              ↓ HTTP
┌─────────────────────────────────────────────────────────────────┐
│                    SERVER (Apache/PHP)                           │
│                                                                   │
│  Routes                          Logic                           │
│  ├─ GET  / → index.php          Patient Form                   │
│  ├─ POST /process_appointment.php → Validation → DB Insert     │
│  ├─ GET  /login.php             Login Form                     │
│  ├─ POST /auth.php              Session Management             │
│  ├─ GET  /admin.php             Admin Dashboard (Authentifié) │
│  ├─ GET  /api_admin.php?...     REST API (Authentifié)        │
│  └─ GET  /test_connection.php   Diagnostic Tool              │
│                                                                   │
│  ┌─────────────────────────────────────────────────────────┐   │
│  │ Fichiers Classe/Core                                   │   │
│  │ - config.php      : Connexion BD + Configurations      │   │
│  │ - auth.php       : Authentification + Sessions         │   │
│  └─────────────────────────────────────────────────────────┘   │
└─────────────────────────────────────────────────────────────────┘
                              ↓ PDO
┌─────────────────────────────────────────────────────────────────┐
│                  DATABASE (MySQL)                                │
│                                                                   │
│  clinic_appointments Database                                    │
│  ├─ appointments  : Stockage rendez-vous patients              │
│  ├─ doctors       : Médecins disponibles                       │
│  └─ admin_users   : Credentials administrateurs               │
└─────────────────────────────────────────────────────────────────┘
```

---

## 📂 Structure de Fichiers Détaillée

```
MN_RV/
├── 📄 Fichiers Publics
│   ├── index.php ..................... Formulaire patient (public)
│   ├── login.php ..................... Page connexion admin
│   ├── admin.php ..................... Tableau de bord (privé)
│
├── 📄 API & Logic
│   ├── process_appointment.php ....... Endpoint POST (formulaire patient)
│   ├── api_admin.php ................. REST API (opérations admin)
│   ├── auth.php ...................... Authentification + Logout
│   ├── config.php .................... Connexion DB + Config globale
│
├── 📄 Frontend Assets
│   ├── style.css ..................... Styles patient
│   ├── admin_style.css ............... Styles admin
│   ├── script.js ..................... JavaScript patient
│   ├── admin.js ...................... JavaScript admin
│
├── 📄 Utilitaires
│   ├── test_connection.php ........... Diagnostic système
│
├── 📄 Base de Données
│   ├── setup.sql ..................... Script installation BD
│   ├── schema.sql .................... Schéma détaillé
│
├── 📄 Documentation
│   ├── README.md ..................... Guide démarrage (ce fichier)
│   ├── ARCHITECTURE.md ............... Architecture système (CE FICHIER)
│   ├── API.md ........................ Documentation API REST
│   ├── TROUBLESHOOTING.md ............ Guide dépannage
│
└── 📄 Autres
    └── .htaccess (optionnel) ........ Règles Apache rewrite
```

---

## 🔄 Flux de Données Détaillé

### 1️⃣ Flux Patient: Soumettre un Rendez-vous

```
Étape 1: Affichage du Formulaire
──────────────────────────────────
Client charge http://localhost/MN_RV/
    ↓
Apache exécute index.php
    ↓
Récupère médecins via <select>... (hardcodé en HTML)
    ↓
Retourne HTML + CSS + JavaScript
    ↓
Navigateur affiche formulaire interactif


Étape 2: Validation Client
──────────────────────────────────
Utilisateur remplit: prénom, nom, email, phone, age, etc.
    ↓
Appuie sur "Confirmer le rendez-vous"
    ↓
JavaScript (script.js) valide:
  - Prénom? Non vide
  - Email? Format valide
  - Téléphone? 10+ chiffres
  - Date? >= Aujourd'hui
  - etc.
    ↓
Si erreurs → Affiche messages rouges, STOP
Si OK → Envoie formulaire


Étape 3: Transmission HTTP
──────────────────────────────────
JavaScript (submitForm):
  - Crée FormData depuis formulaire
  - `fetch('process_appointment.php', {method: 'POST', body: formData})`
    ↓
Navigateur envoie POST à http://localhost/MN_RV/process_appointment.php
    ↓
Body contient: firstname=Jean&lastname=Dupont&email=...
    ↓
Headers: Content-Type: application/x-www-form-urlencoded


Étape 4: Traitement Serveur
──────────────────────────────────
Apache reçoit POST sur process_appointment.php
    ↓
PHP démarre:
  1. ob_start()           → Capture tous les output
  2. require config.php   → Charge connexion BD
  3. ob_clean()           → Supprime contenu accidentel
  4. header(JSON)         → Défini type de réponse
    ↓
Récupère $_POST['firstName'], $_POST['lastName'], etc.
    ↓
Valide chaque champ:
  - Vérifie les valeurs non vides
  - Valide email avec filter_var()
  - Vérifie age (0-150)
  - Valide date future (strtotime)
    ↓
Si erreurs de validation:
  - Retourne JSON: {success: false, errors: {field: "message"}}
  - Status HTTP 400
  - EXIT
    ↓
Si OK, insère en BD:
  - Crée prepared statement: INSERT INTO appointments (...)
  - Lie paramètres $pdo->execute([data])  ← Sécurité SQL injection
  - Récupère lastInsertId
    ↓
Envoie email de confirmation:
  - mail($email, "Confirmar Rendez-vous", $messageBody)
    (Email peut échouer en localhost, c'est OK)
    ↓
Retourne JSON succès:
  {
    "success": true,
    "message": "Rendez-vous réservé avec succès",
    "appointmentId": 42
  }
    ↓
Affiche uniquement ce JSON (ob_clean a supprimé le reste)
    ↓
HTTP 200 + JSON body


Étape 5: Réception Client
──────────────────────────────────
JavaScript reçoit réponse HTTP 200
    ↓
Vérifie Content-Type: 'application/json' (doit être présent)
    ↓
Si pas JSON → Affiche erreur + HTML du serveur (DEBUGGING)
Si JSON OK → data = await response.json()
    ↓
Récupère data.success (true/false) et data.message
    ↓
Affiche "Rendez-vous réservé avec succès!" en vert
    ↓
form.reset()  → Efface le formulaire
    ↓
setTimeout(() => location.reload(), 2000)
    ↓
Recharge la page après 2 secondes pour afficher nouveau formulaire
```

### 2️⃣ Flux Admin: Connexion et Gestion

```
Étape 1: Accès Pages Admin
──────────────────────────────────
Client accède http://localhost/MN_RV/admin.php
    ↓
Vérification en haut (admin.php):
  session_start();
  if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit;
  }
    ↓
Si pas de session:
  → Redirige vers login.php (HTTP 302)
Si session valide:
  → Affiche tableau de bord


Étape 2: Connexion via login.php
──────────────────────────────────
Client charge login.php
    ↓
Affiche formulaire: username + password
    ↓
Utilisateur remplit:
  - username: admin
  - password: admin123
    ↓
Appuie sur "Connexion"
    ↓
Formulaire POST vers auth.php
    ↓
auth.php reçoit:
  - action=login
  - username=admin
  - password=admin123
    ↓
Recherche utiliisateur en BD:
  SELECT * FROM admin_users WHERE username = ?
    ↓
Si pas trouvé:
  → Retourne {success: false, message: "Identifiant incorrect"}
    ↓
Si trouvé:
  → Extrait password_hash de la BD
  → password_verify("admin123", hash_from_db)
    ↓
Si password_verify retourne false:
  → Retourne {success: false, message: "Mot de passe incorrect"}
    ↓
Si password_verify retourne true:
  → session_start();
  → $_SESSION['admin'] = true;
  → Retourne {success: true, message: "Connecté"}
  → Set-Cookie: PHPSESSID=... (PHP gère ce cookie)
    ↓
JavaScript reçoit succès
    ↓
Redirige vers admin.php: location.href = 'admin.php';


Étape 3: Tableau de Bord Admin
──────────────────────────────────
Client charge admin.php
    ↓
Vérification session OK ✓
    ↓
Affiche:
  - Liste des rendez-vous (table)
  - Liste des médecins (table)
  - Bouton "Ajouter médecin"
  - Bouton "Déconnexion"
    ↓
JavaScript (admin.js) charge les données:
  - fetch('/api_admin.php?action=list_appointments')
  - fetch('/api_admin.php?action=list_doctors')
    ↓ (AVEC COOKIE Session)
    ↓
api_admin.php reçoit:
  - Vérifie session via session_start()
  - Si pas $_SESSION['admin']: retourne erreur 401
  - Si OK: exécute correspondant action
    ↓
Exécute action:
  - list_appointments: SELECT * FROM appointments
  - list_doctors: SELECT * FROM doctors
    ↓
Retourne JSON avec results


Étape 4: Opérations Admin (Ajouter Médecin)
──────────────────────────────────
Admin remplit: nom=Dr. Test, specialty=Cardiologie
    ↓
Clique "Ajouter"
    ↓
JavaScript soumet:
  POST /api_admin.php
  Body: action=add_doctor&name=Dr.%20Test&specialty=Cardiologie
    ↓ (avec COOKIE Session)
    ↓
api_admin.php:
  - session_start()
  - Vérifie $_SESSION['admin']
  - Si pas OK: refuse
  - Si OK: INSERT INTO doctors (name, specialty)
    ↓
Retourne JSON: {success: true, message: "Médecin ajouté"}
    ↓
JavaScript actualise le tableau via list_doctors()


Étape 5: Déconnexion
──────────────────────────────────
Admin clique "Déconnexion"
    ↓
JavaScript appelle:
  - fetch('/auth.php', {
      method: 'POST',
      body: 'action=logout'
    })
    ↓
auth.php:
  - session_start()
  - unset($_SESSION['admin'])
  - session_destroy()
  - Retourne {success: true}
    ↓
JavaScript:
  - location.href = 'login.php'
    ↓
Session détruite, Cookie PHPSESSID supprimé
    ↓
Admin revient sur login.php
```

---

## 🔐 Sécurité: Couche par Couche

### Couche 1: Formulaire HTML
```html
<!-- Validation attributs HTML5 -->
<input type="email" required> <!-- Empêche submit si pas email -->
<input type="date" required>  <!-- Empêche submit si pas date -->
<input required>              <!-- Empêche submit si vide -->
```

### Couche 2: Validation JavaScript
```javascript
// Avant envoi au serveur
if (!email.includes('@')) {
  showError('Email invalide');
  return false;  // Empêche fetch
}
```

### Couche 3: Validation Serveur
```php
// Revalide TOUTES les données (ne font confiance pas au client)
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
  $errors['email'] = 'Email invalide';
}
if (empty($firstName)) {
  $errors['firstName'] = 'Obligatoire';
}
// ... etc pour tous les champs
```

### Couche 4: Prepared Statements (SQL Injection)
```php
// DANGEREUX (vulnérable SQL injection):
$sql = "INSERT INTO table VALUES ('$firstName', '$email')";
// Attaque: $firstName = "'); DROP TABLE appointments; --"

// SÉCURISÉ (prepared statement):
$stmt = $pdo->prepare("INSERT INTO table VALUES (?, ?)");
$stmt->execute([$firstName, $email]);  // Les ? sont échappés
```

### Couche 5: Password Hashing
```php
// DANGEREUX (stockage en texte clair):
password = "admin123"  // Si BD leak, tout est compris

// SÉCURISÉ (bcrypt hash):
$hash = password_hash("admin123", PASSWORD_BCRYPT);
// Stocke: $2y$10$...64charscryptés...
// Impossible de retrouver le mot de passe

// Vérification:
if (password_verify("admin123", $hash)) {
  // Correct!
}
```

### Couche 6: Prevention XSS
```php
// Headers de sécurité
header('X-Content-Type-Options: nosniff');  // Empêche MIME sniffing
header('Content-Type: application/json; charset=UTF-8');
// Retour JSON uniquement, pas HTML injectable
```

### Couche 7: Sessions
```php
session_start();      // Crée PHPSESSID cookie (httpOnly par défaut)
$_SESSION['admin'] = true;  // Données côté serveur uniquement

// Le client ne peut pas modifier la session (sauf l'ID)
// Chaque requête envoie le PHPSESSID, PHP le valide
```

---

## 💾 Schéma Base de Données

### Table: appointments
```sql
CREATE TABLE appointments (
  id INT PRIMARY KEY AUTO_INCREMENT,
  firstName VARCHAR(100) NOT NULL,
  lastName VARCHAR(100) NOT NULL,
  email VARCHAR(255) NOT NULL,
  phone VARCHAR(20) NOT NULL,
  age INT NOT NULL,
  gender VARCHAR(50) NOT NULL,
  specialty VARCHAR(100) NOT NULL,
  doctor VARCHAR(100) NOT NULL,
  appointmentDate DATE NOT NULL,
  appointmentTime TIME NOT NULL,
  reason TEXT NOT NULL,
  notes TEXT,
  createdAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  
  UNIQUE KEY unique_slot (appointmentDate, appointmentTime, doctor)
  -- Empêche double réservation même heure/médecin
);
```

### Table: doctors
```sql
CREATE TABLE doctors (
  id INT PRIMARY KEY AUTO_INCREMENT,
  name VARCHAR(100) NOT NULL,
  specialty VARCHAR(100) NOT NULL,
  createdAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  
  UNIQUE KEY unique_doctor (name, specialty)
);
```

### Table: admin_users
```sql
CREATE TABLE admin_users (
  id INT PRIMARY KEY AUTO_INCREMENT,
  username VARCHAR(100) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  createdAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

**Relation**:
```
admin_users (1) ──→ (N) appointments
doctors (1) ──→ (N) appointments
```

---

## 🚀 Gestion des Erreurs

### Erreurs Attendues (Gérées)

| Scenario | Code HTTP | Réponse |
|----------|-----------|----------|
| Validation échoue | 400 | JSON: `{errors: {...}}` |
| BD non disponible | 500 | JSON: `{message: "Connectio indisponible"}` |
| Non authentifié (admin) | 401 | JSON: `{message: "Accès non autorisé"}` |
| Pas de session valide | 302 Redirect | Vers login.php |

### Erreurs Supprimées (Buffering)

```php
ob_start();  // Capture tous les outputs

// Si PHP produit des warnings/notices pendant le script:
require_once 'config.php';  // Peut produire des avertissements
// ...
ob_clean();  // Efface tous les accidents

// SEUL le JSON intentionel est affiché
echo json_encode($response);
```

---

## 📡 Endpoints Résumé

| Method | Endpoint | Auth | Description |
|--------|----------|------|-------------|
| GET | / | Non | index.php (formulaire patient) |
| POST | /process_appointment.php | Non | Soumit rendez-vous |
| GET | /login.php | Non | Formulaire connexion |
| POST | /auth.php | Non | Login/Logout |
| GET | /admin.php | OUI | Tableau de bord |
| GET | /api_admin.php?action=... | OUI | API REST admin |
| POST | /api_admin.php | OUI | Opérations créer/update/delete |
| GET | /test_connection.php | Non | Diagnostic |

---

## 🔧 Points Critiques à Retenir

### 1. Output Buffering est ESSENTIEL
```php
<?php
ob_start();               // DÉBUT du fichier
require_once 'config.php'; // Peut produire des warnings
ob_clean();               // Supprime les accidents
header('Content-Type: application/json');  // Définit type
// ...
echo json_encode($data);  // SEUL ce JSON sort
```

### 2. Prepared Statements Obligatoires
```php
// ❌ MAUVAIS
$sql = "... WHERE id = $id";  // SQL Injection vulnérable

// ✅ BON
$stmt = $pdo->prepare("... WHERE id = ?");
$stmt->execute([$id]);         // Sécurisé
```

### 3. Sessions Cookie-based
```php
session_start();  // Toujours au début
// Les données de session sont côté SERVEUR
// Client ne reçoit que PHPSESSID cookie
// Cookie inclus automatique dans toutes les requêtes
```

### 4. JSON Responses Exclusives
```php
// Dès qu'on veut retourner du JSON:
header('Content-Type: application/json; charset=UTF-8');
// Puis RIEN d'autre ne sort du script:
echo json_encode($data);
exit;  // Empêche tout suite code
```

### 5. Validation Double (Client + Serveur)
```javascript
// Client: Vérifie avant d'envoyer (UX rapide)
if (!formIsValid()) return;
fetch(...);  // Envoie seulement si OK

// Serveur: Revalide (sécurité, un client pouvait ticher)
if (!validate($_POST)) {
  return error("Invalid");
}
```

---

## 📈 Améliorations Futures Possibles

1. **Paginiation des listes** (si > 1000 rendez-vous)
   ```php
   SELECT * FROM appointments LIMIT 50 OFFSET 0;
   ```

2. **Recherche/Filtre en BD**
   ```php
   WHERE appointmentDate BETWEEN ? AND ?
   ```

3. **Notification email réelle** (via SMTP externe)
   ```php
   // Utiliser PHPMailer + SendGrid/Amazon SES
   ```

4. **Authentification avancée** (JWT tokens)
   ```php
   // Remplacer sessions par JWT pour API mobile
   ```

5. **Base de données cache** (Redis/Memcached)
   ```php
   // Cache la liste des docteurs (ne change pas souvent)
   ```

6. **Logs et audit** (qui a modifié quoi?)
   ```sql
   CREATE TABLE audit_log (
     id INT, admin_id INT, action VARCHAR, 
     table_name VARCHAR, record_id INT, 
     changes JSON, timestamp TIMESTAMP
   );
   ```

7. **Timezone support** (patients mondiaux)
   ```php
   // Stocker timezone du patient
   // Convertir heures affichage
   ```

---

## 🧬 Patterns Utilisés

### Pattern 1: MVC-Lite
```
- Views: .php files (index.php, admin.php)
- Controllers: process_appointment.php, api_admin.php
- Models: Pas de classe, mais logique DB directe
```

### Pattern 2: Front-Controller
```
- Tous les endpoints API via api_admin.php
- ?action=... pour router différentes actions
```

### Pattern 3: Prepared Statements DAO-ish
```
- PDO abstracts DB details
- Chaque .php = effectue certaine action
- Pas de classes réutilisables encore
```

### Pattern 4: Session-based Auth
```
- Traditional PHP sessions (stateful)
- Alternatif serait JWT (stateless)
```

---

## Version
- **Architecture Version**: 1.0
- **Last Updated**: 2024
- **Applicable To**: MN_RV Appointment System v1.0
- **Stack**: HTML5, CSS3, Vanilla JavaScript, PHP 7.4+, MySQL 5.7+, PDO

