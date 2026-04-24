# API Documentatie - Online Tandarts Platform

## Document Informatie
- **Document**: API Documentatie
- **Versie**: 1.0
- **Datum**: November 2025
- **Auteur**: Development Team
- **Status**: Definitief

## Inhoudsopgave
1. [Inleiding](#inleiding)
2. [API Overzicht](#api-overzicht)
3. [Authenticatie](#authenticatie)
4. [Response Format](#response-format)
5. [Error Handling](#error-handling)
6. [Endpoints](#endpoints)
7. [Data Modellen](#data-modellen)
8. [Rate Limiting](#rate-limiting)
9. [Voorbeelden](#voorbeelden)

## Inleiding
Deze documentatie beschrijft de RESTful API van het Online Tandarts Platform. De API maakt het mogelijk om programmatisch toegang te krijgen tot alle functionaliteiten van het platform.

## API Overzicht

### Base URL
```
https://api.tandarts-platform.nl/v1
```

### Ondersteunde HTTP Methoden
- `GET`: Data ophalen
- `POST`: Nieuwe data aanmaken
- `PUT`: Bestaande data bijwerken
- `DELETE`: Data verwijderen
- `PATCH`: Gedeeltelijke updates

### Content Types
- **Request**: `application/json`
- **Response**: `application/json`

### API Versie
Alle endpoints gebruiken versie 1 van de API (`/v1`).

## Authenticatie

### API Key Authenticatie
```http
Authorization: Bearer YOUR_API_TOKEN
```

### Session Authenticatie
```http
Cookie: PHPSESSID=your_session_id
```

### Login Endpoint
```http
POST /api/auth/login
Content-Type: application/json

{
    "email": "user@example.com",
    "password": "password123"
}
```

**Response**:
```json
{
    "success": true,
    "data": {
        "user": {
            "id": 1,
            "email": "user@example.com",
            "first_name": "John",
            "last_name": "Doe",
            "user_type": "patient"
        },
        "token": "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9..."
    },
    "message": "Login successful"
}
```

## Response Format

### Success Response
```json
{
    "success": true,
    "data": {
        // Response data hier
    },
    "message": "Operation completed successfully",
    "timestamp": "2025-11-09T22:18:00Z"
}
```

### Error Response
```json
{
    "success": false,
    "error": {
        "code": "VALIDATION_ERROR",
        "message": "Invalid input data",
        "details": {
            "email": "Invalid email format",
            "password": "Password too short"
        }
    },
    "timestamp": "2025-11-09T22:18:00Z"
}
```

## Error Handling

### HTTP Status Codes
| Code | Beschrijving |
|------|-------------|
| 200 | OK - Request succesvol |
| 201 | Created - Resource aangemaakt |
| 400 | Bad Request - Ongeldige input |
| 401 | Unauthorized - Niet geauthenticeerd |
| 403 | Forbidden - Geen toegang |
| 404 | Not Found - Resource niet gevonden |
| 422 | Unprocessable Entity - Validatie fout |
| 500 | Internal Server Error - Server fout |

### Error Codes
| Code | Beschrijving |
|------|-------------|
| `VALIDATION_ERROR` | Input validatie gefaald |
| `AUTHENTICATION_ERROR` | Authenticatie gefaald |
| `AUTHORIZATION_ERROR` | Geen toegang tot resource |
| `NOT_FOUND` | Resource niet gevonden |
| `DUPLICATE_ERROR` | Resource bestaat al |
| `SERVER_ERROR` | Interne server fout |

## Endpoints

### Authentication Endpoints

#### POST /api/auth/login
**Beschrijving**: Gebruiker inloggen

**Request Body**:
```json
{
    "email": "user@example.com",
    "password": "password123"
}
```

**Response**:
```json
{
    "success": true,
    "data": {
        "user": {
            "id": 1,
            "email": "user@example.com",
            "first_name": "John",
            "last_name": "Doe",
            "user_type": "patient",
            "is_active": true
        },
        "token": "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9..."
    }
}
```

#### POST /api/auth/register
**Beschrijving**: Nieuwe gebruiker registreren

**Request Body**:
```json
{
    "email": "newuser@example.com",
    "password": "password123",
    "first_name": "Jane",
    "last_name": "Smith",
    "phone": "0123456789",
    "user_type": "patient"
}
```

**Response**:
```json
{
    "success": true,
    "data": {
        "user": {
            "id": 2,
            "email": "newuser@example.com",
            "first_name": "Jane",
            "last_name": "Smith",
            "user_type": "patient"
        }
    },
    "message": "User registered successfully"
}
```

#### POST /api/auth/logout
**Beschrijving**: Gebruiker uitloggen

**Response**:
```json
{
    "success": true,
    "message": "Logged out successfully"
}
```

### Appointment Endpoints

#### GET /api/appointments
**Beschrijving**: Lijst van afspraken ophalen

**Query Parameters**:
- `status`: Filter op status (scheduled, confirmed, completed, cancelled)
- `date`: Filter op datum (YYYY-MM-DD)
- `dentist_id`: Filter op tandarts
- `patient_id`: Filter op patiënt
- `limit`: Aantal resultaten (default: 20)
- `offset`: Pagina offset (default: 0)

**Response**:
```json
{
    "success": true,
    "data": {
        "appointments": [
            {
                "id": 1,
                "patient_id": 1,
                "dentist_id": 2,
                "appointment_date": "2025-11-15",
                "appointment_time": "10:00:00",
                "duration_minutes": 30,
                "treatment_type": "Controle",
                "description": "Reguliere controle",
                "status": "scheduled",
                "created_at": "2025-11-09T22:18:00Z",
                "patient": {
                    "first_name": "John",
                    "last_name": "Doe",
                    "phone": "0123456789"
                },
                "dentist": {
                    "first_name": "Dr. Jane",
                    "last_name": "Smith",
                    "specialization": "Algemene tandheelkunde"
                }
            }
        ],
        "pagination": {
            "total": 25,
            "limit": 20,
            "offset": 0,
            "has_more": true
        }
    }
}
```

#### POST /api/appointments
**Beschrijving**: Nieuwe afspraak aanmaken

**Request Body**:
```json
{
    "patient_id": 1,
    "dentist_id": 2,
    "appointment_date": "2025-11-15",
    "appointment_time": "10:00:00",
    "duration_minutes": 30,
    "treatment_type": "Controle",
    "description": "Reguliere controle"
}
```

**Response**:
```json
{
    "success": true,
    "data": {
        "appointment": {
            "id": 1,
            "patient_id": 1,
            "dentist_id": 2,
            "appointment_date": "2025-11-15",
            "appointment_time": "10:00:00",
            "duration_minutes": 30,
            "treatment_type": "Controle",
            "description": "Reguliere controle",
            "status": "scheduled",
            "created_at": "2025-11-09T22:18:00Z"
        }
    },
    "message": "Appointment created successfully"
}
```

#### GET /api/appointments/{id}
**Beschrijving**: Specifieke afspraak ophalen

**Response**:
```json
{
    "success": true,
    "data": {
        "appointment": {
            "id": 1,
            "patient_id": 1,
            "dentist_id": 2,
            "appointment_date": "2025-11-15",
            "appointment_time": "10:00:00",
            "duration_minutes": 30,
            "treatment_type": "Controle",
            "description": "Reguliere controle",
            "status": "scheduled",
            "notes": "Patiënt heeft angst voor behandeling",
            "created_at": "2025-11-09T22:18:00Z",
            "updated_at": "2025-11-09T22:18:00Z"
        }
    }
}
```

#### PUT /api/appointments/{id}
**Beschrijving**: Afspraak bijwerken

**Request Body**:
```json
{
    "appointment_date": "2025-11-16",
    "appointment_time": "11:00:00",
    "treatment_type": "Vulling",
    "description": "Vulling kies 14"
}
```

#### DELETE /api/appointments/{id}
**Beschrijving**: Afspraak verwijderen

**Response**:
```json
{
    "success": true,
    "message": "Appointment deleted successfully"
}
```

#### POST /api/appointments/{id}/confirm
**Beschrijving**: Afspraak bevestigen

**Response**:
```json
{
    "success": true,
    "data": {
        "appointment": {
            "id": 1,
            "status": "confirmed",
            "updated_at": "2025-11-09T22:18:00Z"
        }
    },
    "message": "Appointment confirmed successfully"
}
```

#### POST /api/appointments/{id}/cancel
**Beschrijving**: Afspraak annuleren

**Request Body**:
```json
{
    "reason": "Patiënt heeft andere verplichtingen"
}
```

**Response**:
```json
{
    "success": true,
    "data": {
        "appointment": {
            "id": 1,
            "status": "cancelled",
            "updated_at": "2025-11-09T22:18:00Z"
        }
    },
    "message": "Appointment cancelled successfully"
}
```

### Patient Endpoints

#### GET /api/patients
**Beschrijving**: Lijst van patiënten ophalen

**Query Parameters**:
- `search`: Zoekterm voor naam of e-mail
- `limit`: Aantal resultaten
- `offset`: Pagina offset

**Response**:
```json
{
    "success": true,
    "data": {
        "patients": [
            {
                "id": 1,
                "first_name": "John",
                "last_name": "Doe",
                "email": "john@example.com",
                "phone": "0123456789",
                "is_active": true,
                "total_appointments": 5,
                "last_appointment": "2025-11-01"
            }
        ]
    }
}
```

#### GET /api/patients/{id}
**Beschrijving**: Specifieke patiënt ophalen

**Response**:
```json
{
    "success": true,
    "data": {
        "patient": {
            "id": 1,
            "first_name": "John",
            "last_name": "Doe",
            "email": "john@example.com",
            "phone": "0123456789",
            "address": "Hoofdstraat 123",
            "city": "Amsterdam",
            "postal_code": "1234AB",
            "date_of_birth": "1990-01-01",
            "insurance_number": "123456789",
            "is_active": true,
            "created_at": "2025-11-01T10:00:00Z"
        }
    }
}
```

#### PUT /api/patients/{id}
**Beschrijving**: Patiëntgegevens bijwerken

**Request Body**:
```json
{
    "phone": "0987654321",
    "address": "Nieuwstraat 456",
    "city": "Utrecht"
}
```

### Treatment Endpoints

#### GET /api/treatments
**Beschrijving**: Lijst van behandelingen ophalen

**Query Parameters**:
- `patient_id`: Filter op patiënt
- `dentist_id`: Filter op tandarts
- `date_from`: Startdatum filter
- `date_to`: Einddatum filter

**Response**:
```json
{
    "success": true,
    "data": {
        "treatments": [
            {
                "id": 1,
                "patient_id": 1,
                "dentist_id": 2,
                "appointment_id": 1,
                "treatment_name": "Vulling",
                "treatment_date": "2025-11-01",
                "description": "Vulling kies 14 met composiet",
                "cost": 150.00,
                "notes": "Patiënt reageerde goed op behandeling",
                "created_at": "2025-11-01T10:00:00Z"
            }
        ]
    }
}
```

#### POST /api/treatments
**Beschrijving**: Nieuwe behandeling toevoegen

**Request Body**:
```json
{
    "patient_id": 1,
    "dentist_id": 2,
    "appointment_id": 1,
    "treatment_name": "Vulling",
    "treatment_date": "2025-11-01",
    "description": "Vulling kies 14 met composiet",
    "cost": 150.00,
    "notes": "Patiënt reageerde goed op behandeling"
}
```

### Review Endpoints

#### GET /api/reviews
**Beschrijving**: Lijst van reviews ophalen

**Query Parameters**:
- `dentist_id`: Filter op tandarts
- `rating`: Filter op beoordeling (1-5)

**Response**:
```json
{
    "success": true,
    "data": {
        "reviews": [
            {
                "id": 1,
                "patient_id": 1,
                "dentist_id": 2,
                "appointment_id": 1,
                "rating": 5,
                "comment": "Uitstekende behandeling, zeer professioneel",
                "is_anonymous": false,
                "created_at": "2025-11-01T10:00:00Z",
                "patient": {
                    "first_name": "John",
                    "last_name": "Doe"
                }
            }
        ]
    }
}
```

#### POST /api/reviews
**Beschrijving**: Nieuwe review plaatsen

**Request Body**:
```json
{
    "patient_id": 1,
    "dentist_id": 2,
    "appointment_id": 1,
    "rating": 5,
    "comment": "Uitstekende behandeling, zeer professioneel",
    "is_anonymous": false
}
```

## Data Modellen

### User Model
```json
{
    "id": 1,
    "email": "user@example.com",
    "first_name": "John",
    "last_name": "Doe",
    "phone": "0123456789",
    "address": "Hoofdstraat 123",
    "city": "Amsterdam",
    "postal_code": "1234AB",
    "date_of_birth": "1990-01-01",
    "insurance_number": "123456789",
    "user_type": "patient",
    "is_active": true,
    "created_at": "2025-11-01T10:00:00Z",
    "updated_at": "2025-11-01T10:00:00Z"
}
```

### Appointment Model
```json
{
    "id": 1,
    "patient_id": 1,
    "dentist_id": 2,
    "appointment_date": "2025-11-15",
    "appointment_time": "10:00:00",
    "duration_minutes": 30,
    "treatment_type": "Controle",
    "description": "Reguliere controle",
    "status": "scheduled",
    "notes": "Patiënt heeft angst voor behandeling",
    "created_at": "2025-11-09T22:18:00Z",
    "updated_at": "2025-11-09T22:18:00Z"
}
```

### Treatment Model
```json
{
    "id": 1,
    "patient_id": 1,
    "dentist_id": 2,
    "appointment_id": 1,
    "treatment_name": "Vulling",
    "treatment_date": "2025-11-01",
    "description": "Vulling kies 14 met composiet",
    "cost": 150.00,
    "notes": "Patiënt reageerde goed op behandeling",
    "created_at": "2025-11-01T10:00:00Z"
}
```

## Rate Limiting

### Limieten
- **Authenticated users**: 1000 requests per uur
- **Unauthenticated users**: 100 requests per uur
- **Burst limit**: 50 requests per minuut

### Headers
```http
X-RateLimit-Limit: 1000
X-RateLimit-Remaining: 999
X-RateLimit-Reset: 1640995200
```

### Rate Limit Exceeded Response
```json
{
    "success": false,
    "error": {
        "code": "RATE_LIMIT_EXCEEDED",
        "message": "Rate limit exceeded. Try again later."
    }
}
```

## Voorbeelden

### JavaScript Fetch API
```javascript
// Login
const loginResponse = await fetch('/api/auth/login', {
    method: 'POST',
    headers: {
        'Content-Type': 'application/json',
    },
    body: JSON.stringify({
        email: 'user@example.com',
        password: 'password123'
    })
});

const loginData = await loginResponse.json();

// Get appointments
const appointmentsResponse = await fetch('/api/appointments', {
    headers: {
        'Authorization': `Bearer ${loginData.data.token}`
    }
});

const appointmentsData = await appointmentsResponse.json();
```

### PHP cURL
```php
// Login
$loginData = [
    'email' => 'user@example.com',
    'password' => 'password123'
];

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, 'https://api.tandarts-platform.nl/v1/api/auth/login');
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($loginData));
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json'
]);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

$response = curl_exec($ch);
$loginResult = json_decode($response, true);
curl_close($ch);

// Get appointments
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, 'https://api.tandarts-platform.nl/v1/api/appointments');
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Authorization: Bearer ' . $loginResult['data']['token']
]);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

$response = curl_exec($ch);
$appointmentsResult = json_decode($response, true);
curl_close($ch);
```

### Python Requests
```python
import requests

# Login
login_data = {
    'email': 'user@example.com',
    'password': 'password123'
}

response = requests.post(
    'https://api.tandarts-platform.nl/v1/api/auth/login',
    json=login_data
)

login_result = response.json()
token = login_result['data']['token']

# Get appointments
headers = {
    'Authorization': f'Bearer {token}'
}

response = requests.get(
    'https://api.tandarts-platform.nl/v1/api/appointments',
    headers=headers
)

appointments_result = response.json()
```

## Conclusie
Deze API documentatie biedt een complete referentie voor ontwikkelaars die willen integreren met het Online Tandarts Platform. De API is ontworpen volgens RESTful principes en biedt consistente response formats en error handling.
