# GUIDE D'INSTALLATION RAPIDE

## Étapes rapides pour mettre en place l'application

### 1️⃣ CRÉATION DE LA BASE DE DONNÉES (3 minutes)

#### Option A: Via phpMyAdmin (Recommandé)
1. Ouvrez http://localhost/phpmyadmin
2. Cliquez sur "Nouvelle" base de données
3. Nommez-la: `clinic_appointments`
4. Cliquez sur "Créer"
5. Allez dans l'onglet "Importer"
6. Sélectionnez le fichier `database.sql` du dossier MN_RV
7. Cliquez sur "Exécuter"

#### Option B: Via Command Line (CLI)
```bash
mysql -u root -p < "C:\xampp\htdocs\MN_RV\database.sql"
```
(Laisser vide si pas de mot de passe)

---

### 2️⃣ VÉRIFICATION DE LA CONFIGURATION (2 minutes)

1. Ouvrez `config.php` dans le dossier MN_RV
2. Vérifiez que les paramètres correspondent:
   - `$host = 'localhost'` ✓
   - `$dbname = 'clinic_appointments'` ✓
   - `$username = 'root'` ✓
   - `$password = ''` ✓ (vide si pas de mot de passe XAMPP)

---

### 3️⃣ LANCEMENT DE L'APPLICATION (1 minute)

#### Démarrer XAMPP:
1. Ouvrez le Control Panel XAMPP
2. Cliquez sur "Start" pour Apache
3. Cliquez sur "Start" pour MySQL

#### Accéder à l'application:
- **Client**: http://localhost/MN_RV/
- **Admin**: http://localhost/MN_RV/admin.php

---

## ✅ VÉRIFICATION QUE TOUT FONCTIONNE

### Test 1: Page Client
1. Accédez à http://localhost/MN_RV/
2. Vous devriez voir le formulaire de rendez-vous
3. Remplissez-le et testez la soumission
4. Vérifiez qu'un message de succès apparaît

### Test 2: Page Admin
1. Accédez à http://localhost/MN_RV/admin.php
2. Vous devriez voir le tableau de bord avec les statistiques
3. Vérifiez que le rendez-vous que vous avez créé s'affiche

### Test 3: Base de Données
1. Accédez à http://localhost/phpmyadmin
2. Allez dans la base `clinic_appointments`
3. Cliquez sur la table `appointments`
4. Vous devriez voir le rendez-vous créé

---

## 🔧 PROBLÈMES COURANTS

| Problème | Solution |
|----------|----------|
| "Error: SQLSTATE[HY000]: General error" | Assurez-vous que MySQL est démarré dans XAMPP |
| La base de données n'existe pas | Importer le fichier `database.sql` via phpMyAdmin |
| Page blanche | Vérifiez les logs d'erreur: `php_error_log` |
| Les rendez-vous ne s'affichent pas | Vérifiez les identifiants MySQL dans `config.php` |
| Erreur JavaScript | Appuyez sur F12 et consultez la console |

---

## 📁 FICHIERS IMPORTANTS

- **index.php** - Formulaire de rendez-vous
- **admin.php** - Tableau de bord administrateur
- **config.php** - Configuration de la base de données
- **database.sql** - Script de création de la BD
- **api_admin.php** - API pour l'administration

---

## 🚀 PRÊT À UTILISER!

L'application est maintenant prête. Les deux interfaces (client et admin) sont fullymétier-clés:

✓ Formulaire complet avec validation
✓ Gestion administrative complète (CRUD)
✓ Design moderne et responsive
✓ Base de données configurée

Bon travail! 🎉
