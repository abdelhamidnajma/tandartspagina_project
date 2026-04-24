<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';
require_once 'includes/email_notifications.php';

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
    // laat de pagina niet crashen door schema fouten
}

// Verwerk reset aanvraag
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reset_request'])) {
    $email = $_POST['email'];

    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_message = 'Voer een geldig e-mailadres in';
    } else {
        // Controleer of e-mail bestaat
        $user_query = "SELECT id, first_name, last_name FROM users WHERE email = ? AND is_active = 1";
        $user_stmt = $pdo->prepare($user_query);
        $user_stmt->execute([$email]);
        $user = $user_stmt->fetch();

        if ($user) {
            // Genereer reset token (1 uur geldig)
            $token = bin2hex(random_bytes(32));
            $expires = date('Y-m-d H:i:s', strtotime('+1 hour'));

            // Sla token op
            $token_query = "INSERT INTO password_reset_tokens (user_id, token, expires_at) VALUES (?, ?, ?)";
            $token_stmt = $pdo->prepare($token_query);
            $token_stmt->execute([$user['id'], $token, $expires]);

            // Reset link
            $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
            $basePath = rtrim(dirname($_SERVER['PHP_SELF']), '/\\');
            $reset_link = $scheme . '://' . $_SERVER['HTTP_HOST'] . $basePath . '/reset-password.php?token=' . urlencode($token);

            // Stuur e-mail (wordt gelogd in demo)
            sendPasswordReset($email, $user['first_name'] . ' ' . $user['last_name'], $reset_link);

            // Feedback (demo toont link)
            $success_message = "Een reset link is verzonden naar uw e-mailadres.<br><br>
                               <strong>Demo link:</strong><br>
                               <a href='" . htmlspecialchars($reset_link, ENT_QUOTES, 'UTF-8') . "' target='_blank'>" . htmlspecialchars($reset_link, ENT_QUOTES, 'UTF-8') . "</a>";
        } else {
            $error_message = 'Dit e-mailadres is niet geregistreerd';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wachtwoord Resetten - Online Tandarts Platform</title>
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
                <h1>Wachtwoord Resetten</h1>
                <p>Voer uw e-mailadres in om een reset link te ontvangen</p>
            </div>

            <?php if (isset($success_message)): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i>
                    <?= $success_message ?>
                </div>
            <?php endif; ?>

            <?php if (isset($error_message)): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i>
                    <?= $error_message ?>
                </div>
            <?php endif; ?>

            <form method="POST" class="auth-form">
                <input type="hidden" name="reset_request" value="1">
                <div class="form-group">
                    <label for="email">E-mailadres</label>
                    <div class="input-group">
                        <i class="fas fa-envelope"></i>
                        <input type="email" id="email" name="email" 
                               value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" 
                               placeholder="Uw e-mailadres" required>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary btn-full">
                    <i class="fas fa-paper-plane"></i>
                    Reset Link Verzenden
                </button>
            </form>

            <div class="auth-footer">
                <p>Weet u uw wachtwoord weer?</p>
                <a href="login.php" class="auth-link">
                    <i class="fas fa-arrow-left"></i>
                    Terug naar inloggen
                </a>
            </div>
        </div>
    </div>
    <script src="assets/js/main.js"></script>
    <script>
        document.querySelector('.auth-form').addEventListener('submit', function(e) {
            const email = document.getElementById('email').value.trim();
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!email) {
                e.preventDefault();
                alert('Voer uw e-mailadres in');
                return false;
            }
            if (!emailRegex.test(email)) {
                e.preventDefault();
                alert('Voer een geldig e-mailadres in');
                return false;
            }
        });
    </script>
</body>
</html>