<?php
/**
 * E-mail Notificatie Systeem
 * Dit bestand bevat functies voor het verzenden van e-mail notificaties
 */

class EmailNotification {
    private $smtp_host = 'localhost';
    private $smtp_port = 587;
    private $smtp_username = 'noreply@tandarts-platform.nl';
    private $smtp_password = 'password';
    private $from_email = 'noreply@tandarts-platform.nl';
    private $from_name = 'Moderne Tandarts Platform';
    
    /**
     * Verzend een e-mail
     */
    public function sendEmail($to, $subject, $message, $isHTML = true) {
        // In productie zou hier een echte SMTP implementatie komen
        // Voor demo doeleinden loggen we de e-mail
        
        $log_entry = [
            'timestamp' => date('Y-m-d H:i:s'),
            'to' => $to,
            'subject' => $subject,
            'message' => $message,
            'is_html' => $isHTML
        ];
        
        // Log naar bestand
        $log_file = 'logs/email_log.txt';
        if (!file_exists('logs')) {
            mkdir('logs', 0755, true);
        }
        
        file_put_contents($log_file, json_encode($log_entry) . "\n", FILE_APPEND | LOCK_EX);
        
        // In productie: return true als e-mail succesvol verzonden
        return true;
    }
    
    /**
     * Verzend afspraak bevestiging naar patiënt
     */
    public function sendAppointmentConfirmation($patient_email, $patient_name, $appointment_data) {
        $subject = "Afspraak Bevestigd - {$appointment_data['appointment_date']}";
        
        $message = $this->getAppointmentConfirmationTemplate($patient_name, $appointment_data);
        
        return $this->sendEmail($patient_email, $subject, $message);
    }
    
    /**
     * Verzend afspraak notificatie naar tandarts
     */
    public function sendAppointmentNotification($dentist_email, $dentist_name, $appointment_data) {
        $subject = "Nieuwe Afspraak - {$appointment_data['appointment_date']}";
        
        $message = $this->getAppointmentNotificationTemplate($dentist_name, $appointment_data);
        
        return $this->sendEmail($dentist_email, $subject, $message);
    }
    
    /**
     * Verzend afspraak annulering notificatie
     */
    public function sendAppointmentCancellation($email, $name, $appointment_data, $reason = '') {
        $subject = "Afspraak Geannuleerd - {$appointment_data['appointment_date']}";
        
        $message = $this->getAppointmentCancellationTemplate($name, $appointment_data, $reason);
        
        return $this->sendEmail($email, $subject, $message);
    }
    
    /**
     * Verzend wachtwoord reset e-mail
     */
    public function sendPasswordReset($email, $name, $reset_link) {
        $subject = "Wachtwoord Reset - Moderne Tandarts Platform";
        
        $message = $this->getPasswordResetTemplate($name, $reset_link);
        
        return $this->sendEmail($email, $subject, $message);
    }
    
    /**
     * Verzend welkom e-mail voor nieuwe gebruikers
     */
    public function sendWelcomeEmail($email, $name, $user_type) {
        $subject = "Welkom bij Moderne Tandarts Platform";
        
        $message = $this->getWelcomeTemplate($name, $user_type);
        
        return $this->sendEmail($email, $subject, $message);
    }
    
    /**
     * Verzend review notificatie naar tandarts
     */
    public function sendReviewNotification($dentist_email, $dentist_name, $review_data) {
        $subject = "Nieuwe Review Ontvangen";
        
        $message = $this->getReviewNotificationTemplate($dentist_name, $review_data);
        
        return $this->sendEmail($dentist_email, $subject, $message);
    }
    
    /**
     * Template voor afspraak bevestiging
     */
    private function getAppointmentConfirmationTemplate($name, $appointment) {
        return "
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: #2c3e50; color: white; padding: 20px; text-align: center; }
                .content { padding: 20px; background: #f9f9f9; }
                .appointment-details { background: white; padding: 15px; border-radius: 5px; margin: 15px 0; }
                .footer { background: #34495e; color: white; padding: 15px; text-align: center; font-size: 12px; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>Afspraak Bevestigd</h1>
                </div>
                <div class='content'>
                    <p>Beste {$name},</p>
                    <p>Uw afspraak is succesvol bevestigd. Hier zijn de details:</p>
                    
                    <div class='appointment-details'>
                        <h3>Afspraak Details</h3>
                        <p><strong>Datum:</strong> {$appointment['appointment_date']}</p>
                        <p><strong>Tijd:</strong> {$appointment['appointment_time']}</p>
                        <p><strong>Tandarts:</strong> {$appointment['dentist_name']}</p>
                        <p><strong>Behandeling:</strong> {$appointment['treatment_type']}</p>
                        " . ($appointment['description'] ? "<p><strong>Beschrijving:</strong> {$appointment['description']}</p>" : "") . "
                    </div>
                    
                    <p>Als u vragen heeft of uw afspraak wilt wijzigen, neem dan contact op met de praktijk.</p>
                    
                    <p>Met vriendelijke groet,<br>
                    Het team van Moderne Tandarts</p>
                </div>
                <div class='footer'>
                    <p>Moderne Tandarts Platform | Hoofdstraat 123, Amsterdam | 020-1234567</p>
                </div>
            </div>
        </body>
        </html>";
    }
    
    /**
     * Template voor afspraak notificatie naar tandarts
     */
    private function getAppointmentNotificationTemplate($name, $appointment) {
        return "
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: #27ae60; color: white; padding: 20px; text-align: center; }
                .content { padding: 20px; background: #f9f9f9; }
                .appointment-details { background: white; padding: 15px; border-radius: 5px; margin: 15px 0; }
                .footer { background: #34495e; color: white; padding: 15px; text-align: center; font-size: 12px; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>Nieuwe Afspraak</h1>
                </div>
                <div class='content'>
                    <p>Beste {$name},</p>
                    <p>Er is een nieuwe afspraak ingepland. Hier zijn de details:</p>
                    
                    <div class='appointment-details'>
                        <h3>Afspraak Details</h3>
                        <p><strong>Datum:</strong> {$appointment['appointment_date']}</p>
                        <p><strong>Tijd:</strong> {$appointment['appointment_time']}</p>
                        <p><strong>Patiënt:</strong> {$appointment['patient_name']}</p>
                        <p><strong>Telefoon:</strong> {$appointment['patient_phone']}</p>
                        <p><strong>Behandeling:</strong> {$appointment['treatment_type']}</p>
                        " . ($appointment['description'] ? "<p><strong>Beschrijving:</strong> {$appointment['description']}</p>" : "") . "
                    </div>
                    
                    <p>Log in op uw dashboard om de afspraak te bevestigen of te beheren.</p>
                    
                    <p>Met vriendelijke groet,<br>
                    Het team van Moderne Tandarts</p>
                </div>
                <div class='footer'>
                    <p>Moderne Tandarts Platform | Hoofdstraat 123, Amsterdam | 020-1234567</p>
                </div>
            </div>
        </body>
        </html>";
    }
    
    /**
     * Template voor afspraak annulering
     */
    private function getAppointmentCancellationTemplate($name, $appointment, $reason) {
        return "
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: #e74c3c; color: white; padding: 20px; text-align: center; }
                .content { padding: 20px; background: #f9f9f9; }
                .appointment-details { background: white; padding: 15px; border-radius: 5px; margin: 15px 0; }
                .footer { background: #34495e; color: white; padding: 15px; text-align: center; font-size: 12px; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>Afspraak Geannuleerd</h1>
                </div>
                <div class='content'>
                    <p>Beste {$name},</p>
                    <p>Uw afspraak is geannuleerd. Hier zijn de details:</p>
                    
                    <div class='appointment-details'>
                        <h3>Geannuleerde Afspraak</h3>
                        <p><strong>Datum:</strong> {$appointment['appointment_date']}</p>
                        <p><strong>Tijd:</strong> {$appointment['appointment_time']}</p>
                        <p><strong>Tandarts:</strong> {$appointment['dentist_name']}</p>
                        <p><strong>Behandeling:</strong> {$appointment['treatment_type']}</p>
                        " . ($reason ? "<p><strong>Reden:</strong> {$reason}</p>" : "") . "
                    </div>
                    
                    <p>Als u een nieuwe afspraak wilt maken, kunt u dit doen via ons online platform.</p>
                    
                    <p>Met vriendelijke groet,<br>
                    Het team van Moderne Tandarts</p>
                </div>
                <div class='footer'>
                    <p>Moderne Tandarts Platform | Hoofdstraat 123, Amsterdam | 020-1234567</p>
                </div>
            </div>
        </body>
        </html>";
    }
    
    /**
     * Template voor wachtwoord reset
     */
    private function getPasswordResetTemplate($name, $reset_link) {
        return "
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: #3498db; color: white; padding: 20px; text-align: center; }
                .content { padding: 20px; background: #f9f9f9; }
                .reset-button { background: #3498db; color: white; padding: 12px 24px; text-decoration: none; border-radius: 5px; display: inline-block; margin: 15px 0; }
                .footer { background: #34495e; color: white; padding: 15px; text-align: center; font-size: 12px; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>Wachtwoord Reset</h1>
                </div>
                <div class='content'>
                    <p>Beste {$name},</p>
                    <p>U heeft een wachtwoord reset aangevraagd voor uw account bij Moderne Tandarts Platform.</p>
                    
                    <p>Klik op de onderstaande knop om uw wachtwoord te resetten:</p>
                    
                    <a href='{$reset_link}' class='reset-button'>Wachtwoord Resetten</a>
                    
                    <p>Deze link is 1 uur geldig. Als u geen wachtwoord reset heeft aangevraagd, kunt u deze e-mail negeren.</p>
                    
                    <p>Met vriendelijke groet,<br>
                    Het team van Moderne Tandarts</p>
                </div>
                <div class='footer'>
                    <p>Moderne Tandarts Platform | Hoofdstraat 123, Amsterdam | 020-1234567</p>
                </div>
            </div>
        </body>
        </html>";
    }
    
    /**
     * Template voor welkom e-mail
     */
    private function getWelcomeTemplate($name, $user_type) {
        $dashboard_link = $user_type === 'patient' ? 'patient-dashboard.php' : 'dashboard.php';
        
        return "
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: #2c3e50; color: white; padding: 20px; text-align: center; }
                .content { padding: 20px; background: #f9f9f9; }
                .dashboard-button { background: #27ae60; color: white; padding: 12px 24px; text-decoration: none; border-radius: 5px; display: inline-block; margin: 15px 0; }
                .footer { background: #34495e; color: white; padding: 15px; text-align: center; font-size: 12px; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>Welkom bij Moderne Tandarts!</h1>
                </div>
                <div class='content'>
                    <p>Beste {$name},</p>
                    <p>Welkom bij het Moderne Tandarts Platform! Uw account is succesvol aangemaakt.</p>
                    
                    <p>Met uw account kunt u:</p>
                    <ul>
                        " . ($user_type === 'patient' ? 
                            "<li>Eenvoudig afspraken maken met onze tandartsen</li>
                             <li>Uw afspraken beheren en wijzigen</li>
                             <li>Uw behandelingsgeschiedenis bekijken</li>
                             <li>Reviews plaatsen over uw ervaringen</li>" :
                            "<li>Uw patiënten beheren</li>
                             <li>Afspraken plannen en bevestigen</li>
                             <li>Behandelingen documenteren</li>
                             <li>Reviews van patiënten bekijken</li>") . "
                    </ul>
                    
                    <a href='{$dashboard_link}' class='dashboard-button'>Ga naar uw Dashboard</a>
                    
                    <p>Als u vragen heeft, neem dan gerust contact met ons op.</p>
                    
                    <p>Met vriendelijke groet,<br>
                    Het team van Moderne Tandarts</p>
                </div>
                <div class='footer'>
                    <p>Moderne Tandarts Platform | Hoofdstraat 123, Amsterdam | 020-1234567</p>
                </div>
            </div>
        </body>
        </html>";
    }
    
    /**
     * Template voor review notificatie
     */
    private function getReviewNotificationTemplate($name, $review) {
        $stars = str_repeat('★', $review['rating']) . str_repeat('☆', 5 - $review['rating']);
        
        return "
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: #f39c12; color: white; padding: 20px; text-align: center; }
                .content { padding: 20px; background: #f9f9f9; }
                .review-details { background: white; padding: 15px; border-radius: 5px; margin: 15px 0; }
                .stars { color: #f39c12; font-size: 18px; }
                .footer { background: #34495e; color: white; padding: 15px; text-align: center; font-size: 12px; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>Nieuwe Review Ontvangen</h1>
                </div>
                <div class='content'>
                    <p>Beste {$name},</p>
                    <p>U heeft een nieuwe review ontvangen van een patiënt.</p>
                    
                    <div class='review-details'>
                        <h3>Review Details</h3>
                        <p><strong>Beoordeling:</strong> <span class='stars'>{$stars}</span> ({$review['rating']}/5)</p>
                        " . ($review['comment'] ? "<p><strong>Commentaar:</strong> {$review['comment']}</p>" : "") . "
                        <p><strong>Datum:</strong> {$review['created_at']}</p>
                        " . ($review['is_anonymous'] ? "<p><em>Anonieme review</em></p>" : "<p><strong>Van:</strong> {$review['patient_name']}</p>") . "
                    </div>
                    
                    <p>Log in op uw dashboard om alle reviews te bekijken.</p>
                    
                    <p>Met vriendelijke groet,<br>
                    Het team van Moderne Tandarts</p>
                </div>
                <div class='footer'>
                    <p>Moderne Tandarts Platform | Hoofdstraat 123, Amsterdam | 020-1234567</p>
                </div>
            </div>
        </body>
        </html>";
    }
}

// Helper functies voor gebruik in andere bestanden
function sendAppointmentConfirmation($patient_email, $patient_name, $appointment_data) {
    $email = new EmailNotification();
    return $email->sendAppointmentConfirmation($patient_email, $patient_name, $appointment_data);
}

function sendAppointmentNotification($dentist_email, $dentist_name, $appointment_data) {
    $email = new EmailNotification();
    return $email->sendAppointmentNotification($dentist_email, $dentist_name, $appointment_data);
}

function sendAppointmentCancellation($email, $name, $appointment_data, $reason = '') {
    $emailNotification = new EmailNotification();
    return $emailNotification->sendAppointmentCancellation($email, $name, $appointment_data, $reason);
}

function sendPasswordReset($email, $name, $reset_link) {
    $emailNotification = new EmailNotification();
    return $emailNotification->sendPasswordReset($email, $name, $reset_link);
}

function sendWelcomeEmail($email, $name, $user_type) {
    $emailNotification = new EmailNotification();
    return $emailNotification->sendWelcomeEmail($email, $name, $user_type);
}

function sendReviewNotification($dentist_email, $dentist_name, $review_data) {
    $emailNotification = new EmailNotification();
    return $emailNotification->sendReviewNotification($dentist_email, $dentist_name, $review_data);
}
?>
