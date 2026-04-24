<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';
<<<<<<< HEAD

$db = new Database();
$pdo = $db->getConnection();

=======
 
$db = new Database();
$pdo = $db->getConnection();
 
>>>>>>> 93d6a291f5b26b23a1691713aeb3ce0f59ff64e1
// Verwerk contact formulier
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['contact_form'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $subject = $_POST['subject'];
    $message = $_POST['message'];
<<<<<<< HEAD
    
=======
   
>>>>>>> 93d6a291f5b26b23a1691713aeb3ce0f59ff64e1
    // Valideer input
    $errors = [];
    if (empty($name)) $errors[] = 'Naam is verplicht';
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Geldig e-mailadres is verplicht';
    if (empty($subject)) $errors[] = 'Onderwerp is verplicht';
    if (empty($message)) $errors[] = 'Bericht is verplicht';
<<<<<<< HEAD
    
=======
   
>>>>>>> 93d6a291f5b26b23a1691713aeb3ce0f59ff64e1
    if (empty($errors)) {
        $insert_query = "INSERT INTO contact_messages (name, email, subject, message) VALUES (?, ?, ?, ?)";
        $insert_stmt = $pdo->prepare($insert_query);
        $result = $insert_stmt->execute([$name, $email, $subject, $message]);
<<<<<<< HEAD
        
=======
       
>>>>>>> 93d6a291f5b26b23a1691713aeb3ce0f59ff64e1
        if ($result) {
            $success_message = 'Uw bericht is succesvol verzonden. We nemen zo snel mogelijk contact met u op.';
        } else {
            $error_message = 'Er is een fout opgetreden bij het verzenden van uw bericht.';
        }
    } else {
        $error_message = implode('<br>', $errors);
    }
}
<<<<<<< HEAD

=======
 
>>>>>>> 93d6a291f5b26b23a1691713aeb3ce0f59ff64e1
// Verwerkt feedback formulier
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['feedback_form'])) {
    $patient_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
    $name = $_POST['feedback_name'];
    $email = $_POST['feedback_email'];
    $subject = $_POST['feedback_subject'];
    $message = $_POST['feedback_message'];
<<<<<<< HEAD
    
=======
   
>>>>>>> 93d6a291f5b26b23a1691713aeb3ce0f59ff64e1
    // Valideer input
    $errors = [];
    if (empty($name)) $errors[] = 'Naam is verplicht';
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Geldig e-mailadres is verplicht';
    if (empty($subject)) $errors[] = 'Onderwerp is verplicht';
    if (empty($message)) $errors[] = 'Bericht is verplicht';
<<<<<<< HEAD
    
=======
   
>>>>>>> 93d6a291f5b26b23a1691713aeb3ce0f59ff64e1
    if (empty($errors)) {
        $insert_query = "INSERT INTO feedback_messages (patient_id, name, email, subject, message) VALUES (?, ?, ?, ?, ?)";
        $insert_stmt = $pdo->prepare($insert_query);
        $result = $insert_stmt->execute([$patient_id, $name, $email, $subject, $message]);
<<<<<<< HEAD
        
=======
       
>>>>>>> 93d6a291f5b26b23a1691713aeb3ce0f59ff64e1
        if ($result) {
            $feedback_success = 'Uw feedback is succesvol verzonden. Dank u voor uw input!';
        } else {
            $feedback_error = 'Er is een fout opgetreden bij het verzenden van uw feedback.';
        }
    } else {
        $feedback_error = implode('<br>', $errors);
    }
}
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact - Online Tandarts Platform</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/responsive.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <header class="header">
        <nav class="navbar">
            <div class="container">
                <div class="nav-brand">
                    <a href="index.php">
                        <i class="fas fa-tooth"></i>
                        <span>Moderne Tandarts</span>
                    </a>
                </div>
<<<<<<< HEAD
                
=======
               
>>>>>>> 93d6a291f5b26b23a1691713aeb3ce0f59ff64e1
                <div class="nav-menu">
                    <a href="index.php" class="nav-link">Home</a>
                    <a href="index.php#about" class="nav-link">Over Ons</a>
                    <a href="index.php#services" class="nav-link">Diensten</a>
                    <a href="index.php#dentists" class="nav-link">Tandartsen</a>
                    <a href="index.php#pricing" class="nav-link">Tarieven</a>
                    <a href="contact.php" class="nav-link active">Contact</a>
<<<<<<< HEAD
                    
=======
                   
>>>>>>> 93d6a291f5b26b23a1691713aeb3ce0f59ff64e1
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <a href="<?= $_SESSION['user_type'] === 'patient' ? 'patient-dashboard.php' : 'dashboard.php' ?>" class="btn btn-primary">
                            Dashboard
                        </a>
                        <a href="profile.php" class="btn btn-outline">Profiel Bewerken</a>
                        <a href="logout.php" class="btn btn-outline">Uitloggen</a>
                    <?php else: ?>
                        <a href="login.php" class="btn btn-primary">Inloggen</a>
                        <a href="register.php" class="btn btn-outline">Registreren</a>
                    <?php endif; ?>
                </div>
<<<<<<< HEAD
                
=======
               
>>>>>>> 93d6a291f5b26b23a1691713aeb3ce0f59ff64e1
                <div class="mobile-menu-toggle" id="mobileMenuToggle">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>
            </div>
        </nav>
    </header>
    <main>
        <section class="hero-section">
            <div class="container">
                <div class="hero-content">
                    <h1>Contact</h1>
                    <p>Heeft u vragen of opmerkingen? Neem gerust contact met ons op.</p>
                </div>
            </div>
        </section>
        <section class="contact-info-section">
            <div class="container">
                <div class="contact-info-grid">
                    <div class="contact-info-card">
                        <div class="contact-icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <h3>Adres</h3>
                        <p>Hoofdstraat 123<br>1234 AB Amsterdam</p>
                    </div>
<<<<<<< HEAD
                    
=======
                   
>>>>>>> 93d6a291f5b26b23a1691713aeb3ce0f59ff64e1
                    <div class="contact-info-card">
                        <div class="contact-icon">
                            <i class="fas fa-phone"></i>
                        </div>
                        <h3>Telefoon</h3>
                        <p>020-1234567<br>Ma-Vr: 8:00-17:00</p>
                    </div>
<<<<<<< HEAD
                    
=======
                   
>>>>>>> 93d6a291f5b26b23a1691713aeb3ce0f59ff64e1
                    <div class="contact-info-card">
                        <div class="contact-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <h3>E-mail</h3>
                        <p>info@tandarts.nl<br>support@tandarts.nl</p>
                    </div>
<<<<<<< HEAD
                    
=======
                   
>>>>>>> 93d6a291f5b26b23a1691713aeb3ce0f59ff64e1
                    <div class="contact-info-card">
                        <div class="contact-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <h3>Openingstijden</h3>
                        <p>Ma-Vr: 8:00-17:00<br>Za: 9:00-13:00</p>
                    </div>
                </div>
            </div>
        </section>
        <section class="contact-forms-section">
            <div class="container">
                <div class="forms-grid">
                    <div class="form-container">
                        <div class="form-header">
                            <h2><i class="fas fa-envelope"></i> Contact Formulier</h2>
                            <p>Stel uw vraag of deel uw opmerkingen met ons</p>
                        </div>
<<<<<<< HEAD
                        
=======
                       
>>>>>>> 93d6a291f5b26b23a1691713aeb3ce0f59ff64e1
                        <?php if (isset($success_message)): ?>
                            <div class="alert alert-success">
                                <i class="fas fa-check-circle"></i>
                                <?= $success_message ?>
                            </div>
                        <?php endif; ?>
<<<<<<< HEAD
                        
=======
                       
>>>>>>> 93d6a291f5b26b23a1691713aeb3ce0f59ff64e1
                        <?php if (isset($error_message)): ?>
                            <div class="alert alert-error">
                                <i class="fas fa-exclamation-circle"></i>
                                <?= $error_message ?>
                            </div>
                        <?php endif; ?>
<<<<<<< HEAD
                        
                        <form method="POST" class="contact-form">
                            <input type="hidden" name="contact_form" value="1">
                            
                            <div class="form-group">
                                <label for="name">Naam *</label>
                                <input type="text" id="name" name="name" 
                                       value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="email">E-mailadres *</label>
                                <input type="email" id="email" name="email" 
                                       value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
                            </div>
                            
=======
                       
                        <form method="POST" class="contact-form">
                            <input type="hidden" name="contact_form" value="1">
                           
                            <div class="form-group">
                                <label for="name">Naam *</label>
                                <input type="text" id="name" name="name"
                                       value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" required>
                            </div>
                           
                            <div class="form-group">
                                <label for="email">E-mailadres *</label>
                                <input type="email" id="email" name="email"
                                       value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
                            </div>
                           
>>>>>>> 93d6a291f5b26b23a1691713aeb3ce0f59ff64e1
                            <div class="form-group">
                                <label for="subject">Onderwerp *</label>
                                <select id="subject" name="subject" required>
                                    <option value="">Selecteer onderwerp</option>
                                    <option value="Algemene vraag" <?= ($_POST['subject'] ?? '') === 'Algemene vraag' ? 'selected' : '' ?>>Algemene vraag</option>
                                    <option value="Afspraak wijzigen" <?= ($_POST['subject'] ?? '') === 'Afspraak wijzigen' ? 'selected' : '' ?>>Afspraak wijzigen</option>
                                    <option value="Technisch probleem" <?= ($_POST['subject'] ?? '') === 'Technisch probleem' ? 'selected' : '' ?>>Technisch probleem</option>
                                    <option value="Klacht" <?= ($_POST['subject'] ?? '') === 'Klacht' ? 'selected' : '' ?>>Klacht</option>
                                    <option value="Suggestie" <?= ($_POST['subject'] ?? '') === 'Suggestie' ? 'selected' : '' ?>>Suggestie</option>
                                    <option value="Anders" <?= ($_POST['subject'] ?? '') === 'Anders' ? 'selected' : '' ?>>Anders</option>
                                </select>
                            </div>
<<<<<<< HEAD
                            
                            <div class="form-group">
                                <label for="message">Bericht *</label>
                                <textarea id="message" name="message" rows="5" 
                                          placeholder="Beschrijf uw vraag of opmerking..." required><?= htmlspecialchars($_POST['message'] ?? '') ?></textarea>
                            </div>
                            
=======
                           
                            <div class="form-group">
                                <label for="message">Bericht *</label>
                                <textarea id="message" name="message" rows="5"
                                          placeholder="Beschrijf uw vraag of opmerking..." required><?= htmlspecialchars($_POST['message'] ?? '') ?></textarea>
                            </div>
                           
>>>>>>> 93d6a291f5b26b23a1691713aeb3ce0f59ff64e1
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-paper-plane"></i>
                                Verzenden
                            </button>
                        </form>
                    </div>
<<<<<<< HEAD

=======
 
>>>>>>> 93d6a291f5b26b23a1691713aeb3ce0f59ff64e1
                    <!-- Feedback Form -->
                    <div class="form-container">
                        <div class="form-header">
                            <h2><i class="fas fa-comment"></i> Feedback</h2>
                            <p>Help ons het platform te verbeteren</p>
                        </div>
<<<<<<< HEAD
                        
=======
                       
>>>>>>> 93d6a291f5b26b23a1691713aeb3ce0f59ff64e1
                        <?php if (isset($feedback_success)): ?>
                            <div class="alert alert-success">
                                <i class="fas fa-check-circle"></i>
                                <?= $feedback_success ?>
                            </div>
                        <?php endif; ?>
<<<<<<< HEAD
                        
=======
                       
>>>>>>> 93d6a291f5b26b23a1691713aeb3ce0f59ff64e1
                        <?php if (isset($feedback_error)): ?>
                            <div class="alert alert-error">
                                <i class="fas fa-exclamation-circle"></i>
                                <?= $feedback_error ?>
                            </div>
                        <?php endif; ?>
<<<<<<< HEAD
                        
                        <form method="POST" class="feedback-form">
                            <input type="hidden" name="feedback_form" value="1">
                            
                            <div class="form-group">
                                <label for="feedback_name">Naam *</label>
                                <input type="text" id="feedback_name" name="feedback_name" 
                                       value="<?= htmlspecialchars($_POST['feedback_name'] ?? '') ?>" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="feedback_email">E-mailadres *</label>
                                <input type="email" id="feedback_email" name="feedback_email" 
                                       value="<?= htmlspecialchars($_POST['feedback_email'] ?? '') ?>" required>
                            </div>
                            
=======
                       
                        <form method="POST" class="feedback-form">
                            <input type="hidden" name="feedback_form" value="1">
                           
                            <div class="form-group">
                                <label for="feedback_name">Naam *</label>
                                <input type="text" id="feedback_name" name="feedback_name"
                                       value="<?= htmlspecialchars($_POST['feedback_name'] ?? '') ?>" required>
                            </div>
                           
                            <div class="form-group">
                                <label for="feedback_email">E-mailadres *</label>
                                <input type="email" id="feedback_email" name="feedback_email"
                                       value="<?= htmlspecialchars($_POST['feedback_email'] ?? '') ?>" required>
                            </div>
                           
>>>>>>> 93d6a291f5b26b23a1691713aeb3ce0f59ff64e1
                            <div class="form-group">
                                <label for="feedback_subject">Onderwerp *</label>
                                <select id="feedback_subject" name="feedback_subject" required>
                                    <option value="">Selecteer onderwerp</option>
                                    <option value="Gebruiksvriendelijkheid" <?= ($_POST['feedback_subject'] ?? '') === 'Gebruiksvriendelijkheid' ? 'selected' : '' ?>>Gebruiksvriendelijkheid</option>
                                    <option value="Functionaliteit" <?= ($_POST['feedback_subject'] ?? '') === 'Functionaliteit' ? 'selected' : '' ?>>Functionaliteit</option>
                                    <option value="Design" <?= ($_POST['feedback_subject'] ?? '') === 'Design' ? 'selected' : '' ?>>Design</option>
                                    <option value="Performance" <?= ($_POST['feedback_subject'] ?? '') === 'Performance' ? 'selected' : '' ?>>Performance</option>
                                    <option value="Bug rapport" <?= ($_POST['feedback_subject'] ?? '') === 'Bug rapport' ? 'selected' : '' ?>>Bug rapport</option>
                                    <option value="Feature request" <?= ($_POST['feedback_subject'] ?? '') === 'Feature request' ? 'selected' : '' ?>>Feature request</option>
                                </select>
                            </div>
<<<<<<< HEAD
                            
                            <div class="form-group">
                                <label for="feedback_message">Feedback *</label>
                                <textarea id="feedback_message" name="feedback_message" rows="5" 
                                          placeholder="Deel uw feedback met ons..." required><?= htmlspecialchars($_POST['feedback_message'] ?? '') ?></textarea>
                            </div>
                            
=======
                           
                            <div class="form-group">
                                <label for="feedback_message">Feedback *</label>
                                <textarea id="feedback_message" name="feedback_message" rows="5"
                                          placeholder="Deel uw feedback met ons..." required><?= htmlspecialchars($_POST['feedback_message'] ?? '') ?></textarea>
                            </div>
                           
>>>>>>> 93d6a291f5b26b23a1691713aeb3ce0f59ff64e1
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-comment"></i>
                                Feedback Verzenden
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </section>
<<<<<<< HEAD

=======
 
>>>>>>> 93d6a291f5b26b23a1691713aeb3ce0f59ff64e1
        <!-- Map Section -->
        <section class="map-section">
            <div class="container">
                <h2>Onze Locatie</h2>
                <div class="map-container">
                    <div class="map-placeholder">
                        <i class="fas fa-map-marker-alt"></i>
                        <p>Google Maps integratie</p>
                        <p>Hoofdstraat 123, Amsterdam</p>
                    </div>
                </div>
            </div>
        </section>
    </main>
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>Moderne Tandarts</h3>
                    <p>Uw vertrouwde tandartspraktijk voor moderne tandheelkundige zorg.</p>
                </div>
<<<<<<< HEAD
                
=======
               
>>>>>>> 93d6a291f5b26b23a1691713aeb3ce0f59ff64e1
                <div class="footer-section">
                    <h4>Snelle Links</h4>
                    <ul>
                        <li><a href="index.php">Home</a></li>
                        <li><a href="index.php#about">Over Ons</a></li>
                        <li><a href="index.php#services">Diensten</a></li>
                        <li><a href="contact.php">Contact</a></li>
                    </ul>
                </div>
<<<<<<< HEAD
                
=======
               
>>>>>>> 93d6a291f5b26b23a1691713aeb3ce0f59ff64e1
                <div class="footer-section">
                    <h4>Contact</h4>
                    <ul>
                        <li><i class="fas fa-phone"></i> 020-1234567</li>
                        <li><i class="fas fa-envelope"></i> info@tandarts.nl</li>
                        <li><i class="fas fa-map-marker-alt"></i> Hoofdstraat 123, Amsterdam</li>
                    </ul>
                </div>
            </div>
<<<<<<< HEAD
            
=======
           
>>>>>>> 93d6a291f5b26b23a1691713aeb3ce0f59ff64e1
            <div class="footer-bottom">
                <p>&copy; 2025 Moderne Tandarts. Alle rechten voorbehouden.</p>
            </div>
        </div>
    </footer>
    <script src="assets/js/main.js"></script>
<<<<<<< HEAD
    
=======
   
>>>>>>> 93d6a291f5b26b23a1691713aeb3ce0f59ff64e1
    <script>
        document.querySelectorAll('form').forEach(form => {
            form.addEventListener('submit', function(e) {
                const requiredFields = form.querySelectorAll('[required]');
                let isValid = true;
<<<<<<< HEAD
                
=======
               
>>>>>>> 93d6a291f5b26b23a1691713aeb3ce0f59ff64e1
                requiredFields.forEach(field => {
                    if (!field.value.trim()) {
                        isValid = false;
                        field.classList.add('error');
                    } else {
                        field.classList.remove('error');
                    }
                });
<<<<<<< HEAD
                
=======
               
>>>>>>> 93d6a291f5b26b23a1691713aeb3ce0f59ff64e1
                if (!isValid) {
                    e.preventDefault();
                    alert('Vul alle verplichte velden in');
                }
            });
        });
<<<<<<< HEAD
        
=======
       
>>>>>>> 93d6a291f5b26b23a1691713aeb3ce0f59ff64e1
        document.querySelectorAll('input[type="email"]').forEach(input => {
            input.addEventListener('blur', function() {
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (this.value && !emailRegex.test(this.value)) {
                    this.classList.add('error');
                } else {
                    this.classList.remove('error');
                }
            });
        });
    </script>
</body>
</html>
<<<<<<< HEAD
=======
        
>>>>>>> 93d6a291f5b26b23a1691713aeb3ce0f59ff64e1
