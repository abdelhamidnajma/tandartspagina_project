<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

// Controleer of gebruiker ingelogd is
requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: patient-dashboard.php');
    exit();
}

$database = new Database();
$db = $database->getConnection();

$patient_id = $_SESSION['user_id'];
$dentist_id = sanitizeInput($_POST['dentist_id']);
$appointment_date = $_POST['appointment_date'];
$appointment_time = $_POST['appointment_time'];
$treatment_type = sanitizeInput($_POST['treatment_type']);
$description = sanitizeInput($_POST['description']);

// Validatie
$errors = [];

if (empty($dentist_id) || empty($appointment_date) || empty($appointment_time)) {
    $errors[] = 'Vul alle verplichte velden in.';
}

// Controleer of datum niet in het verleden ligt
if ($appointment_date < date('Y-m-d')) {
    $errors[] = 'U kunt geen afspraak maken in het verleden.';
}

// Controleer of tijdslot beschikbaar is
if (!isAppointmentAvailable($dentist_id, $appointment_date, $appointment_time)) {
    $errors[] = 'Dit tijdslot is niet beschikbaar.';
}

if (empty($errors)) {
    // Maak afspraak aan
    $query = "INSERT INTO appointments (patient_id, dentist_id, appointment_date, appointment_time, treatment_type, description, status) 
              VALUES (?, ?, ?, ?, ?, ?, 'scheduled')";
    $stmt = $db->prepare($query);
    
    if ($stmt->execute([$patient_id, $dentist_id, $appointment_date, $appointment_time, $treatment_type, $description])) {
        // Succesvol
        $_SESSION['success'] = 'Afspraak succesvol gemaakt!';
        header('Location: patient-dashboard.php');
        exit();
    } else {
        $_SESSION['error'] = 'Er is een fout opgetreden bij het maken van de afspraak.';
    }
} else {
    $_SESSION['error'] = implode('<br>', $errors);
}

header('Location: patient-dashboard.php');
exit();
?> 