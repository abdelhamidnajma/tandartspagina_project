<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

// Controleert of gebruiker ingelogd is
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$db = new Database();
$pdo = $db->getConnection();

if ($_SESSION['user_type'] === 'dentist' || $_SESSION['user_type'] === 'admin') {
    // Tandarts ziet alle behandelingen van eigen patiënten
    $treatments_query = "SELECT th.*, u.first_name as patient_first_name, u.last_name as patient_last_name
                         FROM treatment_history th
                         JOIN users u ON th.patient_id = u.id
                         WHERE th.dentist_id = ?
                         ORDER BY th.treatment_date DESC";
    $treatments_stmt = $pdo->prepare($treatments_query);
    $treatments_stmt->execute([$_SESSION['user_id']]);
} else {
    // Patiënt ziet eigen behandelingen
    $treatments_query = "SELECT th.*, u.first_name as dentist_first_name, u.last_name as dentist_last_name
                         FROM treatment_history th
                         JOIN users u ON th.dentist_id = u.id
                         WHERE th.patient_id = ?
                         ORDER BY th.treatment_date DESC";
    $treatments_stmt = $pdo->prepare($treatments_query);
    $treatments_stmt->execute([$_SESSION['user_id']]);
}

$treatments = $treatments_stmt->fetchAll();

// Verwerkt nieuwe behandeling (alleen voor tandartsen)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_SESSION['user_type'] === 'dentist' || $_SESSION['user_type'] === 'admin')) {
    $patient_id = intval($_POST['patient_id']);
    $treatment_name = $_POST['treatment_name'];
    $treatment_date = $_POST['treatment_date'];
    $description = $_POST['description'];
    $cost = floatval($_POST['cost']);
    $notes = $_POST['notes'];
    $appointment_id = !empty($_POST['appointment_id']) ? intval($_POST['appointment_id']) : null;
    
    $insert_query = "INSERT INTO treatment_history (patient_id, dentist_id, appointment_id, treatment_name, treatment_date, description, cost, notes)
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $insert_stmt = $pdo->prepare($insert_query);
    $result = $insert_stmt->execute([$patient_id, $_SESSION['user_id'], $appointment_id, $treatment_name, $treatment_date, $description, $cost, $notes]);
    
    if ($result) {
        $_SESSION['success_message'] = 'Behandeling succesvol toegevoegd';
        header('Location: treatment-history.php');
        exit();
    } else {
        $error_message = 'Er is een fout opgetreden bij het toevoegen van de behandeling';
    }
}

// Haalt patiënten op (alleen voor tandartsen)
$patients = [];
if ($_SESSION['user_type'] === 'dentist' || $_SESSION['user_type'] === 'admin') {
    $patients_query = "SELECT DISTINCT u.id, u.first_name, u.last_name
                       FROM users u
                       JOIN appointments a ON u.id = a.patient_id
                       WHERE a.dentist_id = ? AND u.user_type = 'patient'
                       ORDER BY u.first_name, u.last_name";
    $patients_stmt = $pdo->prepare($patients_query);
    $patients_stmt->execute([$_SESSION['user_id']]);
    $patients = $patients_stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Behandelingsgeschiedenis - Online Tandarts Platform</title>
    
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
                    <a href="<?= $_SESSION['user_type'] === 'patient' ? 'patient-dashboard.php' : 'dashboard.php' ?>" class="btn btn-outline">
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
                <h1>Behandelingsgeschiedenis</h1>
                <p>Overzicht van alle uitgevoerde behandelingen</p>
            </div>

            <?php if (isset($_SESSION['success_message'])): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i>
                    <?= htmlspecialchars($_SESSION['success_message']) ?>
                </div>
                <?php unset($_SESSION['success_message']); ?>
            <?php endif; ?>

            <?php if (isset($error_message)): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i>
                    <?= htmlspecialchars($error_message) ?>
                </div>
            <?php endif; ?>

            <?php if ($_SESSION['user_type'] === 'dentist' || $_SESSION['user_type'] === 'admin'): ?>
                <div class="dashboard-section">
                    <div class="section-header">
                        <h2><i class="fas fa-plus"></i> Nieuwe Behandeling Toevoegen</h2>
                    </div>
                    
                    <div class="form-container">
                        <form method="POST" class="treatment-form">
                            <div class="form-grid">
                                <div class="form-group">
                                    <label for="patient_id">Patiënt *</label>
                                    <select id="patient_id" name="patient_id" required>
                                        <option value="">Selecteer patiënt</option>
                                        <?php foreach ($patients as $patient): ?>
                                            <option value="<?= $patient['id'] ?>">
                                                <?= htmlspecialchars($patient['first_name'] . ' ' . $patient['last_name']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                
                                <div class="form-group">
                                    <label for="treatment_name">Behandelingstype *</label>
                                    <input type="text" id="treatment_name" name="treatment_name" 
                                           placeholder="Bijv. Vulling, Kroon, Controle..." required>
                                </div>
                                
                                <div class="form-group">
                                    <label for="treatment_date">Datum behandeling *</label>
                                    <input type="date" id="treatment_date" name="treatment_date" 
                                           value="<?= date('Y-m-d') ?>" required>
                                </div>
                                
                                <div class="form-group">
                                    <label for="cost">Kosten (€)</label>
                                    <input type="number" id="cost" name="cost" step="0.01" min="0" 
                                           placeholder="0.00">
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label for="description">Beschrijving</label>
                                <textarea id="description" name="description" rows="3" 
                                          placeholder="Beschrijf de uitgevoerde behandeling..."></textarea>
                            </div>
                            
                            <div class="form-group">
                                <label for="notes">Notities</label>
                                <textarea id="notes" name="notes" rows="2" 
                                          placeholder="Interne notities..."></textarea>
                            </div>
                            
                            <div class="form-actions">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save"></i>
                                    Behandeling Toevoegen
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            <?php endif; ?>

            <div class="dashboard-section">
                <div class="section-header">
                    <h2><i class="fas fa-history"></i> Behandelingsgeschiedenis</h2>
                    <span class="treatment-count"><?= count($treatments) ?> behandelingen</span>
                </div>
                
                <div class="history-list">
                    <?php if (empty($treatments)): ?>
                        <div class="empty-state">
                            <i class="fas fa-history"></i>
                            <h3>Geen behandelingen</h3>
                            <p><?= $_SESSION['user_type'] === 'patient' ? 'U heeft nog geen behandelingen gehad.' : 'Er zijn nog geen behandelingen geregistreerd.' ?></p>
                        </div>
                    <?php else: ?>
                        <?php foreach ($treatments as $treatment): ?>
                            <div class="history-item">
                                <div class="history-date">
                                    <span class="day"><?= date('d', strtotime($treatment['treatment_date'])) ?></span>
                                    <span class="month"><?= date('M', strtotime($treatment['treatment_date'])) ?></span>
                                    <span class="year"><?= date('Y', strtotime($treatment['treatment_date'])) ?></span>
                                </div>
                                <div class="history-info">
                                    <h4><?= htmlspecialchars($treatment['treatment_name']) ?></h4>
                                    <?php if ($_SESSION['user_type'] === 'patient'): ?>
                                        <p class="dentist">
                                            <i class="fas fa-user-md"></i>
                                            <?= htmlspecialchars($treatment['dentist_first_name'] . ' ' . $treatment['dentist_last_name']) ?>
                                        </p>
                                    <?php else: ?>
                                        <p class="patient">
                                            <i class="fas fa-user"></i>
                                            <?= htmlspecialchars($treatment['patient_first_name'] . ' ' . $treatment['patient_last_name']) ?>
                                        </p>
                                    <?php endif; ?>
                                    <?php if ($treatment['description']): ?>
                                        <p class="description"><?= htmlspecialchars($treatment['description']) ?></p>
                                    <?php endif; ?>
                                    <?php if ($treatment['notes'] && ($_SESSION['user_type'] === 'dentist' || $_SESSION['user_type'] === 'admin')): ?>
                                        <p class="notes">
                                            <i class="fas fa-sticky-note"></i>
                                            <?= htmlspecialchars($treatment['notes']) ?>
                                        </p>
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