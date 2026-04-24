# 🦷 Online Tandarts Platform

Een modern, gebruiksvriendelijk platform voor het beheren van tandarts afspraken. Ontwikkeld volgens de SCRUM-methodologie voor het Beroepsproject Leerjaar 2 P5.

## 📋 Projectoverzicht

Het Online Tandarts Platform stelt patiënten in staat om eenvoudig online afspraken te maken, te wijzigen en te annuleren bij hun tandartspraktijk. Het platform biedt een complete oplossing voor zowel patiënten als tandartsen met moderne functionaliteiten en een responsief ontwerp.

## ✨ Hoofdfunctionaliteiten

### Voor Patiënten:
- 📅 **Online afspraken boeken** - 24/7 afspraken maken
- ✏️ **Afspraken wijzigen/annuleren** - Flexibel beheer van afspraken
- 👤 **Persoonlijk profiel** - Beheer van persoonlijke gegevens
- 📋 **Behandelgeschiedenis** - Overzicht van eerdere behandelingen
- 💬 **Contact formulier** - Directe communicatie met de praktijk
- 🔒 **Veilige login** - Beveiligde toegang tot persoonlijke gegevens

### Voor Tandartsen:
- 📊 **Dashboard** - Overzicht van afspraken en patiënten
- 👥 **Patiëntenlijst** - Beheer van geregistreerde patiënten
- 📅 **Afsprakenplanning** - Beheer van dagelijkse planning
- ⭐ **Beoordelingen** - Inzicht in patiëntfeedback
- 📝 **Behandelnotities** - Digitaal bijhouden van behandelingen

### Algemene Functies:
- 📱 **Responsief ontwerp** - Werkt op alle devices
- 🔐 **AVG-compliant** - Voldoet aan privacywetgeving
- 🌍 **Meertalig** - Nederlands en Engels
- 📧 **E-mail notificaties** - Automatische herinneringen
- 🎨 **Modern UI/UX** - Intuïtieve gebruikersinterface

## 🛠️ Technische Specificaties

### Frontend:
- **HTML5** - Semantische markup
- **CSS3** - Modern styling met Grid & Flexbox
- **JavaScript (ES6+)** - Interactieve functionaliteiten
- **Font Awesome** - Iconenbibliotheek
- **Google Fonts** - Typografie (Inter)

### Backend:
- **PHP 8.0+** - Server-side programmering
- **MySQL** - Database management
- **PDO** - Database abstraction layer
- **Sessions** - Gebruikersauthenticatie

### Ontwikkeling:
- **Git** - Version control
- **SCRUM** - Agile development methodology
- **Responsive Design** - Mobile-first approach
- **Security** - Password hashing, SQL injection preventie

## 📁 Projectstructuur

```
online-tandarts-platform/
├── assets/
│   ├── css/
│   │   ├── style.css              # Hoofdstijlen
│   │   ├── auth.css               # Authenticatie pagina's
│   │   ├── dashboard.css          # Dashboard stijlen
│   │   └── responsive.css         # Responsieve stijlen
│   ├── js/
│   │   ├── main.js               # Hoofdfunctionaliteiten
│   │   └── dashboard.js          # Dashboard functionaliteiten
│   └── images/                   # Afbeeldingen en iconen
├── config/
│   └── database.php              # Database configuratie
├── includes/
│   └── functions.php             # Hulpfuncties
├── database/
│   └── setup.sql                 # Database setup script
├── docs/                         # Projectdocumentatie
├── index.php                     # Hoofdpagina
├── login.php                     # Inlogpagina
├── register.php                  # Registratiepagina
├── patient-dashboard.php         # Patiënt dashboard
├── dashboard.php                 # Tandarts/Admin dashboard
├── book-appointment.php          # Afspraak boeken
├── get-available-slots.php       # API voor beschikbare tijden
├── logout.php                    # Uitlog functionaliteit
└── README.md                     # Dit bestand
```

## 🚀 Installatie & Setup

### Vereisten:
- XAMPP/WAMP/LAMP stack
- PHP 8.0 of hoger
- MySQL 5.7 of hoger
- Web browser (Chrome, Firefox, Safari, Edge)

### Installatiestappen:

1. **Download en Setup:**
   ```bash
   # Clone of download het project
   git clone [repository-url]
   cd online-tandarts-platform
   ```

2. **Database Setup:**
   - Start XAMPP/WAMP
   - Open phpMyAdmin
   - Importeer `database/setup.sql`
   - Database `tandarts_platform` wordt automatisch aangemaakt

3. **Configuratie:**
   - Pas `config/database.php` aan indien nodig
   - Controleer database credentials

4. **Web Server:**
   - Plaats bestanden in `htdocs` (XAMPP) of `www` (WAMP)
   - Ga naar `http://localhost/online-tandarts-platform`

### Demo Accounts:
- **Admin:** admin@tandarts.nl / password
- **Tandarts:** dr.jansen@tandarts.nl / password
- **Patiënt:** Registreer een nieuw account

## 💾 Database Schema

### Hoofdtabellen:
- `users` - Gebruikersgegevens (patiënten, tandartsen, admin)
- `dentist_profiles` - Aanvullende tandarts informatie
- `appointments` - Afspraken tussen patiënten en tandartsen
- `treatment_history` - Behandelgeschiedenis
- `reviews` - Beoordelingen en feedback
- `contact_messages` - Contact formulier berichten
- `system_settings` - Systeeminstellingen

## 🎯 SCRUM Implementatie

### User Stories:
- Als patiënt wil ik online afspraken kunnen maken
- Als tandarts wil ik mijn planning kunnen beheren
- Als patiënt wil ik mijn behandelgeschiedenis kunnen inzien
- Als gebruiker wil ik veilig kunnen inloggen
- [Volledige lijst in documentatie]

### Sprint Planning:
- **Sprint 1:** Basis functionaliteit (registratie, login, afspraken)
- **Sprint 2:** Dashboard en profiel beheer
- **Sprint 3:** Behandelgeschiedenis en communicatie
- **Sprint 4:** Verfijning en responsive design

## 🛡️ Beveiliging

### Geïmplementeerde Maatregelen:
- **Password Hashing** - Bcrypt voor wachtwoorden
- **SQL Injection Preventie** - Prepared statements
- **XSS Preventie** - Input sanitization
- **CSRF Protectie** - Token validatie
- **Session Management** - Veilige sessie handling
- **Input Validatie** - Server-side validatie

## 📱 Responsive Design

Het platform is volledig responsief en werkt op:
- 📱 **Smartphones** (320px+)
- 📟 **Tablets** (768px+)
- 💻 **Desktop** (1024px+)
- 🖥️ **Large Screens** (1200px+)

### Browser Support:
- Chrome 80+
- Firefox 75+
- Safari 13+
- Edge 80+

## 🎨 UI/UX Features

### Design Principes:
- **Mobile-First** - Ontworpen voor mobiele apparaten
- **Accessibility** - WCAG 2.1 compliance
- **Performance** - Geoptimaliseerd voor snelheid
- **Usability** - Intuïtieve gebruikersinterface

### Moderne Elementen:
- Gradient backgrounds
- Card-based layout
- Smooth animations
- Interactive hover effects
- Loading states
- Progress indicators

## 🔧 API Endpoints

### Beschikbare APIs:
- `GET /get-available-slots.php` - Beschikbare tijdslots
- `POST /book-appointment.php` - Afspraak boeken
- `POST /cancel-appointment.php` - Afspraak annuleren
- `POST /send-message.php` - Bericht versturen

## 📊 Testing

### Test Scenarios:
- Gebruikersregistratie en -authenticatie
- Afspraak maken en beheren
- Responsiviteit op verschillende devices
- Browser compatibiliteit
- Beveiligingstests

## 🚧 Toekomstige Uitbreidingen

### Geplande Features:
- 📧 **E-mail integratie** - Automatische bevestigingen
- 💳 **Online betalingen** - Stripe/Mollie integratie
- 📊 **Advanced analytics** - Rapportages voor tandartsen
- 🔔 **Push notificaties** - Real-time updates
- 🌐 **Multi-praktijk** - Support voor meerdere locaties
- 📋 **Medisch dossier** - Uitgebreide patiëntgegevens

## 👥 Team & Contributies

### Rolverdeling:
- **Product Owner** - [Naam]
- **Scrum Master** - [Naam]
- **Developers** - [Namen van teamleden]

### Bijdragen:
Alle teamleden hebben bijgedragen aan:
- Frontend development (HTML/CSS/JS)
- Backend development (PHP/MySQL)
- Database design
- UI/UX design
- Testing & debugging
- Documentatie

## 📝 Documentatie

### Beschikbare Documenten:
- `docs/plan-van-aanpak.pdf` - Project planning
- `docs/database-ontwerp.pdf` - ERD en schema
- `docs/uml-klassediagram.png` - Klassenstructuur
- `docs/scrum-retrospectives/` - Sprint retrospectives
- `docs/wireframes/` - UI mockups

## 🐛 Known Issues


