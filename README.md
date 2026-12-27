# SupportHub 🚀

SupportHub is a help desk and ticket management system built with **Laravel 13** and **React 19 (Vite)**. Users submit support requests, agents resolve the tickets of their own departments, and administrators manage the whole system.

## 📸 Screenshots

### Admin Dashboard & Configurations

![Admin Dashboard](screenshots/1.png)
![Admin Overview](screenshots/2.png)
![Admin Users](screenshots/3.png)
![Admin Settings](screenshots/4.png)

### Authentication

![Login Page](screenshots/5.png)

### Agent Workspace (Support)

![Support Tickets](screenshots/6.png)
![Support Ticket Details](screenshots/7.png)

### User Portal

![User Dashboard](screenshots/8.png)
![Profile Page](screenshots/9.png)

---

## 🌟 Key Features

- **Role-Based Access Control (RBAC):** Granular permissions for Users, Support Agents, and Administrators using `spatie/laravel-permission`.
- **Department isolation:** Support agents only see and change tickets in the departments they belong to. Users only see their own tickets.
- **Ticket lifecycle:** Create, assign, transfer and close tickets. Closed tickets do not accept replies.
- **Activity log:** Role changes, ticket assignments and status updates are recorded using `spatie/laravel-activitylog` and displayed in the Admin Dashboard.
- **Soft Deletes & Security:** Administrators can soft-delete user accounts to disable logins without destroying historical ticket data.
- **Dark Mode UI:** A gorgeous, fully responsive React interface built with Tailwind CSS and `shadcn/ui` components that respects system light/dark mode preferences.
- **Database Notifications:** Users and Agents receive built-in notifications when tickets are replied to or updated.

---

## 🛠️ Tech Stack

### Backend (API)

- **Framework:** Laravel 13 (PHP 8.4)
- **Database:** MySQL 8.4
- **Authentication:** Laravel Sanctum (Stateful SPA Cookies)
- **Permissions:** Spatie Laravel Permission
- **Auditing:** Spatie Activity Log

### Frontend (SPA)

- **Framework:** React 19 + Vite
- **State Management:** Redux Toolkit
- **Routing:** React Router v7
- **Styling:** Tailwind CSS + shadcn/ui
- **API Client:** Axios
- **Forms:** React Hook Form + Zod validation
- **Charts:** Recharts

---

## ⚙️ Local Setup Guide

You can run SupportHub locally using either **Laragon** (native Windows) or **Docker** (isolated containers).

### Option 1: Docker (Recommended)

Docker will instantly spin up Nginx, PHP-FPM, MySQL, and the React frontend in isolated containers.

1. Install [Docker Desktop](https://docs.docker.com/desktop/).
2. Clone the repository and navigate to the project root.
3. Create the backend environment file:
    ```bash
    cp backend/.env.example backend/.env
    ```
4. Start the containers:
    ```bash
    docker compose up -d --build
    ```
5. Generate the application key, then create the tables and demo data:
    ```bash
    docker compose exec backend php artisan key:generate
    docker compose exec backend php artisan migrate:fresh --seed
    ```
6. Access the application:
    - **Frontend:** `http://localhost:5173`
    - **Backend API:** `http://localhost:8000/api`

### Option 2: Laragon / Local Server

1. Clone the repository into your `www` folder.
2. Setup the **Backend**:
    ```bash
    cd backend
    composer install
    cp .env.example .env
    php artisan key:generate
    php artisan storage:link
    ```
3. **Create a MySQL database** named `supporthub` (via phpMyAdmin, HeidiSQL, or the command line):
    ```sql
    CREATE DATABASE supporthub;
    ```
4. Update your `.env` file with the correct database credentials:
    ```env
    DB_DATABASE=supporthub
    DB_USERNAME=root
    DB_PASSWORD=
    ```
5. Run the migrations and seeders to initialize the database with tables and demo data:
    ```bash
    php artisan migrate:fresh --seed
    ```
6. Setup the **Frontend**:
    ```bash
    cd ../frontend
    npm install
    npm run dev
    ```

---

## 🔑 Default Demo Accounts

If you ran the seeders (`php artisan db:seed`), you can log in with the following accounts:

- **Admin:** `admin@supporthub.test` / `password`
- **Support Agent:** `support@supporthub.test` / `password`
- **Standard User:** `user@supporthub.test` / `password`

---

## 📚 API Documentation

A full API reference is available in the [API_DOCUMENTATION.md](API_DOCUMENTATION.md) file.

## 🧪 Testing

The backend includes automated feature tests to verify core security and business logic. To run the test suite:

```bash
cd backend
php artisan test
```

---

> [!NOTE]
> **Git Workflow Note for Reviewers:**
> For the sake of simplicity and speed during this take-home assessment, all commits were made directly to the `main` branch. In a real-world team environment, I would strictly adhere to proper Git workflows (e.g., Git Flow, feature branches, Pull Requests, and code reviews) to ensure safe collaboration and code quality.
