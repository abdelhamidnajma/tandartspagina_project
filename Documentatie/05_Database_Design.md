# Database Design - Online Tandarts Platform

## Document Informatie
- **Document**: Database Design Specificatie
- **Versie**: 1.0
- **Datum**: November 2025
- **Auteur**: Development Team
- **Status**: Definitief

## Inhoudsopgave
1. [Inleiding](#inleiding)
2. [Database Overzicht](#database-overzicht)
3. [Entiteit Relatie Diagram](#entiteit-relatie-diagram)
4. [Tabel Specificaties](#tabel-specificaties)
5. [Relaties](#relaties)
6. [Indexen](#indexen)
7. [Constraints](#constraints)
8. [Triggers](#triggers)
9. [Views](#views)
10. [Stored Procedures](#stored-procedures)

## Inleiding
Dit document beschrijft het database ontwerp voor het Online Tandarts Platform. Het bevat de volledige specificatie van alle tabellen, relaties, indexen en constraints die nodig zijn voor de werking van het systeem.

## Database Overzicht

### Database Specificaties
- **Database Naam**: `tandarts_platform`
- **Engine**: MySQL 8.0+
- **Storage Engine**: InnoDB
- **Character Set**: UTF8MB4
- **Collation**: utf8mb4_unicode_ci
- **Timezone**: UTC

### Database Doelstellingen
1. **Data Integriteit**: Consistente en betrouwbare data opslag
2. **Performance**: Snelle queries en optimale response tijden
3. **Schaalbaarheid**: Ondersteuning voor groeiende hoeveelheden data
4. **Veiligheid**: Beveiligde opslag van gevoelige gegevens
5. **Backup**: Eenvoudige backup en recovery procedures

## Entiteit Relatie Diagram

```
┌─────────────────┐    ┌─────────────────┐
│     users       │    │ dentist_profiles│
│                 │    │                 │
│ id (PK)         │◄───┤ user_id (FK)    │
│ email           │    │ specialization  │
│ password        │    │ experience_years│
│ first_name      │    │ bio             │
│ last_name       │    │ rating          │
│ phone           │    │ total_ratings   │
│ address         │    │ consultation_fee│
│ city            │    └─────────────────┘
│ postal_code     │
│ date_of_birth   │
│ insurance_number │
│ user_type       │
│ is_active       │
│ created_at      │
│ updated_at      │
└─────────────────┘
         │
         │ 1:N
         │
┌────────▼────────┐
│   appointments  │
│                 │
│ id (PK)         │
│ patient_id (FK) │
│ dentist_id (FK) │
│ appointment_date│
│ appointment_time│
│ duration_minutes│
│ treatment_type  │
│ description     │
│ status          │
│ notes           │
│ created_at      │
│ updated_at      │
└─────────────────┘
         │
         │ 1:N
         │
┌────────▼────────┐
│treatment_history│
│                 │
│ id (PK)         │
│ patient_id (FK) │
│ dentist_id (FK) │
│ appointment_id  │
│ treatment_name  │
│ treatment_date  │
│ description     │
│ cost            │
│ notes           │
│ created_at      │
└─────────────────┘

┌─────────────────┐
│     reviews     │
│                 │
│ id (PK)         │
│ patient_id (FK) │
│ dentist_id (FK) │
│ appointment_id  │
│ rating          │
│ comment         │
│ is_anonymous     │
│ created_at      │
└─────────────────┘
```

## Tabel Specificaties

### 1. users
**Doel**: Opslag van alle gebruikers (patiënten, tandartsen, admins)

```sql
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    address TEXT,
    city VARCHAR(100),
    postal_code VARCHAR(10),
    date_of_birth DATE,
    insurance_number VARCHAR(50),
    user_type ENUM('patient', 'dentist', 'admin') DEFAULT 'patient',
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
```

**Kolom Beschrijvingen**:
- `id`: Unieke identifier voor elke gebruiker
- `email`: Uniek e-mailadres voor login
- `password`: Gehashed wachtwoord
- `first_name`: Voornaam van de gebruiker
- `last_name`: Achternaam van de gebruiker
- `phone`: Telefoonnummer (optioneel)
- `address`: Volledig adres (optioneel)
- `city`: Woonplaats (optioneel)
- `postal_code`: Postcode (optioneel)
- `date_of_birth`: Geboortedatum (optioneel)
- `insurance_number`: Verzekeringsnummer (optioneel)
- `user_type`: Type gebruiker (patient/dentist/admin)
- `is_active`: Status van het account
- `created_at`: Aanmaakdatum
- `updated_at`: Laatste wijzigingsdatum

### 2. dentist_profiles
**Doel**: Uitgebreide informatie over tandartsen

```sql
CREATE TABLE dentist_profiles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    specialization VARCHAR(255),
    experience_years INT,
    bio TEXT,
    rating DECIMAL(3,2) DEFAULT 0.00,
    total_ratings INT DEFAULT 0,
    consultation_fee DECIMAL(10,2),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
```

**Kolom Beschrijvingen**:
- `id`: Unieke identifier voor tandarts profiel
- `user_id`: Referentie naar users tabel
- `specialization`: Specialisatie van de tandarts
- `experience_years`: Aantal jaren ervaring
- `bio`: Biografie van de tandarts
- `rating`: Gemiddelde beoordeling (0.00-5.00)
- `total_ratings`: Totaal aantal beoordelingen
- `consultation_fee`: Consultatiekosten

### 3. appointments
**Doel**: Opslag van alle afspraken

```sql
CREATE TABLE appointments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    patient_id INT NOT NULL,
    dentist_id INT NOT NULL,
    appointment_date DATE NOT NULL,
    appointment_time TIME NOT NULL,
    duration_minutes INT DEFAULT 30,
    treatment_type VARCHAR(255),
    description TEXT,
    status ENUM('scheduled', 'confirmed', 'completed', 'cancelled', 'no_show') DEFAULT 'scheduled',
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (patient_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (dentist_id) REFERENCES users(id) ON DELETE CASCADE
);
```

**Kolom Beschrijvingen**:
- `id`: Unieke identifier voor afspraak
- `patient_id`: Referentie naar patiënt
- `dentist_id`: Referentie naar tandarts
- `appointment_date`: Datum van de afspraak
- `appointment_time`: Tijd van de afspraak
- `duration_minutes`: Duur in minuten
- `treatment_type`: Type behandeling
- `description`: Beschrijving van de afspraak
- `status`: Huidige status van de afspraak
- `notes`: Interne notities
- `created_at`: Aanmaakdatum
- `updated_at`: Laatste wijzigingsdatum

### 4. treatment_history
**Doel**: Geschiedenis van uitgevoerde behandelingen

```sql
CREATE TABLE treatment_history (
    id INT AUTO_INCREMENT PRIMARY KEY,
    patient_id INT NOT NULL,
    dentist_id INT NOT NULL,
    appointment_id INT,
    treatment_name VARCHAR(255) NOT NULL,
    treatment_date DATE NOT NULL,
    description TEXT,
    cost DECIMAL(10,2),
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (patient_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (dentist_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (appointment_id) REFERENCES appointments(id) ON DELETE SET NULL
);
```

**Kolom Beschrijvingen**:
- `id`: Unieke identifier voor behandeling
- `patient_id`: Referentie naar patiënt
- `dentist_id`: Referentie naar tandarts
- `appointment_id`: Referentie naar gerelateerde afspraak
- `treatment_name`: Naam van de behandeling
- `treatment_date`: Datum van behandeling
- `description`: Beschrijving van behandeling
- `cost`: Kosten van behandeling
- `notes`: Aanvullende notities
- `created_at`: Aanmaakdatum

### 5. reviews
**Doel**: Beoordelingen van tandartsen door patiënten

```sql
CREATE TABLE reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    patient_id INT NOT NULL,
    dentist_id INT NOT NULL,
    appointment_id INT,
    rating INT NOT NULL CHECK (rating >= 1 AND rating <= 5),
    comment TEXT,
    is_anonymous BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (patient_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (dentist_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (appointment_id) REFERENCES appointments(id) ON DELETE SET NULL
);
```

**Kolom Beschrijvingen**:
- `id`: Unieke identifier voor review
- `patient_id`: Referentie naar patiënt
- `dentist_id`: Referentie naar tandarts
- `appointment_id`: Referentie naar gerelateerde afspraak
- `rating`: Beoordeling (1-5 sterren)
- `comment`: Tekstuele beoordeling
- `is_anonymous`: Anonieme review
- `created_at`: Aanmaakdatum

### 6. contact_messages
**Doel**: Contact berichten van website bezoekers

```sql
CREATE TABLE contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    subject VARCHAR(255),
    message TEXT NOT NULL,
    is_read BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

### 7. system_settings
**Doel**: Systeem configuratie instellingen

```sql
CREATE TABLE system_settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) UNIQUE NOT NULL,
    setting_value TEXT,
    description TEXT,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
```

## Relaties

### Primary Keys
Alle tabellen hebben een `id` kolom als primary key met `AUTO_INCREMENT`.

### Foreign Keys
1. **dentist_profiles.user_id** → **users.id**
   - One-to-One relatie
   - CASCADE DELETE

2. **appointments.patient_id** → **users.id**
   - Many-to-One relatie
   - CASCADE DELETE

3. **appointments.dentist_id** → **users.id**
   - Many-to-One relatie
   - CASCADE DELETE

4. **treatment_history.patient_id** → **users.id**
   - Many-to-One relatie
   - CASCADE DELETE

5. **treatment_history.dentist_id** → **users.id**
   - Many-to-One relatie
   - CASCADE DELETE

6. **treatment_history.appointment_id** → **appointments.id**
   - Many-to-One relatie
   - SET NULL DELETE

7. **reviews.patient_id** → **users.id**
   - Many-to-One relatie
   - CASCADE DELETE

8. **reviews.dentist_id** → **users.id**
   - Many-to-One relatie
   - CASCADE DELETE

9. **reviews.appointment_id** → **appointments.id**
   - Many-to-One relatie
   - SET NULL DELETE

## Indexen

### Performance Indexen
```sql
-- Users tabel
CREATE INDEX idx_users_email ON users(email);
CREATE INDEX idx_users_type ON users(user_type);
CREATE INDEX idx_users_active ON users(is_active);

-- Appointments tabel
CREATE INDEX idx_appointments_date ON appointments(appointment_date);
CREATE INDEX idx_appointments_patient ON appointments(patient_id);
CREATE INDEX idx_appointments_dentist ON appointments(dentist_id);
CREATE INDEX idx_appointments_status ON appointments(status);
CREATE INDEX idx_appointments_datetime ON appointments(appointment_date, appointment_time);

-- Treatment history tabel
CREATE INDEX idx_treatment_patient ON treatment_history(patient_id);
CREATE INDEX idx_treatment_dentist ON treatment_history(dentist_id);
CREATE INDEX idx_treatment_date ON treatment_history(treatment_date);

-- Reviews tabel
CREATE INDEX idx_reviews_dentist ON reviews(dentist_id);
CREATE INDEX idx_reviews_patient ON reviews(patient_id);
CREATE INDEX idx_reviews_rating ON reviews(rating);
```

### Composite Indexen
```sql
-- Voor complexe queries
CREATE INDEX idx_appointments_dentist_date ON appointments(dentist_id, appointment_date);
CREATE INDEX idx_appointments_patient_status ON appointments(patient_id, status);
CREATE INDEX idx_treatment_patient_date ON treatment_history(patient_id, treatment_date);
```

## Constraints

### Check Constraints
```sql
-- Rating moet tussen 1 en 5 zijn
ALTER TABLE reviews ADD CONSTRAINT chk_rating CHECK (rating >= 1 AND rating <= 5);

-- E-mail moet geldig formaat hebben
ALTER TABLE users ADD CONSTRAINT chk_email CHECK (email LIKE '%@%.%');

-- Datum moet in de toekomst zijn voor afspraken
ALTER TABLE appointments ADD CONSTRAINT chk_future_date CHECK (appointment_date >= CURDATE());

-- Duur moet positief zijn
ALTER TABLE appointments ADD CONSTRAINT chk_duration CHECK (duration_minutes > 0);
```

### Unique Constraints
```sql
-- E-mail moet uniek zijn
ALTER TABLE users ADD CONSTRAINT uk_users_email UNIQUE (email);

-- Patiënt kan maar één review per afspraak plaatsen
ALTER TABLE reviews ADD CONSTRAINT uk_review_appointment UNIQUE (patient_id, appointment_id);

-- Setting key moet uniek zijn
ALTER TABLE system_settings ADD CONSTRAINT uk_setting_key UNIQUE (setting_key);
```

## Triggers

### Rating Update Trigger
```sql
DELIMITER //
CREATE TRIGGER update_dentist_rating 
AFTER INSERT ON reviews
FOR EACH ROW
BEGIN
    UPDATE dentist_profiles 
    SET 
        rating = (
            SELECT AVG(rating) 
            FROM reviews 
            WHERE dentist_id = NEW.dentist_id
        ),
        total_ratings = (
            SELECT COUNT(*) 
            FROM reviews 
            WHERE dentist_id = NEW.dentist_id
        )
    WHERE user_id = NEW.dentist_id;
END//
DELIMITER ;
```

### Appointment Status Trigger
```sql
DELIMITER //
CREATE TRIGGER update_appointment_status
BEFORE UPDATE ON appointments
FOR EACH ROW
BEGIN
    IF NEW.status = 'completed' AND OLD.status != 'completed' THEN
        SET NEW.updated_at = CURRENT_TIMESTAMP;
    END IF;
END//
DELIMITER ;
```

## Views

### Patient Dashboard View
```sql
CREATE VIEW patient_dashboard AS
SELECT 
    u.id as patient_id,
    u.first_name,
    u.last_name,
    u.email,
    COUNT(a.id) as total_appointments,
    COUNT(CASE WHEN a.status = 'completed' THEN 1 END) as completed_appointments,
    COUNT(CASE WHEN a.status = 'scheduled' THEN 1 END) as upcoming_appointments
FROM users u
LEFT JOIN appointments a ON u.id = a.patient_id
WHERE u.user_type = 'patient'
GROUP BY u.id, u.first_name, u.last_name, u.email;
```

### Dentist Dashboard View
```sql
CREATE VIEW dentist_dashboard AS
SELECT 
    u.id as dentist_id,
    u.first_name,
    u.last_name,
    dp.specialization,
    dp.rating,
    dp.total_ratings,
    COUNT(a.id) as total_appointments,
    COUNT(CASE WHEN a.appointment_date >= CURDATE() THEN 1 END) as upcoming_appointments,
    COUNT(CASE WHEN a.status = 'completed' THEN 1 END) as completed_appointments
FROM users u
JOIN dentist_profiles dp ON u.id = dp.user_id
LEFT JOIN appointments a ON u.id = a.dentist_id
WHERE u.user_type = 'dentist'
GROUP BY u.id, u.first_name, u.last_name, dp.specialization, dp.rating, dp.total_ratings;
```

### Appointment Details View
```sql
CREATE VIEW appointment_details AS
SELECT 
    a.id,
    a.appointment_date,
    a.appointment_time,
    a.status,
    a.treatment_type,
    a.description,
    p.first_name as patient_first_name,
    p.last_name as patient_last_name,
    p.phone as patient_phone,
    d.first_name as dentist_first_name,
    d.last_name as dentist_last_name,
    dp.specialization
FROM appointments a
JOIN users p ON a.patient_id = p.id
JOIN users d ON a.dentist_id = d.id
LEFT JOIN dentist_profiles dp ON d.id = dp.user_id;
```

## Stored Procedures

### Get Available Slots
```sql
DELIMITER //
CREATE PROCEDURE GetAvailableSlots(
    IN p_dentist_id INT,
    IN p_date DATE
)
BEGIN
    SELECT 
        TIME_FORMAT(slot_time, '%H:%i') as time_slot,
        CASE 
            WHEN EXISTS (
                SELECT 1 FROM appointments 
                WHERE dentist_id = p_dentist_id 
                AND appointment_date = p_date 
                AND appointment_time = slot_time
                AND status IN ('scheduled', 'confirmed')
            ) THEN FALSE 
            ELSE TRUE 
        END as is_available
    FROM (
        SELECT '09:00:00' as slot_time UNION ALL
        SELECT '09:30:00' UNION ALL
        SELECT '10:00:00' UNION ALL
        SELECT '10:30:00' UNION ALL
        SELECT '11:00:00' UNION ALL
        SELECT '11:30:00' UNION ALL
        SELECT '14:00:00' UNION ALL
        SELECT '14:30:00' UNION ALL
        SELECT '15:00:00' UNION ALL
        SELECT '15:30:00' UNION ALL
        SELECT '16:00:00' UNION ALL
        SELECT '16:30:00'
    ) slots
    ORDER BY slot_time;
END//
DELIMITER ;
```

### Update Dentist Rating
```sql
DELIMITER //
CREATE PROCEDURE UpdateDentistRating(IN p_dentist_id INT)
BEGIN
    DECLARE avg_rating DECIMAL(3,2);
    DECLARE total_count INT;
    
    SELECT AVG(rating), COUNT(*) 
    INTO avg_rating, total_count
    FROM reviews 
    WHERE dentist_id = p_dentist_id;
    
    UPDATE dentist_profiles 
    SET 
        rating = COALESCE(avg_rating, 0.00),
        total_ratings = total_count
    WHERE user_id = p_dentist_id;
END//
DELIMITER ;
```

## Backup en Recovery

### Backup Procedures
```sql
-- Volledige database backup
mysqldump -u root -p tandarts_platform > backup_$(date +%Y%m%d_%H%M%S).sql

-- Alleen data backup
mysqldump -u root -p --no-create-info tandarts_platform > data_backup.sql

-- Alleen structuur backup
mysqldump -u root -p --no-data tandarts_platform > structure_backup.sql
```

### Recovery Procedures
```sql
-- Database herstellen
mysql -u root -p tandarts_platform < backup_file.sql

-- Specifieke tabel herstellen
mysql -u root -p tandarts_platform < table_backup.sql
```

## Performance Optimalisatie

### Query Optimalisatie Tips
1. **Gebruik indexen** voor veelgebruikte WHERE clauses
2. **Vermijd SELECT *** in productie queries
3. **Gebruik LIMIT** voor grote result sets
4. **Optimaliseer JOINs** met juiste indexen
5. **Gebruik EXPLAIN** om query performance te analyseren

### Monitoring Queries
```sql
-- Langzame queries identificeren
SELECT 
    query_time,
    lock_time,
    rows_sent,
    rows_examined,
    sql_text
FROM mysql.slow_log 
ORDER BY query_time DESC 
LIMIT 10;
```

## Conclusie
Dit database ontwerp biedt een solide basis voor het Online Tandarts Platform. De structuur is geoptimaliseerd voor performance, data integriteit en schaalbaarheid. Door gebruik te maken van indexen, constraints en triggers wordt de kwaliteit en betrouwbaarheid van de data gewaarborgd.
