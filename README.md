# CargoTrace

> **Logistics Shipment Tracking &amp; Management System**  
> UAS (Ujian Akhir Semester) Final Project — Laravel 12 Full-Stack Application

---

## Table of Contents

1. [Project Overview](#1-project-overview)
2. [Features](#2-features)
3. [Technology Stack](#3-technology-stack)
4. [System Requirements](#4-system-requirements)
5. [Installation](#5-installation)
6. [Environment Configuration](#6-environment-configuration)
7. [Database Setup](#7-database-setup)
8. [Running the Application](#8-running-the-application)
9. [User Roles &amp; Permissions](#9-user-roles--permissions)
10. [Demo Login Credentials](#10-demo-login-credentials)
11. [Database Structure](#11-database-structure)
12. [Shipment Lifecycle](#12-shipment-lifecycle)
13. [ETA Calculation &amp; Delay Classification](#13-eta-calculation--delay-classification)
14. [Tracking Events &amp; Exceptions](#14-tracking-events--exceptions)
15. [Weather &amp; Geocoding Integrations](#15-weather--geocoding-integrations)
16. [REST API Documentation](#16-rest-api-documentation)
17. [Sanctum Authentication](#17-sanctum-authentication)
18. [Postman Collection](#18-postman-collection)
19. [Automated Testing](#19-automated-testing)
20. [Troubleshooting](#20-troubleshooting)

---

## 1. Project Overview

**CargoTrace** is a logistics shipment tracking and management platform built with Laravel 12. It enables logistics companies to manage cargo shipments end-to-end, from creation through delivery, with real-time ETA calculations, exception handling, weather integration, and a fully documented REST API.

### Objectives

- Provide role-based access control for Admins, Logistics Operators, and Customers.
- Track shipments across a strict lifecycle: **Created → Booked → Picked Up → In Transit → Delivered**.
- Automatically calculate ETA delays and classify their severity.
- Record chronological tracking events with geolocation.
- Manage and resolve shipment exceptions (customs holds, weather delays, etc.).
- Expose a complete Sanctum-authenticated REST API for mobile/third-party integrations.
- Maintain an audit log of all significant system actions.
- Integrate weather data (Open-Meteo or OpenWeatherMap) and geocoding (Nominatim/OpenStreetMap).

---

## 2. Features

| Feature | Description |
|---------|-------------|
| **Role-Based Access Control** | Admin, Logistics Operator, and Customer roles with separate dashboard prefixes and policies |
| **Shipment Management** | Full CRUD with lifecycle enforcement, cargo items, and status transitions |
| **ETA Calculation** | Deterministic delay calculation with LOW / MEDIUM / HIGH severity classification |
| **Tracking Events** | Chronological event log with location, coordinates, and status synchronization |
| **Shipment Exceptions** | Exception reporting with status workflow: OPEN → INVESTIGATING → RESOLVED |
| **Notifications** | In-app Laravel notifications for shipment updates and exception alerts |
| **Weather Integration** | Live weather lookup for the destination location via Open-Meteo (free, no API key) or OpenWeatherMap |
| **Geocoding** | Address-to-coordinate resolution via Nominatim (OpenStreetMap), free and open |
| **Audit Logging** | Automatic logging of create/update/delete events across all major models |
| **REST API** | 27 Sanctum-authenticated API endpoints with Bearer Token support |
| **Postman Collection** | Ready-to-import collection with test scripts and environment variables |
| **Automated Tests** | 65 PHPUnit tests covering units, features, API, and RBAC |

---

## 3. Technology Stack

### Backend

| Component | Version / Package |
|-----------|------------------|
| PHP | ^8.2 |
| Laravel Framework | ^12.0 |
| Laravel Sanctum | ^4.5 (API authentication) |
| Laravel Breeze | ^2.4 (Auth scaffolding) |
| Laravel Tinker | ^2.10.1 |
| Symfony YAML | 7.4.23 |

### Dev &amp; Testing

| Package | Purpose |
|---------|---------|
| PHPUnit | ^11.5.3 — automated testing |
| Mockery | ^1.6 — test mocking |
| FakerPHP | ^1.23 — test data generation |
| Laravel Pint | ^1.13 — code style |
| NunoMaduro Collision | ^8.6 — CLI error display |

### Frontend

- Blade templates with Tailwind CSS (dark-themed UI: `#0B1120` background, `#172554` cards)
- Vanilla JavaScript for interactive UI elements (map, weather widget)

### Database

- **Development/Production**: MySQL or SQLite
- **Testing**: SQLite `:memory:` (configured in `phpunit.xml`)

---

## 4. System Requirements

- PHP 8.2 or higher with extensions: `pdo`, `pdo_sqlite`/`pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`, `bcmath`
- Composer 2.x
- Node.js 18+ &amp; npm (for asset compilation)
- MySQL 8.0+ **or** SQLite 3.x (SQLite recommended for quick local setup)
- Git

---

## 5. Installation

### Clone the repository

```bash
git clone <repository-url> CargoTrace
cd CargoTrace
```

### Install PHP dependencies

```bash
composer install
```

### Install and compile frontend assets

```bash
npm install
npm run build
```

> **Windows (PowerShell execution policy issue):** If `npm run build` fails, use:
> ```powershell
> cmd.exe /c "npm run build"
> ```

### Copy the environment file

```bash
cp .env.example .env
```

### Generate the application key

```bash
php artisan key:generate
```

---

## 6. Environment Configuration

Edit `.env` and configure the following sections:

### Application

```dotenv
APP_NAME=CargoTrace
APP_ENV=local
APP_KEY=           # generated by php artisan key:generate
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000
APP_LOCALE=en
```

### Database

**SQLite (recommended for local development):**

```dotenv
DB_CONNECTION=sqlite
# DB_DATABASE is left empty — Laravel defaults to database/database.sqlite
```

**MySQL:**

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=cargotrace
DB_USERNAME=root
DB_PASSWORD=your_password
```

### Session &amp; Cache

```dotenv
SESSION_DRIVER=database
CACHE_STORE=file
```

### Weather Integration (Optional)

CargoTrace supports two weather providers. The default is **Open-Meteo** (free, no API key required):

```dotenv
# Provider: "open_meteo" (default, free) or "openweathermap"
WEATHER_PROVIDER=open_meteo

# Only required if WEATHER_PROVIDER=openweathermap
OPENWEATHER_API_KEY=your_key_here
OPENWEATHER_URL=https://api.openweathermap.org/data/2.5/weather
```

### Geocoding (Nominatim/OpenStreetMap)

```dotenv
NOMINATIM_URL=https://nominatim.openstreetmap.org/search
NOMINATIM_USER_AGENT=CargoTrace-UAS-StudentApp/1.0
```

### ETA Delay Threshold (Optional)

```dotenv
# Delay threshold in hours before a shipment is flagged as "exceeding threshold".
# Default 0 = any positive delay is flagged immediately.
CARGOTRACE_DELAY_THRESHOLD_HOURS=0
```

### External API Timeout

```dotenv
EXTERNAL_API_TIMEOUT=5
```

---

## 7. Database Setup

### Create the SQLite database file (SQLite only)

```bash
touch database/database.sqlite
# Windows:
# New-Item database\database.sqlite -ItemType File
```

### Run migrations

```bash
php artisan migrate
```

### Seed demo data

```bash
php artisan db:seed
```

The seeder creates:
- 4 demo users (admin, operator, 2 customers)
- 3 carriers (Maersk, DHL, CMA CGM)
- 6 port locations worldwide
- 5 demo shipments at various lifecycle stages
- Tracking events, shipment exceptions, and notifications

### Reset and re-seed (fresh start)

```bash
php artisan migrate:fresh --seed
```

---

## 8. Running the Application

### Development server

```bash
php artisan serve
```

The application will be available at `http://127.0.0.1:8000`.

### Storage link (for file uploads)

```bash
php artisan storage:link
```

### Queue worker (for notifications in production)

```bash
php artisan queue:work
```

> For development, `QUEUE_CONNECTION=sync` in `.env` runs notifications synchronously without a queue worker.

---

## 9. User Roles &amp; Permissions

CargoTrace implements three roles, each with its own dashboard prefix (`/admin`, `/operator`, `/customer`) and enforced by Laravel Policies.

### Admin

| Capability | Access |
|-----------|--------|
| Dashboard | Full metrics for all shipments |
| Shipments | View, create, update, delete any shipment |
| Tracking Events | Full CRUD — including delete (exclusive to admin) |
| Shipment Exceptions | View and manage all exceptions |
| Carriers | Full CRUD |
| Locations | Full CRUD with geocoding |
| Audit Logs | View all system audit logs |
| Notifications | Receive and manage all system notifications |
| User management | Via admin policies |

### Logistics Operator

| Capability | Access |
|-----------|--------|
| Dashboard | Operational metrics for all shipments |
| Shipments | View all, create, and update (cannot delete delivered) |
| Tracking Events | Create and view (cannot delete) |
| Shipment Exceptions | Report and update exception status |
| Carriers | View only |
| Locations | View only |
| Notifications | Own notifications only |

### Customer

| Capability | Access |
|-----------|--------|
| Dashboard | Metrics for own shipments only |
| Shipments | View own shipments only (read-only) |
| Tracking Events | View own shipment events only (read-only) |
| Shipment Exceptions | View own shipment exceptions only (read-only) |
| Public Tracking | Unauthenticated public shipment lookup by number |
| Notifications | Own notifications only |

---

## 10. Demo Login Credentials

All demo accounts use the password: **`password`**

| Role | Email | Name |
|------|-------|------|
| **Admin** | `admin@cargotrace.test` | CargoTrace Admin |
| **Logistics Operator** | `operator@cargotrace.test` | Logistics Operator |
| **Customer 1** | `customer1@cargotrace.test` | Nusantara Electronics |
| **Customer 2** | `customer2@cargotrace.test` | Pacific Agro Exports |

> These accounts are created by `php artisan db:seed` using `DatabaseSeeder.php`. Credentials are set via `Hash::make('password')`.

---

## 11. Database Structure

### Tables &amp; Key Relationships

```
users
  ├── shipments (customer_id → users.id)
  ├── tracking_events (user_id → users.id)
  ├── shipment_exceptions (reported_by → users.id)
  └── notifications (notifiable_id → users.id, polymorphic)

carriers
  └── shipments (carrier_id → carriers.id)

locations
  ├── shipments.origin_location_id → locations.id
  ├── shipments.destination_location_id → locations.id
  └── tracking_events.location_id → locations.id

shipments
  ├── shipment_items (shipment_id → shipments.id)
  ├── tracking_events (shipment_id → shipments.id)
  ├── shipment_exceptions (shipment_id → shipments.id)
  └── audit_logs (auditable_id → shipments.id, polymorphic)
```

### Core Table Schemas

#### `users`
| Column | Type | Notes |
|--------|------|-------|
| id | bigint | PK |
| name | varchar(255) | |
| email | varchar(255) | unique |
| phone | varchar(30) | nullable |
| role | enum | `admin`, `logistics_operator`, `customer` |
| password | varchar | bcrypt hashed |
| email_verified_at | timestamp | nullable |

#### `shipments`
| Column | Type | Notes |
|--------|------|-------|
| id | bigint | PK |
| shipment_number | varchar(30) | unique, format: `CT-YYYYMMDD-XXXXXX` |
| customer_id | FK → users | |
| carrier_id | FK → carriers | nullable |
| origin_location_id | FK → locations | |
| destination_location_id | FK → locations | different from origin |
| cargo_type | varchar(100) | |
| weight | decimal(10,2) | kg, nullable |
| volume | decimal(10,2) | m³, nullable |
| current_status | varchar(20) | lifecycle status |
| expected_departure_at | timestamp | nullable |
| expected_arrival_at | timestamp | nullable |
| estimated_arrival_at | timestamp | nullable, ETA from service |
| delivered_at | timestamp | nullable, set on delivery |
| delay_minutes | int | 0 if on-time |
| delay_severity | varchar(10) | `low`, `medium`, `high`, null |
| delay_reason | text | human-readable explanation |

#### `tracking_events`
| Column | Type | Notes |
|--------|------|-------|
| id | bigint | PK |
| shipment_id | FK → shipments | |
| user_id | FK → users | recorder |
| location_id | FK → locations | nullable |
| event_type | varchar(50) | from `cargotrace.tracking_event_types` |
| status | varchar(20) | shipment status at event time |
| description | text | nullable |
| latitude | decimal(10,7) | nullable |
| longitude | decimal(10,7) | nullable |
| event_time | timestamp | enforced chronological order |

#### `shipment_exceptions`
| Column | Type | Notes |
|--------|------|-------|
| id | bigint | PK |
| shipment_id | FK → shipments | |
| reported_by | FK → users | |
| exception_type | varchar(30) | from `cargotrace.exception_types` |
| severity | varchar(10) | `low`, `medium`, `high`, `critical` |
| status | varchar(15) | `OPEN`, `INVESTIGATING`, `RESOLVED` (uppercase) |
| description | text | nullable |
| detected_at | timestamp | |
| resolved_at | timestamp | nullable |

---

## 12. Shipment Lifecycle

Shipments progress through a strict sequential lifecycle. Status transitions are enforced by `ShipmentService::assertValidTransition()`.

```
CREATED → BOOKED → PICKED_UP → IN_TRANSIT → DELIVERED
```

| Status | Description |
|--------|-------------|
| `created` | Shipment registered in CargoTrace |
| `booked` | Carrier slot confirmed |
| `picked_up` | Cargo collected from origin |
| `in_transit` | Shipment en route to destination |
| `delivered` | Terminal state — cargo received at destination |

**Rules:**
- Status transitions must follow the exact sequence above.
- Skipping steps (e.g., `created` → `in_transit`) is rejected with a validation error.
- `delivered` is a **terminal status** — no further transitions are permitted.
- Delivered shipments **cannot be deleted**.
- Setting status to `delivered` automatically records `delivered_at` timestamp.

---

## 13. ETA Calculation &amp; Delay Classification

### Formula

```
delay_minutes = max(0, estimated_arrival_at − expected_arrival_at) in minutes
delay_hours   = delay_minutes / 60
```

Implemented in `app/Services/EtaService.php`, method `evaluate(Shipment $shipment)`.

### Severity Bands

| Delay Duration | Severity | Color Indicator |
|----------------|----------|-----------------|
| 0 minutes | — (on time) | Green |
| 1 min – 6 hours | `low` | Yellow |
| > 6 hours – 24 hours | `medium` | Orange |
| > 24 hours | `high` | Red |

### ETA Synchronization

`EtaService::syncShipment()` persists the following fields back to the `shipments` table:
- `estimated_arrival_at`
- `delay_minutes`
- `delay_severity`
- `delay_reason` (human-readable explanation string)

This is called automatically on:
- Shipment creation (`ShipmentService::create()`)
- Shipment update (`ShipmentService::update()`)
- Tracking event recording (`TrackingService::recordEvent()`)
- Exception reporting (`ExceptionService::report()`)

### Configurable Threshold

Set `CARGOTRACE_DELAY_THRESHOLD_HOURS` in `.env` to flag only delays exceeding a configured number of hours:

```dotenv
CARGOTRACE_DELAY_THRESHOLD_HOURS=6   # Only flag delays > 6h
```

---

## 14. Tracking Events &amp; Exceptions

### Tracking Event Types (`config/cargotrace.php`)

| Key | Label |
|-----|-------|
| `shipment_created` | Shipment Created |
| `booking_confirmed` | Booking Confirmed |
| `picked_up` | Picked Up |
| `arrived_at_facility` | Arrived at Facility |
| `departed_from_facility` | Departed from Facility |
| `in_transit` | In Transit |
| `customs_clearance` | Customs Clearance |
| `out_for_delivery` | Out for Delivery |
| `delivered` | Delivered |
| `delay_reported` | Delay Reported |

**Rules:**
- Tracking events must be recorded in chronological order. A new event with `event_time` earlier than the latest existing event is rejected.
- Recording a tracking event updates the shipment's `current_status` to match the event's `status`.
- ETA is re-evaluated after each new event.

### Exception Types

| Key | Label |
|-----|-------|
| `CUSTOMS_HOLD` | Customs Hold |
| `WEATHER_DELAY` | Weather Delay |
| `PORT_CONGESTION` | Port Congestion |
| `DAMAGED` | Damaged |
| `MISROUTED` | Misrouted |
| `DOCUMENTATION_ISSUE` | Documentation Issue |

### Exception Workflow

```
OPEN → INVESTIGATING → RESOLVED
OPEN → RESOLVED (direct resolution)
```

> `RESOLVED` is a terminal status — exceptions cannot be re-opened.

**Severity levels:** `low`, `medium`, `high`, `critical`

---

## 15. Weather &amp; Geocoding Integrations

### Weather

CargoTrace supports two weather providers, configured via `WEATHER_PROVIDER` in `.env`.

#### Open-Meteo (default — free, no API key)

```dotenv
WEATHER_PROVIDER=open_meteo
OPEN_METEO_URL=https://api.open-meteo.com/v1/forecast
```

Fetches current weather using the destination location's latitude/longitude. Returns temperature, wind speed, weather code, and condition description.

#### OpenWeatherMap (optional — requires free API key)

```dotenv
WEATHER_PROVIDER=openweathermap
OPENWEATHER_API_KEY=your_key_here
OPENWEATHER_URL=https://api.openweathermap.org/data/2.5/weather
```

Get a free API key at [openweathermap.org/api](https://openweathermap.org/api).

Both providers are implemented in `app/Services/External/WeatherService.php`.

### Geocoding (Nominatim)

Nominatim is the geocoding service from OpenStreetMap. No API key is required.

```dotenv
NOMINATIM_URL=https://nominatim.openstreetmap.org/search
NOMINATIM_USER_AGENT=CargoTrace-UAS-StudentApp/1.0
```

The `GeocodingService` in `app/Services/External/GeocodingService.php` sends an address query and returns the best matching location with latitude and longitude.

> **Important:** Nominatim's usage policy requires a valid, descriptive `User-Agent` header and limits requests to 1 per second. Do not remove or spoof the `User-Agent`.

---

## 16. REST API Documentation

Base URL: `http://127.0.0.1:8000`  
All protected endpoints require: `Authorization: Bearer {token}`

### Authentication

| Method | Endpoint | Auth | Description |
|--------|----------|------|-------------|
| `POST` | `/api/register` | Public | Register a new customer account |
| `POST` | `/api/login` | Public | Log in and receive a Sanctum token |
| `GET` | `/api/user` | Bearer | Get the authenticated user profile |
| `POST` | `/api/logout` | Bearer | Revoke the current token |

#### Register — Request Body

```json
{
  "name": "John Doe",
  "email": "john@example.com",
  "password": "password",
  "password_confirmation": "password"
}
```

#### Login — Request Body

```json
{
  "email": "operator@cargotrace.test",
  "password": "password"
}
```

#### Login — Response

```json
{
  "token": "1|AbCdEfGhIjKlMnOpQrStUvWxYz...",
  "user": {
    "id": 2,
    "name": "Logistics Operator",
    "email": "operator@cargotrace.test",
    "role": "logistics_operator"
  }
}
```

---

### Shipments

| Method | Endpoint | Auth | Description |
|--------|----------|------|-------------|
| `GET` | `/api/shipments` | Bearer | List shipments (customers see own only) |
| `POST` | `/api/shipments` | Bearer (operator/admin) | Create a shipment |
| `GET` | `/api/shipments/{id}` | Bearer | Show a shipment |
| `PUT` | `/api/shipments/{id}` | Bearer (operator/admin) | Update a shipment |
| `DELETE` | `/api/shipments/{id}` | Bearer (admin) | Delete a shipment |
| `GET` | `/api/shipments/{id}/eta` | Bearer | Get ETA evaluation |
| `GET` | `/api/shipments/{id}/weather` | Bearer | Get destination weather |
| `GET` | `/api/shipments/{id}/current-location` | Bearer | Get current location from latest event |
| `GET` | `/api/track/{shipmentNumber}` | Public | Public tracking by shipment number |

#### Create Shipment — Request Body

```json
{
  "customer_id": 3,
  "carrier_id": 1,
  "origin_location_id": 1,
  "destination_location_id": 2,
  "cargo_type": "Electronic Components",
  "weight": 150.5,
  "volume": 3.2,
  "expected_departure_at": "2026-12-01T08:00:00",
  "expected_arrival_at": "2026-12-07T18:00:00",
  "items": [
    {
      "item_name": "Circuit Boards",
      "description": "ESD-protected packaging",
      "quantity": 50,
      "weight": 150.5,
      "volume": 3.2,
      "declared_value": 25000
    }
  ]
}
```

#### ETA Response

```json
{
  "shipment_number": "CT-20261129-DEMO01",
  "is_delayed": true,
  "delay_minutes": 840,
  "delay_hours": 14.0,
  "delay_severity": "medium",
  "estimated_arrival_at": "2026-12-07T18:00:00+00:00",
  "expected_arrival_at": "2026-12-07T04:00:00+00:00",
  "reason": "Delayed by 14.00 hours (840 min): ...",
  "formula": "2026-12-07 18:00 - 2026-12-07 04:00 = 840 minutes (14.00 hours)"
}
```

---

### Tracking Events

| Method | Endpoint | Auth | Description |
|--------|----------|------|-------------|
| `GET` | `/api/tracking-events` | Bearer | List events (filterable by `shipment_id`) |
| `POST` | `/api/tracking-events` | Bearer (operator/admin) | Record a new event |
| `GET` | `/api/tracking-events/{id}` | Bearer | Show an event |
| `DELETE` | `/api/tracking-events/{id}` | Bearer (admin only) | Delete an event |

#### Create Tracking Event — Request Body

```json
{
  "shipment_id": 1,
  "location_id": 2,
  "event_type": "in_transit",
  "status": "in_transit",
  "description": "Departed Singapore terminal",
  "latitude": 1.2644,
  "longitude": 103.822,
  "event_time": "2026-11-29T10:00:00"
}
```

---

### Shipment Exceptions

| Method | Endpoint | Auth | Description |
|--------|----------|------|-------------|
| `GET` | `/api/shipment-exceptions` | Bearer | List exceptions |
| `POST` | `/api/shipment-exceptions` | Bearer (operator/admin) | Report an exception |
| `GET` | `/api/shipment-exceptions/{id}` | Bearer | Show an exception |
| `PUT` | `/api/shipment-exceptions/{id}` | Bearer (operator/admin) | Update exception status |

#### Report Exception — Request Body

```json
{
  "shipment_id": 1,
  "exception_type": "PORT_CONGESTION",
  "severity": "medium",
  "description": "Berth congestion at transshipment hub.",
  "detected_at": "2026-11-28T12:00:00"
}
```

#### Update Exception Status — Request Body

```json
{
  "status": "RESOLVED",
  "description": "Congestion cleared, vessel departed."
}
```

---

### Carriers

| Method | Endpoint | Auth | Description |
|--------|----------|------|-------------|
| `GET` | `/api/carriers` | Bearer | List all carriers |
| `GET` | `/api/carriers/{id}` | Bearer | Show a carrier |

---

### Locations &amp; Geocoding

| Method | Endpoint | Auth | Description |
|--------|----------|------|-------------|
| `GET` | `/api/locations` | Bearer | List all locations |
| `GET` | `/api/locations/{id}` | Bearer | Show a location |
| `POST` | `/api/locations/geocode` | Bearer | Geocode an address string |

#### Geocode — Request Body

```json
{
  "address": "Port of Singapore, PSA Building"
}
```

#### Geocode — Response

```json
{
  "query": "Port of Singapore, PSA Building",
  "results": [
    {
      "display_name": "PSA Building, Alexandra Road, Singapore",
      "latitude": 1.2888,
      "longitude": 103.8027,
      "type": "building",
      "importance": 0.521
    }
  ]
}
```

---

### Dashboard Metrics

| Method | Endpoint | Auth | Description |
|--------|----------|------|-------------|
| `GET` | `/api/dashboard/metrics` | Bearer | Get metrics scoped to the authenticated user's role |

#### Dashboard Response Structure

```json
{
  "stats": {
    "total_shipments": 5,
    "in_transit": 2,
    "delivered": 1,
    "delayed_shipments": 2,
    "pending_processing": 2,
    "open_exceptions": 1,
    "delay_rate": "40.00",
    "exception_rate": "20.00"
  },
  "charts": { ... },
  "recentShipments": [ ... ]
}
```

---

## 17. Sanctum Authentication

CargoTrace uses Laravel Sanctum for token-based API authentication.

### Obtaining a Token

```bash
curl -X POST http://127.0.0.1:8000/api/login \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{"email":"operator@cargotrace.test","password":"password"}'
```

### Using the Token

```bash
curl http://127.0.0.1:8000/api/shipments \
  -H "Authorization: Bearer YOUR_TOKEN_HERE" \
  -H "Accept: application/json"
```

### Revoking a Token

```bash
curl -X POST http://127.0.0.1:8000/api/logout \
  -H "Authorization: Bearer YOUR_TOKEN_HERE" \
  -H "Accept: application/json"
```

> All Sanctum tokens are stored in the `personal_access_tokens` table. Tokens are scoped per user and revoked individually on logout.

---

## 18. Postman Collection

A complete Postman collection is included at:

```
postman/CargoTrace-API.postman_collection.json
```

### Collection Contents

- **8 folders** covering all API sections
- **27 requests** with pre-configured headers, body examples, and test scripts
- Bearer Token authentication on all protected endpoints
- Automatic token capture from the Login response
- HTTP status code validation scripts

### How to Import

1. Open **Postman** (desktop app or web).
2. Click **Import** (top-left).
3. Select `postman/CargoTrace-API.postman_collection.json`.
4. Click **Import**.

### Collection Variables

| Variable | Default Value | Description |
|----------|--------------|-------------|
| `base_url` | `http://127.0.0.1:8000` | Laravel dev server URL |
| `token` | *(set by Login request)* | Sanctum Bearer token |
| `shipmentId` | `1` | Shipment ID for detail endpoints |
| `shipmentNumber` | `CT-20261120-DEMO01` | Public tracking number |
| `trackingEventId` | `1` | Tracking event ID |
| `exceptionId` | `1` | Exception ID |
| `carrierId` | `1` | Carrier ID |
| `locationId` | `1` | Location ID |

### Quick Start

1. Run `php artisan serve` to start the application.
2. Run `php artisan db:seed` to populate demo data.
3. In Postman, open the **Authentication → Login** request.
4. Send the request — the `token` collection variable is captured automatically.
5. All subsequent requests will use this token.

---

## 19. Automated Testing

### Test Configuration

- **Framework**: PHPUnit 11.5
- **Database**: SQLite `:memory:` (clean slate per test, no data persistence)
- **External APIs**: All mocked with `Http::fake()` — no real network calls

### Running Tests

```bash
# Run all tests
php artisan test

# Run with detailed output
php artisan test --verbose

# Run a specific test suite
php artisan test --testsuite=Unit
php artisan test --testsuite=Feature

# Run a specific test file
php artisan test tests/Feature/ShipmentServiceTest.php

# Run a specific test method
php artisan test --filter test_create_shipment_generates_number_items_and_initial_event
```

### Test Coverage Summary

```
Tests:    65 passed (229 assertions)
Duration: ~5s
```

| Test File | Tests | Coverage Area |
|-----------|-------|---------------|
| `Unit/EtaServiceTest` | 7 | ETA calculation, delay severity, syncShipment |
| `Feature/ShipmentServiceTest` | 7 | CRUD, status transitions, RBAC scoping |
| `Feature/TrackingServiceTest` | 3 | Event recording, ordering, current location |
| `Feature/ExceptionServiceTest` | 4 | Exception reporting, type/status validation |
| `Feature/RbacTest` | 3 | Admin, Operator, Customer access control |
| `Feature/Api/AuthApiTest` | 5 | Register, login, logout, profile, 401 |
| `Feature/Api/ShipmentApiTest` | 5 | CRUD, validation, authorization |
| `Feature/Api/TrackingEventApiTest` | 2 | Event creation, admin-only delete |
| `Feature/Api/ShipmentExceptionApiTest` | 1 | Report/resolve exception, customer read-only |
| `Feature/Api/CarrierApiTest` | 1 | List and show carriers |
| `Feature/Api/LocationApiTest` | 1 | List, show, geocode (mocked Nominatim) |
| `Feature/Api/DashboardApiTest` | 1 | Metrics scoped by role |
| `Feature/Auth/*` (Breeze) | 20 | Authentication flows |
| `Feature/ProfileTest` | 5 | Profile update and deletion |
| `Feature/ExampleTest` | 1 | Application smoke test |
| `Unit/ExampleTest` | 1 | Framework sanity check |

### Test Architecture

- **`tests/Concerns/CreatesCargoTraceData`** — shared trait with helpers: `makeUser()`, `makeCarrier()`, `makeLocation()`, `makeShipment()`
- All tests use `RefreshDatabase` — each test runs on a fresh in-memory SQLite database
- API tests use `Sanctum::actingAs($user)` for authentication
- Web tests use `$this->actingAs($user)`

---

## 20. Troubleshooting

### `php artisan key:generate` — Key not set

Ensure `.env` exists. Copy from `.env.example`:
```bash
cp .env.example .env
php artisan key:generate
```

---

### `SQLSTATE[HY000]: General error: 1 no such table`

Run migrations:
```bash
php artisan migrate
```

If the SQLite file doesn't exist:
```bash
# Linux/macOS
touch database/database.sqlite

# Windows (PowerShell)
New-Item database\database.sqlite -ItemType File
```

---

### `Class "Database\Seeders\DatabaseSeeder" not found`

Run:
```bash
composer dump-autoload
```

---

### `npm run build` fails on Windows (PowerShell execution policy)

Use Command Prompt instead:
```powershell
cmd.exe /c "npm run build"
```

---

### Blade views show errors after editing

Clear the view cache:
```bash
php artisan view:clear
php artisan view:cache
```

---

### API returns `401 Unauthenticated`

- Ensure you are sending `Authorization: Bearer {token}` header.
- Ensure you are sending `Accept: application/json` header (without this, Laravel may return a redirect instead of JSON).
- Obtain a fresh token via `POST /api/login`.

---

### API returns `403 Forbidden`

- The authenticated user's role does not have permission for that action.
- Customers cannot create/update/delete shipments.
- Only admins can delete tracking events.
- Review [User Roles &amp; Permissions](#9-user-roles--permissions).

---

### Weather endpoint returns null or empty

- If using Open-Meteo (default), ensure the destination location has valid `latitude` and `longitude` set.
- If using OpenWeatherMap, verify `OPENWEATHER_API_KEY` is set in `.env`.
- Check `EXTERNAL_API_TIMEOUT` is not too low (default: 5 seconds).

---

### Geocoding returns no results

- Nominatim may not recognize the exact address string. Try a less specific query.
- Ensure `NOMINATIM_USER_AGENT` is set to a unique, descriptive string in `.env`.
- Nominatim applies rate limiting. Do not send more than 1 request per second in production.

---

### Tests fail with `Connection refused` or external API errors

External APIs are mocked in tests. If you see real HTTP calls failing, check that:
- `Http::fake()` is called in the test setUp or at the top of the test.
- The test extends `Tests\TestCase` (not plain PHPUnit `TestCase`).

---

### `php artisan test` — `FAIL` on `ShipmentServiceTest`

This was resolved in STEP 4. If it recurs, verify that `ShipmentService::syncItems()` receives `item_name` as the item key (not `description`).

---

## Project Structure

```
CargoTrace/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Api/                    # REST API controllers (7 files)
│   │   │   ├── Auth/                   # Breeze auth controllers
│   │   │   ├── ShipmentController.php
│   │   │   ├── TrackingEventController.php
│   │   │   ├── ShipmentExceptionController.php
│   │   │   ├── CarrierController.php
│   │   │   ├── LocationController.php
│   │   │   ├── DashboardController.php
│   │   │   ├── NotificationController.php
│   │   │   └── AuditLogController.php
│   ├── Models/                         # 7 Eloquent models
│   ├── Policies/                       # 7 authorization policies
│   ├── Services/
│   │   ├── External/
│   │   │   ├── WeatherService.php
│   │   │   └── GeocodingService.php
│   │   ├── DashboardService.php
│   │   ├── EtaService.php
│   │   ├── ExceptionService.php
│   │   ├── ShipmentService.php
│   │   └── TrackingService.php
│   └── Notifications/
│       └── ShipmentUpdateNotification.php
├── config/
│   └── cargotrace.php                  # All domain constants
├── database/
│   ├── migrations/                     # 14 migration files
│   └── seeders/
│       └── DatabaseSeeder.php          # Full demo data seeder
├── postman/
│   └── CargoTrace-API.postman_collection.json   # 27 requests, 8 folders
├── resources/views/                    # Blade templates per module
├── routes/
│   ├── web.php                         # 140 web routes (3 role prefixes)
│   └── api.php                         # 27 API routes
└── tests/
    ├── Concerns/
    │   └── CreatesCargoTraceData.php   # Shared test helpers
    ├── Unit/
    │   └── EtaServiceTest.php
    └── Feature/
        ├── Api/                        # 7 API test files
        ├── Auth/                       # Breeze auth tests
        ├── ShipmentServiceTest.php
        ├── TrackingServiceTest.php
        ├── ExceptionServiceTest.php
        └── RbacTest.php
```

---

## License

This project was developed as a university UAS (Ujian Akhir Semester) final project. All rights reserved by the student author.

---

*Generated on 2026-11-29 | Laravel 12 | PHP 8.2 | CargoTrace UAS Final Project*
