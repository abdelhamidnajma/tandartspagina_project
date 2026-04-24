<?php
/**
 * Helper Functions
 * Online Tandarts Platform - Algemene hulpfuncties
 */

/**
 * Controleer of gebruiker ingelogd is
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

/**
 * Controleer gebruikerstype
 */
function getUserType() {
    return $_SESSION['user_type'] ?? null;
}

/**
 * Redirect naar login als niet ingelogd
 */
function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit();
    }
}

/**
 * Controleer of gebruiker dentist of admin is
 */
function requireDentistOrAdmin() {
    requireLogin();
    if (!in_array(getUserType(), ['dentist', 'admin'])) {
        header('Location: patient-dashboard.php');
        exit();
    }
}

/**
 * Sanitize input data
 */
function sanitizeInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

/**
 * Valideer email
 */
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

/**
 * Hash password
 */
function hashPassword($password) {
    return password_hash($password, PASSWORD_DEFAULT);
}

/**
 * Verify password
 */
function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}

/**
 * Generate random token
 */
function generateToken($length = 32) {
    return bin2hex(random_bytes($length));
}

/**
 * Format Nederlandse datum
 */
function formatDutchDate($date) {
    $months = [
        '01' => 'januari', '02' => 'februari', '03' => 'maart',
        '04' => 'april', '05' => 'mei', '06' => 'juni',
        '07' => 'juli', '08' => 'augustus', '09' => 'september',
        '10' => 'oktober', '11' => 'november', '12' => 'december'
    ];
    
    $timestamp = strtotime($date);
    $day = date('j', $timestamp);
    $month = $months[date('m', $timestamp)];
    $year = date('Y', $timestamp);
    
    return $day . ' ' . $month . ' ' . $year;
}

/**
 * Verstuur email (simpele versie)
 */
function sendEmail($to, $subject, $message, $from = 'info@tandarts.nl') {
    $headers = "From: $from\r\n";
    $headers .= "MIME-Version: 1.0\r\n";
    $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
    
    return mail($to, $subject, $message, $headers);
}

/**
 * Get system setting
 */
function getSetting($key, $default = '') {
    $database = new Database();
    $db = $database->getConnection();
    
    $query = "SELECT setting_value FROM system_settings WHERE setting_key = ?";
    $stmt = $db->prepare($query);
    $stmt->execute([$key]);
    
    $result = $stmt->fetch();
    return $result ? $result['setting_value'] : $default;
}

/**
 * Controleer beschikbaarheid afspraak
 */
function isAppointmentAvailable($dentist_id, $date, $time, $exclude_id = null) {
    $database = new Database();
    $db = $database->getConnection();
    
    $query = "SELECT id FROM appointments 
              WHERE dentist_id = ? AND appointment_date = ? AND appointment_time = ? 
              AND status != 'cancelled'";
    
    $params = [$dentist_id, $date, $time];
    
    if ($exclude_id) {
        $query .= " AND id != ?";
        $params[] = $exclude_id;
    }
    
    $stmt = $db->prepare($query);
    $stmt->execute($params);
    
    return $stmt->rowCount() === 0;
}

/**
 * Krijg beschikbare tijdslots
 */
function getAvailableTimeSlots($dentist_id, $date) {
    $timeSlots = [
        '09:00', '09:30', '10:00', '10:30', '11:00', '11:30',
        '13:00', '13:30', '14:00', '14:30', '15:00', '15:30', '16:00', '16:30'
    ];
    
    $available = [];
    foreach ($timeSlots as $time) {
        if (isAppointmentAvailable($dentist_id, $date, $time)) {
            $available[] = $time;
        }
    }
    
    return $available;
}

/**
 * Bepaal pad naar profielfoto met verstandige defaults.
 * - Als er een gebruikersfoto is ingesteld, gebruik die
 * - Voor tandartsen zonder foto: gebruik één van de meegeleverde stockfoto's
 * - Voor overige gebruikers: toon algemene avatar
 */
function resolveProfilePhotoPath($userType, $profilePhotoPath, $userId = null) {
    if (!empty($profilePhotoPath)) {
        return $profilePhotoPath;
    }

    if ($userType === 'dentist' || $userType === 'admin') {
        // Twee beschikbare beelden in assets/images/
        $dentistDefaults = [
            'assets/images/istockphoto-1082902452-2048x2048.jpg',
            'assets/images/istockphoto-1083048788-612x612.webp'
        ];
        if ($userId !== null) {
            $index = intval($userId) % count($dentistDefaults);
            return $dentistDefaults[$index];
        }
        return $dentistDefaults[0];
    }

    return 'assets/images/default-avatar.png';
}
?> 