<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

// Controleer of gebruiker ingelogd is als tandarts of admin
requireDentistOrAdmin();

// Controleer of het een POST request is
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Alleen POST requests toegestaan']);
    exit;
}

// Controleer of JSON data is ontvangen
$input = json_decode(file_get_contents('php://input'), true);

if (!$input || !isset($input['appointment_id'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Appointment ID is vereist']);
    exit;
}

$appointment_id = intval($input['appointment_id']);

try {
    $db = new Database();
    $pdo = $db->getConnection();
    
    // Controleer of de afspraak bestaat en behoort tot de ingelogde tandarts
    $check_query = "SELECT id FROM appointments WHERE id = ? AND dentist_id = ?";
    $check_stmt = $pdo->prepare($check_query);
    $check_stmt->execute([$appointment_id, $_SESSION['user_id']]);
    
    if (!$check_stmt->fetch()) {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Afspraak niet gevonden']);
        exit;
    }
    
    // Update de afspraak status naar 'confirmed'
    $update_query = "UPDATE appointments SET status = 'confirmed', updated_at = NOW() WHERE id = ?";
    $update_stmt = $pdo->prepare($update_query);
    $result = $update_stmt->execute([$appointment_id]);
    
    if ($result) {
        echo json_encode(['success' => true, 'message' => 'Afspraak succesvol bevestigd']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Fout bij bevestigen van afspraak']);
    }
    
} catch (Exception $e) {
    error_log("Error confirming appointment: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Er is een fout opgetreden bij het bevestigen']);
}

?>
