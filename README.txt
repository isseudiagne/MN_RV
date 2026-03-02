Configuration et Installation de l'Application de Prise de Rendez-vous

# Application de Gestion de Rendez-vous Médicaux
Application complète de prise de rendez-vous en ligne pour la Cardiologie et la Pédiatrie

## Fonctionnalités

### Pour les Patients
- ✅ Formulaire de prise de rendez-vous intuitif et responsive
- ✅ Sélection de la spécialité (Cardiologie, Pédiatrie)
- ✅ Sélection du médecin selon la spécialité
- ✅ Choix de la date et de l'heure du rendez-vous
- ✅ Validation complète des données en temps réel
- ✅ Confirmation par email
- ✅ Interface moderne et conviviale

### Pour l'Administrateur
- ✅ Tableau de bord avec statistiques en temps réel
- ✅ Gestion complète des rendez-vous (CRUD)
  - Visualiser tous les rendez-vous
  - Modifier le statut et les notes
  - Supprimer les rendez-vous
  - Recherche et filtrage avancés
- ✅ Gestion des médecins
  - Ajouter/modifier/supprimer des médecins
  - Assigner les médecins par spécialité
- ✅ Statistiques et rapports
  - Nombre total de rendez-vous
  - Rendez-vous par statut
  - Rendez-vous par spécialité
- ✅ Interface d'administration intuitive

## Prérequis

- PHP 7.4 ou supérieur
- MySQL/MariaDB
- XAMPP ou serveur web compatible
- Navigateur web moderne

## Installation

### 1. Configuration de la Base de Données

1. Ouvrez phpMyAdmin (http://localhost/phpmyadmin)
2. Créez une nouvelle base de données nommée `clinic_appointments`
3. Importez le fichier `database.sql` :
   - Allez dans l'onglet "Importer"
   - Sélectionnez le fichier `database.sql`
   - Cliquez sur "Exécuter"

Ou exécutez les commandes SQL directement depuis phpMyAdmin

### 2. Configuration PHP

1. Vérifiez que vous avez accès à `c:\xampp\htdocs\MN_RV`
2. Vérifiez que la fonction `mail()` est configurée dans PHP pour les notifications par email

### 3. Lancement de l'Application

1. Démarrez XAMPP (Apache et MySQL)
2. Accédez à l'application :
   - **Page Client**: http://localhost/MN_RV/
   - **Page Admin**: http://localhost/MN_RV/admin.php

## Structure des Fichiers

```
MN_RV/
├── index.php                 # Page d'accueil et formulaire de rendez-vous
├── admin.php                 # Interface d'administration
├── config.php                # Configuration de la base de données
├── process_appointment.php    # Traitement des formulaires de rendez-vous
├── api_admin.php             # API REST pour l'administration
├── script.js                 # JavaScript côté client
├── admin.js                  # JavaScript pour l'administration
├── styles.css                # Feuille de styles
├── database.sql              # Script SQL pour la base de données
└── README.txt                # Ce fichier
```

## Utilisation

### Pour les Patients

1. Accédez à http://localhost/MN_RV/
2. Remplissez le formulaire de prise de rendez-vous
3. Sélectionnez votre spécialité et médecin
4. Choisissez une date et heure disponible
5. Cliquez sur "Confirmer le rendez-vous"
6. Vous recevrez une confirmation par email

### Pour les Administrateurs

1. Accédez à http://localhost/MN_RV/admin.php
2. Utilisez le menu latéral pour naviguer entre les sections

#### Tableau de Bord
- Visualisez les statistiques en temps réel
- Consultez les rendez-vous récents
- Obtenez un aperçu général de l'activité

#### Gestion des Rendez-vous
- Recherchez des rendez-vous par nom ou email
- Filtrez par statut (En attente, Confirmé, Complété, Annulé)
- Cliquez sur "Éditer" pour modifier le statut et les notes
- Cliquez sur "Supprimer" pour supprimer un rendez-vous

#### Gestion des Médecins
- Ajouter un nouveau médecin
- Modifier les informations d'un médecin
- Supprimer un médecin
- Attribuer une spécialité à chaque médecin

#### Statistiques
- Visualisez le nombre de rendez-vous par spécialité
- Consultez les statistiques complètes

## Configuration Avancée

### Modifier les Horaires d'Ouverture

Éditez le fichier `index.php` et modifiez la section "Horaires d'ouverture":
```html
<div class="hours">
    <p><strong>Lundi - Vendredi:</strong> 08:00 - 18:00</p>
    <p><strong>Samedi:</strong> 08:00 - 13:00</p>
    <p><strong>Dimanche & Jours fériés:</strong> Fermé</p>
</div>
```

### Modifier les Heures de Consultation

Éditez le fichier `index.php` et modifiez les options du sélecteur de temps.

### Configuration de l'Email

Pour que les confirmations par email fonctionnent:
1. Configurez votre serveur SMTP dans `php.ini`
2. Ou utilisez un service de mail tiers (SendGrid, Mailgun, etc.)

Exemple de configuration dans `php.ini`:
```ini
[mail function]
SMTP = smtp.gmail.com
smtp_port = 587
sendmail_from = contact@clinique.com
```

### Ajouter l'Authentification Admin (Recommandé)

Pour une sécurité renforcée, créez un système d'authentification:

1. Créez une table `admin_users`:
```sql
CREATE TABLE admin_users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

2. Décommentez les lignes de vérification dans `api_admin.php`:
```php
// session_start();
// if (!isset($_SESSION['admin'])) {
//     http_response_code(401);
//     die(json_encode(['success' => false, 'message' => 'Non autorisé']));
// }
```

## Sécurité

⚠️ **Notes Importantes:**

1. **Authentification**: Actuellement, la page admin n'est pas protégée par mot de passe. Ajoutez une authentification en production.

2. **Validations**: Toutes les données sont validées côté serveur. Validations côté client fournies comme amélioration UX.

3. **SQL Injection**: Utilisation de requêtes préparées pour prévenir les injections SQL.

4. **HTTPS**: En production, utilisez HTTPS pour sécuriser les transmissions de données.

5. **Données SensiblesRequêtes**: Ne stockez pas les données sensibles en plain text.

## Dépannage

### La base de données n'existe pas
- Créez-la via phpMyAdmin ou exécutez directement le script SQL

### Les rendez-vous ne s'affichent pas
- Vérifiez la connexion à la base de données dans `config.php`
- Assurez-vous que MySQL est en cours d'exécution

### Les emails ne sont pas envoyés
- Vérifiez la configuration SMTP dans `php.ini`
- Testez la fonction `mail()` avec un script simple

### Erreurs JavaScript
- Vérifiez la console du navigateur (F12)
- Assurez-vous que les fichiers `.js` sont correctement liés

## Support et Maintenance

Pour toute question ou assistance:
1. Consultez la documentation PHP officielle
2. Vérifiez les logs d'erreur de Apache et MySQL
3. Testez chaque fonctionnalité individuellement

## Licence

Cette application est fournie à titre d'exemple éducatif.

## Auteur

Créé comme solution complète de gestion de rendez-vous médicaux.

---

Version: 1.0.0
Date de création: Février 2026
