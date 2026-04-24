<?php
header('Content-Type: application/json');
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

 
// Controleer of gebruiker ingelogd is
if (!isLoggedIn()) {
    echo json_encode(['error' => 'Niet geautoriseerd']);
    exit();
}

$input = json_decode(file_get_contents('php://input'), true);

 
$input = json_decode(file_get_contents('php://input'), true);
 
if (!isset($input['date']) || !isset($input['dentist_id'])) {
    echo json_encode(['error' => 'Ongeldige parameters']);
    exit();
}

$date = $input['date'];
$dentist_id = $input['dentist_id'];

 
$date = $input['date'];
$dentist_id = $input['dentist_id'];
 
// Controleer of datum geldig is
if ($date < date('Y-m-d')) {
    echo json_encode(['slots' => []]);
    exit();
}

// Haal beschikbare tijdslots op
$availableSlots = getAvailableTimeSlots($dentist_id, $date);

echo json_encode(['slots' => $availableSlots]);
?> 
 
// Haal beschikbare tijdslots op
$availableSlots = getAvailableTimeSlots($dentist_id, $date);
 
echo json_encode(['slots' => $availableSlots]);
?>
