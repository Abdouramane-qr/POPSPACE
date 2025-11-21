# Project: Popspace Backend

## Project Overview

This project is the backend for Popspace, a web application built with Laravel and a React frontend. The core functionality revolves around a "parrainage" (sponsorship/referral) system, connecting "POP PARRAINS" (sponsors) with influencers ("filleuls").

The application manages user authentication, profiles, social media account integration, content opportunities, collaborations between brands and influencers, and a complete payment system including earnings, withdrawals, and commissions.

**Key Technologies:**

*   **Backend:** Laravel 12, PHP 8.2
*   **Frontend:** React, Vite, TypeScript
*   **Database:** Database agnostic (likely MySQL or PostgreSQL, using Eloquent ORM)
*   **Authentication:** Laravel Sanctum for API authentication

**Architecture:**

The application follows a standard Laravel MVC architecture.

*   **Models:** Located in `app/Models`, defining the data structure and relationships for users, parrainages, commissions, opportunities, etc.
*   **Controllers:** Located in `app/Http/Controllers`, handling API requests and business logic.
*   **Routes:** Defined in `routes/api.php`, mapping API endpoints to controller actions.
*   **Events & Listeners:** An event-driven approach is used for the parrainage system (e.g., `PaymentCompleted`, `FilleulRegistered`) to handle commission creation and notifications.
*   **Frontend:** The frontend is a single-page application (SPA) built with React and Vite, located in the `resources/js` directory.

## Building and Running

**Setup:**

To set up the project for the first time, run the following command:

```bash
composer run setup
```

This will:
1. Install Composer dependencies.
2. Create a `.env` file if it doesn't exist.
3. Generate an application key.
4. Run database migrations.
5. Install NPM dependencies.
6. Build the frontend assets.

**Development:**

To start the development server, which includes the Laravel server, queue worker, and Vite development server, run:

```bash
composer run dev
```

**Testing:**

To run the test suite, use the following command:

```bash
composer run test
```

## Development Conventions

*   **API:** The application exposes a RESTful API with endpoints for all major features.
*   **Authentication:** API routes are protected using Laravel Sanctum.
*   **Database:** Database migrations are used to manage the database schema.
*   **Parrainage System:** The parrainage system is a core feature, with dedicated models, events, and listeners.
*   **Frontend:** The frontend is a modern React application with a component-based architecture.
