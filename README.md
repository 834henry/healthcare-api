# Healthcare API

A RESTful API built with Laravel for managing healthcare operations including patient records, medical records, appointments, and user authentication.

## Table of Contents

-   [Overview](#overview)
-   [Features](#features)
-   [Technology Stack](#technology-stack)
-   [Project Structure](#project-structure)
-   [Installation](#installation)
-   [Database Setup](#database-setup)
-   [API Endpoints](#api-endpoints)
-   [Testing](#testing)
-   [Contributing](#contributing)
-   [License](#license)

## Overview

This Healthcare API provides a robust backend solution for healthcare management systems. It enables secure management of patient information, medical records, appointments, and user authentication with role-based access control.

## Features

-   **User Authentication & Authorization**

    -   Secure login and registration
    -   Role-based access control (Admin, Doctor, Patient)
    -   JWT token-based authentication

-   **Patient Management**

    -   Create, read, update, and delete patient records
    -   Patient demographics and contact information
    -   Medical history tracking

-   **Medical Records**

    -   Comprehensive medical record management
    -   Diagnosis and treatment notes
    -   Secure access controls

-   **Appointment System**

    -   Schedule and manage appointments
    -   Appointment status tracking
    -   Doctor-patient appointment coordination

-   **Personal Account Management**
    -   User profile management
    -   Password reset functionality
    -   Account verification

## Technology Stack

-   **Framework:** Laravel (PHP)
-   **Database:** MySQL/SQLite
-   **Authentication:** Laravel Sanctum/Passport
-   **Testing:** PHPUnit
-   **API Documentation:** OpenAPI/Swagger (optional)

## Project Structure

```
healthcare-api/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   └── Models/
│       ├── User.php
│       └── Patient.php
├── bootstrap/
├── config/
├── database/
│   ├── factories/
│   │   ├── PatientFactory.php
│   │   └── UserFactory.php
│   ├── migrations/
│   │   ├── create_users_table.php
│   │   ├── create_patients_table.php
│   │   ├── create_medical_records_table.php
│   │   ├── create_appointments_table.php
│   │   └── create_personal_accounts_table.php
│   └── seeders/
├── routes/
│   └── api.php
├── tests/
│   ├── Feature/
│   │   ├── AuthTest.php
│   │   └── PatientApiTest.php
│   └── Unit/
└── .env.example
```

## Installation

### Prerequisites

-   PHP >= 8.1
-   Composer
-   MySQL/MariaDB or SQLite
-   Git

### Setup Instructions

1. **Clone the repository**

    ```bash
    git clone https://github.com/yourusername/healthcare-api.git
    cd healthcare-api
    ```

2. **Install dependencies**

    ```bash
    composer install
    ```

3. **Environment configuration**

    ```bash
    cp .env.example .env
    php artisan key:generate
    ```

4. **Configure database**

    Edit `.env` file with your database credentials:

    ```env
    DB_CONNECTION=mysql
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE=healthcare_api
    DB_USERNAME=your_username
    DB_PASSWORD=your_password
    ```

5. **Run migrations**

    ```bash
    php artisan migrate
    ```

6. **Seed the database (optional)**

    ```bash
    php artisan db:seed
    ```

7. **Start the development server**

    ```bash
    php artisan serve
    ```

    The API will be available at `http://localhost:8000`

## Database Setup

### Available Migrations

The project includes the following database migrations:

-   `create_users_table` - User authentication and management
-   `create_cache_table` - Application caching
-   `create_jobs_table` - Queue job management
-   `create_personal_accounts_table` - User personal account information
-   `create_patients_table` - Patient demographic data
-   `create_medical_records_table` - Patient medical history
-   `create_appointments_table` - Appointment scheduling
-   `add_role_to_users_table` - Role-based access control

### Factory Classes

The project uses Laravel factories for testing and seeding:

-   **UserFactory** - Generates test user data
-   **PatientFactory** - Generates test patient records with realistic healthcare data including:
    -   Unique patient IDs (UUID)
    -   Patient names, DOB (18+ years), gender
    -   Contact information (phone, email)
    -   Medical information (diagnosis, notes)
    -   Associated doctor assignments

## API Endpoints

### Authentication

```http
POST   /api/register          # Register new user
POST   /api/login             # User login
POST   /api/logout            # User logout
POST   /api/password/reset    # Password reset request
```

### Patients

```http
GET    /api/patients          # List all patients
GET    /api/patients/{id}     # Get specific patient
POST   /api/patients          # Create new patient
PUT    /api/patients/{id}     # Update patient
DELETE /api/patients/{id}     # Delete patient
```

### Medical Records

```http
GET    /api/medical-records             # List all records
GET    /api/medical-records/{id}        # Get specific record
POST   /api/medical-records             # Create new record
PUT    /api/medical-records/{id}        # Update record
DELETE /api/medical-records/{id}        # Delete record
```

### Appointments

```http
GET    /api/appointments                # List all appointments
GET    /api/appointments/{id}           # Get specific appointment
POST   /api/appointments                # Create new appointment
PUT    /api/appointments/{id}           # Update appointment
DELETE /api/appointments/{id}           # Delete appointment
```

### Request Example

**Creating a Patient:**

```bash
curl -X POST http://localhost:8000/api/patients \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer {your_token}" \
  -d '{
    "name": "John Doe",
    "dob": "1985-06-15",
    "gender": "male",
    "phone": "+1234567890",
    "email": "john.doe@example.com",
    "diagnosis": "Routine checkup",
    "notes": "No known allergies"
  }'
```

**Response:**

```json
{
    "success": true,
    "data": {
        "id": "550e8400-e29b-41d4-a716-446655440000",
        "name": "John Doe",
        "dob": "1985-06-15",
        "gender": "male",
        "phone": "+1234567890",
        "email": "john.doe@example.com",
        "diagnosis": "Routine checkup",
        "notes": "No known allergies",
        "primary_doctor_id": 1,
        "created_at": "2025-12-09T14:40:34.000000Z",
        "updated_at": "2025-12-09T14:40:34.000000Z"
    }
}
```

## Testing

The project includes comprehensive test coverage for API endpoints and authentication.

### Running Tests

```bash
# Run all tests
php artisan test

# Run specific test file
php artisan test tests/Feature/PatientApiTest.php

# Run with coverage
php artisan test --coverage
```

### Test Files

-   `tests/Feature/AuthTest.php` - Authentication tests
-   `tests/Feature/PatientApiTest.php` - Patient API endpoint tests
-   `tests/Unit/` - Unit tests for models and services

## API Documentation

For detailed API documentation with request/response examples, visit:

```
http://localhost:8000/api/documentation
```

(Requires Swagger/OpenAPI setup)

## Security

-   All sensitive data is encrypted
-   Authentication tokens expire after 60 minutes
-   Password hashing using bcrypt
-   CORS protection enabled
-   SQL injection prevention through Eloquent ORM
-   XSS protection enabled

## Environment Variables

Key environment variables to configure:

```env
APP_NAME="Healthcare API"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_DATABASE=healthcare_api

QUEUE_CONNECTION=database

MAIL_MAILER=smtp
MAIL_HOST=mailhog
MAIL_PORT=1025
```

## Deployment

### Production Checklist

-   [ ] Set `APP_ENV=production` and `APP_DEBUG=false`
-   [ ] Configure production database credentials
-   [ ] Set up SSL/TLS certificates
-   [ ] Configure cache and session drivers
-   [ ] Set up queue workers
-   [ ] Configure backup strategy
-   [ ] Enable rate limiting
-   [ ] Set up monitoring and logging

## Contributing

Contributions are welcome! Please follow these steps:

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

### Coding Standards

-   Follow PSR-12 coding standards
-   Write comprehensive tests for new features
-   Update documentation for API changes
-   Use meaningful commit messages

## License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

## Support

For support and questions:

-   Email: support@healthcare-api.com
-   Issues: [GitHub Issues](https://github.com/yourusername/healthcare-api/issues)
-   Documentation: [Wiki](https://github.com/yourusername/healthcare-api/wiki)

## Acknowledgments

-   Laravel Framework
-   PHP Community
-   All contributors to this project

## Changelog

### Version 1.0.0 (2025-12-09)

-   Initial release
-   User authentication system
-   Patient management endpoints
-   Medical records functionality
-   Appointment scheduling system
-   Comprehensive test coverage

---

**Note:** This is a development version. Please ensure all security measures are properly configured before deploying to production.
