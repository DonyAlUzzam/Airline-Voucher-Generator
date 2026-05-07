# Airline Voucher Generator

A full-stack web application built with Laravel and ReactJS for generating airline crew vouchers.

---

## Tech Stack

### Backend
- Laravel 11
- SQLite
- REST API
- Laravel Form Request
- API Resource
- Service Layer
- Feature Testing

### Frontend
- ReactJS
- Vite
- Axios
- Tailwind CSS

---

## Features

- Generate 3 random seats
- Prevent duplicate voucher generation
- RESTful API
- Clean architecture
- Feature tests
- Responsive UI

---

# Project Structure

```bash
backend/   → Laravel API
frontend/  → React Frontend
```

---

# Backend Setup

## 1. Go to backend folder

```bash
cd backend
```

## 2. Install dependencies

```bash
composer install
```

## 3. Create environment file

```bash
cp .env.example .env
```

## 4. Generate app key

```bash
php artisan key:generate
```

## 5. Create SQLite database

```bash
touch database/database.sqlite
```

## 6. Configure .env

```env
DB_CONNECTION=sqlite
DB_DATABASE=database/database.sqlite

SESSION_DRIVER=file
```

## 7. Run migrations

```bash
php artisan migrate
```

## 8. Start backend server

```bash
php artisan serve
```

Backend URL:

```bash
http://127.0.0.1:8000
```

---

# Frontend Setup

## 1. Go to frontend folder

```bash
cd frontend
```

## 2. Install dependencies

```bash
npm install
```

## 3. Create environment file

Create:

```bash
.env
```

Add:

```env
VITE_API_BASE_URL=http://127.0.0.1:8000/api
```

## 4. Start frontend server

```bash
npm run dev
```

Frontend URL:

```bash
http://127.0.0.1:5173
```

---

# API Endpoints

## Generate Voucher

```http
POST /api/generate
```

Request Body:

```json
{
  "name": "Dony",
  "id": "12345",
  "flightNumber": "GA102",
  "date": "2026-05-07",
  "aircraft": "Airbus 320"
}
```

---

# Running Tests

```bash
php artisan test
```

---

# Architecture

## Backend
- Controller
- Service Layer
- Form Request Validation
- API Resource
- Feature Test

## Frontend
- Components
- Services
- Config
- API Layer

---

# Notes

- SQLite is used for simplicity.
- Duplicate voucher generation is prevented using backend validation and database unique constraints.

---

# Author

M Khairi Usman (Dony Al-Uzzam)