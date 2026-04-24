<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';
 
// Controleert of gebruiker ingelogd is als tandarts of admin
requireDentistOrAdmin();
 
$db = new Database();
$pdo = $db->getConnection();
$user_id = $_SESSION['user_id'];
 
// Haal tandarts gegevens op
$dentist_query = "SELECT u.*, dp.specialization, dp.experience_years, dp.bio, dp.rating, dp.total_ratings
          FROM users u
          LEFT JOIN dentist_profiles dp ON u.id = dp.user_id
          WHERE u.id = ?";
$dentist_stmt = $pdo->prepare($dentist_query);
$dentist_stmt->execute([$user_id]);
$dentist = $dentist_stmt->fetch();
 
// Haal komende afspraken op
$appointments_query = "SELECT a.*, u.first_name as patient_first_name, u.last_name as patient_last_name,
                 u.phone as patient_phone
          FROM appointments a
          JOIN users u ON a.patient_id = u.id
          WHERE a.dentist_id = ? AND a.status != 'cancelled'
          AND a.appointment_date >= CURDATE()
          ORDER BY a.appointment_date ASC, a.appointment_time ASC";
$appointments_stmt = $pdo->prepare($appointments_query);
$appointments_stmt->execute([$user_id]);
$appointments = $appointments_stmt->fetchAll();
 
// Haal patiënten op
$patients_query = "SELECT u.*, COUNT(a.id) as total_appointments
          FROM users u
          LEFT JOIN appointments a ON u.id = a.patient_id
          WHERE u.user_type = 'patient' AND u.is_active = 1
          GROUP BY u.id
          ORDER BY u.first_name, u.last_name";
$patients_stmt = $pdo->prepare($patients_query);
$patients_stmt->execute();
$patients = $patients_stmt->fetchAll();
 
// Haal recente behandelingen op
$treatments_query = "SELECT th.*, u.first_name as patient_first_name, u.last_name as patient_last_name
          FROM treatment_history th
          JOIN users u ON th.patient_id = u.id
          WHERE th.dentist_id = ?
          ORDER BY th.treatment_date DESC LIMIT 5";
$treatments_stmt = $pdo->prepare($treatments_query);
$treatments_stmt->execute([$user_id]);
$treatments = $treatments_stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tandarts Dashboard - Online Tandarts Platform</title>
   
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/dashboard.css">
   
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
   
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="dashboard-page">
    <header class="dashboard-header">
        <div class="container">
            <div class="header-content">
                <div class="nav-brand">
                    <a href="index.php">
                        <i class="fas fa-tooth"></i>
                        <span>Moderne Tandarts</span>
                    </a>
                </div>
               
                <div class="header-nav">
                    <nav class="nav-menu">
                        <a href="#appointments" class="nav-link">
                            <i class="fas fa-calendar"></i>
                            Afspraken
                        </a>
                        <a href="#patients" class="nav-link">
                            <i class="fas fa-users"></i>
                            Patiënten
                        </a>
                        <a href="#treatments" class="nav-link">
                            <i class="fas fa-history"></i>
                            Behandelingen
                        </a>
                        <a href="profile.php" class="nav-link">
                            <i class="fas fa-user"></i>
                            Profiel Bewerken
                        </a>
                        <a href="index.php#pricing" class="nav-link">
                            <i class="fas fa-euro-sign"></i>
                            Tarieven
                        </a>
                    </nav>
                   
                    <div class="user-menu">
                        <div class="user-info">
                            <span class="user-name"><?= htmlspecialchars($_SESSION['user_name']) ?></span>
                            <span class="user-type"><?= ucfirst($_SESSION['user_type']) ?></span>
                        </div>
                        <div class="user-actions">
                            <a href="profile.php" class="btn btn-outline btn-sm">
                                <i class="fas fa-user-edit"></i>
                                Profiel Bewerken
                            </a>
                            <a href="logout.php" class="btn btn-outline btn-sm">
                                <i class="fas fa-sign-out-alt"></i>
                                Uitloggen
                            </a>
                        </div>
                    </div>
                </div>
               
                <div class="mobile-menu-toggle" id="mobileMenuToggle">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>
            </div>
        </div>
    </header>
 
    <main class="dashboard-main">
        <div class="container">
            <section class="quick-actions">
                <h2>Snelle acties</h2>
                <div class="actions-grid">
                    <div class="action-card" onclick="scrollToSection('appointments')">
                        <i class="fas fa-calendar-check"></i>
                        <h3>Afspraken vandaag</h3>
                        <p>Bekijk uw afspraken voor vandaag</p>
                    </div>
                    <div class="action-card" onclick="scrollToSection('patients')">
                        <i class="fas fa-users"></i>
                        <h3>Patiëntenlijst</h3>
                        <p>Beheer uw patiënten</p>
                    </div>
                    <div class="action-card" onclick="scrollToSection('treatments')">
                        <i class="fas fa-clipboard-list"></i>
                        <h3>Behandelingen</h3>
                        <p>Voeg behandelingen toe</p>
                    </div>
                    <div class="action-card" onclick="openModal('editProfileModal')">
                        <i class="fas fa-user-edit"></i>
                        <h3>Profiel bewerken</h3>
                        <p>Update uw gegevens</p>
                    </div>
                </div>
            </section>
 
            <section id="appointments" class="dashboard-section">
                <div class="section-header">
                    <h2>Komende afspraken</h2>
                    <span class="appointment-count"><?= count($appointments) ?> afspraken</span>
                </div>
               
                <div class="appointments-list">
                    <?php if (empty($appointments)): ?>
                        <div class="empty-state">
                            <i class="fas fa-calendar"></i>
                            <h3>Geen komende afspraken</h3>
                            <p>U heeft momenteel geen geplande afspraken.</p>
                        </div>
                    <?php else: ?>
                        <?php foreach ($appointments as $appointment): ?>
                            <div class="appointment-card">
                                <div class="appointment-date">
                                    <span class="day"><?= date('d', strtotime($appointment['appointment_date'])) ?></span>
                                    <span class="month"><?= formatDutchDate($appointment['appointment_date']) ?></span>
                                </div>
                                <div class="appointment-info">
                                    <h4><?= htmlspecialchars($appointment['patient_first_name'] . ' ' . $appointment['patient_last_name']) ?></h4>
                                    <p class="patient-info">
                                        <i class="fas fa-phone"></i>
                                        <?= htmlspecialchars($appointment['patient_phone'] ?? 'Geen telefoon') ?>
                                    </p>
                                    <p class="time">
                                        <i class="fas fa-clock"></i>
                                        <?= substr($appointment['appointment_time'], 0, 5) ?>
                                    </p>
                                    <?php if ($appointment['treatment_type']): ?>
                                        <p class="treatment">
                                            <i class="fas fa-tooth"></i>
                                            <?= htmlspecialchars($appointment['treatment_type']) ?>
                                        </p>
                                    <?php endif; ?>
                                    <?php if ($appointment['description']): ?>
                                        <p class="description">
                                            <i class="fas fa-comment"></i>
                                            <?= htmlspecialchars($appointment['description']) ?>
                                        </p>
                                    <?php endif; ?>
                                </div>
                                <div class="appointment-status">
                                    <span class="status status-<?= $appointment['status'] ?>">
                                        <?= ucfirst($appointment['status']) ?>
                                    </span>
                                </div>
                                <div class="appointment-actions">
                                    <button class="btn btn-sm btn-primary" onclick="confirmAppointment(<?= $appointment['id'] ?>)">
                                        <i class="fas fa-check"></i>
                                        Bevestigen
                                    </button>
                                    <button class="btn btn-sm btn-outline" onclick="editAppointment(<?= $appointment['id'] ?>)">
                                        <i class="fas fa-edit"></i>
                                        Bewerken
                                    </button>
                                    <button class="btn btn-sm btn-danger" onclick="cancelAppointment(<?= $appointment['id'] ?>)">
                                        <i class="fas fa-times"></i>
                                        Annuleren
                                    </button>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </section>
 
            <!-- Patients List -->
            <section id="patients" class="dashboard-section">
                <div class="section-header">
                    <h2>Mijn patiënten</h2>
                    <span class="patient-count"><?= count($patients) ?> patiënten</span>
                </div>
               
                <div class="patients-list">
                    <?php if (empty($patients)): ?>
                        <div class="empty-state">
                            <i class="fas fa-users"></i>
                            <h3>Geen patiënten</h3>
                            <p>U heeft nog geen patiënten.</p>
                        </div>
                    <?php else: ?>
                        <div class="patients-grid">
                            <?php foreach ($patients as $patient): ?>
                                <div class="patient-card">
                                    <div class="patient-avatar">
                                        <i class="fas fa-user"></i>
                                    </div>
                                    <div class="patient-info">
                                        <h4><?= htmlspecialchars($patient['first_name'] . ' ' . $patient['last_name']) ?></h4>
                                        <p class="patient-email"><?= htmlspecialchars($patient['email']) ?></p>
                                        <p class="patient-phone"><?= htmlspecialchars($patient['phone'] ?? 'Geen telefoon') ?></p>
                                        <p class="appointment-count">
                                            <i class="fas fa-calendar"></i>
                                            <?= $patient['total_appointments'] ?> afspraken
                                        </p>
                                    </div>
                                    <div class="patient-actions">
                                        <button class="btn btn-sm btn-outline" onclick="viewPatient(<?= $patient['id'] ?>)">
                                            <i class="fas fa-eye"></i>
                                            Bekijken
                                        </button>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </section>
 
            <!-- Recent Treatments -->
            <section id="treatments" class="dashboard-section">
                <div class="section-header">
                    <h2>Recente behandelingen</h2>
                    <a href="treatment-history.php" class="btn btn-outline">
                        <i class="fas fa-eye"></i>
                        Alles bekijken
                    </a>
                </div>
               
                <div class="history-list">
                    <?php if (empty($treatments)): ?>
                        <div class="empty-state">
                            <i class="fas fa-history"></i>
                            <h3>Geen behandelingen</h3>
                            <p>U heeft nog geen behandelingen uitgevoerd.</p>
                        </div>
                    <?php else: ?>
                        <?php foreach ($treatments as $treatment): ?>
                            <div class="history-item">
                                <div class="history-date">
                                    <?= formatDutchDate($treatment['treatment_date']) ?>
                                </div>
                                <div class="history-info">
                                    <h4><?= htmlspecialchars($treatment['treatment_name']) ?></h4>
                                    <p class="patient">
                                        <?= htmlspecialchars($treatment['patient_first_name'] . ' ' . $treatment['patient_last_name']) ?>
                                    </p>
                                    <?php if ($treatment['description']): ?>
                                        <p class="description"><?= htmlspecialchars($treatment['description']) ?></p>
                                    <?php endif; ?>
                                </div>
                                <?php if ($treatment['cost']): ?>
                                    <div class="history-cost">
                                        €<?= number_format($treatment['cost'], 2) ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </section>
 
            <section id="profile" class="dashboard-section">
                <div class="section-header">
                    <h2>Mijn profiel</h2>
                    <button class="btn btn-outline" onclick="openModal('editProfileModal')">
                        <i class="fas fa-edit"></i>
                        Bewerken
                    </button>
                </div>
               
                <div class="profile-grid">
                    <div class="profile-card">
                        <h3>Persoonlijke gegevens</h3>
                        <div class="profile-info">
                            <div class="info-item">
                                <label>Naam:</label>
                                <span><?= htmlspecialchars($dentist['first_name'] . ' ' . $dentist['last_name']) ?></span>
                            </div>
                            <div class="info-item">
                                <label>E-mail:</label>
                                <span><?= htmlspecialchars($dentist['email']) ?></span>
                            </div>
                            <div class="info-item">
                                <label>Telefoon:</label>
                                <span><?= htmlspecialchars($dentist['phone'] ?? 'Niet ingevuld') ?></span>
                            </div>
                        </div>
                    </div>
                   
                    <div class="profile-card">
                        <h3>Professionele gegevens</h3>
                        <div class="profile-info">
                            <div class="info-item">
                                <label>Specialisatie:</label>
                                <span><?= htmlspecialchars($dentist['specialization'] ?? 'Niet ingevuld') ?></span>
                            </div>
                            <div class="info-item">
                                <label>Ervaring:</label>
                                <span><?= $dentist['experience_years'] ?? 0 ?> jaar</span>
                            </div>
                            <div class="info-item">
                                <label>Beoordeling:</label>
                                <span>
                                    <?php
                                    $rating = floatval($dentist['rating']);
                                    for ($i = 1; $i <= 5; $i++):
                                        if ($i <= $rating): ?>
                                            <i class="fas fa-star" style="color: #f39c12;"></i>
                                        <?php elseif ($i - 0.5 <= $rating): ?>
                                            <i class="fas fa-star-half-alt" style="color: #f39c12;"></i>
                                        <?php else: ?>
                                            <i class="far fa-star" style="color: #ddd;"></i>
                                        <?php endif;
                                    endfor; ?>
                                    (<?= number_format($rating, 1) ?>/5)
                                </span>
                            </div>
                        </div>
                    </div>
                   
                    <?php if ($dentist['bio']): ?>
                        <div class="profile-card">
                            <h3>Biografie</h3>
                            <div class="profile-info">
                                <p><?= htmlspecialchars($dentist['bio']) ?></p>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </section>
 
            <!-- Profile Management -->
            <section id="profile" class="dashboard-section">
                <div class="section-header">
                    <h2>Profiel Beheer</h2>
                    <a href="profile.php" class="btn btn-primary">
                        <i class="fas fa-user-edit"></i>
                        Profiel Bewerken
                    </a>
                </div>
               
                <div class="profile-overview">
                    <div class="profile-card">
                        <h3>Persoonlijke Informatie</h3>
                        <div class="profile-info">
                            <div class="info-item">
                                <label>Naam:</label>
                                <span><?= htmlspecialchars($dentist['first_name'] . ' ' . $dentist['last_name']) ?></span>
                            </div>
                            <div class="info-item">
                                <label>E-mail:</label>
                                <span><?= htmlspecialchars($dentist['email']) ?></span>
                            </div>
                            <div class="info-item">
                                <label>Telefoon:</label>
                                <span><?= htmlspecialchars($dentist['phone'] ?? 'Niet ingevuld') ?></span>
                            </div>
                            <div class="info-item">
                                <label>Adres:</label>
                                <span><?= htmlspecialchars($dentist['address'] ?? 'Niet ingevuld') ?></span>
                            </div>
                        </div>
                    </div>
                   
                    <div class="profile-card">
                        <h3>Professionele Informatie</h3>
                        <div class="profile-info">
                            <div class="info-item">
                                <label>Specialisatie:</label>
                                <span><?= htmlspecialchars($dentist['specialization'] ?? 'Niet ingevuld') ?></span>
                            </div>
                            <div class="info-item">
                                <label>Ervaring:</label>
                                <span><?= $dentist['experience_years'] ?? 0 ?> jaar</span>
                            </div>
                            <div class="info-item">
                                <label>Consultatiekosten:</label>
                                <span>€<?= number_format($dentist['consultation_fee'] ?? 0, 2) ?></span>
                            </div>
                            <div class="info-item">
                                <label>Beoordeling:</label>
                                <span>
                                    <?php
                                    $rating = floatval($dentist['rating']);
                                    for ($i = 1; $i <= 5; $i++):
                                        if ($i <= $rating): ?>
                                            <i class="fas fa-star" style="color: #f39c12;"></i>
                                        <?php elseif ($i - 0.5 <= $rating): ?>
                                            <i class="fas fa-star-half-alt" style="color: #f39c12;"></i>
                                        <?php else: ?>
                                            <i class="far fa-star" style="color: #ddd;"></i>
                                        <?php endif;
                                    endfor; ?>
                                    (<?= number_format($rating, 1) ?>/5)
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
               
                <div class="profile-actions">
                    <a href="profile.php" class="btn btn-primary">
                        <i class="fas fa-user-edit"></i>
                        Profiel Bewerken
                    </a>
                    <a href="treatment-history.php" class="btn btn-outline">
                        <i class="fas fa-history"></i>
                        Behandelingsgeschiedenis
                    </a>
                </div>
            </section>
        </div>
    </main>
 
    <script src="assets/js/main.js"></script>
    <script src="assets/js/dashboard.js"></script>
   
    <script>
        function scrollToSection(sectionId) {
            document.getElementById(sectionId).scrollIntoView({
                behavior: 'smooth'
            });
        }
       
        function confirmAppointment(appointmentId) {
            if (confirm('Weet u zeker dat u deze afspraak wilt bevestigen?')) {
                fetch('confirm-appointment.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({ appointment_id: appointmentId })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    } else {
                        alert(data.message || 'Fout bij bevestigen');
                    }
                })
                .catch(error => {
                    alert('Er is een fout opgetreden');
                });
            }
        }
       
        function cancelAppointment(appointmentId) {
            if (confirm('Weet u zeker dat u deze afspraak wilt annuleren?')) {
                fetch('cancel-appointment.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({ appointment_id: appointmentId })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    } else {
                        alert(data.message || 'Fout bij annuleren');
                    }
                })
                .catch(error => {
                    alert('Er is een fout opgetreden');
                });
            }
        }
       
        function editAppointment(appointmentId) {
            window.location.href = 'edit-appointment.php?id=' + appointmentId;
        }
       
        function viewPatient(patientId) {
            window.location.href = 'patient-details.php?id=' + patientId;
        }
    </script>
</body>
</html>     