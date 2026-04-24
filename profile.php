<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

// Controleer of gebruiker ingelogd is
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$db = new Database();
$pdo = $db->getConnection();

// Voeg kolom voor profielfoto toe indien deze nog niet bestaat
try {
    $checkCol = $pdo->query("SHOW COLUMNS FROM users LIKE 'profile_photo'");
    if ($checkCol && $checkCol->rowCount() === 0) {
        $pdo->exec("ALTER TABLE users ADD COLUMN profile_photo VARCHAR(255) NULL AFTER insurance_number");
    }
} catch (Exception $e) {
    // negeer schema wijzigingen fouten in runtime
}

// Haal gebruiker gegevens op
$user_query = "SELECT u.*, dp.specialization, dp.experience_years, dp.bio, dp.consultation_fee
               FROM users u
               LEFT JOIN dentist_profiles dp ON u.id = dp.user_id
               WHERE u.id = ?";
$user_stmt = $pdo->prepare($user_query);
$user_stmt->execute([$_SESSION['user_id']]);
$user = $user_stmt->fetch();

// Verwerk formulier
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $city = $_POST['city'];
    $postal_code = $_POST['postal_code'];
    $date_of_birth = $_POST['date_of_birth'];
    $insurance_number = $_POST['insurance_number'];
    
    // Upload profielfoto indien aanwezig
    $profilePhotoPath = $user['profile_photo'] ?? null;
    if (isset($_FILES['profile_photo']) && isset($_FILES['profile_photo']['tmp_name']) && is_uploaded_file($_FILES['profile_photo']['tmp_name'])) {
        $file = $_FILES['profile_photo'];
        $maxBytes = 2 * 1024 * 1024; // 2MB
        if ($file['error'] === UPLOAD_ERR_OK && $file['size'] <= $maxBytes) {
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']);
            $allowed = [
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
                'image/webp' => 'webp'
            ];
            if (isset($allowed[$mime])) {
                $ext = $allowed[$mime];
                $targetDir = __DIR__ . DIRECTORY_SEPARATOR . 'assets' . DIRECTORY_SEPARATOR . 'images' . DIRECTORY_SEPARATOR . 'avatars';
                if (!is_dir($targetDir)) {
                    @mkdir($targetDir, 0775, true);
                }
                $safeName = 'user_' . intval($_SESSION['user_id']) . '_' . time() . '.' . $ext;
                $targetPath = $targetDir . DIRECTORY_SEPARATOR . $safeName;
                if (move_uploaded_file($file['tmp_name'], $targetPath)) {
                    // Relatief pad voor weergave in HTML
                    $profilePhotoPath = 'assets/images/avatars/' . $safeName;
                } else {
                    $error_message = 'Uploaden van de afbeelding is mislukt.';
                }
            } else {
                $error_message = 'Alleen JPG, PNG of WEBP afbeeldingen zijn toegestaan (max 2MB).';
            }
        } else {
            $error_message = 'Bestand te groot of uploadfout. Max 2MB.';
        }
    }

    // Update basis gegevens
    $update_query = "UPDATE users SET 
                     first_name = ?, last_name = ?, phone = ?, address = ?, 
                     city = ?, postal_code = ?, date_of_birth = ?, insurance_number = ?,
                     profile_photo = ?,
                     updated_at = NOW()
                     WHERE id = ?";
    $update_stmt = $pdo->prepare($update_query);
    $result = $update_stmt->execute([$first_name, $last_name, $phone, $address, $city, $postal_code, $date_of_birth, $insurance_number, $profilePhotoPath, $_SESSION['user_id']]);
    
    // Update tandarts specifieke gegevens
    if ($_SESSION['user_type'] === 'dentist' || $_SESSION['user_type'] === 'admin') {
        $specialization = $_POST['specialization'];
        $experience_years = intval($_POST['experience_years']);
        $bio = $_POST['bio'];
        $consultation_fee = floatval($_POST['consultation_fee']);
        
        // Controleer of tandarts profiel bestaat
        $profile_check = "SELECT id FROM dentist_profiles WHERE user_id = ?";
        $profile_stmt = $pdo->prepare($profile_check);
        $profile_stmt->execute([$_SESSION['user_id']]);
        
        if ($profile_stmt->fetch()) {
            // Update bestaand profiel
            $profile_update = "UPDATE dentist_profiles SET 
                              specialization = ?, experience_years = ?, bio = ?, consultation_fee = ?
                              WHERE user_id = ?";
            $profile_stmt = $pdo->prepare($profile_update);
            $profile_stmt->execute([$specialization, $experience_years, $bio, $consultation_fee, $_SESSION['user_id']]);
        } else {
            // Maak nieuw profiel
            $profile_insert = "INSERT INTO dentist_profiles (user_id, specialization, experience_years, bio, consultation_fee)
                               VALUES (?, ?, ?, ?, ?)";
            $profile_stmt = $pdo->prepare($profile_insert);
            $profile_stmt->execute([$_SESSION['user_id'], $specialization, $experience_years, $bio, $consultation_fee]);
        }
    }
    
    if ($result) {
        $_SESSION['success_message'] = 'Profiel succesvol bijgewerkt';
        header('Location: profile.php');
        exit();
    } else {
        $error_message = 'Er is een fout opgetreden bij het bijwerken van het profiel';
    }
}
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profiel Bewerken - Online Tandarts Platform</title>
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
                
                <div class="header-nav">
                    <a href="<?= $_SESSION['user_type'] === 'patient' ? 'patient-dashboard.php' : 'dashboard.php' ?>" class="btn btn-outline">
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
                <h1>Profiel Bewerken</h1>
                <p>Bewerk uw persoonlijke gegevens en voorkeuren</p>
            </div>

            <?php if (isset($_SESSION['success_message'])): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i>
                    <?= htmlspecialchars($_SESSION['success_message']) ?>
                </div>
                <?php unset($_SESSION['success_message']); ?>
            <?php endif; ?>

            <?php if (isset($error_message)): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i>
                    <?= htmlspecialchars($error_message) ?>
                </div>
            <?php endif; ?>

            <div class="form-container">
                <form method="POST" class="profile-form" enctype="multipart/form-data">
                    <div class="form-grid">
                        <div class="form-section">
                            <h3><i class="fas fa-image"></i> Profielfoto</h3>
                            <div class="profile-photo-preview" style="display:flex;align-items:center;gap:16px;">
                                <img src="<?= htmlspecialchars(resolveProfilePhotoPath($_SESSION['user_type'] ?? null, $user['profile_photo'] ?? null, $_SESSION['user_id'] ?? null)) ?>" alt="Profielfoto" style="width:96px;height:96px;border-radius:50%;object-fit:cover;border:1px solid #e5e7eb;">
                                <div class="form-group" style="margin:0;">
                                    <label for="profile_photo">Nieuwe foto (JPG, PNG, WEBP, max 2MB)</label>
                                    <input type="file" id="profile_photo" name="profile_photo" accept="image/jpeg,image/png,image/webp">
                                </div>
                            </div>
                        </div>
                        <div class="form-section">
                            <h3><i class="fas fa-user"></i> Persoonlijke Gegevens</h3>
                            
                            <div class="form-group">
                                <label for="first_name">Voornaam *</label>
                                <input type="text" id="first_name" name="first_name" 
                                       value="<?= htmlspecialchars($user['first_name']) ?>" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="last_name">Achternaam *</label>
                                <input type="text" id="last_name" name="last_name" 
                                       value="<?= htmlspecialchars($user['last_name']) ?>" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="phone">Telefoonnummer</label>
                                <input type="tel" id="phone" name="phone" 
                                       value="<?= htmlspecialchars($user['phone'] ?? '') ?>">
                            </div>
                            
                            <div class="form-group">
                                <label for="date_of_birth">Geboortedatum</label>
                                <input type="date" id="date_of_birth" name="date_of_birth" 
                                       value="<?= htmlspecialchars($user['date_of_birth'] ?? '') ?>">
                            </div>
                        </div>

                        <!-- Adresgegevens -->
                        <div class="form-section">
                            <h3><i class="fas fa-map-marker-alt"></i> Adresgegevens</h3>
                            
                            <div class="form-group">
                                <label for="address">Adres</label>
                                <input type="text" id="address" name="address" 
                                       value="<?= htmlspecialchars($user['address'] ?? '') ?>">
                            </div>
                            
                            <div class="form-group">
                                <label for="city">Plaats</label>
                                <input type="text" id="city" name="city" 
                                       value="<?= htmlspecialchars($user['city'] ?? '') ?>">
                            </div>
                            
                            <div class="form-group">
                                <label for="postal_code">Postcode</label>
                                <input type="text" id="postal_code" name="postal_code" 
                                       value="<?= htmlspecialchars($user['postal_code'] ?? '') ?>">
                            </div>
                        </div>

                        <!-- Medische Gegevens (alleen voor patiënten) -->
                        <?php if ($_SESSION['user_type'] === 'patient'): ?>
                            <div class="form-section">
                                <h3><i class="fas fa-heartbeat"></i> Medische Gegevens</h3>
                                
                                <div class="form-group">
                                    <label for="insurance_number">Verzekeringsnummer</label>
                                    <input type="text" id="insurance_number" name="insurance_number" 
                                           value="<?= htmlspecialchars($user['insurance_number'] ?? '') ?>">
                                </div>
                            </div>
                        <?php endif; ?>

                        <!-- Professionele Gegevens (alleen voor tandartsen) -->
                        <?php if ($_SESSION['user_type'] === 'dentist' || $_SESSION['user_type'] === 'admin'): ?>
                            <div class="form-section">
                                <h3><i class="fas fa-user-md"></i> Professionele Gegevens</h3>
                                
                                <div class="form-group">
                                    <label for="specialization">Specialisatie</label>
                                    <select id="specialization" name="specialization">
                                        <option value="">Selecteer specialisatie</option>
                                        <option value="Algemene tandheelkunde" <?= $user['specialization'] === 'Algemene tandheelkunde' ? 'selected' : '' ?>>Algemene tandheelkunde</option>
                                        <option value="Orthodontie" <?= $user['specialization'] === 'Orthodontie' ? 'selected' : '' ?>>Orthodontie</option>
                                        <option value="Endodontie" <?= $user['specialization'] === 'Endodontie' ? 'selected' : '' ?>>Endodontie</option>
                                        <option value="Parodontologie" <?= $user['specialization'] === 'Parodontologie' ? 'selected' : '' ?>>Parodontologie</option>
                                        <option value="Prosthodontie" <?= $user['specialization'] === 'Prosthodontie' ? 'selected' : '' ?>>Prosthodontie</option>
                                        <option value="Kindertandheelkunde" <?= $user['specialization'] === 'Kindertandheelkunde' ? 'selected' : '' ?>>Kindertandheelkunde</option>
                                        <option value="Chirurgie" <?= $user['specialization'] === 'Chirurgie' ? 'selected' : '' ?>>Chirurgie</option>
                                    </select>
                                </div>
                                
                                <div class="form-group">
                                    <label for="experience_years">Ervaring (jaren)</label>
                                    <input type="number" id="experience_years" name="experience_years" 
                                           min="0" max="50" value="<?= htmlspecialchars($user['experience_years'] ?? '') ?>">
                                </div>
                                
                                <div class="form-group">
                                    <label for="consultation_fee">Consultatiekosten (€)</label>
                                    <input type="number" id="consultation_fee" name="consultation_fee" 
                                           step="0.01" min="0" value="<?= htmlspecialchars($user['consultation_fee'] ?? '') ?>">
                                </div>
                                
                                <div class="form-group">
                                    <label for="bio">Biografie</label>
                                    <textarea id="bio" name="bio" rows="4" 
                                              placeholder="Vertel iets over uzelf en uw ervaring..."><?= htmlspecialchars($user['bio'] ?? '') ?></textarea>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i>
                            Profiel Opslaan
                        </button>
                        <a href="<?= $_SESSION['user_type'] === 'patient' ? 'patient-dashboard.php' : 'dashboard.php' ?>" class="btn btn-outline">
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
        document.querySelector('.profile-form').addEventListener('submit', function(e) {
            const firstName = document.getElementById('first_name').value.trim();
            const lastName = document.getElementById('last_name').value.trim();
            
            if (!firstName || !lastName) {
                e.preventDefault();
                alert('Voornaam en achternaam zijn verplicht');
                return false;
            }
            
            // Controleer postcode formaat (Nederlandse postcode)
            const postalCode = document.getElementById('postal_code').value.trim();
            if (postalCode && !/^[1-9][0-9]{3}\s?[A-Z]{2}$/i.test(postalCode)) {
                e.preventDefault();
                alert('Voer een geldige Nederlandse postcode in (bijv. 1234AB)');
                return false;
            }
            
            // Controleer telefoonnummer formaat
            const phone = document.getElementById('phone').value.trim();
            if (phone && !/^[0-9\s\-\+\(\)]{10,}$/.test(phone)) {
                e.preventDefault();
                alert('Voer een geldig telefoonnummer in');
                return false;
            }
        });
        
        // Postcode formatter
        document.getElementById('postal_code').addEventListener('input', function(e) {
            let value = e.target.value.replace(/\s/g, '').toUpperCase();
            if (value.length >= 4) {
                value = value.substring(0, 4) + ' ' + value.substring(4, 6);
            }
            e.target.value = value;
        });
    </script>
</body>
</html>
