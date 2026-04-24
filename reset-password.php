<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';
 
$db = new Database();
$pdo = $db->getConnection();
 
// Zorg dat de password_reset_tokens tabel bestaat
try {
    $pdo->exec(
        "CREATE TABLE IF NOT EXISTS password_reset_tokens (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            token VARCHAR(255) UNIQUE NOT NULL,
            expires_at TIMESTAMP NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
    );
} catch (Exception $e) {
    // negeer schema fouten
}

$token = $_GET['token'] ?? '';
$valid_token = false;
$user_id = null;
 
// Controleert token
if ($token) {
    $token_query = "SELECT user_id FROM password_reset_tokens WHERE token = ? AND expires_at > NOW()";
    $token_stmt = $pdo->prepare($token_query);
    $token_stmt->execute([$token]);
    $token_data = $token_stmt->fetch();
   
    if ($token_data) {
        $valid_token = true;
        $user_id = $token_data['user_id'];
    }
}
 
// Verwerk wachtwoord reset
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $valid_token) {
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
   
    $errors = [];
   
    if (empty($password)) {
        $errors[] = 'Wachtwoord is verplicht';
    } elseif (strlen($password) < 8) {
        $errors[] = 'Wachtwoord moet minimaal 8 karakters lang zijn';
    }
   
    if ($password !== $confirm_password) {
        $errors[] = 'Wachtwoorden komen niet overeen';
    }
   
    if (empty($errors)) {
        // Hash nieuw wachtwoord
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
       
        // Update wachtwoord
        $update_query = "UPDATE users SET password = ?, updated_at = NOW() WHERE id = ?";
        $update_stmt = $pdo->prepare($update_query);
        $result = $update_stmt->execute([$hashed_password, $user_id]);
       
        if ($result) {
            // Verwijder reset token
            $delete_token = "DELETE FROM password_reset_tokens WHERE token = ?";
            $delete_stmt = $pdo->prepare($delete_token);
            $delete_stmt->execute([$token]);
           
            $success_message = 'Uw wachtwoord is succesvol gewijzigd. U kunt nu inloggen met uw nieuwe wachtwoord.';
            $valid_token = false; // Voorkom verdere wijzigingen
        } else {
            $error_message = 'Er is een fout opgetreden bij het wijzigen van uw wachtwoord';
        }
    } else {
        $error_message = implode('<br>', $errors);
    }
}
 
// Als geen geldige token, redirect naar forgot-password
if (!$token || !$valid_token) {
    if (!isset($success_message)) {
        header('Location: forgot-password.php');
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nieuw Wachtwoord - Online Tandarts Platform</title>
        <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/auth.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="auth-page">
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-header">
                <div class="auth-logo">
                    <i class="fas fa-tooth"></i>
                    <span>Moderne Tandarts</span>
                </div>
                <h1>Nieuw Wachtwoord</h1>
                <p>Voer uw nieuwe wachtwoord in</p>
            </div>
 
            <?php if (isset($success_message)): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i>
                    <?= $success_message ?>
                </div>
                <div class="auth-footer">
                    <a href="login.php" class="btn btn-primary btn-full">
                        <i class="fas fa-sign-in-alt"></i>
                        Inloggen
                    </a>
                </div>
            <?php else: ?>
 
            <?php if (isset($error_message)): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i>
                    <?= $error_message ?>
                </div>
            <?php endif; ?>
 
            <form method="POST" class="auth-form">
                <div class="form-group">
                    <label for="password">Nieuw Wachtwoord</label>
                    <div class="input-group">
                        <i class="fas fa-lock"></i>
                        <input type="password" id="password" name="password"
                               placeholder="Minimaal 8 karakters" required>
                        <button type="button" class="password-toggle" onclick="togglePassword('password')">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>
 
                <div class="form-group">
                    <label for="confirm_password">Bevestig Wachtwoord</label>
                    <div class="input-group">
                        <i class="fas fa-lock"></i>
                        <input type="password" id="confirm_password" name="confirm_password"
                               placeholder="Herhaal uw wachtwoord" required>
                        <button type="button" class="password-toggle" onclick="togglePassword('confirm_password')">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>
 
                <button type="submit" class="btn btn-primary btn-full">
                    <i class="fas fa-save"></i>
                    Wachtwoord Wijzigen
                </button>
            </form>
 
            <div class="auth-footer">
                <p>Weet u uw wachtwoord weer?</p>
                <a href="login.php" class="auth-link">
                    <i class="fas fa-arrow-left"></i>
                    Terug naar inloggen
                </a>
            </div>
 
            <?php endif; ?>
        </div>
    </div>
    <script src="assets/js/main.js"></script>
   
    <script>
        // Wachtwoord toggle functie
        function togglePassword(fieldId) {
            const field = document.getElementById(fieldId);
            const toggle = field.parentNode.querySelector('.password-toggle i');
           
            if (field.type === 'password') {
                field.type = 'text';
                toggle.classList.remove('fa-eye');
                toggle.classList.add('fa-eye-slash');
            } else {
                field.type = 'password';
                toggle.classList.remove('fa-eye-slash');
                toggle.classList.add('fa-eye');
            }
        }
       
        // Form validatie
        document.querySelector('.auth-form')?.addEventListener('submit', function(e) {
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirm_password').value;
           
            if (!password) {
                e.preventDefault();
                alert('Voer een wachtwoord in');
                return false;
            }
           
            if (password.length < 8) {
                e.preventDefault();
                alert('Wachtwoord moet minimaal 8 karakters lang zijn');
                return false;
            }
           
            if (password !== confirmPassword) {
                e.preventDefault();
                alert('Wachtwoorden komen niet overeen');
                return false;
            }
        });
       
        // Real-time wachtwoord validatie
        document.getElementById('password')?.addEventListener('input', function() {
            const password = this.value;
            const strength = getPasswordStrength(password);
           
            // Voeg visuele feedback toe voor wachtwoordsterkte
            this.classList.remove('weak', 'medium', 'strong');
            if (password.length > 0) {
                this.classList.add(strength);
            }
        });
       
        function getPasswordStrength(password) {
            if (password.length < 8) return 'weak';
            if (password.length >= 8 && password.match(/[A-Z]/) && password.match(/[0-9]/)) {
                return 'strong';
            }
            return 'medium';
        }
    </script>
</body>
</html>
 