# Guide de Dépannage (Troubleshooting)

## 🔍 Diagnostic Complète

Commencez toujours par exécuter le test de diagnostic:
- **URL**: [http://localhost/MN_RV/test_connection.php](http://localhost/MN_RV/test_connection.php)
- Vous verrez un JSON avec l'état du système
- Utilisez les sections ci-dessous en fonction de ce que vous voyez

---

## 1️⃣ Problèmes de Connexion à la Base de Données

### Symptôme: "Connexion à la base de données indisponible"

#### Vérification étape par étape

**Étape 1: MySQL est-il lancé?**
```
✓ Ouvrez XAMPP Control Panel
✓ Vérifiez que MySQL a un bouton "Stop" (non "Start")
✓ Si non, cliquez sur Start pour MySQL
```

**Étape 2: Config.php est-il correct?**
```
✓ Ouvrez config.php
✓ Vérifiez les variables:
   - $host = 'localhost' (ou 127.0.0.1)
   - $user = 'root'
   - $password = '' (vide pour XAMPP par défaut)
   - $database = 'clinic_appointments'
```

**Étape 3: La base de données existe-t-elle?**
```
✓ Ouvrez phpMyAdmin: http://localhost/phpmyadmin
✓ Dans la barre de gauche, vous devriez voir "clinic_appointments"
✓ Si non, créez-la:
   1. Cliquez sur "Nouvelle base"
   2. Nommez-la "clinic_appointments"
   3. Charset: utf8mb4_unicode_ci
   4. Créez
```

**Étape 4: Exécutez le script de setup**
```
✓ Oubliez les étapes manuelles: exécutez setup.sql via phpMyAdmin
✓ Cela créera la base + TOUTES les tables
```

#### Solution Finale
Si vous voyez toujours une erreur après ces vérifications:

1. **Vérifiez le port MySQL**:
   - Par défaut: 3306
   - Si XAMPP a un autre port, modifiez `config.php`:
   ```php
   $dsn = 'mysql:host=localhost:3307;dbname=clinic_appointments';
   ```

2. **Redémarrez Apache ET MySQL**
   - Dans XAMPP, cliquez Stop puis Start sur les deux

3. **Vérifiez les permissions**
   - MySQL peut nécessiter un mot de passe en production
   - Pour développement local, utilisez pas de mot de passe

---

## 2️⃣ Erreurs de Formulaire Patient

### Erreur: "Unexpected token '<'" en soumettan le formulaire

**Cause**: Le serveur retourne du HTML au lieu de JSON

**Diagnostic**:
```
1. Ouvrez la console (F12)
2. Cherchez "Erreur serveur:" suivi de HTML
3. Regardez le contenu - c'est le vrai problème
```

**Solutions**:

#### Solution 1: Vérifier les erreurs PHP
```
✓ Ouvrez process_appointment.php
✓ Vérifiez que les 4 premières lignes sont:
   - <?php
   - ob_start();
   - require_once 'config.php';
   - ob_clean();
✓ Si manquant, ajoutez-les
✓ Ces lignes empêchent le HTML d'être retourné
```

#### Solution 2: Vérifier que config.php ne produit pas d'output
```
✓ Oubrez config.php
✓ Vérifiez qu'il N'Y A PAS:
   - d'echo ou print
   - de <?= ... ?> (PHP court)
   - de HTML
✓ Il ne doit y avoir QUE:
   - <?php
   - Les variables et la logique de connexion
   - Pas de `?>` de fermeture
```

#### Solution 3: Vérifier les autoinclude PHP (php.ini)
Si vous avez des autoinclude setup en php.ini:
```
✓ Allez au phpinfo() (créez test.php avec <?php phpinfo(); ?>)
✓ Cherchez "auto_prepend_file" et "auto_append_file"
✓ Si des fichiers sont listés, ils peuvent produire du HTML
✓ Commentez-les ou nettoyez-les
```

#### Solution 4: Vérifier les BOM (Byte Order Mark)
Certains éditeurs ajoutent des caractères invisibles au début:
```
✓ Ouvrez process_appointment.php dans VS Code
✓ En bas à droite, regardez "UTF-8" (status bar)
✓ Si c'est "UTF-8 with BOM", changez en "UTF-8"
✓ Clic droit sur le fichier → "Sauvegarder avec encodage" → UTF-8
```

#### Solution 5: Validation manuelle
Testez process_appointment.php directement:
```
✓ Ouvrez: http://localhost/MN_RV/process_appointment.php
✓ Vous devriez voir un JSON avec un message d'erreur
✓ Si vous voyez du HTML, il y a un problème PHP
```

---

## 3️⃣ Problèmes d'Authentification Admin

### Erreur: "Identifiant ou mot de passe incorrect"

**Cause**: La table `admin_users` n'existe pas ou ne contient pas d'admin par défaut

**Solution**:

#### Via phpMyAdmin
```
1. Ouvrez phpMyAdmin
2. Sélectionnez la base "clinic_appointments"
3. Cherchez la table "admin_users"
4. Si elle existe:
   - Cliquez sur "Parcourir"
   - Vérifiez qu'il y a un enregistrement
   - username = "admin"
   - password_hash = bcrypt hash
5. Si elle n'existe pas ou est vide:
   - Exécutez setup.sql
   - Cela créera et remplira la table
```

#### Via SQL direct
```sql
-- Dans phpMyAdmin, onglet SQL, exécutez:
INSERT INTO admin_users (username, password_hash) VALUES (
    'admin',
    '$2y$10$...' -- hash bcrypt d'admin123
);
```

Le hash bcrypt pour "admin123" est déjà dans setup.sql.

### Erreur: "Accès refusé à admin.php"

**Cause**: Pas de session établie

**Solution**:
```
1. Assurez-vous de vous connecter via login.php
2. Vérifiez que sessions PHP fonctionne:
   - Créez test_session.php:
     <?php session_start(); $_SESSION['test'] = 'ok'; echo json_encode($_SESSION); ?>
   - Ouvrez-le, puis rechargez
   - Vous devriez voir votre session
3. Si sessions ne fonctionne pas:
   - Vérifiez que session.save_path est writable en php.ini
   - Redémarrez Apache
```

---

## 4️⃣ Problèmes de Rendu (Layout)

### Page blanche ou style cassé

**Diagnostic**:
```
1. Ouvrez la console (F12 → Console)
2. Regardez les erreurs affichées
3. Aller à l'onglet "Réseau" et recharger
4. Cherchez les fichiers rouges (404 Not Found)
```

### Styles CSS non chargés (page blanche)

**Cause**: Les fichiers CSS ne sont pas trouvés

**Vérification**:
```
✓ Dans index.html, regardez <link rel="stylesheet" href="...">
✓ Le path doit être correct:
   - Pour /MN_RV/index.php, utilisez href="style.css"
   - NON href="/style.css" ou href="./styles/style.css"
✓ Vérifiez le nom exact du fichier:
   - "style.css" (pas "styles.css")
```

**Solution**:
```
1. Vérifiez que style.css existe dans c:\xampp\htdocs\MN_RV\
2. Vérifiez le path dans index.php:
   <link rel="stylesheet" href="style.css">
3. Nettoyez le cache du navigateur (Ctrl+Shift+Del)
4. Recharger la page (Ctrl+F5)
```

---

## 5️⃣ Problèmes de Javascript

### "script.js n'est pas chargé" (console vide)

**Diagnostic**:
```
F12 → Console → recharger page
```

**Solution**: Vérifiez le `<script>` tag en bas de index.php:
```html
<script src="script.js"></script>
```

Doit être:
- après les éléments HTML
- utiliser le path correct (pas de / au début)
- nom de fichier exact

### Validation non fonctionne

**Cause**: script.js ne s'exécute pas

**Diagnostic**:
```
1. F12 → Console
2. Tapez: typeof submitForm
3. Vous devriez voir: "function"
4. Si vous voyez "undefined", script.js n'est pas chargé
```

**Solution**:
```
✓ Assurez-vous que <script src="script.js"></script> existe
✓ Testez manuellement dans console:
   submitForm() 
✓ Vous devriez voir "POST" dans la console
```

---

## 6️⃣ Problèmes d'Email

### Emails ne sont pas reçus

**C'est normal!** XAMPP ne peut pas envoyer d'emails réels.

**Vérification**:
```
✓ Les rendez-vous SONT créés en BD (vérifiez phpMyAdmin)
✓ Seul l'email n'est pas reçu
✓ C'est une limitation de localhost
```

**Solution pour développement**:
```
1. Vérifiez que le rendez-vous est en BD:
   - phpMyAdmin → clinic_appointments → appointments
   - Vous devriez voir votre rendez-vous
2. Pour un vrai email, déployez sur serveur avec mail() configuré
3. Ou utilisez un service SMTP externe (Mailgun, SendGrid, etc.)
```

---

## 7️⃣ 404 Not Found (Page n'existe pas)

### Erreur: "404 The requested resource was not found"

**Cause**: URL ou chemin fichier incorrect

**Diagnostic par page**:

#### admin.php
```
❌ http://localhost/MN_RV/ admin.php (MAUVAIS - espace)
✓ http://localhost/MN_RV/admin.php (BON)
✓ Doit être après connexion via login.php
```

#### login.php
```
❌ http://localhost/MN_RV/admin/login.php (MAUVAIS - pas de dossier admin)
✓ http://localhost/MN_RV/login.php (BON)
```

#### test_connection.php
```
✓ http://localhost/MN_RV/test_connection.php (BON)
✓ Doit afficher du JSON si lancé
```

---

## 8️⃣ Erreurs SQL / Base de Données

### "Table doesn't exist"

**Cause**: Les tables n'ont pas été créées

**Solution immédiate**:
```
1. Exécutez setup.sql via phpMyAdmin
2. Ou:
   a. Supprimez clinic_appointments (si existe)
   b. Créez-la à nouveau - setup.sql le fera tout
```

### "Syntax error in SQL query"

**Cause**: Problème dans les prepared statements

**Vérification**:
```
✓ Vérifiez les noms de colonnes dans process_appointment.php
✓ Doivent correspond exactement à la BD:
   - firstName (pas first_name)
   - lastName (pas last_name)
✓ Vérifiez que les ? dans la requête correspondent au nombre de :
   INSERT INTO appointments (col1, col2) VALUES (?, ?)
                             ↑2 cols              2 ?
✓ Les nombres doivent matcher
```

---

## 9️⃣ Problèmes de Fichier

### "Fichier tidak ditemukan" / File not found

**Vérification du chemin**:
```
C:\xampp\htdocs\MN_RV\  ← RootFolder
├── index.php ✓
├── admin.php ✓
├── login.php ✓
├── config.php ✓
├── script.js ✓
├── style.css ✓
├── setup.sql ✓
└── test_connection.php ✓
```

Tous ces fichiers doivent exister. Si l'un manque:
```
1. Rétéléchargez-le
2. ou recréez-le
3. ou restaurez depuis backup
```

### Erreur: Cannot include/require fichier

```
✓ Dans process_appointment.php:
   require_once 'config.php';
✓ Doit être dans le même dossier que process_appointment.php
✓ Chemin relatif (pas chemin absolu)
```

---

## 🔟 Mode Débogage Avancé

### Activer les erreurs PHP complètes

Créez `debug.php`:
```php
<?php
error_reporting(E_ALL);
ini_set('display_errors', '1');

// ... votre code ici
```

### Voir tous les erreurs
```
Ajoutez en haut de process_appointment.php:
ini_set('display_errors', 0);  // Ne pas les afficher en réponse
error_log("DEBUG: Variables reçues: " . json_encode($_POST));
```

### Vérifier les logs PHP
```
Les erreurs sont dans:
C:\xampp\apache\logs\error.log
C:\xampp\mysql\data\HOSTNAME.err
```

Consultez-les si vous avez des doutes.

---

## ⭐ Checklist Complète de Dépannage

Faites cette liste si rien ne fonctionne:

- [ ] MySQL est lancé (XAMPP Control Panel)
- [ ] Apache est lancé (XAMPP Control Panel)
- [ ] clinic_appointments existe en BD (phpMyAdmin)
- [ ] Tables existent: appointments, doctors, admin_users
- [ ] setup.sql a été exécuté
- [ ] config.php a host, user, password, dbname corrects
- [ ] process_appointment.php commence par ob_start()
- [ ] Tous les fichiers .php, .js, .css existent
- [ ] Encodage des fichiers PHP est UTF-8 (pas BOM)
- [ ] Pas de `?>` de fermeture en fin de config.php
- [ ] Pas d'echo/print en dehors des réponses JSON
- [ ] Chemin des includes est relatif (config.php, etc.)
- [ ] Console JavaScript (F12) ne montre pas d'erreurs
- [ ] Network tab (F12) montre les fichiers en vert (200)

---

## 📞 Besoin Plus d'aide?

### Test rapides:
1. [Test de connexion](http://localhost/MN_RV/test_connection.php)
2. [Page d'accueil](http://localhost/MN_RV/)
3. [Page admin (après connexion)](http://localhost/MN_RV/login.php)

### Logs à vérifier:
- Apache: `C:\xampp\apache\logs\error.log`
- MySQL: `C:\xampp\mysql\data\*.err`
- PHP: Check console F12

### Réactions communes:
| Problème | Solution |
|----------|----------|
| "Connection refused" | Lancez MySQL dans XAMPP |
| "Table doesn't exist" | Exécutez setup.sql |
| "Unexpected token '<'" | Vérifiez ob_start()/ob_clean() |
| "undefined function class_exists" | Vérifiez includeschemin |
| Pas de styles | Vérifiez link CSS en index.php |
| Pas boutons responsifs | Effacez cache (Ctrl+Shift+Del) |

---

## Version
- **Document Version**: 1.0
- **Updated**: 2024
- **Applicable to**: MN_RV Appointment System v1.0

---

**Tip**: Quand vous créez un sujet d'issues/support, incluez toujours:
1. Exacte texte d'erreur
2. Résultat d'exécution test_connection.php
3. Logs (F12 console + error.log)
