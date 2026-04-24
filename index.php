<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

if (isset($_SESSION['user_id'])) {
    if ($_SESSION['user_type'] === 'dentist' || $_SESSION['user_type'] === 'admin') {
        header('Location: dashboard.php');
    } else {
        header('Location: patient-dashboard.php');
    }
    exit();
}

$database = new Database();
$db = $database->getConnection();

// Zorg dat de kolom voor profielfoto bestaat voordat we deze selecteren
try {
    $checkCol = $db->query("SHOW COLUMNS FROM users LIKE 'profile_photo'");
    if ($checkCol && $checkCol->rowCount() === 0) {
        $db->exec("ALTER TABLE users ADD COLUMN profile_photo VARCHAR(255) NULL AFTER insurance_number");
    }
} catch (Exception $e) {
    // negeer schema errors hier om de pagina niet te laten crashen
}

$query = "SELECT u.id, u.first_name, u.last_name, u.profile_photo, dp.specialization, dp.experience_years, dp.rating 
          FROM users u 
          LEFT JOIN dentist_profiles dp ON u.id = dp.user_id 
          WHERE u.user_type = 'dentist' AND u.is_active = 1
          ORDER BY dp.rating DESC LIMIT 3";
$stmt = $db->prepare($query);
$stmt->execute();
$featured_dentists = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online Tandarts Platform - Moderne Tandartspraktijk</title>
    <meta name="description" content="Maak eenvoudig online afspraken bij onze moderne tandartspraktijk. Boek, wijzig of annuleer uw afspraken 24/7.">
    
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
                
                <div class="nav-menu" id="navMenu">
                    <ul class="nav-list">
                        <li><a href="#home" class="nav-link">Home</a></li>
                        <li><a href="#about" class="nav-link">Over Ons</a></li>
                        <li><a href="#services" class="nav-link">Diensten</a></li>
                        <li><a href="#dentists" class="nav-link">Tandartsen</a></li>
                        <li><a href="#pricing" class="nav-link">Tarieven</a></li>
                        <li><a href="#contact" class="nav-link">Contact</a></li>
                    </ul>
                    
                    <div class="nav-actions">
                        <?php if (isset($_SESSION['user_id'])): ?>
                            <a href="<?= $_SESSION['user_type'] === 'patient' ? 'patient-dashboard.php' : 'dashboard.php' ?>" class="btn btn-outline">Dashboard</a>
                            <a href="profile.php" class="btn btn-outline">Profiel Bewerken</a>
                            <a href="logout.php" class="btn btn-primary">Uitloggen</a>
                        <?php else: ?>
                            <a href="login.php" class="btn btn-outline">Inloggen</a>
                            <a href="register.php" class="btn btn-primary">Registreren</a>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="nav-toggle" id="navToggle">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>
            </div>
        </nav>
    </header>

    <section id="home" class="hero">
        <div class="hero-background">
            <div class="hero-overlay"></div>
        </div>
        <div class="container">
            <div class="hero-content">
                <div class="hero-text">
                    <h1>Uw mondgezondheid, onze prioriteit</h1>
                    <p>Maak eenvoudig online afspraken bij onze ervaren tandartsen. Moderne zorg, persoonlijke aandacht en flexibele afspraaktijden.</p>
                    <div class="hero-buttons">
                        <a href="register.php" class="btn btn-primary btn-large">
                            <i class="fas fa-calendar-plus"></i>
                            Afspraak maken
                        </a>
                        <a href="#about" class="btn btn-outline btn-large">
                            <i class="fas fa-info-circle"></i>
                            Meer informatie
                        </a>
                    </div>
                </div>
                <div class="hero-image">
                    <img src="assets/images/istockphoto-2202200882-2048x2048.jpg" alt="Demonstratie tandenpoetsen model" style="width:100%;height:100%;object-fit:cover;border-radius:16px;box-shadow:0 10px 30px rgba(0,0,0,0.2);" />
                </div>
            </div>
        </div>
    </section>

    <!-- Voordelen -->
    <section class="benefits">
        <div class="container">
            <div class="section-header">
                <h2>Waarom kiezen voor ons?</h2>
                <p>Ontdek de voordelen van onze moderne tandartspraktijk</p>
            </div>
            <div class="benefits-grid">
                <div class="benefit-card">
                    <div class="benefit-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <h3>Flexibele tijden</h3>
                    <p>Vroege en late afspraken mogelijk. Ook in het weekend beschikbaar voor spoedgevallen.</p>
                </div>
                <div class="benefit-card">
                    <div class="benefit-icon">
                        <i class="fas fa-user-md"></i>
                    </div>
                    <h3>Ervaren specialisten</h3>
                    <p>Ons team bestaat uit ervaren tandartsen met verschillende specialisaties.</p>
                </div>
                <div class="benefit-card">
                    <div class="benefit-icon">
                        <i class="fas fa-mobile-alt"></i>
                    </div>
                    <h3>Online platform</h3>
                    <p>Beheer uw afspraken, bekijk uw behandelhistorie en communiceer online.</p>
                </div>
                <div class="benefit-card">
                    <div class="benefit-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h3>Veilig & privé</h3>
                    <p>Uw gegevens worden veilig opgeslagen volgens de AVG-wetgeving.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Diensten  -->
    <section id="services" class="services">
        <div class="container">
            <div class="section-header">
                <h2>Onze diensten</h2>
                <p>Volledige tandheelkundige zorg onder één dak</p>
            </div>
            <div class="services-grid">
                <div class="service-card">
                    <i class="fas fa-teeth"></i>
                    <h3>Algemene tandheelkunde</h3>
                    <p>Controles, vullingen, kronen en preventieve zorg voor het hele gezin.</p>
                </div>
                <div class="service-card">
                    <i class="fas fa-smile"></i>
                    <h3>Cosmetische tandheelkunde</h3>
                    <p>Tandenbleken, veneers en andere esthetische behandelingen.</p>
                </div>
                <div class="service-card">
                    <i class="fas fa-tooth"></i>
                    <h3>Orthodontie</h3>
                    <p>Beugels, invisalign en andere orthodontische behandelingen.</p>
                </div>
                <div class="service-card">
                    <i class="fas fa-cut"></i>
                    <h3>Mondhygiëne</h3>
                    <p>Professionele tandreiniging en preventieve zorg.</p>
                </div>
                <div class="service-card">
                    <i class="fas fa-user-injured"></i>
                    <h3>Spoedbehandelingen</h3>
                    <p>Acute pijnbehandelingen en spoedgevallen.</p>
                </div>
                <div class="service-card">
                    <i class="fas fa-child"></i>
                    <h3>Kindertandheelkunde</h3>
                    <p>Gespecialiseerde zorg voor kinderen in een kindvriendelijke omgeving.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Tandartsen  -->
    <section id="dentists" class="dentists">
        <div class="container">
            <div class="section-header">
                <h2>Ons team</h2>
                <p>Maak kennis met onze ervaren tandartsen</p>
            </div>
            <div class="dentists-grid">
                <?php 
                // Fallback foto's wanneer er (nog) geen profielfoto in de database staat
                $fallbackPhotos = [
                    'assets/images/istockphoto-1083048788-612x612.png', // man
                    'assets/images/istockphoto-1082902452-2048x2048.jpg',   // vrouw
                    'assets/images/istockphoto-1083048788-612x612.png', // fallback voor 3e
                ];
                ?>
                <?php foreach ($featured_dentists as $index => $dentist): ?>
                <div class="dentist-card">
                    <div class="dentist-image">
                        <?php 
                        // Gebruik fallback foto als profile_photo leeg is of null
                        // Eerste tandarts krijgt de mannenfoto, tweede krijgt de vrouwenfoto
                        if (empty($dentist['profile_photo']) || trim($dentist['profile_photo']) === '') {
                            $photoSrc = $fallbackPhotos[$index] ?? $fallbackPhotos[0];
                        } else {
                            $photoSrc = $dentist['profile_photo'];
                        }
                        ?>
                        <img src="<?= htmlspecialchars($photoSrc) ?>" alt="<?= htmlspecialchars($dentist['first_name'] . ' ' . $dentist['last_name']) ?>" style="width:100%;height:100%;object-fit:cover;border-radius:12px;">
                    </div>
                    <div class="dentist-info">
                        <h3><?= htmlspecialchars($dentist['first_name'] . ' ' . $dentist['last_name']) ?></h3>
                        <p class="specialization"><?= htmlspecialchars($dentist['specialization'] ?? 'Tandarts') ?></p>
                        <p class="experience"><?= $dentist['experience_years'] ?? 0 ?> jaar ervaring</p>
                        <div class="rating">
                            <?php 
                            $rating = floatval($dentist['rating']);
                            for ($i = 1; $i <= 5; $i++): 
                                if ($i <= $rating): ?>
                                    <i class="fas fa-star"></i>
                                <?php elseif ($i - 0.5 <= $rating): ?>
                                    <i class="fas fa-star-half-alt"></i>
                                <?php else: ?>
                                    <i class="far fa-star"></i>
                                <?php endif;
                            endfor; ?>
                            <span>(<?= number_format($rating, 1) ?>)</span>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Tarieven  -->
    <section id="pricing" class="pricing">
        <div class="container">
            <div class="section-header">
                <h2>Transparante Tarieven</h2>
                <p>Bekijk onze eerlijke en transparante tarieven voor alle tandheelkundige behandelingen</p>
            </div>
            
            <!-- Tarieven  -->
            <div class="pricing-grid">
                <!-- Preventieve Zorg -->
                <div class="pricing-category">
                    <div class="category-header">
                        <div class="category-icon">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <h3>Preventieve Zorg</h3>
                        <p>Voorkomen is beter dan genezen</p>
                    </div>
                    <div class="treatments-list">
                        <div class="treatment-item">
                            <div class="treatment-info">
                                <h4>Controle</h4>
                                <p>Reguliere controle en preventieve zorg</p>
                            </div>
                            <div class="treatment-price">
                                <span class="price">€45 - €65</span>
                                <span class="duration">30 min</span>
                            </div>
                        </div>
                        <div class="treatment-item">
                            <div class="treatment-info">
                                <h4>Gebitsreiniging</h4>
                                <p>Professionele reiniging en tandsteen verwijdering</p>
                            </div>
                            <div class="treatment-price">
                                <span class="price">€75 - €95</span>
                                <span class="duration">45 min</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Restauratieve Zorg -->
                <div class="pricing-category">
                    <div class="category-header">
                        <div class="category-icon">
                            <i class="fas fa-tools"></i>
                        </div>
                        <h3>Restauratieve Zorg</h3>
                        <p>Herstel van beschadigde tanden</p>
                    </div>
                    <div class="treatments-list">
                        <div class="treatment-item">
                            <div class="treatment-info">
                                <h4>Vulling (wit)</h4>
                                <p>Cosmetische witte vulling</p>
                            </div>
                            <div class="treatment-price">
                                <span class="price">€85 - €120</span>
                                <span class="duration">45 min</span>
                            </div>
                        </div>
                        <div class="treatment-item">
                            <div class="treatment-info">
                                <h4>Kroon</h4>
                                <p>Keramische kroon voor beschadigde tand</p>
                            </div>
                            <div class="treatment-price">
                                <span class="price">€450 - €650</span>
                                <span class="duration">2-3x</span>
                            </div>
                        </div>
                        <div class="treatment-item">
                            <div class="treatment-info">
                                <h4>Brug</h4>
                                <p>Vaste brug ter vervanging van ontbrekende tand(en)</p>
                            </div>
                            <div class="treatment-price">
                                <span class="price">€800 - €1200</span>
                                <span class="duration">3-4x</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Cosmetische Zorg -->
                <div class="pricing-category">
                    <div class="category-header">
                        <div class="category-icon">
                            <i class="fas fa-smile"></i>
                        </div>
                        <h3>Cosmetische Zorg</h3>
                        <p>Voor een perfecte glimlach</p>
                    </div>
                    <div class="treatments-list">
                        <div class="treatment-item">
                            <div class="treatment-info">
                                <h4>Bleaching</h4>
                                <p>Tanden bleken voor wittere glimlach</p>
                            </div>
                            <div class="treatment-price">
                                <span class="price">€200 - €400</span>
                                <span class="duration">1-2x</span>
                            </div>
                        </div>
                        <div class="treatment-item">
                            <div class="treatment-info">
                                <h4>Facings</h4>
                                <p>Porseleinen schildjes voor perfecte glimlach</p>
                            </div>
                            <div class="treatment-price">
                                <span class="price">€300 - €500</span>
                                <span class="duration">2x</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Chirurgische Zorg -->
                <div class="pricing-category">
                    <div class="category-header">
                        <div class="category-icon">
                            <i class="fas fa-cut"></i>
                        </div>
                        <h3>Chirurgische Zorg</h3>
                        <p>Specialistische behandelingen</p>
                    </div>
                    <div class="treatments-list">
                        <div class="treatment-item">
                            <div class="treatment-info">
                                <h4>Tand trekken</h4>
                                <p>Verwijdering van beschadigde tanden</p>
                            </div>
                            <div class="treatment-price">
                                <span class="price">€75 - €150</span>
                                <span class="duration">30-45 min</span>
                            </div>
                        </div>
                        <div class="treatment-item">
                            <div class="treatment-info">
                                <h4>Wortelkanaal</h4>
                                <p>Behandeling van ontstoken wortelkanalen</p>
                            </div>
                            <div class="treatment-price">
                                <span class="price">€200 - €350</span>
                                <span class="duration">60-90 min</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Orthodontische Zorg -->
                <div class="pricing-category">
                    <div class="category-header">
                        <div class="category-icon">
                            <i class="fas fa-align-center"></i>
                        </div>
                        <h3>Orthodontische Zorg</h3>
                        <p>Rechte tanden voor iedereen</p>
                    </div>
                    <div class="treatments-list">
                        <div class="treatment-item">
                            <div class="treatment-info">
                                <h4>Beugel (kinderen)</h4>
                                <p>Orthodontische behandeling voor kinderen</p>
                            </div>
                            <div class="treatment-price">
                                <span class="price">€1500 - €3000</span>
                                <span class="duration">12-18 maanden</span>
                            </div>
                        </div>
                        <div class="treatment-item">
                            <div class="treatment-info">
                                <h4>Beugel (volwassenen)</h4>
                                <p>Orthodontische behandeling voor volwassenen</p>
                            </div>
                            <div class="treatment-price">
                                <span class="price">€2000 - €4000</span>
                                <span class="duration">12-24 maanden</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Prosthetische Zorg -->
                <div class="pricing-category">
                    <div class="category-header">
                        <div class="category-icon">
                            <i class="fas fa-tooth"></i>
                        </div>
                        <h3>Prosthetische Zorg</h3>
                        <p>Vervanging van ontbrekende tanden</p>
                    </div>
                    <div class="treatments-list">
                        <div class="treatment-item">
                            <div class="treatment-info">
                                <h4>Implant</h4>
                                <p>Titanium implantaat voor tandvervanging</p>
                            </div>
                            <div class="treatment-price">
                                <span class="price">€1200 - €1800</span>
                                <span class="duration">3-6 maanden</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Verzekeringsinformatie -->
            <div class="insurance-info">
                <div class="insurance-cards">
                    <div class="insurance-card">
                        <i class="fas fa-shield-alt"></i>
                        <h4>Zorgverzekering</h4>
                        <p>De meeste behandelingen worden (gedeeltelijk) vergoed door uw zorgverzekering</p>
                    </div>
                    <div class="insurance-card">
                        <i class="fas fa-credit-card"></i>
                        <h4>Betalingsmogelijkheden</h4>
                        <p>Contant, PIN, creditcard en gespreide betaling mogelijk</p>
                    </div>
                    <div class="insurance-card">
                        <i class="fas fa-calculator"></i>
                        <h4>Gratis Kostenraming</h4>
                        <p>Voor complexe behandelingen maken wij een gratis kostenraming</p>
                    </div>
                </div>
            </div>
            
            <div class="pricing-actions">
                <a href="book-appointment.php" class="btn btn-primary btn-large">
                    <i class="fas fa-calendar-plus"></i>
                    Afspraak Maken
                </a>
                <a href="contact.php" class="btn btn-outline btn-large">
                    <i class="fas fa-question-circle"></i>
                    Vragen over Kosten?
                </a>
            </div>
        </div>
    </section>

    <!-- Over Ons Sectie -->
    <section id="about" class="about">
        <div class="container">
            <div class="about-content">
                <div class="about-text">
                    <h2>Over Moderne Tandartspraktijk</h2>
                    <p>Al meer dan 15 jaar bieden wij kwalitatieve tandheelkundige zorg in het hart van Amsterdam. Onze moderne praktijk is uitgerust met de nieuwste technologieën en ons ervaren team zorgt voor een persoonlijke en professionele behandeling.</p>
                    
                    <div class="about-features">
                        <div class="feature">
                            <i class="fas fa-award"></i>
                            <div>
                                <h4>Gecertificeerd</h4>
                                <p>Alle tandartsen zijn geregistreerd bij de KNMT</p>
                            </div>
                        </div>
                        <div class="feature">
                            <i class="fas fa-heart"></i>
                            <div>
                                <h4>Persoonlijke zorg</h4>
                                <p>Elke patiënt krijgt een op maat gemaakt behandelplan</p>
                            </div>
                        </div>
                        <div class="feature">
                            <i class="fas fa-cog"></i>
                            <div>
                                <h4>Moderne techniek</h4>
                                <p>Gebruik van de nieuwste tandheelkundige apparatuur</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="about-image">
                    <div class="about-card">
                        <h3>15+ jaar ervaring</h3>
                        <p>Duizenden tevreden patiënten</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Sectie -->
    <section id="contact" class="contact">
        <div class="container">
            <div class="section-header">
                <h2>Contact & Locatie</h2>
                <p>Neem contact met ons op of bezoek onze praktijk</p>
            </div>
            <div class="contact-content">
                <div class="contact-info">
                    <div class="contact-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <div>
                            <h4>Adres</h4>
                            <p>Hoofdstraat 123<br>1234 AB Amsterdam</p>
                        </div>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-phone"></i>
                        <div>
                            <h4>Telefoon</h4>
                            <p>020-1234567</p>
                        </div>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-envelope"></i>
                        <div>
                            <h4>Email</h4>
                            <p>info@tandarts.nl</p>
                        </div>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-clock"></i>
                        <div>
                            <h4>Openingstijden</h4>
                            <p>Ma-Vr: 08:00-18:00<br>Za: 09:00-15:00</p>
                        </div>
                    </div>
                </div>
                <div class="contact-form">
                    <h3>Stuur ons een bericht</h3>
                    <form action="contact.php" method="POST">
                        <div class="form-group">
                            <input type="text" name="name" placeholder="Uw naam" required>
                        </div>
                        <div class="form-group">
                            <input type="email" name="email" placeholder="Uw email" required>
                        </div>
                        <div class="form-group">
                            <input type="text" name="subject" placeholder="Onderwerp">
                        </div>
                        <div class="form-group">
                            <textarea name="message" placeholder="Uw bericht" rows="5" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-paper-plane"></i>
                            Verstuur bericht
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <div class="footer-brand">
                        <i class="fas fa-tooth"></i>
                        <span>Moderne Tandarts</span>
                    </div>
                    <p>Uw betrouwbare partner voor kwalitatieve tandheelkundige zorg in Amsterdam.</p>
                    <div class="social-links">
                        <a href="#"><i class="fab fa-facebook"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-linkedin"></i></a>
                    </div>
                </div>
                <div class="footer-section">
                    <h4>Snelle links</h4>
                    <ul>
                        <li><a href="#services">Diensten</a></li>
                        <li><a href="#dentists">Tandartsen</a></li>
                        <li><a href="register.php">Registreren</a></li>
                        <li><a href="login.php">Inloggen</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h4>Informatie</h4>
                    <ul>
                        <li><a href="privacy.php">Privacy beleid</a></li>
                        <li><a href="terms.php">Algemene voorwaarden</a></li>
                        <li><a href="about.php">Over ons</a></li>
                        <li><a href="contact.php">Contact</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h4>Contact</h4>
                    <div class="contact-item">
                        <i class="fas fa-phone"></i>
                        <span>020-1234567</span>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-envelope"></i>
                        <span>info@tandarts.nl</span>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <span>Hoofdstraat 123, Amsterdam</span>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2024 Moderne Tandarts Platform. Alle rechten voorbehouden.</p>
            </div>
        </div>
    </footer>

    <script src="assets/js/main.js"></script>
</body>
</html>
