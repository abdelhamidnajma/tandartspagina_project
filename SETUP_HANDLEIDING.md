# 📚 Setup Handleiding - Online Tandarts Platform

## Welkom! 👋

Deze handleiding helpt je stap-voor-stap om het Online Tandarts Platform correct te installeren en te configureren. Volg de instructies zorgvuldig voor het beste resultaat.

---

## 📋 Inhoudsopgave

1. [Vereisten](#vereisten)
2. [Stap 1: XAMPP Installeren](#stap-1-xampp-installeren)
3. [Stap 2: Project Bestanden Plaatsen](#stap-2-project-bestanden-plaatsen)
4. [Stap 3: Database Instellen](#stap-3-database-instellen)
5. [Stap 4: Configuratie Controleren](#stap-4-configuratie-controleren)
6. [Stap 5: Website Testen](#stap-5-website-testen)
7. [Probleemoplossing](#probleemoplossing)
8. [Demo Accounts](#demo-accounts)

---

## Vereisten

Voordat je begint, zorg ervoor dat je het volgende hebt:

- ✅ **Windows 10 of hoger** (of Mac/Linux met vergelijkbare tools)
- ✅ **XAMPP** (gratis te downloaden op https://www.apachefriends.org/)
- ✅ **Een moderne webbrowser** (Chrome, Firefox, Edge of Safari)
- ✅ **Administrator rechten** (voor installatie)

---

## Stap 1: XAMPP Installeren

### 1.1 Download XAMPP
1. Ga naar https://www.apachefriends.org/download.html
2. Download **XAMPP voor Windows** (bijvoorbeeld XAMPP 8.0.0 of hoger)
3. Kies de versie met **PHP 8.0 of hoger**

### 1.2 XAMPP Installeren
1. Dubbelklik op het gedownloade installatiebestand
2. Volg de installatiewizard:
   - Klik op **"Next"** bij de welkomstpagina
   - Kies een installatielocatie (standaard: `C:\xampp`)
   - **Belangrijk**: Vink **Apache** en **MySQL** aan tijdens installatie
   - Optioneel: vink ook **phpMyAdmin** aan (aanbevolen!)
   - Klik op **"Install"** en wacht tot de installatie klaar is

### 1.3 XAMPP Starten
1. Open **XAMPP Control Panel** (zoek in Start-menu)
2. Start de volgende services:
   - Klik op **"Start"** naast **Apache** (web server)
   - Klik op **"Start"** naast **MySQL** (database)
3. ✅ Beide services moeten **groen** worden (running status)

> **⚠️ Let op**: Als Apache of MySQL niet start:
> - Controleer of poort 80 en 3306 niet al gebruikt worden
> - Zorg dat je antivirus/firewall XAMPP toestaat
> - Probeer XAMPP als Administrator uit te voeren

---

## Stap 2: Project Bestanden Plaatsen

### 2.1 Locatie Bepalen
1. XAMPP gebruikt standaard de map: `C:\xampp\htdocs\`
2. Dit is waar je websitebestanden moeten staan

### 2.2 Project Kopiëren
1. Kopieer de hele projectmap (bijv. `repo-BP_24A_groep-4`) naar:
   ```
   C:\xampp\htdocs\Tandarts pdo\repo-BP_24A_groep-4
   ```
   > **Tip**: Als je project al op de juiste locatie staat (zoals in je workspace), hoef je dit niet te doen!

### 2.3 Pad Controleren
1. Controleer dat je bestanden staan op:
   ```
   C:\xampp\htdocs\Tandarts pdo\repo-BP_24A_groep-4\index.php
   ```
2. Je moet minimaal deze bestanden zien:
   - `index.php`
   - `config/database.php`
   - `database/setup.sql`

---

## Stap 3: Database Instellen

### 3.1 phpMyAdmin Openen
1. Zorg dat **Apache** en **MySQL** actief zijn in XAMPP Control Panel
2. Open je webbrowser
3. Ga naar: `http://localhost/phpmyadmin`
4. Je zou nu de phpMyAdmin interface moeten zien

### 3.2 Database Importeren (Methode 1 - Aanbevolen)
1. Klik op **"Databases"** in het linkermenu
2. Klik op het tabblad **"Import"** bovenaan
3. Klik op **"Choose File"** of **"Bestand kiezen"**
4. Navigeer naar je projectmap en selecteer:
   ```
   database/setup.sql
   ```
5. Scroll naar beneden en klik op **"Go"** of **"Verzenden"**
6. ✅ Je ziet een succesmelding als het gelukt is!

### 3.3 Database Controleren
1. Klik in het linkermenu op **"tandarts_platform"** database
2. Controleer dat je de volgende tabellen ziet:
   - ✅ `users`
   - ✅ `dentist_profiles`
   - ✅ `appointments`
   - ✅ `treatment_history`
   - ✅ `reviews`
   - ✅ `contact_messages`
   - ✅ En andere tabellen...

3. Klik op **"users"** om te zien dat er standaard accounts zijn aangemaakt

> **💡 Alternatieve Methode (Handmatig):**
> Als import niet werkt:
> 1. Maak handmatig een database: klik op "Nieuw" → naam: `tandarts_platform`
> 2. Selecteer de database
> 3. Open het tabblad "SQL"
> 4. Kopieer de inhoud van `database/setup.sql`
> 5. Plak in het SQL-venster en klik "Go"

---

## Stap 4: Configuratie Controleren

### 4.1 Database Configuratie
1. Open het bestand: `config/database.php`
2. Controleer of de instellingen correct zijn:

```php
private $host = 'localhost';        // ✅ Moet 'localhost' zijn
private $db_name = 'tandarts_platform';  // ✅ Moet overeenkomen met database naam
private $username = 'root';         // ✅ Standaard XAMPP gebruikersnaam
private $password = '';             // ✅ Standaard XAMPP wachtwoord (leeg)
```

3. **Pas alleen aan als:**
   - Je een andere database naam gebruikt
   - Je MySQL een ander wachtwoord heeft ingesteld

### 4.2 Bestandsrechten (Optioneel)
Voor Windows is dit meestal niet nodig, maar als je fouten krijgt:
- Zorg dat de map `logs/` schrijfbaar is (voor e-mail logs)
- Zorg dat de map `assets/images/` schrijfbaar is (voor profielfoto uploads)

---

## Stap 5: Website Testen

### 5.1 Website Openen
1. Zorg dat **Apache** en **MySQL** actief zijn in XAMPP
2. Open je webbrowser
3. Ga naar een van deze adressen:
   - `http://localhost/Tandarts%20pdo/repo-BP_24A_groep-4/`
   - Of: `http://localhost/Tandarts pdo/repo-BP_24A_groep-4/`
   - Of gebruik de volledige pad: `C:\xampp\htdocs\Tandarts pdo\repo-BP_24A_groep-4\`

> **💡 Tip**: Als de URL met spaties niet werkt, gebruik dan `%20` in plaats van spaties, of hernoem de map zonder spaties.

### 5.2 Homepagina Controleren
Je zou nu moeten zien:
- ✅ Een mooie homepage met hero sectie
- ✅ Informatie over tandartsen
- ✅ Navigatiemenu werkt
- ✅ Geen database fouten

### 5.3 Inloggen Testen
1. Klik op **"Inloggen"** in het menu
2. Test met een demo account (zie hieronder)
3. ✅ Je zou succesvol moeten inloggen

### 5.4 Functionaliteiten Testen
Test de volgende functies:
- ✅ **Registratie**: Maak een nieuw patiënt account
- ✅ **Login**: Log in met verschillende account types
- ✅ **Dashboard**: Bekijk patiënt/tandarts dashboard
- ✅ **Afspraak maken**: Probeer een afspraak te boeken
- ✅ **Profiel bewerken**: Wijzig je profielgegevens

---

## Demo Accounts

Na het importeren van de database zijn er standaard accounts aangemaakt:

### Admin Account
- **Email**: `admin@tandarts.nl`
- **Wachtwoord**: `password`
- **Type**: Admin (volledige toegang)

### Tandarts Accounts
- **Email**: `dr.jansen@tandarts.nl`
- **Wachtwoord**: `password`
- **Type**: Tandarts

- **Email**: `dr.smit@tandarts.nl`
- **Wachtwoord**: `password`
- **Type**: Tandarts

### Patiënt Account
- Geen standaard patiënt account - **maak er een aan via registratie!**

> **🔒 Beveiliging**: Deze demo wachtwoorden zijn alleen voor ontwikkeling. Verander ze voor productie!

---

## Probleemoplossing

### Probleem 1: Apache start niet
**Oorzaak**: Poort 80 is al in gebruik (bijv. door Skype, IIS, of andere webserver)

**Oplossing**:
1. Stop de andere service die poort 80 gebruikt
2. Of wijzig Apache poort in XAMPP:
   - Klik op "Config" naast Apache → "httpd.conf"
   - Zoek naar `Listen 80`
   - Wijzig naar `Listen 8080`
   - Herstart Apache
   - Gebruik dan: `http://localhost:8080/...`

### Probleem 2: MySQL start niet
**Oorzaak**: Poort 3306 is al in gebruik

**Oplossing**:
1. Stop andere MySQL services
2. Of wijzig MySQL poort in XAMPP Control Panel → Config → my.ini
   - Wijzig `port=3306` naar `port=3307`
   - Update ook `config/database.php` met poort: `localhost;port=3307`

### Probleem 3: "Connection error" bij website
**Oorzaken**:
- MySQL is niet gestart
- Verkeerde database instellingen
- Database bestaat niet

**Oplossing**:
1. ✅ Controleer dat MySQL draait in XAMPP
2. ✅ Controleer `config/database.php` instellingen
3. ✅ Controleer in phpMyAdmin dat database `tandarts_platform` bestaat
4. ✅ Importeer `database/setup.sql` opnieuw

### Probleem 4: "404 Not Found" of pagina laadt niet
**Oorzaken**:
- Verkeerd pad naar project
- Apache is niet gestart

**Oplossing**:
1. ✅ Controleer dat Apache draait
2. ✅ Controleer dat bestanden in `C:\xampp\htdocs\` staan
3. ✅ Gebruik exact pad zoals het in de browser staat
4. ✅ Probeer: `http://localhost/phpinfo.php` (test of Apache werkt)

### Probleem 5: Afbeeldingen worden niet getoond
**Oorzaak**: Verkeerd pad naar afbeeldingen of ontbrekende bestanden

**Oplossing**:
1. Controleer dat map `assets/images/` bestaat
2. Controleer bestandspaden in code
3. Open browser Developer Tools (F12) → Network tab → zie welke afbeeldingen 404 geven

### Probleem 6: Database import mislukt
**Oorzaken**:
- SQL syntax fouten
- Database bestaat al met conflicterende data

**Oplossing**:
1. Verwijder eerst oude database in phpMyAdmin (voorzichtig!)
2. Maak nieuwe database: `tandarts_platform`
3. Selecteer database en import opnieuw
4. Of voer SQL handmatig uit in SQL tabblad

### Probleem 7: Login werkt niet
**Oorzaak**: Wachtwoord hash mismatch of database niet correct geïmporteerd

**Oplossing**:
1. ✅ Gebruik exact: `password` (kleine letters)
2. ✅ Controleer dat `users` tabel data heeft
3. ✅ Reset wachtwoord in database indien nodig

### Probleem 8: Session fouten
**Oorzaak**: Session map niet beschrijfbaar

**Oplossing**:
1. Check PHP session save path in `php.ini`
2. Zorg voor schrijfrechten op sessie map
3. In XAMPP: `C:\xampp\tmp\` moet bestaan en beschrijfbaar zijn

---

## Belangrijke Bestanden Overzicht

| Bestand | Beschrijving | Aanpasbaar? |
|---------|--------------|-------------|
| `config/database.php` | Database connectie instellingen | ✅ Ja (pas aan voor je omgeving) |
| `database/setup.sql` | Database structuur en initiële data | ⚠️ Alleen import, niet direct editen |
| `index.php` | Hoofdpagina | ✅ Ja (inhoud) |
| `login.php` | Inlogpagina | ✅ Ja |
| `register.php` | Registratiepagina | ✅ Ja |
| `dashboard.php` | Dashboard voor tandartsen/admin | ✅ Ja |
| `patient-dashboard.php` | Dashboard voor patiënten | ✅ Ja |

---

## Stap-voor-stap Checklist

Gebruik deze checklist om te controleren of alles correct is ingesteld:

### Installatie
- [ ] XAMPP is geïnstalleerd
- [ ] Apache is gestart (groen in XAMPP)
- [ ] MySQL is gestart (groen in XAMPP)
- [ ] Project bestanden staan in `C:\xampp\htdocs\`

### Database
- [ ] phpMyAdmin is bereikbaar (`http://localhost/phpmyadmin`)
- [ ] Database `tandarts_platform` bestaat
- [ ] Alle tabellen zijn aangemaakt (minimaal 8+ tabellen)
- [ ] Standaard accounts staan in `users` tabel

### Configuratie
- [ ] `config/database.php` heeft juiste instellingen
- [ ] Database naam klopt: `tandarts_platform`
- [ ] Gebruikersnaam: `root`
- [ ] Wachtwoord: `` (leeg) of aangepast

### Testen
- [ ] Homepage laadt zonder fouten (`index.php`)
- [ ] Geen PHP errors zichtbaar
- [ ] Inloggen werkt met demo account
- [ ] Dashboard laadt na inloggen
- [ ] Afspraak maken werkt (tenminste pagina laadt)
- [ ] Navigatie werkt op alle pagina's

### Functionaliteit
- [ ] Registratie werkt
- [ ] Login werkt voor patiënt/tandarts/admin
- [ ] Dashboard toont correcte informatie
- [ ] Profiel kan worden bewerkt
- [ ] Afspraken kunnen worden geboekt

---

## Tips & Best Practices

### 💡 Snelheid Tips
- Sluit XAMPP af wanneer je niet werkt aan het project
- Gebruik een snelle browser (Chrome/Edge)
- Leeg browser cache bij problemen (Ctrl+Shift+Delete)

### 💡 Ontwikkeling Tips
- Maak regelmatig backups van je database (export via phpMyAdmin)
- Gebruik versiebeheer (Git) voor je code
- Test altijd na wijzigingen aan database of configuratie
- Gebruik browser Developer Tools (F12) voor debugging

### 💡 Veiligheid Tips
- Verander demo wachtwoorden voor productie
- Zet error reporting uit in productie (`display_errors = Off`)
- Gebruik HTTPS in productie
- Maak regelmatig database backups

---

## Veelgestelde Vragen (FAQ)

**Q: Kan ik XAMPP gebruiken op Mac/Linux?**
A: Ja! Voor Mac gebruik MAMP of XAMPP voor Mac. Voor Linux gebruik LAMP stack.

**Q: Moet ik XAMPP altijd draaien houden?**
A: Alleen wanneer je aan het project werkt of test. Sluit het af als je klaar bent.

**Q: Kan ik de database naam veranderen?**
A: Ja, maar pas dan ook `config/database.php` aan én de database naam in `setup.sql`.

**Q: Hoe maak ik een backup van de database?**
A: In phpMyAdmin: Selecteer database → Tabblad "Export" → Klik "Go"

**Q: De website werkt lokaal, maar hoe deel ik het met anderen?**
A: Gebruik tools zoals ngrok, of zet het op een hosting server. XAMPP is alleen voor lokaal gebruik.

**Q: Waarom zie ik "Access Denied" errors?**
A: Controleer bestandsrechten en of Apache correct draait met juiste configuratie.

---

## Hulp & Support

### Als je vastloopt:
1. ✅ Lees deze handleiding opnieuw zorgvuldig
2. ✅ Controleer de Probleemoplossing sectie
3. ✅ Check browser console voor JavaScript errors (F12)
4. ✅ Check Apache error logs in `C:\xampp\apache\logs\error.log`
5. ✅ Check PHP errors in `C:\xampp\php\logs\php_error_log`

### Nuttige Links:
- [XAMPP Documentatie](https://www.apachefriends.org/docs/)
- [PHP Documentatie](https://www.php.net/docs.php)
- [MySQL Documentatie](https://dev.mysql.com/doc/)
- [phpMyAdmin Documentatie](https://www.phpmyadmin.net/docs/)

---

## Conclusie

Als je alle stappen hebt doorlopen, zou je website nu moeten werken! 🎉

**Samenvatting van wat je hebt gedaan:**
1. ✅ XAMPP geïnstalleerd en gestart
2. ✅ Project bestanden geplaatst
3. ✅ Database geïmporteerd
4. ✅ Configuratie gecontroleerd
5. ✅ Website getest

**Volgende stappen:**
- Verken alle functionaliteiten
- Pas de website aan naar jouw wensen
- Test met verschillende gebruikersaccounts
- Maak je eigen afspraken en test alles!

Veel succes met je project! 🦷✨

---

**Versie**: 1.0  
**Laatste update**: 2024  
**Gemaakt voor**: Beroepsproject Leerjaar 2 P5 - Online Tandarts Platform

