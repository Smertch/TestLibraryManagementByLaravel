# 📚 Library Management System

A modern, robust web application for managing library collections, authors, and book loan/return operations.  
Built with **PHP 8.5** & **Laravel 11**, following clean architecture principles (Service Layer, DTOs, Backed Enums, Strict Typing), **Blade** server-side rendering, **JavaScript / jQuery** client interactivity, **Bootstrap 5** styling, and a **MySQL** database.

---

## 📋 Features Implemented According to Requirements

### 1. Book Management (`/books`)
- **Book list** with pagination (10 records per page) and empty state placeholder when no records exist.
- **Create book** via modal dialog:
  - Fields: title, publication year, ISBN, author (select from list), number of copies.
  - Strict input validation: ISBN uniqueness, author duplicate book check (`title` + `author_id`), valid publication year, valid author selection, copies count $\ge 1$.
- **Edit book** via modal dialog with asynchronous data loading (AJAX).
- **Delete book** with confirmation dialog and deletion protection:
  - Deletion button is disabled with an informative Bootstrap tooltip if active loans exist (`Удалить нельзя: книга выдана (N шт.)`).
  - Active loan count badge indicator (`N выд.`).

### 2. Author Management (`/authors`)
- **Author list** with pagination, book count indicator (`N шт.`), and empty state fallback.
- **Interactive list of books per author** on the same page with expandable/collapsible accordion (SlideToggle / jQuery).
- **Create and edit author** via modal dialog:
  - First name and last name with Unicode name validation support (`\p{L}`).
  - Duplicate author validation preventing identical first + last name combinations.
- **Delete author** with confirmation and protection preventing deletion of authors who have associated books (with interactive tooltip).

### 3. Book Loans and Returns (`/loans`)
- **Loan records list** with pagination and typed status badges (`Active`, `Overdue`, `Returned`).
- **"Issue Book" modal dialog**:
  - Book selection from available inventory with remaining copies indicator.
  - Reader name (validated: $\ge 3$ characters) and planned return date (default: +14 days, validated against past/overdue dates).
  - Copy limit control (prevents issuing a book if all copies are currently borrowed).
- **Return Book**:
  - Executed via the "Return" button with mandatory user confirmation (`confirm`).
  - Updates loan status to `returned`, freeing up a copy for future loans.
- **Loan Filtering**:
  - By reader name (partial match).
  - By book title (search through related `Book` entity).
  - By loan date.
  - By status (`active`, `returned`, `overdue`).
  - Seamless integration with pagination (`appends($request->query())`).
- **Overdue status tracking**: `/loans/update-overdue` endpoint updates active overdue loans to `overdue` status.

### 4. User Interface and Experience
- Responsive design based on **Bootstrap 5** and **Font Awesome** icons.
- Bootstrap 5 tooltips on disabled action buttons explaining why an operation is restricted.
- Toast-style alerts for successful operations and comprehensive validation error banners (both in the global layout and inside modal forms).
- Automatic modal re-opening upon validation errors with highlighted invalid fields.
- Graceful database exception handling with empty state views if database tables are not yet initialized.

---

## 🏛️ Architecture & Code Quality

- **Clean Layered Architecture**:
  - **Controllers**: Thin HTTP entry points with strict parameter and return type declarations.
  - **Data Transfer Objects (DTOs)**: Readonly, strongly typed objects (`AuthorDTO`, `BookDTO`, `LoanDTO`, `LoanFilterDTO`) to transfer structured data between layers.
  - **Service Layer**: Dedicated services (`AuthorService`, `BookService`, `LoanService`) containing all core domain logic.
  - **Form Requests**: Encapsulated validation rules, custom error messages, and uniqueness checks.
  - **Eloquent Models**: Type-casted attributes using Laravel 11 `casts(): array`, relationship definitions, query scopes, and PHPDoc annotations for full IDE/static analyzer support.
  - **Backed Enums**: `LoanStatus` enum (backed integer) for type-safe loan state management.
- **Strict Typing**: All classes use `declare(strict_types=1);` and explicit return/argument type hints.
- **Static Analysis & Linting**: Verified with **Larastan (PHPStan Level 5)** and **PHP-CS-Fixer (PSR-12)**.

---

## 🛠️ Tech Stack & Environment Requirements

- **PHP**: 8.3 / 8.5
- **Composer**: 2.x
- **Database**: MySQL 8.0+ (or SQLite)
- **Web Server**: Nginx / Laravel built-in development server
- **Frontend**: Blade, JavaScript, jQuery 3.7.1, Bootstrap 5.3.2, Font Awesome 6.5.0
- **Static Analysis & Code Style**: PHPStan (Larastan Level 5), PHP-CS-Fixer (PSR-12)
- **CI/CD**: GitLab CI (`.gitlab-ci.yml` — build, lint, analyze)
- **Containerization**: Docker, Docker Compose

---

## 🚀 How to Run the Project

### Option 1. Run via Docker Compose (Recommended)

The Docker environment includes **PHP 8.5-FPM**, **Nginx**, and **MySQL 8.0** containers.

1. **Clone the repository:**
   ```bash
   git clone <REPOSITORY_URL>
   cd TestLibraryManagementByLaravel
   ```

2. **Prepare the environment file:**
   ```bash
   cp .env.example .env
   ```

3. **Build and start containers:**
   ```bash
   docker compose up -d --build
   ```

4. **Install dependencies and generate application key:**
   ```bash
   docker compose exec app composer install
   docker compose exec app php artisan key:generate
   ```

5. **Run migrations and seed sample data:**
   ```bash
   docker compose exec app php artisan migrate:fresh --seed
   ```

The application will be accessible at: **[http://localhost:8000](http://localhost:8000)**  
(or the port defined in the `APP_PORT` environment variable).

---

### Option 2. Native Local Setup (Native PHP & MySQL)

1. **Install Composer dependencies:**
   ```bash
   composer install
   ```

2. **Configure environment `.env`:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

   Configure your local database credentials in the `.env` file:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=TestLibraryManagementByLaravel
   DB_USERNAME=root
   DB_PASSWORD=your_password
   ```

3. **Run database migrations and seeders:**
   ```bash
   php artisan migrate:fresh --seed
   ```

4. **Start the local development server:**
   ```bash
   php artisan serve
   ```

The application will be accessible at: **[http://localhost:8000](http://localhost:8000)**.

---

## ⚙️ Environment Configuration (`.env`)

Key environment variables:

| Variable | Description | Default Value |
| :--- | :--- | :--- |
| `APP_NAME` | Application name | `"Library Management"` |
| `APP_ENV` | Application environment | `local` |
| `APP_KEY` | Application encryption key | Generated via `php artisan key:generate` |
| `APP_DEBUG` | Debug mode | `true` |
| `APP_URL` | Base application URL | `http://localhost:8000` |
| `DB_CONNECTION` | Database driver | `mysql` |
| `DB_HOST` | Database host | `127.0.0.1` (or `mysql` inside Docker) |
| `DB_PORT` | Database port | `3306` (or custom local port, e.g. `1517`) |
| `DB_DATABASE` | Database name | `TestLibraryManagementByLaravel` |
| `DB_USERNAME` | Database username | `user` |
| `DB_PASSWORD` | Database user password | `password` |

---

## 🔍 Code Quality & Static Analysis

The project includes static analysis and code style checking tools:

| Command | Description |
| :--- | :--- |
| `composer phpstan` | Run static code analysis with **Larastan** (Level 5) |
| `composer cs-check` | Check code compliance with **PSR-12** standard (PHP-CS-Fixer) |
| `composer cs-fix` | Automatically fix code formatting according to PSR-12 |

---

## 📁 Project Structure

```text
TestLibraryManagementByLaravel/
├── .gitlab-ci.yml                 # GitLab CI/CD pipeline (build, lint, analyze)
├── .php-cs-fixer.php              # PHP-CS-Fixer code formatting configuration
├── phpstan.neon                   # PHPStan/Larastan static analysis configuration
├── docker-compose.yml             # Docker services definition (app, nginx, mysql)
├── docker/                        # Docker container configurations
│   ├── nginx/
│   │   └── default.conf           # Nginx virtual host configuration
│   └── php/
│       ├── Dockerfile             # PHP 8.5-FPM build with extensions (pdo_mysql, mbstring, etc.)
│       └── php.ini                # PHP runtime configuration
├── app/
│   ├── DTO/                       # Data Transfer Objects
│   │   ├── AuthorDTO.php          # Author payload DTO
│   │   ├── BookDTO.php            # Book payload DTO
│   │   ├── LoanDTO.php            # Book loan payload DTO
│   │   └── LoanFilterDTO.php      # Loan filter criteria DTO
│   ├── Enums/
│   │   └── LoanStatus.php         # Backed integer enum for loan statuses (active, returned, overdue)
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AuthorController.php # Author management controller
│   │   │   ├── BookController.php   # Book management controller
│   │   │   └── LoanController.php   # Loan and book return controller
│   │   └── Requests/
│   │       ├── AuthorRequest.php    # Author creation/update validation & duplicate rules
│   │       ├── BookRequest.php      # Book creation/update validation & duplicate rules
│   │       └── LoanRequest.php      # Book loan issuance validation
│   ├── Models/
│   │   ├── Author.php               # Author model (casts, relations, full_name accessor)
│   │   ├── Book.php                 # Book model (casts, available_copies accessor, active loans)
│   │   └── Loan.php                 # Loan model (casts, LoanStatus enum casting, overdue check)
│   ├── Providers/
│   │   └── AppServiceProvider.php   # Bootstrap 5 pagination & View Composers
│   └── Services/                  # Business Logic Layer
│       ├── AuthorService.php        # Author domain operations
│       ├── BookService.php          # Book domain operations & loan constraints
│       └── LoanService.php          # Loan issuance, returns, filtering & overdue handling
├── database/
│   ├── migrations/
│   │   ├── *_create_authors_table.php # Authors table (first_name, last_name)
│   │   ├── *_create_books_table.php   # Books table (title, publication_year, isbn, copies, FK author_id)
│   │   └── *_create_loans_table.php   # Loans table (reader_name, loan_date, due_date, status, FK book_id)
│   └── seeders/
│       ├── AuthorSeeder.php         # Authors seeder
│       ├── BookSeeder.php           # Books seeder with realistic records
│       ├── LoanSeeder.php           # Loans seeder with all statuses (active, returned, overdue)
│       └── DatabaseSeeder.php       # Main database seeder
├── resources/
│   └── views/
│       ├── layouts/
│       │   └── app.blade.php        # Main layout (navigation, alerts, tooltips, Bootstrap, jQuery)
│       ├── home.blade.php           # Welcome/home page
│       ├── authors/
│       │   ├── index.blade.php      # Authors list with expandable book lists & delete tooltips
│       │   └── _modal.blade.php     # Author create/edit modal dialog with validation errors
│       ├── books/
│       │   ├── index.blade.php      # Books list with pagination, copy badges & delete tooltips
│       │   └── _modal.blade.php     # Book create/edit modal dialog with validation errors
│       └── loans/
│           ├── index.blade.php      # Loans list, filter form, book returns & empty state
│           └── _modal.blade.php     # Book loan creation modal dialog with validation errors
└── routes/
    └── web.php                    # Application routes (CRUD endpoints for books, authors, loans)
```

---

## 📄 License

This project is licensed under the [MIT](LICENSE) License.
