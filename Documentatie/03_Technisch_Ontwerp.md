# Technisch Ontwerp - Online Tandarts Platform

## Document Informatie
- **Document**: Technisch Ontwerp
- **Versie**: 1.0
- **Datum**: November 2025
- **Auteur**: Development Team
- **Status**: Definitief

## Inhoudsopgave
1. [Inleiding](#inleiding)
2. [Systeemarchitectuur](#systeemarchitectuur)
3. [Technologie Stack](#technologie-stack)
4. [Database Ontwerp](#database-ontwerp)
5. [API Specificaties](#api-specificaties)
6. [Security Implementatie](#security-implementatie)
7. [Performance Optimalisatie](#performance-optimalisatie)
8. [Deployment Architectuur](#deployment-architectuur)
9. [Monitoring en Logging](#monitoring-en-logging)

## Inleiding
Dit technisch ontwerp beschrijft de technische implementatie van het Online Tandarts Platform. Het document definieert de architectuur, technologieën, database structuur en implementatie details.

## Systeemarchitectuur

### Overzicht Architectuur
```
┌─────────────────┐    ┌─────────────────┐    ┌─────────────────┐
│   Frontend      │    │   Backend       │    │   Database      │
│   (Browser)     │◄──►│   (PHP/Apache)  │◄──►│   (MySQL)      │
│                 │    │                 │    │                 │
│ - HTML/CSS/JS   │    │ - PHP 8.0+      │    │ - MySQL 8.0+   │
│ - Bootstrap     │    │ - Apache/Nginx  │    │ - InnoDB       │
│ - JavaScript    │    │ - Composer      │    │ - UTF8MB4       │
└─────────────────┘    └─────────────────┘    └─────────────────┘
```

### Componenten Overzicht
1. **Presentation Layer**: HTML, CSS, JavaScript
2. **Application Layer**: PHP Controllers en Business Logic
3. **Data Access Layer**: Database queries en ORM
4. **Database Layer**: MySQL database

### Design Patterns
- **MVC Pattern**: Model-View-Controller architectuur
- **Repository Pattern**: Data access abstractie
- **Singleton Pattern**: Database connectie beheer
- **Factory Pattern**: Object creatie

## Technologie Stack

### Frontend Technologieën
| Technologie | Versie | Doel |
|-------------|--------|------|
| HTML5 | 5.0+ | Structuur en semantiek |
| CSS3 | 3.0+ | Styling en layout |
| JavaScript | ES6+ | Interactiviteit en validatie |
| Bootstrap | 5.0+ | Responsive framework |
| Font Awesome | 6.0+ | Iconen |
| Google Fonts | - | Typografie |

### Backend Technologieën
| Technologie | Versie | Doel |
|-------------|--------|------|
| PHP | 8.0+ | Server-side programming |
| Apache | 2.4+ | Web server |
| Composer | 2.0+ | Dependency management |
| PDO | - | Database abstraction |

### Database Technologieën
| Technologie | Versie | Doel |
|-------------|--------|------|
| MySQL | 8.0+ | Relational database |
| InnoDB | - | Storage engine |
| UTF8MB4 | - | Character encoding |
| phpMyAdmin | - | Database management |

### Development Tools
| Tool | Versie | Doel |
|------|--------|------|
| Git | 2.30+ | Version control |
| VS Code | - | Code editor |
| XAMPP | 8.0+ | Local development |
| Postman | - | API testing |

## Database Ontwerp

### Database Schema
```sql
-- Hoofdtabellen
users (id, email, password, first_name, last_name, phone, address, city, postal_code, date_of_birth, insurance_number, user_type, is_active, created_at, updated_at)

dentist_profiles (id, user_id, specialization, experience_years, bio, rating, total_ratings, consultation_fee)

appointments (id, patient_id, dentist_id, appointment_date, appointment_time, duration_minutes, treatment_type, description, status, notes, created_at, updated_at)

treatment_history (id, patient_id, dentist_id, appointment_id, treatment_name, treatment_date, description, cost, notes, created_at)

reviews (id, patient_id, dentist_id, appointment_id, rating, comment, is_anonymous, created_at)

contact_messages (id, name, email, subject, message, is_read, created_at)

system_settings (id, setting_key, setting_value, description, updated_at)
```

### Database Relaties
- **users** ↔ **dentist_profiles**: One-to-One
- **users** ↔ **appointments**: One-to-Many (patient)
- **users** ↔ **appointments**: One-to-Many (dentist)
- **appointments** ↔ **treatment_history**: One-to-Many
- **users** ↔ **reviews**: One-to-Many (patient/dentist)

### Indexen voor Performance
```sql
-- Performance indexen
CREATE INDEX idx_appointments_date ON appointments(appointment_date);
CREATE INDEX idx_appointments_patient ON appointments(patient_id);
CREATE INDEX idx_appointments_dentist ON appointments(dentist_id);
CREATE INDEX idx_users_email ON users(email);
CREATE INDEX idx_users_type ON users(user_type);
CREATE INDEX idx_reviews_dentist ON reviews(dentist_id);
```

## API Specificaties

### RESTful API Endpoints

#### Authentication Endpoints
```
POST /api/auth/login
POST /api/auth/register
POST /api/auth/logout
POST /api/auth/reset-password
```

#### Appointment Endpoints
```
GET    /api/appointments              # Lijst afspraken
POST   /api/appointments              # Nieuwe afspraak
GET    /api/appointments/{id}         # Specifieke afspraak
PUT    /api/appointments/{id}         # Update afspraak
DELETE /api/appointments/{id}         # Verwijder afspraak
POST   /api/appointments/{id}/confirm # Bevestig afspraak
POST   /api/appointments/{id}/cancel  # Annuleer afspraak
```

#### Patient Endpoints
```
GET    /api/patients                  # Lijst patiënten
GET    /api/patients/{id}             # Specifieke patiënt
PUT    /api/patients/{id}             # Update patiënt
GET    /api/patients/{id}/history     # Behandelingsgeschiedenis
```

#### Treatment Endpoints
```
GET    /api/treatments                # Lijst behandelingen
POST   /api/treatments                # Nieuwe behandeling
GET    /api/treatments/{id}           # Specifieke behandeling
PUT    /api/treatments/{id}           # Update behandeling
```

### API Response Format
```json
{
  "success": true,
  "data": {
    // Response data
  },
  "message": "Success message",
  "timestamp": "2025-11-09T22:18:00Z"
}
```

### Error Response Format
```json
{
  "success": false,
  "error": {
    "code": "VALIDATION_ERROR",
    "message": "Error description",
    "details": {
      "field": "Specific field error"
    }
  },
  "timestamp": "2025-11-09T22:18:00Z"
}
```

## Security Implementatie

### Authentication & Authorization
```php
// Password hashing
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

// Password verification
$isValid = password_verify($password, $hashedPassword);

// Session management
session_start();
$_SESSION['user_id'] = $userId;
$_SESSION['user_type'] = $userType;
```

### Input Validation
```php
// Sanitize input
$email = filter_var($email, FILTER_SANITIZE_EMAIL);
$phone = filter_var($phone, FILTER_SANITIZE_NUMBER_INT);

// Validate input
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    throw new InvalidArgumentException("Invalid email format");
}
```

### SQL Injection Prevention
```php
// Prepared statements
$stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
$stmt->execute([$email]);
$user = $stmt->fetch();
```

### CSRF Protection
```php
// Generate CSRF token
$csrfToken = bin2hex(random_bytes(32));
$_SESSION['csrf_token'] = $csrfToken;

// Verify CSRF token
if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
    throw new SecurityException("CSRF token mismatch");
}
```

### XSS Prevention
```php
// Escape output
echo htmlspecialchars($userInput, ENT_QUOTES, 'UTF-8');

// Content Security Policy
header("Content-Security-Policy: default-src 'self'");
```

## Performance Optimalisatie

### Database Optimalisatie
```sql
-- Query optimalisatie
EXPLAIN SELECT * FROM appointments 
WHERE dentist_id = ? AND appointment_date >= CURDATE()
ORDER BY appointment_date ASC;

-- Connection pooling
$pdo = new PDO($dsn, $username, $password, [
    PDO::ATTR_PERSISTENT => true,
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
]);
```

### Caching Strategy
```php
// Session caching
session_cache_limiter('private');
session_cache_expire(60);

// Database query caching
$cacheKey = "appointments_" . $dentistId . "_" . $date;
if ($cached = apcu_fetch($cacheKey)) {
    return $cached;
}
$result = $pdo->query($sql);
apcu_store($cacheKey, $result, 300); // 5 minuten cache
```

### Frontend Optimalisatie
```html
<!-- Minified CSS -->
<link rel="stylesheet" href="assets/css/style.min.css">

<!-- Compressed JavaScript -->
<script src="assets/js/main.min.js"></script>

<!-- Image optimization -->
<img src="assets/images/logo.webp" alt="Logo" loading="lazy">
```

### Server Optimalisatie
```apache
# Apache .htaccess
<IfModule mod_expires.c>
    ExpiresActive On
    ExpiresByType text/css "access plus 1 month"
    ExpiresByType application/javascript "access plus 1 month"
    ExpiresByType image/png "access plus 1 year"
</IfModule>

# Gzip compression
<IfModule mod_deflate.c>
    AddOutputFilterByType DEFLATE text/html text/css application/javascript
</IfModule>
```

## Deployment Architectuur

### Development Environment
```
┌─────────────────┐
│   Developer     │
│   Machine       │
│                 │
│ - XAMPP         │
│ - Git           │
│ - VS Code       │
│ - phpMyAdmin    │
└─────────────────┘
```

### Production Environment
```
┌─────────────────┐    ┌─────────────────┐    ┌─────────────────┐
│   Load Balancer │    │   Web Server    │    │   Database      │
│   (Nginx)       │◄──►│   (Apache)      │◄──►│   (MySQL)      │
│                 │    │                 │    │                 │
│ - SSL/TLS       │    │ - PHP-FPM       │    │ - Master/Slave  │
│ - Static Files  │    │ - Application   │    │ - Backup        │
└─────────────────┘    └─────────────────┘    └─────────────────┘
```

### Deployment Process
1. **Code Commit**: Developer commits to Git repository
2. **Build Process**: Automated build and testing
3. **Staging Deployment**: Deploy to staging environment
4. **Testing**: Automated and manual testing
5. **Production Deployment**: Deploy to production
6. **Monitoring**: Monitor application health

### Environment Configuration
```php
// config/environment.php
define('ENVIRONMENT', 'production');
define('DEBUG', false);
define('DB_HOST', 'localhost');
define('DB_NAME', 'tandarts_platform');
define('DB_USER', 'app_user');
define('DB_PASS', 'secure_password');
```

## Monitoring en Logging

### Application Logging
```php
// Error logging
error_log("User login failed: " . $email, 0);

// Custom logging
$logMessage = sprintf(
    "Appointment created: ID=%d, Patient=%d, Dentist=%d, Date=%s",
    $appointmentId, $patientId, $dentistId, $appointmentDate
);
error_log($logMessage, 0);
```

### Performance Monitoring
```php
// Query timing
$startTime = microtime(true);
$result = $pdo->query($sql);
$endTime = microtime(true);
$queryTime = $endTime - $startTime;

if ($queryTime > 1.0) {
    error_log("Slow query detected: " . $sql . " Time: " . $queryTime);
}
```

### Health Checks
```php
// Database health check
try {
    $pdo->query("SELECT 1");
    $dbStatus = "healthy";
} catch (Exception $e) {
    $dbStatus = "unhealthy";
    error_log("Database health check failed: " . $e->getMessage());
}

// Application health check
$healthStatus = [
    'database' => $dbStatus,
    'timestamp' => date('Y-m-d H:i:s'),
    'version' => '1.0.0'
];
```

### Log Rotation
```bash
# Logrotate configuration
/var/log/tandarts-platform/*.log {
    daily
    missingok
    rotate 30
    compress
    delaycompress
    notifempty
    create 644 www-data www-data
}
```

## Backup en Recovery

### Database Backup
```bash
# Daily backup script
#!/bin/bash
DATE=$(date +%Y%m%d_%H%M%S)
mysqldump -u backup_user -p tandarts_platform > /backups/db_$DATE.sql
gzip /backups/db_$DATE.sql

# Keep only last 30 days
find /backups -name "db_*.sql.gz" -mtime +30 -delete
```

### File Backup
```bash
# Application files backup
tar -czf /backups/app_$DATE.tar.gz /var/www/tandarts-platform/
```

### Recovery Procedures
1. **Database Recovery**: Restore from latest backup
2. **Application Recovery**: Deploy from Git repository
3. **Configuration Recovery**: Restore from backup
4. **Testing**: Verify system functionality

## Conclusie
Dit technisch ontwerp beschrijft de complete technische implementatie van het Online Tandarts Platform. De architectuur is ontworpen voor schaalbaarheid, veiligheid en onderhoudbaarheid. Het systeem gebruikt moderne webtechnologieën en volgt best practices voor development en deployment.
