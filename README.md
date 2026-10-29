# Beatflix 🎵🎬

> A modern, full-featured web-based Music and Video Streaming & Content Management Platform built with **Laravel 11**, **MySQL**, **Bootstrap 5**, and **Vite**.

---

## 📖 Overview

**Beatflix** is an entertainment portal developed to provide users with an intuitive and responsive platform to discover, stream, and review songs and videos across various regional and international genres. 

The application offers dedicated interfaces for standard users (browsing, playing media, rating, leaving reviews, managing a cart/favorites list) and administrators (uploading tracks/videos, managing media metadata, moderating comments, and overseeing registered users).

---

## ✨ Features

### 🎧 User Features
- **Audio Streaming & Player**: Integrated custom audio player (**OyoPlayer**) supporting play, pause, progress seeking, and volume control.
- **Video Library**: Stream and watch high-quality video content categorized by language and genre.
- **Categorization & Filtering**: Browse media catalog filtered by **Album**, **Artist**, **Release Year**, **Genre**, and **Language**.
- **Search System**: Search tracks and videos in real time by title or keyword.
- **Rating & Reviews**: Leave comments and star ratings (1–10) on music tracks.
- **Cart / Favorites**: Add preferred tracks or albums to an individual user cart.
- **Authentication**: Secure user registration, login, and password management powered by Laravel UI.
- **Informational Pages**: Dedicated views for upcoming events and contact inquiries.

### 🛡️ Admin Features
- **Dashboard**: Centralized administrative control center.
- **Audio Management (CRUD)**:
  - Add new audio files with metadata (Title, Artist, Album, Year, Genre, Language, Cover Image).
  - Toggle audio visibility (`Active` / `Inactive`).
  - Edit track metadata and replace files.
  - Delete tracks from the database.
- **Video Management (CRUD)**:
  - Add new video files with metadata.
  - Toggle video visibility status.
  - Edit and delete video records.
- **User Management**: View all registered users with search functionality.
- **Comment Moderation**: Review user comments and delete inappropriate remarks.

---

## 🛠️ Technology Stack

| Layer | Technologies |
|---|---|
| **Backend Framework** | [Laravel 11.x](https://laravel.com/) (PHP 8.2+) |
| **Database** | [MySQL](https://www.mysql.com/) / MariaDB |
| **Frontend UI** | Blade Templates, HTML5, CSS3, SCSS, JavaScript (ES6) |
| **CSS Framework** | [Bootstrap 5.2.3](https://getbootstrap.com/) & FontAwesome Icons |
| **Asset Bundler** | [Vite 5.x](https://vitejs.dev/) with `laravel-vite-plugin` |
| **Audio Engine** | OyoPlayer custom audio player component |
| **HTTP Client** | Axios |
| **Authentication** | `laravel/ui` scaffolding with bcrypt password hashing |

---

## 📂 Project Directory Structure

The project follows standard, industry-standard Laravel application and repository organization:

```plaintext
Beatflix/
├── app/                      # Application core code (Controllers, Models, Middleware, Providers)
│   ├── Http/Controllers/     # Controllers (HomeController, ProductController, CommentController, etc.)
│   └── Models/               # Eloquent Models (User, Product, Video, Comment, Cart)
├── bootstrap/                # Application bootstrap and cache configuration
├── config/                   # Application configuration files (app, database, auth, etc.)
├── database/                 # Database migrations, factories, seeders, and SQL dumps
│   ├── factories/            # Model factories
│   ├── migrations/           # Database migration files
│   ├── seeders/              # Database seeders
│   └── sql/
│       └── beatflix.sql      # Complete MySQL database export & sample data
├── docs/                     # Project documentation and academic reports
│   └── eproject1.docx        # Comprehensive Project Report
├── public/                   # Public web root (CSS, JS, Images, Uploads, Vite builds)
│   ├── audio/                # Audio track files
│   ├── build/                # Vite compiled production assets (manifest, css, js)
│   ├── img/                  # Theme imagery and cover photos
│   └── prod/                 # Uploaded media assets
├── resources/                # Uncompiled frontend resources
│   ├── js/                   # Frontend JavaScript
│   ├── sass/                 # SCSS stylesheets
│   └── views/                # Blade template views (admin, auth, layouts, user views)
├── routes/
│   ├── console.php           # Console routes
│   └── web.php               # Application web routes
├── storage/                  # Framework storage (logs, cached views, sessions)
├── tests/                    # Feature and unit test suites
├── .env.example              # Template environment file
├── artisan                   # Laravel Artisan command-line executable
├── composer.json             # PHP dependencies configuration
├── package.json              # Node.js dependencies and frontend scripts
├── vite.config.js            # Vite build configuration
└── README.md                 # Project documentation
```

---

## 🗄️ Database Setup & Credentials

The complete database schema with pre-populated records is located at:
📁 **`database/sql/beatflix.sql`**

Key tables include:
- `users`: User credentials and role specification (`is_admin = 1` for admin, `0` for user).
- `products`: Audio tracks, metadata (Genre, Album, Artist, Year, Language, audio path, cover image), and status.
- `videos`: Video records and metadata.
- `comments`: User reviews and 1–10 star ratings per track.
- `carts`: User cart / favorite records.

### Default Accounts (from SQL Dump)
| Role | Email | Password |
|---|---|---|
| **Admin** | `admin@gmail.com` | *(Hashed in DB)* |
| **User** | `user@gmail.com` | *(Hashed in DB)* |

*(You can also register a new account directly via `/register` or seed new credentials).*

---

## 🚀 Getting Started & Installation

### Prerequisites
Ensure your system has the following installed:
- **PHP** >= 8.2 with OpenSSL, PDO, Mbstring, and Tokenizer extensions
- **Composer** >= 2.0
- **Node.js** >= 18.x & **npm**
- **MySQL** / MariaDB (e.g. via XAMPP, WAMP, or standalone service)

---

### Step-by-Step Setup

#### 1. Clone or Open the Repository
Open a terminal in the root `Beatflix` directory:
```bash
cd Beatflix
```

#### 2. Install Dependencies
Install PHP dependencies:
```bash
composer install
```

Install frontend Node dependencies:
```bash
npm install
```

#### 3. Configure the Environment
Copy `.env.example` to `.env` (if not already present):
```bash
copy .env.example .env
```

Generate the application encryption key:
```bash
php artisan key:generate
```

Verify your database configuration in `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=beatflix
DB_USERNAME=root
DB_PASSWORD=
```

#### 4. Import the Database
1. Create a MySQL database named `beatflix` (via phpMyAdmin or MySQL CLI):
   ```sql
   CREATE DATABASE beatflix;
   ```
2. Import the SQL dump:
   ```bash
   mysql -u root -p beatflix < database/sql/beatflix.sql
   ```
   *(Or import `database/sql/beatflix.sql` through phpMyAdmin).*

#### 5. Build Frontend Assets
Compile the Vite production assets:
```bash
npm run build
```
*(For development with Hot Module Replacement, run `npm run dev`)*

#### 6. Launch the Application
Start Laravel's built-in development server:
```bash
php artisan serve
```

Access the application in your browser at:
```
http://localhost:8000
```

---

## 🏗️ Production Build Guide

To generate or refresh the production build:

1. **Frontend Asset Bundling**:
   ```bash
   npm run build
   ```
   Compiles frontend assets into `public/build/`:
   - `public/build/manifest.json`
   - `public/build/assets/app-*.css`
   - `public/build/assets/app-*.js`

2. **Laravel Optimizations**:
   ```bash
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```

---

## 👥 Authors & Credits

- **Project Name**: Beatflix
- **Development Team**: 
  - Muhammad Hammad (Lead Developer)
  - Abdul Wahab
  - Tayyab Ali
  - Rayyan
  - Adnan
  - Usama
- **Academic Program**: ACCP Prime 2.0 (Semester II E-Project)
- **Institution**: Aptech Computer Education
- **Project Supervisor**: Miss Umema

---

## 📄 License

This project was built for academic and demonstration purposes. All rights reserved by the respective contributors.
