# Documentation API REST

## Vue d'ensemble

Cette application expose plusieurs endpoints API pour:
- Soumettre des rendez-vous (patient)
- Gérer les rendez-vous (admin)
- Gérer les médecins (admin)
- Authentification (admin)

**Base URL**: `http://localhost/MN_RV/`

**Format réponse**: JSON (UTF-8)

**Authentification**: Sessions PHP (cookies)

---

## 🔐 Authentification

### POST /auth.php

**Purpose**: Authentifier un utilisateur administrateur

**Request**:
```http
POST /auth.php HTTP/1.1
Content-Type: application/x-www-form-urlencoded

action=login&username=admin&password=admin123
```

**Response - Succès (200)**:
```json
{
  "success": true,
  "message": "Connecté avec succès"
}
```

**Response - Erreur (401)**:
```json
{
  "success": false,
  "message": "Identifiant ou mot de passe incorrect"
}
```

**Headers Set**:
```
Set-Cookie: PHPSESSID=...; Path=/; HttpOnly
```

---

### POST /auth.php (logout)

**Purpose**: Déconnecter l'utilisateur actuel

**Request**:
```http
POST /auth.php HTTP/1.1
Content-Type: application/x-www-form-urlencoded

action=logout
```

**Response (302 Redirect)**:
```
Location: login.php
```

---

## 📋 Rendez-vous Patient

### POST /process_appointment.php

**Purpose**: Soumettre un nouveau rendez-vous (formulaire patient)

**Authentication**: Aucune (endpoint public)

**Request Headers**:
```http
POST /process_appointment.php HTTP/1.1
Content-Type: application/x-www-form-urlencoded
```

**Request Body**:
```
firstName=Jean&lastName=Dupont&email=jean@example.com&phone=%2B33123456789&age=35&gender=Homme&specialty=Cardiologie&doctor=Dr.%20Pierre%20Leclerc&appointmentDate=2024-02-15&appointmentTime=14%3A30&reason=Bilan%20cardiaque&notes=
```

**Request Parameters**:
| Paramètre | Type | Longueur | Requis | Notes |
|-----------|------|----------|--------|-------|
| firstName | string | 100 | ✓ | Prénom patient |
| lastName | string | 100 | ✓ | Nom patient |
| email | string | 255 | ✓ | Email valide |
| phone | string | 20 | ✓ | Format: +XX ou 10 chiffres |
| age | integer | - | ✓ | Entre 0 et 150 |
| gender | string | 50 | ✓ | Homme/Femme/Autre |
| specialty | string | 100 | ✓ | Cardiologie/Pédiatrie |
| doctor | string | 100 | ✓ | Nom du médecin |
| appointmentDate | date | - | ✓ | Format: YYYY-MM-DD, futur |
| appointmentTime | time | - | ✓ | Format: HH:MM, 08:00-18:00 |
| reason | string | 500 | ✓ | Raison du rendez-vous |
| notes | string | 500 | ✗ | Notes optionnelles |

**Response - Succès (200)**:
```json
{
  "success": true,
  "message": "Rendez-vous réservé avec succès! Un email de confirmation a été envoyé.",
  "appointmentId": 42
}
```

**Response - Erreur Validation (400)**:
```json
{
  "success": false,
  "message": "Erreurs de validation",
  "errors": {
    "firstName": "Le prénom est obligatoire",
    "email": "Email invalide"
  }
}
```

**Response - Erreur Serveur (500)**:
```json
{
  "success": false,
  "message": "Erreur lors de l'enregistrement du rendez-vous"
}
```

---

## 👨‍⚕️ API Administration

### Authentification Requise

Tous les endpoints `/api_admin.php` nécessitent:
1. Une session PHP valide (`$_SESSION['admin']` défini)
2. Connexion préalable via `POST /auth.php`

**Erreur si non authentifié (401)**:
```json
{
  "success": false,
  "message": "Accès non autorisé. Veuillez vous connecter."
}
```

---

### GET /api_admin.php?action=list_appointments

**Purpose**: Lister tous les rendez-vous

**Request**:
```http
GET /api_admin.php?action=list_appointments HTTP/1.1
Cookie: PHPSESSID=...
```

**Response (200)**:
```json
{
  "success": true,
  "appointments": [
    {
      "id": 1,
      "firstName": "Jean",
      "lastName": "Dupont",
      "email": "jean@example.com",
      "phone": "+33123456789",
      "age": 35,
      "gender": "Homme",
      "specialty": "Cardiologie",
      "doctor": "Dr. Pierre Leclerc",
      "appointmentDate": "2024-02-15",
      "appointmentTime": "14:30",
      "reason": "Bilan cardiaque",
      "notes": "",
      "createdAt": "2024-01-20 10:30:00"
    }
  ]
}
```

---

### GET /api_admin.php?action=list_doctors

**Purpose**: Lister tous les médecins

**Request**:
```http
GET /api_admin.php?action=list_doctors HTTP/1.1
Cookie: PHPSESSID=...
```

**Response (200)**:
```json
{
  "success": true,
  "doctors": [
    {
      "id": 1,
      "name": "Dr. Pierre Leclerc",
      "specialty": "Cardiologie",
      "createdAt": "2024-01-01 00:00:00"
    },
    {
      "id": 2,
      "name": "Dr. Marie Bernstein",
      "specialty": "Cardiologie",
      "createdAt": "2024-01-01 00:00:00"
    }
  ]
}
```

---

### POST /api_admin.php

**Purpose**: Créer/Ajouter un médecin

**Request Headers**:
```http
POST /api_admin.php HTTP/1.1
Content-Type: application/x-www-form-urlencoded
Cookie: PHPSESSID=...
```

**Request Body**:
```
action=add_doctor&name=Dr.%20Jean%20Fontaine&specialty=Pédiatrie
```

**Parameters**:
| Paramètre | Type | Requis |
|-----------|------|--------|
| action | string | ✓ |  ="add_doctor" |
| name | string | ✓ | Nom du médecin |
| specialty | string | ✓ | Spécialité |

**Response - Succès (200)**:
```json
{
  "success": true,
  "message": "Médecin ajouté avec succès",
  "doctorId": 5
}
```

**Response - Erreur (400)**:
```json
{
  "success": false,
  "message": "Tous les champs sont obligatoires"
}
```

---

### POST /api_admin.php (Modifier rendez-vous)

**Purpose**: Mettre à jour un rendez-vous existant

**Request**:
```http
POST /api_admin.php HTTP/1.1
Content-Type: application/x-www-form-urlencoded
Cookie: PHPSESSID=...

action=update_appointment&id=1&doctor=Dr.%20Pierre%20Leclerc&appointmentDate=2024-02-20&appointmentTime=15%3A00
```

**Parameters**:
| Paramètre | Type | Requis |
|-----------|------|--------|
| action | string | ✓ | ="update_appointment" |
| id | integer | ✓ | ID du rendez-vous |
| doctor | string | ✗ | Nouveau médecin |
| appointmentDate | date | ✗ | Nouvelle date |
| appointmentTime | time | ✗ | Nouvelle heure |

**Response - Succès (200)**:
```json
{
  "success": true,
  "message": "Rendez-vous mis à jour avec succès"
}
```

---

### POST /api_admin.php (Supprimer rendez-vous)

**Purpose**: Supprimer un rendez-vous

**Request**:
```http
POST /api_admin.php HTTP/1.1
Content-Type: application/x-www-form-urlencoded
Cookie: PHPSESSID=...

action=delete_appointment&id=1
```

**Parameters**:
| Paramètre | Type |
|-----------|------|
| action | ="delete_appointment" |
| id | ID du rendez-vous |

**Response (200)**:
```json
{
  "success": true,
  "message": "Rendez-vous supprimé avec succès"
}
```

---

### POST /api_admin.php (Supprimer médecin)

**Purpose**: Supprimer un médecin

**Request**:
```http
POST /api_admin.php HTTP/1.1
Content-Type: application/x-www-form-urlencoded
Cookie: PHPSESSID=...

action=delete_doctor&id=5
```

**Response (200)**:
```json
{
  "success": true,
  "message": "Médecin supprimé avec succès"
}
```

---

## 🔧 Codes de Statut HTTP

| Code | Signification |
|------|---------------|
| 200 | Succès - Opération réalisée |
| 400 | Erreur Client - Données invalides |
| 401 | Non Authentifié - Session requise |
| 500 | Erreur Serveur - Exception BD |

---

## 📊 Format d'Erreur Standard

Toutes les erreurs retournent:
```json
{
  "success": false,
  "message": "Description de l'erreur",
  "errors": {
    "fieldName": "Message de validation"
  }
}
```

---

## 🧪 Exemples cURL

### Soumettre un rendez-vous
```bash
curl -X POST http://localhost/MN_RV/process_appointment.php \
  -d "firstName=Jean&lastName=Dupont&email=jean@example.com&phone=0123456789&age=35&gender=Homme&specialty=Cardiologie&doctor=Dr.%20Pierre%20Leclerc&appointmentDate=2024-02-15&appointmentTime=14:30&reason=Bilan&notes=" \
  -H "Content-Type: application/x-www-form-urlencoded"
```

### Récupérer le diagnostic
```bash
curl -X GET http://localhost/MN_RV/test_connection.php
```

### Se connecter (admin)
```bash
curl -X POST http://localhost/MN_RV/auth.php \
  -c cookies.txt \
  -d "action=login&username=admin&password=admin123" \
  -H "Content-Type: application/x-www-form-urlencoded"
```

### Liste des rendez-vous (authentifié)
```bash
curl -X GET http://localhost/MN_RV/api_admin.php?action=list_appointments \
  -b cookies.txt
```

### Ajouter un médecin
```bash
curl -X POST http://localhost/MN_RV/api_admin.php \
  -b cookies.txt \
  -d "action=add_doctor&name=Dr.%20Test&specialty=Cardiologie" \
  -H "Content-Type: application/x-www-form-urlencoded"
```

---

## 📱 Intégration JavaScript

### Exemple: Soumettre dans une Single Page App

```javascript
async function submitAppointment(formData) {
  try {
    const response = await fetch('/MN_RV/process_appointment.php', {
      method: 'POST',
      body: formData
    });
    
    const data = await response.json();
    
    if (data.success) {
      console.log('Rendez-vous créé:', data.appointmentId);
      return data;
    } else {
      console.error('Erreur:', data.message);
      return null;
    }
  } catch (error) {
    console.error('Erreur réseau:', error);
    return null;
  }
}
```

### Exemple: Récupérer les rendez-vous (Admin)

```javascript
async function getAppointments() {
  const response = await fetch('/MN_RV/api_admin.php?action=list_appointments');
  const data = await response.json();
  
  if (data.success) {
    return data.appointments;
  }
  return [];
}
```

---

## ⚠️ Notes de Sécurité

1. **Prepared Statements**: Tous les accès BD utilisent PDO prepared statements
2. **Sessions**: Admin authentification via sessions PHP + password_hash
3. **Headers**: `X-Content-Type-Options: nosniff` pour prévenir les attaques XSS
4. **Output Buffer**: `ob_start()/ob_clean()` pour éviter HTML injection dans JSON
5. **Validation**: Serveur-side validation sur tous les fields

---

## 🔄 Flux de Sécurité

```
Patient Form → validation client → POST /process_appointment.php
                                          ↓
                              validation serveur
                                        ↓
                              PDO prepared statement
                                        ↓
                              JSON response
                                        ↓
                              Client: validation de type
```

---

## Limitations Actuelles

1. Pas de paginationde sur les listes (tous les enregistrements retournés)
2. Pas de filtering côté serveur (à implémenter si > 1000 rendez-vous)
3. Pas de cache (chaque requête va à la BD)
4. Emails non fonctionnels en localhost (limitation XAMPP)

---

## Version
- **API Version**: 1.0
- **Last Updated**: 2024
- **PHP Version Required**: 7.4+
- **Database**: MySQL 5.7+

---

## Support

Pour les erreurs d'API:
1. Vérifiez `test_connection.php` pour état du système
2. Vérifiez console (F12) pour client-side errors
3. Vérifiez logs Apache pour server-side errors
4. Consultez TROUBLESHOOTING.md pour diagnostics complets
