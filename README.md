# CRUD API - Laravel Learning Progress

## Project Overview

This project is a RESTful CRUD API built using the Laravel Framework and MySQL. The project is being developed step by step to understand Laravel architecture, REST API development, and backend best practices.

---

# Tech Stack

- Laravel
- PHP
- MySQL
- Composer
- Artisan CLI
- Postman

---

# Project Setup

- Created Laravel project (`crud-api`)
- Configured project environment
- Connected Laravel with MySQL
- Created MySQL database
- Successfully ran database migrations

---

# Database

## Users Table

Created `users` table with the following columns:

- id
- name
- email
- phone
- city
- created_at
- updated_at

## Admins Table

Created `admins` table with the following columns:

- id
- name
- email
- department
- created_at
- updated_at

---

# Models

Created Eloquent Models

- User
- Admin

Configured:

- Mass Assignment (`$fillable`)
- HasFactory Trait

---

# Controllers

Created API Controllers

- UserController
- AdminController

Implemented CRUD methods

- index()
- store()
- show()
- update()
- destroy()

---

# API Routes

Configured REST API routes using

```php
Route::apiResource('users', UserController::class);

Route::apiResource('admins', AdminController::class);
```

---

# User CRUD API

Implemented

- Create User
- Get All Users
- Get User By ID
- Update User
- Delete User

---

# Admin CRUD API

Implemented

- Create Admin
- Get All Admins
- Get Admin By ID
- Update Admin
- Delete Admin

---

# Validation

Implemented request validation

### User

- name
- email
- phone
- city

### Admin

- name
- email
- department

---

# Database Operations

Used Eloquent ORM

Methods used

- create()
- all()
- findOrFail()
- update()
- delete()

---

# HTTP Methods

- GET
- POST
- PUT
- DELETE

---

# Response Format

Returning JSON responses using

```php
return response()->json([
    'message' => '',
    'data' => []
]);
```

---

# Testing

Tested APIs using

- Postman

Verified

- Create
- Read
- Update
- Delete

operations successfully.

---

# Current Progress

✅ Laravel Project Setup

✅ MySQL Configuration

✅ User Model

✅ Admin Model

✅ User Migration

✅ Admin Migration

✅ API Controllers

✅ REST API Routes

✅ User CRUD API

✅ Admin CRUD API

✅ Request Validation

✅ JSON Responses

✅ MySQL Integration

✅ Postman Testing

---

# Upcoming Tasks

- Add password column to users table
- Hash passwords using Laravel Hash Facade
- Hide password using `$hidden`
- Improve API response structure
- Form Request Validation
- API Resources
- Exception Handling
- Authentication using Laravel Sanctum
- Role-Based Authorization
- Pagination
- Search API
- Sorting
- Filtering

---

## Status

Project is currently focused on building a clean REST API architecture before implementing authentication and advanced Laravel features.
