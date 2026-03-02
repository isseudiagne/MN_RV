// ==================== DOCTORS DATA ====================
const doctorsBySpecialty = {
    'Cardiologie': ['Dr. Jean Dupont', 'Dr. Marie Lefebvre', 'Dr. Pierre Martin'],
    'Pédiatrie': ['Dr. Sophie Bernard', 'Dr. Luc Rousseau', 'Dr. Emma Dubois']
};

// ==================== PAGE INITIALIZATION ====================
document.addEventListener('DOMContentLoaded', function() {
    const appointmentForm = document.getElementById('appointmentForm');
    const specialtySelect = document.getElementById('specialty');
    const doctorSelect = document.getElementById('doctor');

    // Update doctors when specialty changes
    if (specialtySelect) {
        specialtySelect.addEventListener('change', function() {
            updateDoctors();
        });
    }

    // Set minimum date to today
    if (document.getElementById('appointmentDate')) {
        const today = new Date().toISOString().split('T')[0];
        document.getElementById('appointmentDate').setAttribute('min', today);
    }

    // Handle form submission
    if (appointmentForm) {
        appointmentForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            
            if (validateForm()) {
                await submitForm();
            }
        });
    }
});

// ==================== UPDATE DOCTORS LIST ====================
function updateDoctors() {
    const specialty = document.getElementById('specialty').value;
    const doctorSelect = document.getElementById('doctor');
    
    doctorSelect.innerHTML = '<option value="">-- Sélectionner un médecin --</option>';
    
    if (specialty && doctorsBySpecialty[specialty]) {
        doctorsBySpecialty[specialty].forEach(doctor => {
            const option = document.createElement('option');
            option.value = doctor;
            option.textContent = doctor;
            doctorSelect.appendChild(option);
        });
    }
}

// ==================== FORM VALIDATION ====================
function validateForm() {
    const fields = [
        { id: 'firstName', errorId: 'firstNameError', message: 'Le prénom est obligatoire' },
        { id: 'lastName', errorId: 'lastNameError', message: 'Le nom est obligatoire' },
        { id: 'email', errorId: 'emailError', message: 'Email invalide', type: 'email' },
        { id: 'phone', errorId: 'phoneError', message: 'Téléphone invalide', type: 'phone' },
        { id: 'age', errorId: 'ageError', message: 'Âge invalide', type: 'age' },
        { id: 'gender', errorId: 'genderError', message: 'Le genre est obligatoire' },
        { id: 'specialty', errorId: 'specialtyError', message: 'La spécialité est obligatoire' },
        { id: 'doctor', errorId: 'doctorError', message: 'Le médecin est obligatoire' },
        { id: 'appointmentDate', errorId: 'appointmentDateError', message: 'La date est obligatoire', type: 'date' },
        { id: 'appointmentTime', errorId: 'appointmentTimeError', message: 'L\'heure est obligatoire' },
        { id: 'reason', errorId: 'reasonError', message: 'Le motif est obligatoire' }
    ];

    let isValid = true;
    let firstError = null;

    fields.forEach(field => {
        const element = document.getElementById(field.id);
        const errorElement = document.getElementById(field.errorId);
        let valid = true;
        let message = field.message;

        if (!element.value.trim()) {
            valid = false;
        } else if (field.type === 'email') {
            valid = validateEmail(element.value);
        } else if (field.type === 'phone') {
            valid = validatePhone(element.value);
        } else if (field.type === 'age') {
            const age = parseInt(element.value);
            valid = age >= 0 && age <= 150;
        } else if (field.type === 'date') {
            valid = new Date(element.value) >= new Date(new Date().setHours(0, 0, 0, 0));
        }

        if (!valid) {
            isValid = false;
            errorElement.textContent = message;
            errorElement.classList.add('show');
            if (!firstError) firstError = element;
        } else {
            errorElement.classList.remove('show');
        }
    });

    // Check consent
    const consentElement = document.getElementById('consent');
    const consentError = document.getElementById('consentError');
    if (!consentElement.checked) {
        isValid = false;
        consentError.textContent = 'Vous devez accepter les conditions';
        consentError.classList.add('show');
        if (!firstError) firstError = consentElement;
    } else {
        consentError.classList.remove('show');
    }

    if (firstError) {
        firstError.focus();
        firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }

    return isValid;
}

// ==================== EMAIL VALIDATION ====================
function validateEmail(email) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
}

// ==================== PHONE VALIDATION ====================
function validatePhone(phone) {
    const phoneRegex = /^\+?[0-9\s\-\.]{9,}$/;
    return phoneRegex.test(phone);
}

// ==================== FORM SUBMISSION ====================
async function submitForm() {
    const form = document.getElementById('appointmentForm');
    const formData = new FormData(form);

    try {
        const response = await fetch('process_appointment.php', {
            method: 'POST',
            body: formData
        });

        // Vérifier le type de contenu retourné
        const contentType = response.headers.get('content-type') || '';

        if (!contentType.includes('application/json')) {
            // Le serveur a retourné du HTML au lieu de JSON
            const text = await response.text();
            console.error('Réponse serveur non-JSON:', text);
            
            // Afficher les détails de l'erreur
            let errorMsg = text.trim();
            if (errorMsg.length > 200) {
                errorMsg = errorMsg.substring(0, 200) + '...';
            }
            
            showErrorMessage('Erreur serveur: ' + errorMsg + '\n\nVérifiez la console (F12) pour plus de détails.');
            return;
        }

        // Parser le JSON
        let data;
        try {
            data = await response.json();
        } catch (e) {
            console.error('Erreur parsing JSON:', e);
            showErrorMessage('Erreur de réponse serveur. Réessayez ou contactez l\'administrateur.');
            return;
        }

        // Traiter la réponse
        if (response.ok && data.success) {
            showSuccessMessage(data.message);
            form.reset();
            setTimeout(() => {
                location.reload();
            }, 2000);
        } else {
            // Erreurs de validation
            if (data.errors && typeof data.errors === 'object') {
                Object.keys(data.errors).forEach(field => {
                    const errorElement = document.getElementById(field + 'Error');
                    if (errorElement) {
                        errorElement.textContent = data.errors[field];
                        errorElement.classList.add('show');
                    }
                });
            } else {
                showErrorMessage(data.message || 'Une erreur est survenue');
            }
        }
    } catch (error) {
        console.error('Erreur fetch:', error);
        showErrorMessage('Erreur de connexion: ' + error.message);
    }
}

// ==================== SHOW MESSAGES ====================
function showSuccessMessage(message) {
    const messageDiv = document.createElement('div');
    messageDiv.className = 'success-message show';
    messageDiv.style.position = 'fixed';
    messageDiv.style.top = '20px';
    messageDiv.style.right = '20px';
    messageDiv.style.zIndex = '10000';
    messageDiv.style.maxWidth = '400px';
    messageDiv.textContent = message;
    document.body.appendChild(messageDiv);

    setTimeout(() => {
        messageDiv.remove();
    }, 5000);
}

function showErrorMessage(message) {
    const messageDiv = document.createElement('div');
    messageDiv.className = 'error-alert show';
    messageDiv.style.position = 'fixed';
    messageDiv.style.top = '20px';
    messageDiv.style.right = '20px';
    messageDiv.style.zIndex = '10000';
    messageDiv.style.maxWidth = '400px';
    messageDiv.textContent = message;
    document.body.appendChild(messageDiv);

    setTimeout(() => {
        messageDiv.remove();
    }, 5000);
}
