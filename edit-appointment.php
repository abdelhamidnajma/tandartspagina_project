<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';
<<<<<<< HEAD

=======
 
>>>>>>> 93d6a291f5b26b23a1691713aeb3ce0f59ff64e1
// Controleer of gebruiker ingelogd is
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}
<<<<<<< HEAD

=======
 
>>>>>>> 93d6a291f5b26b23a1691713aeb3ce0f59ff64e1
// Controleer of het een tandarts of admin is
if ($_SESSION['user_type'] !== 'dentist' && $_SESSION['user_type'] !== 'admin') {
    header('Location: patient-dashboard.php');
    exit();
}
<<<<<<< HEAD

$appointment_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

=======
 
$appointment_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
 
>>>>>>> 93d6a291f5b26b23a1691713aeb3ce0f59ff64e1
if (!$appointment_id) {
    header('Location: dashboard.php');
    exit();
}
<<<<<<< HEAD

$db = new Database();
$pdo = $db->getConnection();

=======
 
$db = new Database();
$pdo = $db->getConnection();
 
>>>>>>> 93d6a291f5b26b23a1691713aeb3ce0f59ff64e1
// Haal afspraak details op
$appointment_query = "SELECT a.*, u.first_name as patient_first_name, u.last_name as patient_last_name,
                     u.phone as patient_phone, u.email as patient_email
                     FROM appointments a
                     JOIN users u ON a.patient_id = u.id
                     WHERE a.id = ? AND a.dentist_id = ?";
$appointment_stmt = $pdo->prepare($appointment_query);
$appointment_stmt->execute([$appointment_id, $_SESSION['user_id']]);
$appointment = $appointment_stmt->fetch();
<<<<<<< HEAD

=======
 
>>>>>>> 93d6a291f5b26b23a1691713aeb3ce0f59ff64e1
if (!$appointment) {
    header('Location: dashboard.php');
    exit();
}
<<<<<<< HEAD

=======
 
>>>>>>> 93d6a291f5b26b23a1691713aeb3ce0f59ff64e1
// Verwerk formulier
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $appointment_date = $_POST['appointment_date'];
    $appointment_time = $_POST['appointment_time'];
    $treatment_type = $_POST['treatment_type'];
    $description = $_POST['description'];
    $notes = $_POST['notes'];
<<<<<<< HEAD
    
    $update_query = "UPDATE appointments SET 
                     appointment_date = ?, 
                     appointment_time = ?, 
                     treatment_type = ?, 
                     description = ?, 
=======
   
    $update_query = "UPDATE appointments SET
                     appointment_date = ?,
                     appointment_time = ?,
                     treatment_type = ?,
                     description = ?,
>>>>>>> 93d6a291f5b26b23a1691713aeb3ce0f59ff64e1
                     notes = ?,
                     updated_at = NOW()
                     WHERE id = ?";
    $update_stmt = $pdo->prepare($update_query);
    $result = $update_stmt->execute([$appointment_date, $appointment_time, $treatment_type, $description, $notes, $appointment_id]);
<<<<<<< HEAD
    
=======
   
>>>>>>> 93d6a291f5b26b23a1691713aeb3ce0f59ff64e1
    if ($result) {
        $_SESSION['success_message'] = 'Afspraak succesvol bijgewerkt';
        header('Location: dashboard.php');
        exit();
    } else {
        $error_message = 'Er is een fout opgetreden bij het bijwerken van de afspraak';
    }
}
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Afspraak Bewerken - Online Tandarts Platform</title>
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
<<<<<<< HEAD
                
=======
               
>>>>>>> 93d6a291f5b26b23a1691713aeb3ce0f59ff64e1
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
                <h1>Afspraak Bewerken</h1>
                <p>Bewerk de details van de afspraak met <?= htmlspecialchars($appointment['patient_first_name'] . ' ' . $appointment['patient_last_name']) ?></p>
            </div>
<<<<<<< HEAD

=======
 
>>>>>>> 93d6a291f5b26b23a1691713aeb3ce0f59ff64e1
            <?php if (isset($error_message)): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i>
                    <?= htmlspecialchars($error_message) ?>
                </div>
            <?php endif; ?>
<<<<<<< HEAD

=======
 
>>>>>>> 93d6a291f5b26b23a1691713aeb3ce0f59ff64e1
            <div class="form-container">
                <form method="POST" class="appointment-form">
                    <div class="form-grid">
                        <!-- Patiënt Informatie -->
                        <div class="form-section">
                            <h3>Patiënt Informatie</h3>
                            <div class="form-group">
                                <label>Naam:</label>
                                <input type="text" value="<?= htmlspecialchars($appointment['patient_first_name'] . ' ' . $appointment['patient_last_name']) ?>" readonly>
                            </div>
                            <div class="form-group">
                                <label>E-mail:</label>
                                <input type="email" value="<?= htmlspecialchars($appointment['patient_email']) ?>" readonly>
                            </div>
                            <div class="form-group">
                                <label>Telefoon:</label>
                                <input type="tel" value="<?= htmlspecialchars($appointment['patient_phone']) ?>" readonly>
                            </div>
                        </div>
<<<<<<< HEAD

=======
 
>>>>>>> 93d6a291f5b26b23a1691713aeb3ce0f59ff64e1
                        <!-- Afspraak Details -->
                        <div class="form-section">
                            <h3>Afspraak Details</h3>
                            <div class="form-group">
                                <label for="appointment_date">Datum *</label>
<<<<<<< HEAD
                                <input type="date" id="appointment_date" name="appointment_date" 
=======
                                <input type="date" id="appointment_date" name="appointment_date"
>>>>>>> 93d6a291f5b26b23a1691713aeb3ce0f59ff64e1
                                       value="<?= htmlspecialchars($appointment['appointment_date']) ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="appointment_time">Tijd *</label>
                                <select id="appointment_time" name="appointment_time" required>
                                    <option value="">Selecteer tijd</option>
                                    <?php
                                    $time_slots = ['09:00', '09:30', '10:00', '10:30', '11:00', '11:30', '14:00', '14:30', '15:00', '15:30', '16:00', '16:30'];
                                    foreach ($time_slots as $time): ?>
                                        <option value="<?= $time ?>" <?= $appointment['appointment_time'] == $time ? 'selected' : '' ?>>
                                            <?= $time ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
<<<<<<< HEAD
                            
=======
                           
>>>>>>> 93d6a291f5b26b23a1691713aeb3ce0f59ff64e1
                            <div class="form-group">
                                <label for="treatment_type">Behandelingstype *</label>
                                <select id="treatment_type" name="treatment_type" required>
                                    <option value="">Selecteer behandeling</option>
                                    <option value="Controle" <?= $appointment['treatment_type'] == 'Controle' ? 'selected' : '' ?>>Controle</option>
                                    <option value="Vulling" <?= $appointment['treatment_type'] == 'Vulling' ? 'selected' : '' ?>>Vulling</option>
                                    <option value="Trekken" <?= $appointment['treatment_type'] == 'Trekken' ? 'selected' : '' ?>>Trekken</option>
                                    <option value="Kroon" <?= $appointment['treatment_type'] == 'Kroon' ? 'selected' : '' ?>>Kroon</option>
                                    <option value="Brug" <?= $appointment['treatment_type'] == 'Brug' ? 'selected' : '' ?>>Brug</option>
                                    <option value="Implant" <?= $appointment['treatment_type'] == 'Implant' ? 'selected' : '' ?>>Implant</option>
                                    <option value="Orthodontie" <?= $appointment['treatment_type'] == 'Orthodontie' ? 'selected' : '' ?>>Orthodontie</option>
                                    <option value="Anders" <?= $appointment['treatment_type'] == 'Anders' ? 'selected' : '' ?>>Anders</option>
                                </select>
                            </div>
<<<<<<< HEAD
                            
                            <div class="form-group">
                                <label for="description">Beschrijving</label>
                                <textarea id="description" name="description" rows="3" 
                                          placeholder="Beschrijf de behandeling..."><?= htmlspecialchars($appointment['description']) ?></textarea>
                            </div>
                            
                            <div class="form-group">
                                <label for="notes">Interne Notities</label>
                                <textarea id="notes" name="notes" rows="3" 
=======
                           
                            <div class="form-group">
                                <label for="description">Beschrijving</label>
                                <textarea id="description" name="description" rows="3"
                                          placeholder="Beschrijf de behandeling..."><?= htmlspecialchars($appointment['description']) ?></textarea>
                            </div>
                           
                            <div class="form-group">
                                <label for="notes">Interne Notities</label>
                                <textarea id="notes" name="notes" rows="3"
>>>>>>> 93d6a291f5b26b23a1691713aeb3ce0f59ff64e1
                                          placeholder="Interne notities (alleen zichtbaar voor tandarts)..."><?= htmlspecialchars($appointment['notes']) ?></textarea>
                            </div>
                        </div>
                    </div>
<<<<<<< HEAD

=======
 
>>>>>>> 93d6a291f5b26b23a1691713aeb3ce0f59ff64e1
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i>
                            Afspraak Bijwerken
                        </button>
                        <a href="dashboard.php" class="btn btn-outline">
                            <i class="fas fa-times"></i>
                            Annuleren
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </main>
    <script src="assets/js/main.js"></script>
    <script>
        document.querySelector('.appointment-form').addEventListener('submit', function(e) {
            const date = document.getElementById('appointment_date').value;
            const time = document.getElementById('appointment_time').value;
            const treatment = document.getElementById('treatment_type').value;
<<<<<<< HEAD
            
=======
           
>>>>>>> 93d6a291f5b26b23a1691713aeb3ce0f59ff64e1
            if (!date || !time || !treatment) {
                e.preventDefault();
                alert('Vul alle verplichte velden in');
                return false;
            }
<<<<<<< HEAD
            
=======
           
>>>>>>> 93d6a291f5b26b23a1691713aeb3ce0f59ff64e1
            // Controleer of datum in de toekomst is
            const appointmentDate = new Date(date);
            const today = new Date();
            today.setHours(0, 0, 0, 0);
<<<<<<< HEAD
            
=======
           
>>>>>>> 93d6a291f5b26b23a1691713aeb3ce0f59ff64e1
            if (appointmentDate < today) {
                e.preventDefault();
                alert('Afspraakdatum moet in de toekomst liggen');
                return false;
            }
        });
    </script>
</body>
</html>
<<<<<<< HEAD
=======
 
>>>>>>> 93d6a291f5b26b23a1691713aeb3ce0f59ff64e1
