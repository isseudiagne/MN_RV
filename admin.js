// ==================== ADMIN INITIALIZATION ====================
document.addEventListener('DOMContentLoaded', function() {
    setupTabs();
    loadDashboard();
    loadAppointments();
    loadDoctors();
    setupEventListeners();
    setupSearch();
});

// ==================== SETUP TABS ====================
function setupTabs() {
    const menuLinks = document.querySelectorAll('.admin-menu .menu-link');
    menuLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            
            // Remove active class from all links and tabs
            menuLinks.forEach(l => l.classList.remove('active'));
            document.querySelectorAll('.admin-tab').forEach(tab => tab.classList.remove('active'));
            
            // Add active class to clicked link and corresponding tab
            this.classList.add('active');
            const tabId = this.getAttribute('data-tab');
            document.getElementById(tabId).classList.add('active');
        });
    });
}

// ==================== LOAD DASHBOARD ====================
function loadDashboard() {
    loadStatistics();
    loadRecentAppointments();
}

function loadStatistics() {
    fetch('api_admin.php?action=getStatistics')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                document.getElementById('totalAppointments').textContent = data.total;
                document.getElementById('pendingAppointments').textContent = data.pending;
                document.getElementById('confirmedAppointments').textContent = data.confirmed;
                document.getElementById('cancelledAppointments').textContent = data.cancelled;
                document.getElementById('cardiologyCount').textContent = data.cardiology;
                document.getElementById('pediatricsCount').textContent = data.pediatrics;
            }
        })
        .catch(error => console.error('Erreur:', error));
}

function loadRecentAppointments() {
    fetch('api_admin.php?action=getRecentAppointments&limit=5')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const tbody = document.getElementById('recentAppointmentsTable');
                tbody.innerHTML = '';
                
                if (data.appointments.length === 0) {
                    tbody.innerHTML = '<tr><td colspan="5" class="text-center">Aucun rendez-vous</td></tr>';
                } else {
                    data.appointments.forEach(apt => {
                        const row = document.createElement('tr');
                        row.innerHTML = `
                            <td>${apt.first_name} ${apt.last_name}</td>
                            <td>${apt.specialty}</td>
                            <td>${formatDate(apt.appointment_date)}</td>
                            <td>${apt.appointment_time}</td>
                            <td><span class="status-badge status-${getStatusClass(apt.status)}">${apt.status}</span></td>
                        `;
                        tbody.appendChild(row);
                    });
                }
            }
        })
        .catch(error => console.error('Erreur:', error));
}

// ==================== LOAD APPOINTMENTS ====================
function loadAppointments(search = '', status = '') {
    let url = 'api_admin.php?action=getAppointments';
    if (search) url += '&search=' + encodeURIComponent(search);
    if (status) url += '&status=' + encodeURIComponent(status);

    fetch(url)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const tbody = document.getElementById('appointmentsTable');
                tbody.innerHTML = '';
                
                if (data.appointments.length === 0) {
                    tbody.innerHTML = '<tr><td colspan="10" class="text-center">Aucun rendez-vous trouvé</td></tr>';
                } else {
                    data.appointments.forEach(apt => {
                        const row = document.createElement('tr');
                        row.innerHTML = `
                            <td>${apt.id}</td>
                            <td>${apt.first_name} ${apt.last_name}</td>
                            <td>${apt.email}</td>
                            <td>${apt.phone}</td>
                            <td>${apt.specialty}</td>
                            <td>${apt.doctor}</td>
                            <td>${formatDate(apt.appointment_date)}</td>
                            <td>${apt.appointment_time}</td>
                            <td><span class="status-badge status-${getStatusClass(apt.status)}">${apt.status}</span></td>
                            <td>
                                <div class="action-buttons">
                                    <button class="btn-edit" onclick="openAppointmentModal(${apt.id})">Éditer</button>
                                    <button class="btn-delete" onclick="deleteAppointmentDirect(${apt.id})">Supprimer</button>
                                </div>
                            </td>
                        `;
                        tbody.appendChild(row);
                    });
                }
            }
        })
        .catch(error => console.error('Erreur:', error));
}

// ==================== LOAD DOCTORS ====================
function loadDoctors() {
    fetch('api_admin.php?action=getDoctors')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const tbody = document.getElementById('doctorsTable');
                tbody.innerHTML = '';
                
                if (data.doctors.length === 0) {
                    tbody.innerHTML = '<tr><td colspan="6" class="text-center">Aucun médecin</td></tr>';
                } else {
                    data.doctors.forEach(doctor => {
                        const row = document.createElement('tr');
                        row.innerHTML = `
                            <td>${doctor.id}</td>
                            <td>${doctor.name}</td>
                            <td>${doctor.specialty}</td>
                            <td>${doctor.phone}</td>
                            <td>${doctor.email}</td>
                            <td>
                                <div class="action-buttons">
                                    <button class="btn-edit" onclick="openDoctorModal(${doctor.id})">Éditer</button>
                                    <button class="btn-delete" onclick="deleteDoctor(${doctor.id})">Supprimer</button>
                                </div>
                            </td>
                        `;
                        tbody.appendChild(row);
                    });
                }
            }
        })
        .catch(error => console.error('Erreur:', error));
}

// ==================== SETUP EVENT LISTENERS ====================
function setupEventListeners() {
    // Filter status change
    const filterStatus = document.getElementById('filterStatus');
    if (filterStatus) {
        filterStatus.addEventListener('change', function() {
            loadAppointments(document.getElementById('searchAppointment').value, this.value);
        });
    }

    // Appointment edit form
    const appointmentEditForm = document.getElementById('appointmentEditForm');
    if (appointmentEditForm) {
        appointmentEditForm.addEventListener('submit', function(e) {
            e.preventDefault();
            updateAppointment();
        });
    }

    // Doctor form
    const doctorForm = document.getElementById('doctorForm');
    if (doctorForm) {
        doctorForm.addEventListener('submit', function(e) {
            e.preventDefault();
            saveDoctor();
        });
    }
}

// ==================== SETUP SEARCH ====================
function setupSearch() {
    const searchInput = document.getElementById('searchAppointment');
    if (searchInput) {
        let searchTimeout;
        searchInput.addEventListener('input', function() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                loadAppointments(this.value, document.getElementById('filterStatus').value);
            }, 300);
        });
    }
}

// ==================== OPEN APPOINTMENT MODAL ====================
function openAppointmentModal(appointmentId) {
    fetch(`api_admin.php?action=getAppointmentDetail&id=${appointmentId}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const apt = data.appointment;
                document.getElementById('appointmentId').value = apt.id;
                document.getElementById('modalPatientName').textContent = apt.first_name + ' ' + apt.last_name;
                document.getElementById('modalPatientEmail').textContent = apt.email;
                document.getElementById('modalPatientPhone').textContent = apt.phone;
                document.getElementById('modalPatientAge').textContent = apt.age;
                document.getElementById('modalReason').textContent = apt.reason;
                document.getElementById('modalStatus').value = apt.status;
                document.getElementById('modalNotes').value = apt.notes || '';
                
                document.getElementById('appointmentModal').classList.add('show');
            }
        })
        .catch(error => console.error('Erreur:', error));
}

// ==================== CLOSE MODALS ====================
function closeModal() {
    document.getElementById('appointmentModal').classList.remove('show');
}

function closeDoctorModal() {
    document.getElementById('doctorModal').classList.remove('show');
    document.getElementById('doctorForm').reset();
    document.getElementById('doctorId').value = '';
}

// ==================== UPDATE APPOINTMENT ====================
function updateAppointment() {
    const formData = new FormData();
    formData.append('action', 'updateAppointment');
    formData.append('id', document.getElementById('appointmentId').value);
    formData.append('status', document.getElementById('modalStatus').value);
    formData.append('notes', document.getElementById('modalNotes').value);

    fetch('api_admin.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showMessage('Rendez-vous mis à jour avec succès!', 'success');
            closeModal();
            loadAppointments();
            loadDashboard();
        } else {
            showMessage(data.message || 'Erreur lors de la mise à jour', 'error');
        }
    })
    .catch(error => {
        console.error('Erreur:', error);
        showMessage('Erreur de connexion', 'error');
    });
}

// ==================== DELETE APPOINTMENT ====================
function deleteAppointment() {
    if (confirm('Êtes-vous sûr de vouloir supprimer ce rendez-vous?')) {
        deleteAppointmentDirect(document.getElementById('appointmentId').value);
    }
}

function deleteAppointmentDirect(appointmentId) {
    if (confirm('Êtes-vous sûr de vouloir supprimer ce rendez-vous?')) {
        const formData = new FormData();
        formData.append('action', 'deleteAppointment');
        formData.append('id', appointmentId);

        fetch('api_admin.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showMessage('Rendez-vous supprimé avec succès!', 'success');
                closeModal();
                loadAppointments();
                loadDashboard();
            } else {
                showMessage(data.message || 'Erreur lors de la suppression', 'error');
            }
        })
        .catch(error => {
            console.error('Erreur:', error);
            showMessage('Erreur de connexion', 'error');
        });
    }
}

// ==================== OPEN DOCTOR MODAL ====================
function openDoctorModal(doctorId = null) {
    if (doctorId) {
        fetch(`api_admin.php?action=getDoctorDetail&id=${doctorId}`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const doctor = data.doctor;
                    document.getElementById('doctorId').value = doctor.id;
                    document.getElementById('doctorName').value = doctor.name;
                    document.getElementById('doctorSpecialty').value = doctor.specialty;
                    document.getElementById('doctorPhone').value = doctor.phone;
                    document.getElementById('doctorEmail').value = doctor.email;
                }
                document.getElementById('doctorModal').classList.add('show');
            })
            .catch(error => console.error('Erreur:', error));
    } else {
        document.getElementById('doctorForm').reset();
        document.getElementById('doctorId').value = '';
        document.getElementById('doctorModal').classList.add('show');
    }
}

// ==================== SAVE DOCTOR ====================
function saveDoctor() {
    const formData = new FormData();
    formData.append('action', 'saveDoctor');
    formData.append('id', document.getElementById('doctorId').value);
    formData.append('name', document.getElementById('doctorName').value);
    formData.append('specialty', document.getElementById('doctorSpecialty').value);
    formData.append('phone', document.getElementById('doctorPhone').value);
    formData.append('email', document.getElementById('doctorEmail').value);

    fetch('api_admin.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showMessage('Médecin enregistré avec succès!', 'success');
            closeDoctorModal();
            loadDoctors();
        } else {
            showMessage(data.message || 'Erreur lors de l\'enregistrement', 'error');
        }
    })
    .catch(error => {
        console.error('Erreur:', error);
        showMessage('Erreur de connexion', 'error');
    });
}

// ==================== DELETE DOCTOR ====================
function deleteDoctor(doctorId) {
    if (confirm('Êtes-vous sûr de vouloir supprimer ce médecin?')) {
        const formData = new FormData();
        formData.append('action', 'deleteDoctor');
        formData.append('id', doctorId);

        fetch('api_admin.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showMessage('Médecin supprimé avec succès!', 'success');
                loadDoctors();
            } else {
                showMessage(data.message || 'Erreur lors de la suppression', 'error');
            }
        })
        .catch(error => {
            console.error('Erreur:', error);
            showMessage('Erreur de connexion', 'error');
        });
    }
}

// ==================== UTILITY FUNCTIONS ====================
function formatDate(dateString) {
    const options = { year: 'numeric', month: '2-digit', day: '2-digit' };
    return new Date(dateString).toLocaleDateString('fr-FR', options);
}

function getStatusClass(status) {
    switch(status) {
        case 'En attente': return 'pending';
        case 'Confirmé': return 'confirmed';
        case 'Complété': return 'completed';
        case 'Annulé': return 'cancelled';
        default: return 'pending';
    }
}

function showMessage(message, type = 'info') {
    const messageDiv = document.createElement('div');
    messageDiv.className = type === 'success' ? 'success-message show' : 'error-alert show';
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

// Close modal when clicking outside
window.addEventListener('click', function(event) {
    const appointmentModal = document.getElementById('appointmentModal');
    const doctorModal = document.getElementById('doctorModal');
    
    if (event.target === appointmentModal) {
        closeModal();
    }
    if (event.target === doctorModal) {
        closeDoctorModal();
    }
});

// ==================== LOGOUT ====================
function logout() {
    if (confirm('Êtes-vous sûr de vouloir vous déconnecter?')) {
        const formData = new FormData();
        formData.append('action', 'logout');

        fetch('auth.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Redirection vers la page de connexion
                window.location.href = 'login.php';
            }
        })
        .catch(error => {
            console.error('Erreur:', error);
            // Redirecter même si fetch échoue
            window.location.href = 'login.php';
        });
    }
}
