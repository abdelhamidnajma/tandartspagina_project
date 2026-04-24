<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';
 
// Controleer of gebruiker ingelogd is
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}
 
// Controleer of het een tandarts of admin is
if ($_SESSION['user_type'] !== 'dentist' && $_SESSION['user_type'] !== 'admin') {
    header('Location: patient-dashboard.php');
    exit();
}
 
$patient_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
 
if (!$patient_id) {
    header('Location: dashboard.php');
    exit();
}
 
$db = new Database();
$pdo = $db->getConnection();
 
// Haal patiënt details op
$patient_query = "SELECT u.*, COUNT(a.id) as total_appointments,
                  MAX(a.appointment_date) as last_appointment
                  FROM users u
                  LEFT JOIN appointments a ON u.id = a.patient_id
                  WHERE u.id = ? AND u.user_type = 'patient'
                  GROUP BY u.id";
$patient_stmt = $pdo->prepare($patient_query);
$patient_stmt->execute([$patient_id]);
$patient = $patient_stmt->fetch();
 
if (!$patient) {
    header('Location: dashboard.php');
    exit();
}
 
// Haal afspraken van deze patiënt op
$appointments_query = "SELECT a.*, u.first_name as dentist_first_name, u.last_name as dentist_last_name
                       FROM appointments a
                       JOIN users u ON a.dentist_id = u.id
                       WHERE a.patient_id = ?
                       ORDER BY a.appointment_date DESC, a.appointment_time DESC";
$appointments_stmt = $pdo->prepare($appointments_query);
$appointments_stmt->execute([$patient_id]);
$appointments = $appointments_stmt->fetchAll();
 
// Haal behandelingsgeschiedenis op
$treatments_query = "SELECT th.*, u.first_name as dentist_first_name, u.last_name as dentist_last_name
                     FROM treatment_history th
                     JOIN users u ON th.dentist_id = u.id
                     WHERE th.patient_id = ?
                     ORDER BY th.treatment_date DESC";
$treatments_stmt = $pdo->prepare($treatments_query);
$treatments_stmt->execute([$patient_id]);
$treatments = $treatments_stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patiënt Details - Online Tandarts Platform</title>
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
                    <a href="dashboard.php" class="btn btn-outline">
                        <i class="fas fa-arrow-left"></i>
                        Terug naar Dashboard
                    </a>
                </div>
            </div>
        </div>
    </header>
    <main class="dashboard-main">
        <div class="container">
            <div class="page-header">
                <h1>Patiënt Details</h1>
                <p>Overzicht van patiënt <?= htmlspecialchars($patient['first_name'] . ' ' . $patient['last_name']) ?></p>
            </div>
            <div class="patient-details-grid">
                <div class="patient-info-card">
                    <div class="card-header">
                        <h3><i class="fas fa-user"></i> Persoonlijke Gegevens</h3>
                    </div>
                    <div class="card-content">
                        <div class="info-grid">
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
                            <div class="info-item">
                                <label>Geboortedatum:</label>
                                <span><?= $patient['date_of_birth'] ? date('d-m-Y', strtotime($patient['date_of_birth'])) : 'Niet ingevuld' ?></span>
                            </div>
                            <div class="info-item">
                                <label>Adres:</label>
                                <span><?= htmlspecialchars($patient['address'] ?? 'Niet ingevuld') ?></span>
                            </div>
                            <div class="info-item">
                                <label>Plaats:</label>
                                <span><?= htmlspecialchars($patient['city'] ?? 'Niet ingevuld') ?></span>
                            </div>
                            <div class="info-item">
                                <label>Postcode:</label>
                                <span><?= htmlspecialchars($patient['postal_code'] ?? 'Niet ingevuld') ?></span>
                            </div>
                            <div class="info-item">
                                <label>Verzekeringsnummer:</label>
                                <span><?= htmlspecialchars($patient['insurance_number'] ?? 'Niet ingevuld') ?></span>
                            </div>
                        </div>
                    </div>
                </div>
 
                <div class="patient-stats-card">
                    <div class="card-header">
                        <h3><i class="fas fa-chart-bar"></i> Statistieken</h3>
                    </div>
                    <div class="card-content">
                        <div class="stats-grid">
                            <div class="stat-item">
                                <div class="stat-number"><?= $patient['total_appointments'] ?></div>
                                <div class="stat-label">Totaal Afspraken</div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-number"><?= $patient['last_appointment'] ? date('d-m-Y', strtotime($patient['last_appointment'])) : 'Geen' ?></div>
                                <div class="stat-label">Laatste Afspraak</div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-number"><?= count($treatments) ?></div>
                                <div class="stat-label">Behandelingen</div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-number"><?= $patient['is_active'] ? 'Actief' : 'Inactief' ?></div>
                                <div class="stat-label">Status</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
 
            <div class="dashboard-section">
                <div class="section-header">
                    <h2><i class="fas fa-calendar"></i> Afspraken Geschiedenis</h2>
                </div>
               
                <div class="appointments-list">
                    <?php if (empty($appointments)): ?>
                        <div class="empty-state">
                            <i class="fas fa-calendar"></i>
                            <h3>Geen afspraken</h3>
                            <p>Deze patiënt heeft nog geen afspraken gehad.</p>
                        </div>
                    <?php else: ?>
                        <?php foreach ($appointments as $appointment): ?>
                            <div class="appointment-card">
                                <div class="appointment-date">
                                    <span class="day"><?= date('d', strtotime($appointment['appointment_date'])) ?></span>
                                    <span class="month"><?= date('M', strtotime($appointment['appointment_date'])) ?></span>
                                </div>
                                <div class="appointment-info">
                                    <h4><?= htmlspecialchars($appointment['treatment_type'] ?? 'Geen behandelingstype') ?></h4>
                                    <p class="time">
                                        <i class="fas fa-clock"></i>
                                        <?= substr($appointment['appointment_time'], 0, 5) ?>
                                    </p>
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
                                    <?php if ($appointment['status'] === 'scheduled'): ?>
                                        <a href="edit-appointment.php?id=<?= $appointment['id'] ?>" class="btn btn-sm btn-outline">
                                            <i class="fas fa-edit"></i>
                                            Bewerken
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
 
            <div class="dashboard-section">
                <div class="section-header">
                    <h2><i class="fas fa-history"></i> Behandelingsgeschiedenis</h2>
                </div>
               
                <div class="history-list">
                    <?php if (empty($treatments)): ?>
                        <div class="empty-state">
                            <i class="fas fa-history"></i>
                            <h3>Geen behandelingen</h3>
                            <p>Er zijn nog geen behandelingen geregistreerd voor deze patiënt.</p>
                        </div>
                    <?php else: ?>
                        <?php foreach ($treatments as $treatment): ?>
                            <div class="history-item">
                                <div class="history-date">
                                    <?= date('d-m-Y', strtotime($treatment['treatment_date'])) ?>
                                </div>
                                <div class="history-info">
                                    <h4><?= htmlspecialchars($treatment['treatment_name']) ?></h4>
                                    <p class="dentist">
                                        <i class="fas fa-user-md"></i>
                                        <?= htmlspecialchars($treatment['dentist_first_name'] . ' ' . $treatment['dentist_last_name']) ?>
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
            </div>
        </div>
    </main>
    <script src="assets/js/main.js"></script>
</body>
</html>
 
 