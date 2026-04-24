<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

// Controleer of gebruiker ingelogd is als patiënt
requireLogin();
if (getUserType() !== 'patient') {
    header('Location: dashboard.php');
    exit();
}

$database = new Database();
$db = $database->getConnection();
$userId = $_SESSION['user_id'];

// Haalt patiënt gegevens op
$query = "SELECT * FROM users WHERE id = ?";
$stmt = $db->prepare($query);
$stmt->execute([$userId]);
$patient = $stmt->fetch();

// haalt komende afspraken op
$query = "SELECT a.*, u.first_name as dentist_first_name, u.last_name as dentist_last_name,
                 dp.specialization
          FROM appointments a
          JOIN users u ON a.dentist_id = u.id
          LEFT JOIN dentist_profiles dp ON u.id = dp.user_id
          WHERE a.patient_id = ? AND a.status != 'cancelled' 
          AND a.appointment_date >= CURDATE()
          ORDER BY a.appointment_date ASC, a.appointment_time ASC";
$stmt = $db->prepare($query);
$stmt->execute([$userId]);
$upcoming_appointments = $stmt->fetchAll();

$query = "SELECT th.*, u.first_name as dentist_first_name, u.last_name as dentist_last_name
          FROM treatment_history th
          JOIN users u ON th.dentist_id = u.id
          WHERE th.patient_id = ?
          ORDER BY th.treatment_date DESC LIMIT 5";
$stmt = $db->prepare($query);
$stmt->execute([$userId]);
$recent_treatments = $stmt->fetchAll();

$query = "SELECT u.id, u.first_name, u.last_name, dp.specialization, dp.consultation_fee
          FROM users u
          LEFT JOIN dentist_profiles dp ON u.id = dp.user_id
          WHERE u.user_type = 'dentist' AND u.is_active = 1
          ORDER BY u.first_name, u.last_name";
$stmt = $db->prepare($query);
$stmt->execute();
$dentists = $stmt->fetchAll();

$welcome = isset($_GET['welcome']);
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patiënt Dashboard - Online Tandarts Platform</title>
    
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
                        <a href="#history" class="nav-link">
                            <i class="fas fa-history"></i>
                            Geschiedenis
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
                            <span class="user-type">Patiënt</span>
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
            <?php if ($welcome): ?>
                <div class="welcome-banner">
                    <div class="welcome-content">
                        <h1>Welkom bij uw patiënt portal, <?= htmlspecialchars($patient['first_name']) ?>!</h1>
                        <p>Hier kunt u uw afspraken beheren, uw behandelgeschiedenis bekijken en contact opnemen met uw tandarts.</p>
                    </div>
                    <button class="welcome-close" onclick="this.parentElement.style.display='none'">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            <?php endif; ?>

            <section class="quick-actions">
                <h2>Snelle acties</h2>
                <div class="actions-grid">
                    <div class="action-card" onclick="openModal('newAppointmentModal')">
                        <i class="fas fa-calendar-plus"></i>
                        <h3>Nieuwe afspraak</h3>
                        <p>Maak een nieuwe afspraak</p>
                    </div>
                    <div class="action-card" onclick="scrollToSection('appointments')">
                        <i class="fas fa-calendar-check"></i>
                        <h3>Mijn afspraken</h3>
                        <p>Bekijk komende afspraken</p>
                    </div>
                    <div class="action-card" onclick="scrollToSection('history')">
                        <i class="fas fa-history"></i>
                        <h3>Behandelgeschiedenis</h3>
                        <p>Bekijk uw behandelingen</p>
                    </div>
                    <div class="action-card" onclick="openModal('contactModal')">
                        <i class="fas fa-envelope"></i>
                        <h3>Contact opnemen</h3>
                        <p>Stel een vraag</p>
                    </div>
                </div>
            </section>

            <section id="appointments" class="dashboard-section">
                <div class="section-header">
                    <h2>Komende afspraken</h2>
                    <button class="btn btn-primary" onclick="openModal('newAppointmentModal')">
                        <i class="fas fa-plus"></i>
                        Nieuwe afspraak
                    </button>
                </div>
                
                <div class="appointments-list">
                    <?php if (empty($upcoming_appointments)): ?>
                        <div class="empty-state">
                            <i class="fas fa-calendar"></i>
                            <h3>Geen komende afspraken</h3>
                            <p>U heeft momenteel geen geplande afspraken.</p>
                            <button class="btn btn-primary" onclick="openModal('newAppointmentModal')">
                                <i class="fas fa-calendar-plus"></i>
                                Afspraak maken
                            </button>
                        </div>
                    <?php else: ?>
                        <?php foreach ($upcoming_appointments as $appointment): ?>
                            <div class="appointment-card">
                                <div class="appointment-date">
                                    <span class="day"><?= date('d', strtotime($appointment['appointment_date'])) ?></span>
                                    <span class="month"><?= formatDutchDate($appointment['appointment_date']) ?></span>
                                </div>
                                <div class="appointment-info">
                                    <h4><?= htmlspecialchars($appointment['dentist_first_name'] . ' ' . $appointment['dentist_last_name']) ?></h4>
                                    <p class="specialization"><?= htmlspecialchars($appointment['specialization'] ?? 'Tandarts') ?></p>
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
                                </div>
                                <div class="appointment-status">
                                    <span class="status status-<?= $appointment['status'] ?>">
                                        <?= ucfirst($appointment['status']) ?>
                                    </span>
                                </div>
                                <div class="appointment-actions">
                                    <button class="btn btn-sm btn-outline" onclick="editAppointment(<?= $appointment['id'] ?>)">
                                        <i class="fas fa-edit"></i>
                                        Wijzigen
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

            <section id="history" class="dashboard-section">
                <div class="section-header">
                    <h2>Behandelgeschiedenis</h2>
                    <a href="treatment-history.php" class="btn btn-outline">
                        <i class="fas fa-eye"></i>
                        Alles bekijken
                    </a>
                </div>
                
                <div class="history-list">
                    <?php if (empty($recent_treatments)): ?>
                        <div class="empty-state">
                            <i class="fas fa-history"></i>
                            <h3>Geen behandelgeschiedenis</h3>
                            <p>U heeft nog geen behandelingen ondergaan.</p>
                        </div>
                    <?php else: ?>
                        <?php foreach ($recent_treatments as $treatment): ?>
                            <div class="history-item">
                                <div class="history-date">
                                    <?= formatDutchDate($treatment['treatment_date']) ?>
                                </div>
                                <div class="history-info">
                                    <h4><?= htmlspecialchars($treatment['treatment_name']) ?></h4>
                                    <p class="dentist">
                                        Dr. <?= htmlspecialchars($treatment['dentist_first_name'] . ' ' . $treatment['dentist_last_name']) ?>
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
                                <span><?= htmlspecialchars($patient['first_name'] . ' ' . $patient['last_name']) ?></span>
                            </div>
                            <div class="info-item">
                                <label>E-mail:</label>
                                <span><?= htmlspecialchars($patient['email']) ?></span>
                            </div>
                            <div class="info-item">
                                <label>Telefoon:</label>
                                <span><?= htmlspecialchars($patient['phone'] ?? 'Niet ingevuld') ?></span>
                            </div>
                            <?php if ($patient['date_of_birth']): ?>
                                <div class="info-item">
                                    <label>Geboortedatum:</label>
                                    <span><?= formatDutchDate($patient['date_of_birth']) ?></span>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <div class="profile-card">
                        <h3>Adresgegevens</h3>
                        <div class="profile-info">
                            <div class="info-item">
                                <label>Adres:</label>
                                <span><?= htmlspecialchars($patient['address'] ?? 'Niet ingevuld') ?></span>
                            </div>
                            <div class="info-item">
                                <label>Stad:</label>
                                <span><?= htmlspecialchars($patient['city'] ?? 'Niet ingevuld') ?></span>
                            </div>
                            <div class="info-item">
                                <label>Postcode:</label>
                                <span><?= htmlspecialchars($patient['postal_code'] ?? 'Niet ingevuld') ?></span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="profile-card">
                        <h3>Verzekering</h3>
                        <div class="profile-info">
                            <div class="info-item">
                                <label>Verzekeringsnummer:</label>
                                <span><?= htmlspecialchars($patient['insurance_number'] ?? 'Niet ingevuld') ?></span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="profile-actions">
                    <a href="profile.php" class="btn btn-primary">
                        <i class="fas fa-user-edit"></i>
                        Profiel Bewerken
                    </a>
                    <a href="reviews.php" class="btn btn-outline">
                        <i class="fas fa-star"></i>
                        Reviews Plaatsen
                    </a>
                    <a href="treatment-history.php" class="btn btn-outline">
                        <i class="fas fa-history"></i>
                        Behandelingsgeschiedenis
                    </a>
                </div>
            </section>
        </div>
    </main>

    <div id="newAppointmentModal" class="modal">
        <div class="modal-overlay" onclick="closeModals()"></div>
        <div class="modal-content">
            <div class="modal-header">
                <h3>Nieuwe afspraak maken</h3>
                <button class="modal-close" onclick="closeModals()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <form class="appointment-form" action="book-appointment.php" method="POST">
                <div class="form-group">
                    <label for="dentist_id">Tandarts</label>
                    <select name="dentist_id" id="dentist_id" required>
                        <option value="">Selecteer een tandarts</option>
                        <?php foreach ($dentists as $dentist): ?>
                            <option value="<?= $dentist['id'] ?>">
                                Dr. <?= htmlspecialchars($dentist['first_name'] . ' ' . $dentist['last_name']) ?>
                                <?php if ($dentist['specialization']): ?>
                                    - <?= htmlspecialchars($dentist['specialization']) ?>
                                <?php endif; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="appointment_date">Datum</label>
                    <input type="date" name="appointment_date" id="appointment_date" required>
                </div>
                
                <div class="form-group">
                    <label for="appointment_time">Tijd</label>
                    <select name="appointment_time" id="appointment_time" required>
                        <option value="">Selecteer eerst een datum</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="treatment_type">Type behandeling</label>
                    <select name="treatment_type" id="treatment_type">
                        <option value="">Selecteer behandeling</option>
                        <option value="Controle">Controle</option>
                        <option value="Reiniging">Reiniging</option>
                        <option value="Vulling">Vulling</option>
                        <option value="Wortelkanaalbehandeling">Wortelkanaalbehandeling</option>
                        <option value="Kroon">Kroon</option>
                        <option value="Orthodontie">Orthodontie</option>
                        <option value="Spoedbehandeling">Spoedbehandeling</option>
                        <option value="Anders">Anders</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="description">Beschrijving (optioneel)</label>
                    <textarea name="description" id="description" rows="3" 
                              placeholder="Beschrijf uw klachten of opmerkingen..."></textarea>
                </div>
                
                <div class="modal-actions">
                    <button type="button" class="btn btn-outline" onclick="closeModals()">Annuleren</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-calendar-plus"></i>
                        Afspraak maken
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div id="contactModal" class="modal">
        <div class="modal-overlay" onclick="closeModals()"></div>
        <div class="modal-content">
            <div class="modal-header">
                <h3>Contact opnemen</h3>
                <button class="modal-close" onclick="closeModals()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <form action="send-message.php" method="POST">
                <div class="form-group">
                    <label for="subject">Onderwerp</label>
                    <input type="text" name="subject" id="subject" required>
                </div>
                
                <div class="form-group">
                    <label for="message">Bericht</label>
                    <textarea name="message" id="message" rows="5" required 
                              placeholder="Typ uw vraag of bericht..."></textarea>
                </div>
                
                <div class="modal-actions">
                    <button type="button" class="btn btn-outline" onclick="closeModals()">Annuleren</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-paper-plane"></i>
                        Versturen
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script src="assets/js/main.js"></script>
    <script src="assets/js/dashboard.js"></script>
    
    <script>
        function scrollToSection(sectionId) {
            document.getElementById(sectionId).scrollIntoView({
                behavior: 'smooth'
            });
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
    </script>
</body>
</html> 