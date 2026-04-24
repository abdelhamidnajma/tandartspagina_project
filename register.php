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
// 
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $firstName = sanitizeInput($_POST['first_name']);
    $lastName = sanitizeInput($_POST['last_name']);
    $email = sanitizeInput($_POST['email']);
    $phone = sanitizeInput($_POST['phone']);
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirm_password'];
    $dateOfBirth = $_POST['date_of_birth'];
    $terms = isset($_POST['terms']);
    
    if (empty($firstName) || empty($lastName) || empty($email) || empty($password)) {
        $error = 'Vul alle verplichte velden in.';
    } elseif (!validateEmail($email)) {
        $error = 'Voer een geldig e-mailadres in.';
    } elseif (strlen($password) < 6) {
        $error = 'Wachtwoord moet minimaal 6 karakters bevatten.';
    } elseif ($password !== $confirmPassword) {
        $error = 'Wachtwoorden komen niet overeen.';
    } elseif (!$terms) {
        $error = 'U moet akkoord gaan met de algemene voorwaarden.';
    } else {
        $database = new Database();
        $db = $database->getConnection();
        
        // Controleert of email al bestaat
        $query = "SELECT id FROM users WHERE email = ?";
        $stmt = $db->prepare($query);
        $stmt->execute([$email]);
        
        if ($stmt->rowCount() > 0) {
            $error = 'Dit e-mailadres is al geregistreerd.';
        } else {
            // Maakt nieuwe gebruiker aan
            $hashedPassword = hashPassword($password);
            
            $query = "INSERT INTO users (first_name, last_name, email, phone, password, date_of_birth, user_type) 
                      VALUES (?, ?, ?, ?, ?, ?, 'patient')";
            $stmt = $db->prepare($query);
            
            if ($stmt->execute([$firstName, $lastName, $email, $phone, $hashedPassword, $dateOfBirth])) {
                $success = 'Account succesvol aangemaakt! U kunt nu inloggen.';
                
                // direct inloggen
                $userId = $db->lastInsertId();
                $_SESSION['user_id'] = $userId;
                $_SESSION['user_type'] = 'patient';
                $_SESSION['user_email'] = $email;
                $_SESSION['user_name'] = $firstName . ' ' . $lastName;
                
                // Gaat naar patient dashboard
                header('Location: patient-dashboard.php?welcome=1');
                exit();
            } else {
                $error = 'Er is een fout opgetreden bij het aanmaken van uw account.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registreren - Online Tandarts Platform</title>
    
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/auth.css">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="auth-page">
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

    <main class="auth-main">
        <div class="auth-container">
            <div class="auth-card">
                <div class="auth-header-content">
                    <h1>Account aanmaken</h1>
                    <p>Maak een account aan om online afspraken te kunnen boeken</p>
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
                    <div class="form-row">
                        <div class="form-group">
                            <label for="first_name">Voornaam *</label>
                            <div class="input-group">
                                <i class="fas fa-user"></i>
                                <input type="text" id="first_name" name="first_name" 
                                       value="<?= htmlspecialchars($_POST['first_name'] ?? '') ?>" 
                                       placeholder="Uw voornaam" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="last_name">Achternaam *</label>
                            <div class="input-group">
                                <i class="fas fa-user"></i>
                                <input type="text" id="last_name" name="last_name" 
                                       value="<?= htmlspecialchars($_POST['last_name'] ?? '') ?>" 
                                       placeholder="Uw achternaam" required>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="email">E-mailadres *</label>
                        <div class="input-group">
                            <i class="fas fa-envelope"></i>
                            <input type="email" id="email" name="email" 
                                   value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" 
                                   placeholder="uw@email.nl" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="phone">Telefoonnummer</label>
                        <div class="input-group">
                            <i class="fas fa-phone"></i>
                            <input type="tel" id="phone" name="phone" 
                                   value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>" 
                                   placeholder="06-12345678">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="date_of_birth">Geboortedatum</label>
                        <div class="input-group">
                            <i class="fas fa-calendar"></i>
                            <input type="date" id="date_of_birth" name="date_of_birth" 
                                   value="<?= htmlspecialchars($_POST['date_of_birth'] ?? '') ?>">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="password">Wachtwoord *</label>
                            <div class="input-group">
                                <i class="fas fa-lock"></i>
                                <input type="password" id="password" name="password" 
                                       placeholder="Minimaal 6 karakters" required>
                                <button type="button" class="password-toggle" onclick="togglePassword('password')">
                                    <i class="fas fa-eye" id="passwordIcon"></i>
                                </button>
                            </div>
                            <div class="password-strength" id="passwordStrength"></div>
                        </div>

                        <div class="form-group">
                            <label for="confirm_password">Bevestig wachtwoord *</label>
                            <div class="input-group">
                                <i class="fas fa-lock"></i>
                                <input type="password" id="confirm_password" name="confirm_password" 
                                       placeholder="Herhaal uw wachtwoord" required>
                                <button type="button" class="password-toggle" onclick="togglePassword('confirm_password')">
                                    <i class="fas fa-eye" id="confirmPasswordIcon"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="checkbox-container">
                            <input type="checkbox" name="terms" required>
                            <span class="checkmark"></span>
                            Ik ga akkoord met de <a href="terms.php" target="_blank">algemene voorwaarden</a> 
                            en het <a href="privacy.php" target="_blank">privacybeleid</a>
                        </label>
                    </div>

                    <div class="form-group">
                        <label class="checkbox-container">
                            <input type="checkbox" name="newsletter">
                            <span class="checkmark"></span>
                            Ik wil graag op de hoogte blijven van nieuws en aanbiedingen
                        </label>
                    </div>

                    <button type="submit" class="btn btn-primary btn-full">
                        <i class="fas fa-user-plus"></i>
                        Account aanmaken
                    </button>
                </form>

                <div class="auth-divider">
                    <span>of</span>
                </div>

                <div class="auth-links">
                    <p>Al een account? <a href="login.php">Log hier in</a></p>
                </div>
            </div>

            <div class="auth-info">
                <div class="info-card">
                    <i class="fas fa-calendar-plus"></i>
                    <h3>Online Afspraken</h3>
                    <p>Boek, wijzig en annuleer uw afspraken 24/7 online.</p>
                </div>
                
                <div class="info-card">
                    <i class="fas fa-history"></i>
                    <h3>Behandelhistorie</h3>
                    <p>Bekijk uw volledige behandelgeschiedenis online.</p>
                </div>
                
                <div class="info-card">
                    <i class="fas fa-bell"></i>
                    <h3>Herinneringen</h3>
                    <p>Ontvang automatische herinneringen voor uw afspraken.</p>
                </div>
            </div>
        </div>
    </main>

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
        function togglePassword(fieldId) {
            const passwordInput = document.getElementById(fieldId);
            const icon = fieldId === 'password' ? 'passwordIcon' : 'confirmPasswordIcon';
            const passwordIcon = document.getElementById(icon);
            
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

        // wachtwoord sterkte checker
        document.getElementById('password').addEventListener('input', function() {
            const password = this.value;
            const strengthDiv = document.getElementById('passwordStrength');
            
            let strength = 0;
            let message = '';
            let className = '';
            
            if (password.length >= 6) strength++;
            if (/[a-z]/.test(password)) strength++;
            if (/[A-Z]/.test(password)) strength++;
            if (/[0-9]/.test(password)) strength++;
            if (/[^A-Za-z0-9]/.test(password)) strength++;
            
            switch (strength) {
                case 0:
                case 1:
                    message = 'Zwak wachtwoord';
                    className = 'weak';
                    break;
                case 2:
                case 3:
                    message = 'Gemiddeld wachtwoord';
                    className = 'medium';
                    break;
                case 4:
                case 5:
                    message = 'Sterk wachtwoord';
                    className = 'strong';
                    break;
            }
            
            strengthDiv.textContent = message;
            strengthDiv.className = 'password-strength ' + className;
        });

        document.querySelector('.auth-form').addEventListener('submit', function(e) {
            const firstName = document.getElementById('first_name').value;
            const lastName = document.getElementById('last_name').value;
            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirm_password').value;
            const terms = document.querySelector('input[name="terms"]').checked;
            
            if (!firstName || !lastName || !email || !password) {
                e.preventDefault();
                showNotification('Vul alle verplichte velden in', 'error');
                return;
            }
            
            if (!isValidEmail(email)) {
                e.preventDefault();
                showNotification('Voer een geldig e-mailadres in', 'error');
                return;
            }
            
            if (password.length < 6) {
                e.preventDefault();
                showNotification('Wachtwoord moet minimaal 6 karakters bevatten', 'error');
                return;
            }
            
            if (password !== confirmPassword) {
                e.preventDefault();
                showNotification('Wachtwoorden komen niet overeen', 'error');
                return;
            }
            
            if (!terms) {
                e.preventDefault();
                showNotification('U moet akkoord gaan met de algemene voorwaarden', 'error');
                return;
            }
        });

        function isValidEmail(email) {
            return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
        }

        function showNotification(message, type) {
            alert(message);
        }

        document.getElementById('phone').addEventListener('input', function() {
            let value = this.value.replace(/\D/g, '');
            if (value.startsWith('31')) {
                value = '+' + value;
            } else if (value.startsWith('0')) {
                value = value.replace(/(\d{2})(\d{4})(\d{4})/, '$1-$2$3');
            }
            this.value = value;
        });
    </script>
</body>
</html> 