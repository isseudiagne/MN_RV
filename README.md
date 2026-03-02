# Système de Réservation de Rendez-vous Médicaux

## Aperçu
Application française complète de réservation de rendez-vous médicaux pour la cardiologie et la pédiatrie.

### Caractéristiques
- ✅ Formulaire de réservation patient avec validation complète
- ✅ Tableau de bord administrateur sécurisé avec authentification
- ✅ Base de données MySQL pour stocker les rendez-vous et les médecins
- ✅ Gestion des médecins et des spécialités
- ✅ Confirmations par email automatiques
- ✅ Interface bilingue (français) avec design moderne

---

## Installation & Configuration

### 1. Prérequis
- XAMPP (Apache, PHP 7.4+, MySQL)
- Navigation web moderne (Chrome, Firefox, Edge, Safari)

### 2. Setup de la Base de Données

#### Option A: Exécution automatique du script SQL
1. Copiez le fichier `setup.sql` depuis la racine du projet
2. Accédez à phpMyAdmin: [http://localhost/phpmyadmin](http://localhost/phpmyadmin)
3. Cliquez sur **Importer**
4. Sélectionnez `setup.sql` et cliquez sur **Exécuter**
5. La base de données `clinic_appointments` sera créée avec toutes les tables

#### Option B: Création manuelle
1. Ouvrez phpMyAdmin et créez une base de données nommée `clinic_appointments`
2. Exécutez les 3 tables SQL fournies dans la documentation

### 3. Configuration Serveur
- **Répertoire racine du projet**: `C:\xampp\htdocs\MN_RV\`
- **URL locale**: [http://localhost/MN_RV](http://localhost/MN_RV)
- **Crédences BD par défaut**: 
  - Hôte: `localhost`
  - Utilisateur: `root`
  - Mot de passe: (vide)
  - Base: `clinic_appointments`

Si vos crédences sont différentes, modifiez `config.php`:
```php
$host = 'votre_hote';
$user = 'votre_utilisateur';
$password = 'votre_mot_de_passe';
```

---

## Fichiers du Projet

### Pages Principales
| Fichier | Description |
|---------|-------------|
| `index.php` | Formulaire public de réservation patient |
| `admin.php` | Tableau de bord d'administration (authentifié) |
| `login.php` | Page de connexion pour administrateurs |

### Fichiers de Configuration & Logique
| Fichier | Description |
|---------|-------------|
| `config.php` | Connexion à la BD et configurations globales |
| `process_appointment.php` | Traitement des soumissions de formulaire (endpoint POST) |
| `auth.php` | Gestion de l'authentification et de la déconnexion |
| `api_admin.php` | API REST pour les opérations d'administration |

### Fichiers Frontend
| Fichier | Description |
|---------|-------------|
| `script.js` | Validation client et gestion des formulaires |
| `admin.js` | Fonctionnalités JavaScript du tableau de bord admin |
| `style.css` | Styles de l'interface patient |
| `admin_style.css` | Styles du tableau de bord d'administration |

### Bases de Données
| Fichier | Description |
|---------|-------------|
| `setup.sql` | Script de création complet de la base de données |
| `schema.sql` | Schéma détaillé des tables |

### Utilitaires
| Fichier | Description |
|---------|-------------|
| `test_connection.php` | 🔧 Diagnostic: vérifie la connexion BD et l'état du système |

### Documentation
| Fichier | Description |
|---------|-------------|
| `ARCHITECTURE.md` | Documentation détaillée de l'architecture |
| `API.md` | Documentation des endpoints API |

---

## Guide Rapide de Test

### 1️⃣ Tester le Formulaire Patient

1. Ouvrez [http://localhost/MN_RV](http://localhost/MN_RV)
2. Remplissez le formulaire:
   - **Prénom**: Jean
   - **Nom**: Dupont
   - **Email**: jean.dupont@example.com
   - **Téléphone**: +33 1 23 45 67 89
   - **Âge**: 35
   - **Genre**: Homme
   - **Spécialité**: Cardiologie
   - **Médecin**: (sélectionnez l'un des médecins disponibles)
   - **Date du rendez-vous**: Sélectionnez une date future
   - **Heure**: Sélectionnez une heure
   - **Raison**: Bilan cardiaque
3. Cliquez sur **Confirmer le rendez-vous**
4. ✅ Vous devriez voir: **"Rendez-vous réservé avec succès!"**

### 2️⃣ Tester l'Authentification Admin

1. Ouvrez [http://localhost/MN_RV/login.php](http://localhost/MN_RV/login.php)
2. Connectez-vous avec:
   - **Utilisateur**: admin
   - **Mot de passe**: admin123
3. ✅ Vous devriez être redirigé vers le tableau de bord admin
4. Vous pouvez:
   - Voir tous les rendez-vous soumis
   - Ajouter/modifier/supprimer des médecins
   - Afficher les détails des rendez-vous
5. Cliquez sur **Déconnexion** pour revenir à la page de connexion

### 3️⃣ Vérifier la Connexion à la BD

Si vous rencontrez des erreurs, lancez le diagnostic:
1. Ouvrez [http://localhost/MN_RV/test_connection.php](http://localhost/MN_RV/test_connection.php)
2. Vous verrez un JSON avec:
   - État de la connexion BD
   - Liste des tables et leurs enregistrements
   - Fichiers du projet
3. ✅ La connexion est OK si vous voyez `"connection": true`

---

## Architecture Technique

### Flux de Donn ées - Soumission de Rendez-vous
```
Patient remplit formulaire (index.php)
    ↓
JavaScript valide les données (script.js)
    ↓
Fetch POST → process_appointment.php
    ↓
Validation serveur + Insertion BD
    ↓
JSON Response ← {success: true/false, message: "..."}
    ↓
JavaScript affiche message de succès/erreur
    ↓
Reload page ou affiche erreurs spécifiques
```

### Constitu ants

#### Frontend (Client-side)
- **HTML5**: Formulaires sémantiques
- **CSS3**: Design moderne et responsive
- **Vanilla JavaScript**: Validation et requêtes fetch (SANS frameworks)

#### Backend (Server-side)
- **PHP 7.4+**: Traitement des formulaires et logique métier
- **MySQL 5.7+**: Stockage persistant des données
- **PDO**: Accès à la BD avec prepared statements (sécurité contre SQL injection)

#### Sécurité
- ✅ Sessions PHP pour authentification admin
- ✅ Hachage bcrypt pour les mots de passe (`password_hash/password_verify`)
- ✅ Prepared statements pour toutes les requêtes BD
- ✅ Validation serveur de tous les inputs
- ✅ Headers HTTP pour prévenir les attaques XSS
- ✅ Buffer de sortie pour éviter les fuites HTML en JSON

---

## Génération d'Erreurs & Dépannage

### Erreur: "Connexion à la base de données indisponible"
**Solution**:
1. Vérifiez que MySQL est lancé dans XAMPP
2. Vérifiez les crédences dans `config.php`
3. Exécutez le test de diagnostic: [test_connection.php](http://localhost/MN_RV/test_connection.php)

### Erreur: "Rendez-vous réservé" mais rien ne se passe
**Solution**:
1. Ouvrez la console JavaScript (F12 → Onglet Console)
2. Regardez les erreurs affichées
3. Vérifiez que `process_appointment.php` retourne du JSON valide

### Erreur: "Unexpected token '<'" en JSON
**Solution**:
- Cela signifie que du HTML a été retourné au lieu de JSON
- Vérifiez que `process_appointment.php` commence par `ob_start()` et `ob_clean()`
- Vérifiez qu'aucune `require` n'affiche de contenu

### Erreur: Impossible de se connecter à l'admin
**Solution**:
1. Vérifiez que la table `admin_users` existe en BD
2. Vérifiez le mot de passe: `admin123`
3. Lancez `test_connection.php` pour voir les tables

---

## Points Importants

### 🔐 Sécurité Admin
- La page `admin.php` est protégée par une session
- Vous devez être connecté via `login.php` pour y accéder
- Les URLs API (`api_admin.php`) vérifient aussi la session
- Les mots de passe sont hachés avec bcrypt

### 📧 Confirmations Email
- Les emails de confirmation sont Envoyés automatiquement
- Ils utilisent la fonction PHP `mail()`
- Si les emails ne sont pas reçus, c'est généralement une limitation de XAMPP/localhost
- Les rendez-vous sont quand même enregistrés en BD

### 🗄️ Données de Test Initiales
Après l'installation, les médecins suivants sont disponibles:
- **Cardiologie**: Dr. Pierre Leclerc, Dr. Marie Bernstein
- **Pédiatrie**: Dr. Jean Fontaine, Dr. Sophie Martin

Vous pouvez ajouter/modifier les médecins via le tableau de bord admin.

---

## Fichiers de Configuration

### `config.php`
Modifiez ce fichier pour:
- Crédences de la base de données
- Paramètres de connexion (hôte, port)
- Configuration du mail (si nécessaire)

Exemple:
```php
$host = 'localhost';
$user = 'root';
$password = '';  // Vide pour XAMPP par défaut
$database = 'clinic_appointments';
```

---

## Commandes Útiles (Ligne de Commande XAMPP)

### Démarrer XAMPP
```bash
C:\xampp\xampp-control.exe
```
Puis cliquez les boutons **Start** pour Apache et MySQL.

### Accéder à la BD via MySQL CLI
```bash
C:\xampp\mysql\bin\mysql -u root -p clinic_appointments
```
(Appuyez sur Entrée si pas de mot de passe)

### Sauvegarde de la BD
```bash
C:\xampp\mysql\bin\mysqldump -u root clinic_appointments > backup.sql
```

---

## Structure de la Base de Données

### Table `appointments`
| Colonne | Type | Description |
|---------|------|-------------|
| id | INT (PK) | ID unique du rendez-vous |
| firstName | VARCHAR | Prénom du patient |
| lastName | VARCHAR | Nom du patient |
| email | VARCHAR | Email du patient |
| phone | VARCHAR | Téléphone du patient |
| age | INT | Âge du patient |
| gender | VARCHAR | Genre (Homme/Femme/Autre) |
| specialty | VARCHAR | Spécialité médicale |
| doctor | VARCHAR | Nom du médecin |
| appointmentDate | DATE | Date du rendez-vous |
| appointmentTime | TIME | Heure du rendez-vous |
| reason | TEXT | Raison du rendez-vous |
| notes | TEXT | Notes supplémentaires |
| createdAt | TIMESTAMP | Date de création |

### Table `doctors`
| Colonne | Type | Description |
|---------|------|-------------|
| id | INT (PK) | ID unique du médecin |
| name | VARCHAR | Nom du médecin |
| specialty | VARCHAR | Spécialité |
| createdAt | TIMESTAMP | Date d'ajout |

### Table `admin_users`
| Colonne | Type | Description |
|---------|------|-------------|
| id | INT (PK) | ID unique de l'admin |
| username | VARCHAR (UQ) | Nom d'utilisateur |
| password_hash | VARCHAR | Hash bcrypt du mot de passe |
| createdAt | TIMESTAMP | Date de création |

---

## Documentation Supplémentaire

Pour plus de détails, consultez:
- [ARCHITECTURE.md](ARCHITECTURE.md) - Architecture détaillée du système
- [API.md](API.md) - Documentation des endpoints API

---

## Support & FAQ

### Q: Puis-je modifier les spécialités disponibles?
**R**: Oui! Modifiez les options dans `index.php` (ligne ~100) et créez les médecins correspondants via l'admin.

### Q: Puis-je changer les heures disponibles?
**R**: Oui! Modifiez le champ `<input type="time">` dans `index.php` pour ajouter min/max ou un pattern.

### Q: Les mails fonctionnent-ils localement?
**R**: XAMPP ne peut pas envoyer d'emails réels. Les rendez-vous sont créés mais les mails échouent (c'est normal en localhost).

### Q: Puis-je ajouter d'autres utilisateurs admin?
**R**: Oui! Vous pouvez directement insérer en BD via `api_admin.php` ou phpMyAdmin. Utilisez `password_hash('mon_pwd', PASSWORD_BCRYPT)`.

### Q: Puis-je modifier le design?
**R**: Oui! Les fichiers CSS (`style.css`, `admin_style.css`) contiennent tout le styling. Modifiez-les librement.

---

## Version
- **Version**: 1.0
- **Dernière mise à jour**: 2024
- **Statut**: ✅ Complet et testé
- **Langage**: Français (fr-FR)

---

## Licence
Cette application est fournie à titre d'exemple éducatif. Libre d'utiliser/modifier pour vos besoins.

---

**Besoin d'aide?** Vérifiez le diagnostic: [test_connection.php](http://localhost/MN_RV/test_connection.php)
