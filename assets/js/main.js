/**
 * Online Tandarts Platform - Main JavaScript
 * Moderne interactieve functionaliteiten voor de tandarts website
 */

// DOM Content Loaded Event
document.addEventListener('DOMContentLoaded', function() {
    
    // Initialize all components
    initializeNavigation();
    initializeSmoothScroll();
    initializeAnimations();
    initializeForms();
    initializeDatePickers();
    initializeModals();
    
});

/**
 * Navigation functionality
 */
function initializeNavigation() {
    const navToggle = document.getElementById('navToggle');
    const navMenu = document.getElementById('navMenu');
    
    if (navToggle && navMenu) {
        navToggle.addEventListener('click', function() {
            navMenu.classList.toggle('active');
            navToggle.classList.toggle('active');
        });
    }
    
    // Close menu when clicking on a link (mobile)
    const navLinks = document.querySelectorAll('.nav-link');
    navLinks.forEach(link => {
        link.addEventListener('click', function() {
            navMenu.classList.remove('active');
            navToggle.classList.remove('active');
        });
    });
    
    // Header scroll effect
    window.addEventListener('scroll', function() {
        const header = document.querySelector('.header');
        if (window.scrollY > 100) {
            header.classList.add('scrolled');
        } else {
            header.classList.remove('scrolled');
        }
    });
}

/**
 * Smooth scrolling for anchor links
 */
function initializeSmoothScroll() {
    const anchorLinks = document.querySelectorAll('a[href^="#"]');
    
    anchorLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            
            const targetId = this.getAttribute('href').substring(1);
            const targetElement = document.getElementById(targetId);
            
            if (targetElement) {
                const headerHeight = document.querySelector('.header').offsetHeight;
                const targetPosition = targetElement.offsetTop - headerHeight;
                
                window.scrollTo({
                    top: targetPosition,
                    behavior: 'smooth'
                });
            }
        });
    });
}

/**
 * Scroll animations
 */
function initializeAnimations() {
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };
    
    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('fade-in-up');
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);
    
    // Observe all cards and sections
    const animatedElements = document.querySelectorAll(
        '.benefit-card, .service-card, .dentist-card, .section-header'
    );
    
    animatedElements.forEach(el => {
        observer.observe(el);
    });
}

/**
 * Form handling and validation
 */
function initializeForms() {
    // Contact form
    const contactForm = document.querySelector('.contact-form form');
    if (contactForm) {
        contactForm.addEventListener('submit', function(e) {
            e.preventDefault();
            handleContactForm(this);
        });
    }
    
    // Appointment forms
    const appointmentForms = document.querySelectorAll('.appointment-form');
    appointmentForms.forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            handleAppointmentForm(this);
        });
    });
    
    // Real-time validation
    const inputs = document.querySelectorAll('input, textarea');
    inputs.forEach(input => {
        input.addEventListener('blur', function() {
            validateField(this);
        });
        
        input.addEventListener('input', function() {
            clearFieldError(this);
        });
    });
}

/**
 * Handle contact form submission
 */
function handleContactForm(form) {
    const formData = new FormData(form);
    const submitBtn = form.querySelector('button[type="submit"]');
    
    // Show loading state
    const originalText = submitBtn.innerHTML;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Versturen...';
    submitBtn.disabled = true;
    
    // Simulate form submission (replace with actual AJAX call)
    setTimeout(function() {
        showNotification('Uw bericht is succesvol verzonden!', 'success');
        form.reset();
        
        // Reset button
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
    }, 1500);
}

/**
 * Handle appointment form submission
 */
function handleAppointmentForm(form) {
    const formData = new FormData(form);
    const submitBtn = form.querySelector('button[type="submit"]');
    
    // Validate required fields
    if (!validateForm(form)) {
        showNotification('Vul alle verplichte velden in', 'error');
        return;
    }
    
    // Show loading state
    const originalText = submitBtn.innerHTML;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Afspraak maken...';
    submitBtn.disabled = true;
    
    // Submit form via AJAX
    fetch(form.action, {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification('Afspraak succesvol gemaakt!', 'success');
            form.reset();
            updateAppointmentList();
        } else {
            showNotification(data.message || 'Er is een fout opgetreden', 'error');
        }
    })
    .catch(error => {
        showNotification('Er is een fout opgetreden', 'error');
    })
    .finally(() => {
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
    });
}

/**
 * Field validation
 */
function validateField(field) {
    const value = field.value.trim();
    const type = field.type;
    const required = field.hasAttribute('required');
    
    clearFieldError(field);
    
    if (required && !value) {
        showFieldError(field, 'Dit veld is verplicht');
        return false;
    }
    
    if (type === 'email' && value && !isValidEmail(value)) {
        showFieldError(field, 'Voer een geldig e-mailadres in');
        return false;
    }
    
    if (type === 'tel' && value && !isValidPhone(value)) {
        showFieldError(field, 'Voer een geldig telefoonnummer in');
        return false;
    }
    
    return true;
}

/**
 * Form validation
 */
function validateForm(form) {
    const fields = form.querySelectorAll('input[required], textarea[required], select[required]');
    let isValid = true;
    
    fields.forEach(field => {
        if (!validateField(field)) {
            isValid = false;
        }
    });
    
    return isValid;
}

/**
 * Show field error
 */
function showFieldError(field, message) {
    field.classList.add('error');
    
    // Remove existing error message
    const existingError = field.parentNode.querySelector('.error-message');
    if (existingError) {
        existingError.remove();
    }
    
    // Add new error message
    const errorDiv = document.createElement('div');
    errorDiv.className = 'error-message';
    errorDiv.textContent = message;
    field.parentNode.appendChild(errorDiv);
}

/**
 * Clear field error
 */
function clearFieldError(field) {
    field.classList.remove('error');
    const errorMessage = field.parentNode.querySelector('.error-message');
    if (errorMessage) {
        errorMessage.remove();
    }
}

/**
 * Email validation
 */
function isValidEmail(email) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
}

/**
 * Phone validation (Dutch format)
 */
function isValidPhone(phone) {
    const phoneRegex = /^(\+31|0)[0-9]{9}$/;
    return phoneRegex.test(phone.replace(/\s|-/g, ''));
}

/**
 * Date picker initialization
 */
function initializeDatePickers() {
    const dateInputs = document.querySelectorAll('input[type="date"]');
    
    dateInputs.forEach(input => {
        // Set minimum date to today
        const today = new Date().toISOString().split('T')[0];
        input.min = today;
        
        // Set maximum date to 3 months from now
        const maxDate = new Date();
        maxDate.setMonth(maxDate.getMonth() + 3);
        input.max = maxDate.toISOString().split('T')[0];
        
        // Handle date change
        input.addEventListener('change', function() {
            if (this.value) {
                updateAvailableTimeSlots(this);
            }
        });
    });
}

/**
 * Update available time slots based on selected date
 */
function updateAvailableTimeSlots(dateInput) {
    const form = dateInput.closest('form');
    const timeSelect = form.querySelector('select[name="appointment_time"]');
    const dentistSelect = form.querySelector('select[name="dentist_id"]');
    
    if (!timeSelect || !dentistSelect) return;
    
    const selectedDate = dateInput.value;
    const selectedDentist = dentistSelect.value;
    
    if (!selectedDate || !selectedDentist) return;
    
    // Show loading
    timeSelect.innerHTML = '<option value="">Tijdslots laden...</option>';
    timeSelect.disabled = true;
    
    // Fetch available time slots
    fetch('get-available-slots.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            date: selectedDate,
            dentist_id: selectedDentist
        })
    })
    .then(response => response.json())
    .then(data => {
        timeSelect.innerHTML = '<option value="">Selecteer een tijd</option>';
        
        if (data.slots && data.slots.length > 0) {
            data.slots.forEach(slot => {
                const option = document.createElement('option');
                option.value = slot;
                option.textContent = slot;
                timeSelect.appendChild(option);
            });
        } else {
            timeSelect.innerHTML = '<option value="">Geen beschikbare tijdslots</option>';
        }
        
        timeSelect.disabled = false;
    })
    .catch(error => {
        timeSelect.innerHTML = '<option value="">Fout bij laden tijdslots</option>';
        timeSelect.disabled = false;
    });
}

/**
 * Modal functionality
 */
function initializeModals() {
    // Modal triggers
    const modalTriggers = document.querySelectorAll('[data-modal]');
    modalTriggers.forEach(trigger => {
        trigger.addEventListener('click', function(e) {
            e.preventDefault();
            const modalId = this.getAttribute('data-modal');
            openModal(modalId);
        });
    });
    
    // Modal close buttons
    const modalCloses = document.querySelectorAll('.modal-close, .modal-overlay');
    modalCloses.forEach(close => {
        close.addEventListener('click', function() {
            closeModals();
        });
    });
    
    // Close modal with Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeModals();
        }
    });
}

/**
 * Open modal
 */
function openModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.classList.add('active');
        document.body.classList.add('modal-open');
    }
}

/**
 * Close all modals
 */
function closeModals() {
    const modals = document.querySelectorAll('.modal.active');
    modals.forEach(modal => {
        modal.classList.remove('active');
    });
    document.body.classList.remove('modal-open');
}

/**
 * Show notification
 */
function showNotification(message, type = 'info') {
    // Remove existing notifications
    const existingNotifications = document.querySelectorAll('.notification');
    existingNotifications.forEach(notif => notif.remove());
    
    // Create notification element
    const notification = document.createElement('div');
    notification.className = `notification notification-${type}`;
    
    const icon = type === 'success' ? 'fa-check-circle' : 
                 type === 'error' ? 'fa-exclamation-circle' : 
                 'fa-info-circle';
    
    notification.innerHTML = `
        <i class="fas ${icon}"></i>
        <span>${message}</span>
        <button class="notification-close">
            <i class="fas fa-times"></i>
        </button>
    `;
    
    // Add to DOM
    document.body.appendChild(notification);
    
    // Show notification
    setTimeout(() => {
        notification.classList.add('show');
    }, 100);
    
    // Auto remove after 5 seconds
    setTimeout(() => {
        removeNotification(notification);
    }, 5000);
    
    // Manual close
    const closeBtn = notification.querySelector('.notification-close');
    closeBtn.addEventListener('click', () => {
        removeNotification(notification);
    });
}

/**
 * Remove notification
 */
function removeNotification(notification) {
    notification.classList.remove('show');
    setTimeout(() => {
        if (notification.parentNode) {
            notification.parentNode.removeChild(notification);
        }
    }, 300);
}

/**
 * Update appointment list (for dashboard)
 */
function updateAppointmentList() {
    const appointmentList = document.querySelector('.appointment-list');
    if (!appointmentList) return;
    
    fetch('get-appointments.php')
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            renderAppointments(data.appointments);
        }
    })
    .catch(error => {
        console.error('Error updating appointments:', error);
    });
}

/**
 * Render appointments
 */
function renderAppointments(appointments) {
    const appointmentList = document.querySelector('.appointment-list');
    if (!appointmentList) return;
    
    if (appointments.length === 0) {
        appointmentList.innerHTML = '<p class="no-appointments">Geen afspraken gevonden</p>';
        return;
    }
    
    const appointmentsHTML = appointments.map(appointment => `
        <div class="appointment-item" data-id="${appointment.id}">
            <div class="appointment-info">
                <h4>${appointment.dentist_name}</h4>
                <p><i class="fas fa-calendar"></i> ${appointment.appointment_date}</p>
                <p><i class="fas fa-clock"></i> ${appointment.appointment_time}</p>
                <span class="status status-${appointment.status}">${appointment.status_text}</span>
            </div>
            <div class="appointment-actions">
                <button class="btn btn-sm btn-outline" onclick="editAppointment(${appointment.id})">
                    <i class="fas fa-edit"></i> Wijzigen
                </button>
                <button class="btn btn-sm btn-danger" onclick="cancelAppointment(${appointment.id})">
                    <i class="fas fa-times"></i> Annuleren
                </button>
            </div>
        </div>
    `).join('');
    
    appointmentList.innerHTML = appointmentsHTML;
}

/**
 * Edit appointment
 */
function editAppointment(appointmentId) {
    // Implementation for editing appointments
    console.log('Edit appointment:', appointmentId);
}

/**
 * Cancel appointment
 */
function cancelAppointment(appointmentId) {
    if (confirm('Weet u zeker dat u deze afspraak wilt annuleren?')) {
        fetch('cancel-appointment.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({ appointment_id: appointmentId })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showNotification('Afspraak succesvol geannuleerd', 'success');
                updateAppointmentList();
            } else {
                showNotification(data.message || 'Fout bij annuleren', 'error');
            }
        })
        .catch(error => {
            showNotification('Er is een fout opgetreden', 'error');
        });
    }
}

/**
 * Utility functions
 */

// Format Dutch date
function formatDutchDate(dateString) {
    const months = [
        'januari', 'februari', 'maart', 'april', 'mei', 'juni',
        'juli', 'augustus', 'september', 'oktober', 'november', 'december'
    ];
    
    const date = new Date(dateString);
    const day = date.getDate();
    const month = months[date.getMonth()];
    const year = date.getFullYear();
    
    return `${day} ${month} ${year}`;
}

// Format time
function formatTime(timeString) {
    return timeString.substring(0, 5); // HH:MM
}

// Debounce function
function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
} 