# Task Management API

A robust RESTful API built with Laravel 11 following the Action-Service-Repository pattern.

## Database Design (ERD)
![Task Management System ERD](assets/erd.png)

## Features
- **Stateless Authentication**: JWT-based login and registration via Laravel Sanctum.
- **RBAC**: Managers can manage all tasks; Users can only view/update status of assigned tasks.
- **Dependency Logic**: Tasks cannot be marked as "completed" until all prerequisite tasks are finished.
- **Filtering**: Search tasks by status, user, and due date range.

## Setup & Installation

### Option 1: Docker (Recommended)
1. Clone the repository.
2. Run `cp .env.example .env`.
3. Run `make up` to start containers.
4. Run `make setup` to install dependencies and seed the database.

### Option 2: Local Environment
1. Run `composer install`.
2. Configure your `.env` file with local DB credentials.
3. Run `make setup DOCKER=0`.

## Testing & Quality
- **Run Tests**: `make test`
- **Code Style (PSR-12)**: `make fix-style`

## API Documentation
The Postman collection is located in `/Task Manager API.postman_collection.json`.