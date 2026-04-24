<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

// Redirect als al ingelogd
if (isLoggedIn()) {
    if (getUserType() === 'dentist' || getUserType() === 'admin') {
        header('Location: dashboard.php');
    } else {
        header('Location: patient-dashboard.php');
    }
    exit();
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitizeInput($_POST['email']);
    $password = $_POST['password'];
    
    if (empty($email) || empty($password)) {
        $error = 'Vul alle velden in.';
    } elseif (!validateEmail($email)) {
        $error = 'Voer een geldig e-mailadres in.';
    } else {
        $database = new Database();
        $db = $database->getConnection();
        
        $query = "SELECT id, email, password, user_type, is_active, first_name, last_name 
                  FROM users WHERE email = ? AND is_active = 1";
        $stmt = $db->prepare($query);
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        
        if ($user && verifyPassword($password, $user['password'])) {
            // Login succesvol
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_type'] = $user['user_type'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_name'] = $user['first_name'] . ' ' . $user['last_name'];
            
            // Redirect naar juiste dashboard
            if ($user['user_type'] === 'dentist' || $user['user_type'] === 'admin') {
                header('Location: dashboard.php');
            } else {
                header('Location: patient-dashboard.php');
            }
            exit();
        } else {
            $error = 'Ongeldige inloggegevens.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inloggen - Online Tandarts Platform</title>
    
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/auth.css">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="auth-page">
    <!-- Header -->
    <header class="auth-header">
        <div class="container">
            <div class="nav-brand">
                <a href="index.php">
                    <i class="fas fa-tooth"></i>
                    <span>Moderne Tandarts</span>
                </a>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="auth-main">
        <div class="auth-container">
            <div class="auth-card">
                <div class="auth-header-content">
                    <h1>Welkom terug</h1>
                    <p>Log in op uw account om uw afspraken te beheren</p>
                </div>

                <?php if ($error): ?>
                    <div class="alert alert-error">
                        <i class="fas fa-exclamation-circle"></i>
                        <?= htmlspecialchars($error) ?>
                    </div>
                <?php endif; ?>

                <?php if ($success): ?>
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i>
                        <?= htmlspecialchars($success) ?>
                    </div>
                <?php endif; ?>

                <form method="POST" class="auth-form">
                    <div class="form-group">
                        <label for="email">E-mailadres</label>
                        <div class="input-group">
                            <i class="fas fa-envelope"></i>
                            <input type="email" id="email" name="email" 
                                   value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" 
                                   placeholder="uw@email.nl" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="password">Wachtwoord</label>
                        <div class="input-group">
                            <i class="fas fa-lock"></i>
                            <input type="password" id="password" name="password" 
                                   placeholder="Uw wachtwoord" required>
                            <button type="button" class="password-toggle" onclick="togglePassword()">
                                <i class="fas fa-eye" id="passwordIcon"></i>
                            </button>
                        </div>
                    </div>

                    <div class="form-options">
                        <label class="checkbox-container">
                            <input type="checkbox" name="remember_me">
                            <span class="checkmark"></span>
                            Onthoud mij
                        </label>
                        <a href="forgot-password.php" class="forgot-link">Wachtwoord vergeten?</a>
                    </div>

                    <button type="submit" class="btn btn-primary btn-full">
                        <i class="fas fa-sign-in-alt"></i>
                        Inloggen
                    </button>
                </form>

                <div class="auth-divider">
                    <span>of</span>
                </div>

                <div class="auth-links">
                    <p>Nog geen account? <a href="register.php">Registreer hier</a></p>
                </div>

                <div class="demo-accounts">
                    <h4>Demo accounts:</h4>
                    <div class="demo-account">
                        <strong>Tandarts:</strong> dr.jansen@tandarts.nl / password
                    </div>
                    <div class="demo-account">
                        <strong>Admin:</strong> admin@tandarts.nl / password
                    </div>
                </div>
            </div>

            <div class="auth-info">
                <div class="info-card">
                    <i class="fas fa-shield-alt"></i>
                    <h3>Veilig & Betrouwbaar</h3>
                    <p>Uw gegevens worden veilig opgeslagen en zijn volledig privé volgens AVG-wetgeving.</p>
                </div>
                
                <div class="info-card">
                    <i class="fas fa-clock"></i>
                    <h3>24/7 Toegang</h3>
                    <p>Beheer uw afspraken wanneer het u uitkomt, dag en nacht.</p>
                </div>
                
                <div class="info-card">
                    <i class="fas fa-mobile-alt"></i>
                    <h3>Overal Bereikbaar</h3>
                    <p>Toegang vanaf uw computer, tablet of smartphone.</p>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="auth-footer">
        <div class="container">
            <p>&copy; 2024 Moderne Tandarts Platform. Alle rechten voorbehouden.</p>
            <div class="footer-links">
                <a href="privacy.php">Privacy</a>
                <a href="terms.php">Voorwaarden</a>
                <a href="contact.php">Contact</a>
            </div>
        </div>
    </footer>

    <script>
        // Toggle password visibility
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const passwordIcon = document.getElementById('passwordIcon');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                passwordIcon.classList.remove('fa-eye');
                passwordIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                passwordIcon.classList.remove('fa-eye-slash');
                passwordIcon.classList.add('fa-eye');
            }
        }

        // Form validation
        document.querySelector('.auth-form').addEventListener('submit', function(e) {
            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;
            
            if (!email || !password) {
                e.preventDefault();
                showNotification('Vul alle velden in', 'error');
                return;
            }
            
            if (!isValidEmail(email)) {
                e.preventDefault();
                showNotification('Voer een geldig e-mailadres in', 'error');
                return;
            }
        });

        function isValidEmail(email) {
            return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
        }

        function showNotification(message, type) {
            // Simple notification - can be enhanced
            alert(message);
        }
    </script>
</body>
</html> 