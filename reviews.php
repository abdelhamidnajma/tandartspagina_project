<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

// Controleer of gebruiker ingelogd is
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Controleer of het een patiënt is
if ($_SESSION['user_type'] !== 'patient') {
    header('Location: dashboard.php');
    exit();
}

$db = new Database();
$pdo = $db->getConnection();

// Haal voltooide afspraken op waar nog geen review is geplaatst
$appointments_query = "SELECT a.*, u.first_name as dentist_first_name, u.last_name as dentist_last_name,
                       dp.specialization
                       FROM appointments a
                       JOIN users u ON a.dentist_id = u.id
                       LEFT JOIN dentist_profiles dp ON u.id = dp.user_id
                       WHERE a.patient_id = ? AND a.status = 'completed'
                       AND NOT EXISTS (
                           SELECT 1 FROM reviews r 
                           WHERE r.appointment_id = a.id AND r.patient_id = ?
                       )
                       ORDER BY a.appointment_date DESC";
$appointments_stmt = $pdo->prepare($appointments_query);
$appointments_stmt->execute([$_SESSION['user_id'], $_SESSION['user_id']]);
$appointments = $appointments_stmt->fetchAll();

// Haal bestaande reviews op
$reviews_query = "SELECT r.*, u.first_name as dentist_first_name, u.last_name as dentist_last_name,
                  a.appointment_date, a.treatment_type
                  FROM reviews r
                  JOIN users u ON r.dentist_id = u.id
                  LEFT JOIN appointments a ON r.appointment_id = a.id
                  WHERE r.patient_id = ?
                  ORDER BY r.created_at DESC";
$reviews_stmt = $pdo->prepare($reviews_query);
$reviews_stmt->execute([$_SESSION['user_id']]);
$reviews = $reviews_stmt->fetchAll();

// Verwerk nieuwe review
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $appointment_id = intval($_POST['appointment_id']);
    $rating = intval($_POST['rating']);
    $comment = $_POST['comment'];
    $is_anonymous = isset($_POST['is_anonymous']) ? 1 : 0;
    
    // Controleer of afspraak bestaat en bij patiënt hoort
    $check_query = "SELECT dentist_id FROM appointments WHERE id = ? AND patient_id = ? AND status = 'completed'";
    $check_stmt = $pdo->prepare($check_query);
    $check_stmt->execute([$appointment_id, $_SESSION['user_id']]);
    $appointment = $check_stmt->fetch();
    
    if ($appointment) {
        $insert_query = "INSERT INTO reviews (patient_id, dentist_id, appointment_id, rating, comment, is_anonymous)
                         VALUES (?, ?, ?, ?, ?, ?)";
        $insert_stmt = $pdo->prepare($insert_query);
        $result = $insert_stmt->execute([$_SESSION['user_id'], $appointment['dentist_id'], $appointment_id, $rating, $comment, $is_anonymous]);
        
        if ($result) {
            // Update tandarts rating
            $rating_query = "UPDATE dentist_profiles SET 
                             rating = (SELECT AVG(rating) FROM reviews WHERE dentist_id = ?),
                             total_ratings = (SELECT COUNT(*) FROM reviews WHERE dentist_id = ?)
                             WHERE user_id = ?";
            $rating_stmt = $pdo->prepare($rating_query);
            $rating_stmt->execute([$appointment['dentist_id'], $appointment['dentist_id'], $appointment['dentist_id']]);
            
            $_SESSION['success_message'] = 'Review succesvol geplaatst';
            header('Location: reviews.php');
            exit();
        } else {
            $error_message = 'Er is een fout opgetreden bij het plaatsen van de review';
        }
    } else {
        $error_message = 'Ongeldige afspraak';
    }
}
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reviews - Online Tandarts Platform</title>
    
    <!-- CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/dashboard.css">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="dashboard-page">
    <!-- Header -->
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
                    <a href="patient-dashboard.php" class="btn btn-outline">
                        <i class="fas fa-arrow-left"></i>
                        Terug naar Dashboard
                    </a>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="dashboard-main">
        <div class="container">
            <div class="page-header">
                <h1>Reviews</h1>
                <p>Beoordeel uw tandartsen en bekijk uw eerdere reviews</p>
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

            <!-- Nieuwe Review Plaatsen -->
            <?php if (!empty($appointments)): ?>
                <div class="dashboard-section">
                    <div class="section-header">
                        <h2><i class="fas fa-star"></i> Nieuwe Review Plaatsen</h2>
                    </div>
                    
                    <div class="appointments-list">
                        <?php foreach ($appointments as $appointment): ?>
                            <div class="appointment-card">
                                <div class="appointment-date">
                                    <span class="day"><?= date('d', strtotime($appointment['appointment_date'])) ?></span>
                                    <span class="month"><?= date('M', strtotime($appointment['appointment_date'])) ?></span>
                                </div>
                                <div class="appointment-info">
                                    <h4><?= htmlspecialchars($appointment['dentist_first_name'] . ' ' . $appointment['dentist_last_name']) ?></h4>
                                    <p class="treatment">
                                        <i class="fas fa-tooth"></i>
                                        <?= htmlspecialchars($appointment['treatment_type'] ?? 'Behandeling') ?>
                                    </p>
                                    <?php if ($appointment['specialization']): ?>
                                        <p class="specialization">
                                            <i class="fas fa-user-md"></i>
                                            <?= htmlspecialchars($appointment['specialization']) ?>
                                        </p>
                                    <?php endif; ?>
                                </div>
                                <div class="appointment-actions">
                                    <button class="btn btn-primary" onclick="openReviewModal(<?= $appointment['id'] ?>, '<?= htmlspecialchars($appointment['dentist_first_name'] . ' ' . $appointment['dentist_last_name']) ?>')">
                                        <i class="fas fa-star"></i>
                                        Review Plaatsen
                                    </button>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Mijn Reviews -->
            <div class="dashboard-section">
                <div class="section-header">
                    <h2><i class="fas fa-history"></i> Mijn Reviews</h2>
                    <span class="review-count"><?= count($reviews) ?> reviews</span>
                </div>
                
                <div class="reviews-list">
                    <?php if (empty($reviews)): ?>
                        <div class="empty-state">
                            <i class="fas fa-star"></i>
                            <h3>Geen reviews</h3>
                            <p>U heeft nog geen reviews geplaatst.</p>
                        </div>
                    <?php else: ?>
                        <?php foreach ($reviews as $review): ?>
                            <div class="review-item">
                                <div class="review-header">
                                    <div class="dentist-info">
                                        <h4><?= htmlspecialchars($review['dentist_first_name'] . ' ' . $review['dentist_last_name']) ?></h4>
                                        <?php if ($review['treatment_type']): ?>
                                            <p class="treatment"><?= htmlspecialchars($review['treatment_type']) ?></p>
                                        <?php endif; ?>
                                        <p class="date"><?= date('d-m-Y', strtotime($review['appointment_date'])) ?></p>
                                    </div>
                                    <div class="review-rating">
                                        <?php for ($i = 1; $i <= 5; $i++): ?>
                                            <i class="fas fa-star <?= $i <= $review['rating'] ? 'active' : '' ?>"></i>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                                <?php if ($review['comment']): ?>
                                    <div class="review-comment">
                                        <p><?= htmlspecialchars($review['comment']) ?></p>
                                    </div>
                                <?php endif; ?>
                                <div class="review-footer">
                                    <span class="review-date">Geplaatst op <?= date('d-m-Y H:i', strtotime($review['created_at'])) ?></span>
                                    <?php if ($review['is_anonymous']): ?>
                                        <span class="anonymous-badge">
                                            <i class="fas fa-user-secret"></i>
                                            Anoniem
                                        </span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </main>

    <!-- Review Modal -->
    <div id="reviewModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Review Plaatsen</h3>
                <button class="modal-close" onclick="closeReviewModal()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <form id="reviewForm" method="POST">
                <input type="hidden" id="appointment_id" name="appointment_id">
                
                <div class="modal-body">
                    <div class="form-group">
                        <label>Tandarts:</label>
                        <p id="dentist_name"></p>
                    </div>
                    
                    <div class="form-group">
                        <label>Beoordeling *</label>
                        <div class="rating-input">
                            <input type="hidden" id="rating" name="rating" required>
                            <div class="stars">
                                <i class="fas fa-star" data-rating="1"></i>
                                <i class="fas fa-star" data-rating="2"></i>
                                <i class="fas fa-star" data-rating="3"></i>
                                <i class="fas fa-star" data-rating="4"></i>
                                <i class="fas fa-star" data-rating="5"></i>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="comment">Commentaar</label>
                        <textarea id="comment" name="comment" rows="4" 
                                  placeholder="Deel uw ervaring met deze tandarts..."></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label class="checkbox-label">
                            <input type="checkbox" name="is_anonymous" id="is_anonymous">
                            <span class="checkmark"></span>
                            Anonieme review plaatsen
                        </label>
                    </div>
                </div>
                
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-star"></i>
                        Review Plaatsen
                    </button>
                    <button type="button" class="btn btn-outline" onclick="closeReviewModal()">
                        Annuleren
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- JavaScript -->
    <script src="assets/js/main.js"></script>
    
    <script>
        // Review modal functies
        function openReviewModal(appointmentId, dentistName) {
            document.getElementById('appointment_id').value = appointmentId;
            document.getElementById('dentist_name').textContent = dentistName;
            document.getElementById('reviewModal').style.display = 'flex';
        }
        
        function closeReviewModal() {
            document.getElementById('reviewModal').style.display = 'none';
            document.getElementById('rating').value = '';
            document.querySelectorAll('.stars i').forEach(star => star.classList.remove('active'));
            document.getElementById('comment').value = '';
            document.getElementById('is_anonymous').checked = false;
        }
        
        // Star rating functionaliteit
        document.querySelectorAll('.stars i').forEach(star => {
            star.addEventListener('click', function() {
                const rating = this.getAttribute('data-rating');
                document.getElementById('rating').value = rating;
                
                document.querySelectorAll('.stars i').forEach((s, index) => {
                    if (index < rating) {
                        s.classList.add('active');
                    } else {
                        s.classList.remove('active');
                    }
                });
            });
            
            star.addEventListener('mouseover', function() {
                const rating = this.getAttribute('data-rating');
                document.querySelectorAll('.stars i').forEach((s, index) => {
                    if (index < rating) {
                        s.classList.add('hover');
                    } else {
                        s.classList.remove('hover');
                    }
                });
            });
        });
        
        document.querySelector('.stars').addEventListener('mouseleave', function() {
            document.querySelectorAll('.stars i').forEach(star => star.classList.remove('hover'));
        });
        
        // Form validatie
        document.getElementById('reviewForm').addEventListener('submit', function(e) {
            const rating = document.getElementById('rating').value;
            
            if (!rating) {
                e.preventDefault();
                alert('Selecteer een beoordeling');
                return false;
            }
        });
        
        // Modal sluiten bij klik buiten modal
        document.getElementById('reviewModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeReviewModal();
            }
        });
    </script>
</body>
</html>
