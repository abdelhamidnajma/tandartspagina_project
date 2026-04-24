# Use Cases - Online Tandarts Platform

## Document Informatie
- **Document**: Use Cases Specificatie
- **Versie**: 1.0
- **Datum**: November 2025
- **Auteur**: Development Team
- **Status**: Definitief

## Inhoudsopgave
1. [Inleiding](#inleiding)
2. [Actoren](#actoren)
3. [Use Case Overzicht](#use-case-overzicht)
4. [Gedetailleerde Use Cases](#gedetailleerde-use-cases)
5. [Use Case Diagrammen](#use-case-diagrammen)
6. [Alternatieve Scenario's](#alternatieve-scenarios)
7. [Uitzonderingen](#uitzonderingen)

## Inleiding
Dit document beschrijft alle use cases voor het Online Tandarts Platform. Een use case beschrijft een specifieke interactie tussen een actor (gebruiker) en het systeem om een bepaald doel te bereiken.

## Actoren

### Primaire Actoren
1. **Patiënt**: Personen die tandheelkundige zorg zoeken
2. **Tandarts**: Geregistreerde tandartsen die zorg verlenen
3. **Administrator**: Systeembeheerders

### Secundaire Actoren
1. **E-mail Systeem**: Voor het versturen van notificaties
2. **Database**: Voor het opslaan van gegevens
3. **Externe Kalender**: Voor toekomstige integraties

## Use Case Overzicht

| Use Case ID | Use Case Naam | Actor | Prioriteit | Status |
|-------------|---------------|-------|------------|--------|
| UC-001 | Gebruiker Registreren | Patiënt/Tandarts | Hoog | ✅ |
| UC-002 | Gebruiker Inloggen | Patiënt/Tandarts | Hoog | ✅ |
| UC-003 | Wachtwoord Resetten | Patiënt/Tandarts | Hoog | ✅ |
| UC-004 | Afspraak Maken | Patiënt | Hoog | ✅ |
| UC-005 | Afspraak Bevestigen | Tandarts | Hoog | ✅ |
| UC-006 | Afspraak Annuleren | Patiënt/Tandarts | Hoog | ✅ |
| UC-007 | Afspraak Wijzigen | Patiënt/Tandarts | Medium | ✅ |
| UC-008 | Afspraken Bekijken | Patiënt/Tandarts | Hoog | ✅ |
| UC-009 | Patiëntendossier Bekijken | Patiënt/Tandarts | Hoog | ✅ |
| UC-010 | Patiëntendossier Bijwerken | Patiënt/Tandarts | Medium | ✅ |
| UC-011 | Behandeling Toevoegen | Tandarts | Medium | ✅ |
| UC-012 | Behandelingsgeschiedenis Bekijken | Patiënt/Tandarts | Medium | ✅ |
| UC-013 | Review Plaatsen | Patiënt | Medium | ✅ |
| UC-014 | Reviews Bekijken | Patiënt/Tandarts | Medium | ✅ |
| UC-015 | Dashboard Bekijken | Patiënt/Tandarts | Hoog | ✅ |
| UC-016 | Profiel Beheren | Patiënt/Tandarts | Medium | ✅ |
| UC-017 | Beschikbaarheid Instellen | Tandarts | Medium | 🔄 |
| UC-018 | Gebruikers Beheren | Administrator | Laag | 🔄 |

## Gedetailleerde Use Cases

### UC-001: Gebruiker Registreren
**Actor**: Patiënt, Tandarts  
**Prioriteit**: Hoog  
**Trigger**: Nieuwe gebruiker wil account aanmaken

#### Pre-condities
- Gebruiker heeft toegang tot het platform
- E-mailadres is beschikbaar

#### Hoofdscenario
1. Gebruiker navigeert naar registratiepagina
2. Systeem toont registratieformulier
3. Gebruiker vult persoonlijke gegevens in:
   - Voornaam en achternaam
   - E-mailadres
   - Wachtwoord
   - Telefoonnummer
   - Geboortedatum
4. Gebruiker selecteert rol (Patiënt of Tandarts)
5. Gebruiker klikt op "Registreren"
6. Systeem valideert ingevoerde gegevens
7. Systeem controleert of e-mailadres uniek is
8. Systeem heeft account aan
9. Systeem stuurt bevestigingsmail
10. Systeem toont succesbericht

#### Post-condities
- Nieuwe gebruiker is geregistreerd
- Account is inactief tot e-mail bevestiging
- Bevestigingsmail is verstuurd

#### Alternatieve Scenario's
- **A1**: E-mailadres bestaat al
  - Systeem toont foutmelding
  - Gebruiker kan ander e-mailadres invoeren
- **A2**: Validatie mislukt
  - Systeem toont specifieke foutmeldingen
  - Gebruiker corrigeert gegevens

### UC-002: Gebruiker Inloggen
**Actor**: Patiënt, Tandarts, Administrator  
**Prioriteit**: Hoog  
**Trigger**: Gebruiker wil toegang tot het platform

#### Pre-condities
- Gebruiker heeft een actief account
- Gebruiker heeft geldige inloggegevens

#### Hoofdscenario
1. Gebruiker navigeert naar loginpagina
2. Systeem toont loginformulier
3. Gebruiker voert e-mailadres in
4. Gebruiker voert wachtwoord in
5. Gebruiker klikt op "Inloggen"
6. Systeem valideert inloggegevens
7. Systeem controleert account status
8. Systeem start sessie
9. Systeem redirect naar dashboard
10. Systeem logt login activiteit

#### Post-condities
- Gebruiker is ingelogd
- Sessie is actief
- Dashboard is beschikbaar

#### Alternatieve Scenario's
- **A1**: Onjuiste inloggegevens
  - Systeem toont foutmelding
  - Gebruiker kan opnieuw proberen
- **A2**: Account is gedeactiveerd
  - Systeem toont account status bericht
  - Gebruiker kan contact opnemen met support

### UC-004: Afspraak Maken
**Actor**: Patiënt  
**Prioriteit**: Hoog  
**Trigger**: Patiënt wil een afspraak maken

#### Pre-condities
- Patiënt is ingelogd
- Patiënt heeft een actief account

#### Hoofdscenario
1. Patiënt navigeert naar afspraakplanning
2. Systeem toont lijst van beschikbare tandartsen
3. Patiënt selecteert gewenste tandarts
4. Systeem toont beschikbare datums
5. Patiënt selecteert gewenste datum
6. Systeem toont beschikbare tijdslots
7. Patiënt selecteert gewenste tijd
8. Patiënt selecteert behandelingstype
9. Patiënt voegt beschrijving toe (optioneel)
10. Patiënt klikt op "Afspraak Maken"
11. Systeem valideert beschikbaarheid
12. Systeem maakt afspraak aan
13. Systeem stuurt bevestigingsmail naar patiënt
14. Systeem stuurt notificatie naar tandarts
15. Systeem toont bevestigingspagina

#### Post-condities
- Afspraak is aangemaakt
- Status is "scheduled"
- Beide partijen zijn geïnformeerd

#### Alternatieve Scenario's
- **A1**: Tijdslot niet meer beschikbaar
  - Systeem toont foutmelding
  - Patiënt kan ander tijdslot kiezen
- **A2**: Minimum vooruitboeking niet gehaald
  - Systeem toont waarschuwing
  - Patiënt kan andere datum kiezen

### UC-005: Afspraak Bevestigen
**Actor**: Tandarts  
**Prioriteit**: Hoog  
**Trigger**: Tandarts wil afspraak bevestigen

#### Pre-condities
- Tandarts is ingelogd
- Afspraak heeft status "scheduled"

#### Hoofdscenario
1. Tandarts bekijkt dashboard
2. Systeem toont lijst van nieuwe afspraken
3. Tandarts selecteert afspraak
4. Tandarts bekijkt afspraakdetails
5. Tandarts klikt op "Bevestigen"
6. Systeem vraagt om bevestiging
7. Tandarts bevestigt actie
8. Systeem update afspraak status naar "confirmed"
9. Systeem stuurt bevestigingsmail naar patiënt
10. Systeem toont succesbericht

#### Post-condities
- Afspraak status is "confirmed"
- Patiënt is geïnformeerd
- Afspraak verschijnt in bevestigde lijst

### UC-006: Afspraak Annuleren
**Actor**: Patiënt, Tandarts  
**Prioriteit**: Hoog  
**Trigger**: Gebruiker wil afspraak annuleren

#### Pre-condities
- Gebruiker is ingelogd
- Afspraak bestaat en is niet voltooid

#### Hoofdscenario
1. Gebruiker bekijkt afsprakenlijst
2. Gebruiker selecteert afspraak om te annuleren
3. Gebruiker klikt op "Annuleren"
4. Systeem vraagt om bevestiging
5. Gebruiker bevestigt annulering
6. Systeem vraagt om reden (optioneel)
7. Gebruiker voert reden in
8. Systeem update afspraak status naar "cancelled"
9. Systeem stuurt annuleringsmail naar andere partij
10. Systeem toont bevestigingsbericht

#### Post-condities
- Afspraak status is "cancelled"
- Andere partij is geïnformeerd
- Tijdslot wordt weer beschikbaar

### UC-009: Patiëntendossier Bekijken
**Actor**: Patiënt, Tandarts  
**Prioriteit**: Hoog  
**Trigger**: Gebruiker wil patiëntgegevens bekijken

#### Pre-condities
- Gebruiker is ingelogd
- Patiëntendossier bestaat

#### Hoofdscenario
1. Gebruiker navigeert naar patiëntendossier
2. Systeem controleert toegangsrechten
3. Systeem haalt patiëntgegevens op
4. Systeem toont persoonlijke gegevens
5. Systeem toont medische geschiedenis
6. Systeem toont verzekeringsgegevens
7. Systeem toont contactinformatie
8. Gebruiker kan gegevens bekijken

#### Post-condities
- Patiëntgegevens zijn zichtbaar
- Toegangslog is bijgehouden

#### Alternatieve Scenario's
- **A1**: Geen toegangsrechten
  - Systeem toont toegang geweigerd bericht
  - Gebruiker wordt geredirect naar dashboard

### UC-011: Behandeling Toevoegen
**Actor**: Tandarts  
**Prioriteit**: Medium  
**Trigger**: Tandarts wil behandeling documenteren

#### Pre-condities
- Tandarts is ingelogd
- Afspraak is voltooid

#### Hoofdscenario
1. Tandarts navigeert naar behandeling toevoegen
2. Systeem toont lijst van voltooide afspraken
3. Tandarts selecteert relevante afspraak
4. Systeem toont behandelingformulier
5. Tandarts voert behandelingdetails in:
   - Behandelingstype
   - Beschrijving
   - Kosten
   - Notities
6. Tandarts klikt op "Opslaan"
7. Systeem valideert ingevoerde gegevens
8. Systeem slaat behandeling op
9. Systeem update patiëntendossier
10. Systeem toont bevestigingsbericht

#### Post-condities
- Behandeling is gedocumenteerd
- Patiëntendossier is bijgewerkt
- Kosten zijn geregistreerd

### UC-013: Review Plaatsen
**Actor**: Patiënt  
**Prioriteit**: Medium  
**Trigger**: Patiënt wil tandarts beoordelen

#### Pre-condities
- Patiënt is ingelogd
- Afspraak is voltooid
- Patiënt heeft nog geen review geplaatst

#### Hoofdscenario
1. Patiënt navigeert naar review sectie
2. Systeem toont lijst van voltooide afspraken
3. Patiënt selecteert afspraak voor review
4. Systeem toont reviewformulier
5. Patiënt geeft rating (1-5 sterren)
6. Patiënt voert commentaar in (optioneel)
7. Patiënt kiest anonieme review (optioneel)
8. Patiënt klikt op "Review Plaatsen"
9. Systeem valideert review
10. Systeem slaat review op
11. Systeem update tandarts rating
12. Systeem toont bevestigingsbericht

#### Post-condities
- Review is geplaatst
- Tandarts rating is bijgewerkt
- Review is zichtbaar voor andere patiënten

## Use Case Diagrammen

### Hoofd Use Case Diagram
```
                    Online Tandarts Platform
                           │
        ┌──────────────────┼──────────────────┐
        │                  │                  │
   ┌────▼────┐        ┌────▼────┐        ┌────▼────┐
   │ Patiënt │        │Tandarts│        │   Admin │
   └────┬────┘        └────┬────┘        └────┬────┘
        │                  │                  │
        │                  │                  │
   ┌────▼──────────────────▼──────────────────▼────┐
   │                                               │
   │  ┌─────────────────────────────────────────┐ │
   │  │           Use Cases                     │ │
   │  │                                         │ │
   │  │ • Registreren                           │ │
   │  │ • Inloggen                              │ │
   │  │ • Afspraak Maken                        │ │
   │  │ • Afspraak Bekijken                     │ │
   │  │ • Afspraak Annuleren                    │ │
   │  │ • Patiëntendossier                      │ │
   │  │ • Review Plaatsen                       │ │
   │  │ • Dashboard                             │ │
   │  └─────────────────────────────────────────┘ │
   └───────────────────────────────────────────────┘
```

### Patiënt Use Cases
```
Patiënt
  │
  ├── Registreren
  ├── Inloggen
  ├── Afspraak Maken
  ├── Afspraak Bekijken
  ├── Afspraak Annuleren
  ├── Afspraak Wijzigen
  ├── Patiëntendossier Bekijken
  ├── Patiëntendossier Bijwerken
  ├── Behandelingsgeschiedenis Bekijken
  ├── Review Plaatsen
  ├── Reviews Bekijken
  ├── Dashboard Bekijken
  └── Profiel Beheren
```

### Tandarts Use Cases
```
Tandarts
  │
  ├── Registreren
  ├── Inloggen
  ├── Afspraak Bevestigen
  ├── Afspraak Annuleren
  ├── Afspraak Wijzigen
  ├── Afspraken Bekijken
  ├── Patiëntendossier Bekijken
  ├── Patiëntendossier Bijwerken
  ├── Behandeling Toevoegen
  ├── Behandelingsgeschiedenis Bekijken
  ├── Reviews Bekijken
  ├── Dashboard Bekijken
  ├── Profiel Beheren
  └── Beschikbaarheid Instellen
```

## Alternatieve Scenario's

### Algemene Alternatieve Scenario's
1. **Netwerkfout**: Systeem toont foutmelding en gebruiker kan opnieuw proberen
2. **Sessie verlopen**: Gebruiker wordt geredirect naar loginpagina
3. **Ongeldige invoer**: Systeem toont validatiefouten
4. **Systeem onderhoud**: Systeem toont onderhoudsbericht

### Specifieke Alternatieve Scenario's
1. **Dubbele afspraak**: Systeem voorkomt overlapping van tijdslots
2. **Verlopen afspraak**: Systeem markeert afspraken als verlopen
3. **Geen beschikbaarheid**: Systeem toont alternatieve tijdslots
4. **Account gedeactiveerd**: Systeem blokkeert toegang

## Uitzonderingen

### Technische Uitzonderingen
1. **Database fout**: Systeem toont algemene foutmelding
2. **E-mail fout**: Systeem logt fout en probeert opnieuw
3. **Memory overflow**: Systeem optimaliseert queries
4. **Timeout**: Systeem verlengt sessie of vraagt opnieuw inloggen

### Business Uitzonderingen
1. **Geen beschikbare tijdslots**: Systeem suggereert alternatieve datums
2. **Minimum vooruitboeking**: Systeem waarschuwt gebruiker
3. **Maximum afspraken**: Systeem beperkt aantal afspraken per dag
4. **Verlopen afspraak**: Systeem voorkomt wijzigingen

## Conclusie
Deze use case specificatie beschrijft alle interacties tussen gebruikers en het Online Tandarts Platform. Elke use case is gedetailleerd uitgewerkt met pre-condities, hoofdscenario's, alternatieve scenario's en post-condities. Dit vormt de basis voor de implementatie en testing van het systeem.
