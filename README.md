# Demo Hub 🎵

Demo Hub is a collaborative web platform designed for musicians, bands, and music creators. It enables seamless sharing and tracking of audio demos, song details, and group schedules in one centralized hub.

---

## 🌟 Key Features

### 👥 Collaborative Group & Band Management
- Organize into groups/bands to collaborate on specific music projects.
- Manage group permissions, member access roles, and project files.

### 💿 Song & Audio Demo Management
- Upload, edit, and play audio demos directly inside the application.
- Associate multiple audio demos with unified song/track entries.
- Toggle listener access controls for non-members to audit or review files.

### 📅 Dynamic Group Calendar & Scheduler
- Integrated with **FullCalendar** to organize rehearsals, gig dates, and recording sessions.
- Easily toggle and view schedules filtered by specific collaborating groups.
- Supports interactive drag-and-drop, event resizing, and click-to-edit modal overlays.
- Dynamic keyword search filter for all calendar events.

### 🔐 Authentication & Google OAuth
- Secure traditional register/login flow.
- Fast social login via **Google OAuth 2.0** with automatic profile verification.

### 🇯🇵/🇬🇧 Dual-Language Interface (Localization)
- Fully localized interface supports switching dynamically between **Japanese (日本語)** and **English (English)**.

---

## 🛠 Tech Stack

- **Backend Framework**: [Laravel 12](https://laravel.com/)
- **Frontend Engine**: [Livewire v3](https://livewire.laravel.com/) (using Volt and Flux UI components)
- **Styling**: [Tailwind CSS v4](https://tailwindcss.com/)
- **Assets Bundler**: [Vite](https://vite.dev/)
- **Database**: MySQL / SQLite (supports custom environment connections)
- **Interactive Calendar**: [FullCalendar v6](https://fullcalendar.io/) & jQuery

---

## ⚙️ Installation & Setup

### Prerequisites
Make sure you have the following installed on your machine:
- PHP `^8.2`
- Composer
- Node.js & npm

### 1. Clone the Repository
```bash
git clone https://github.com/MasaruYoshikawa/demo-hub.git
cd demo-hub
```

### 2. Install Dependencies
Install PHP packages:
```bash
composer install
```

Install frontend Node packages:
```bash
npm install
```

### 3. Environment Configuration
Copy the `.env.example` file to `.env`:
```bash
cp .env.example .env
```

Open `.env` and configure your database, mail server, and Google OAuth credentials:
```env
APP_NAME="Demo Hub"
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database_name
DB_USERNAME=your_database_username
DB_PASSWORD=your_database_password

# Google OAuth Setup
GOOGLE_CLIENT_ID="your-google-client-id"
GOOGLE_SECRET_ID="your-google-client-secret"
GOOGLE_REDIRECT_URL="http://127.0.0.1:8000/auth/google/callback"

# Application Fallback Admin Email
ADMIN_EMAIL="admin@example.com"
```

### 4. Generate Application Key
```bash
php artisan key:generate
```

### 5. Run Database Migrations
```bash
php artisan migrate
```

### 6. Build Assets
Compile Tailwind and JS assets for production:
```bash
npm run build
```

### 7. Run the Application
Start the local development server:
```bash
php artisan serve
```
Open [http://127.0.0.1:8000](http://127.0.0.1:8000) in your browser!

---

## 🧪 Testing

The project uses [Pest PHP](https://pestphp.com/) for unit and feature testing. To run the automated tests:
```bash
php artisan test
```

---

## 📄 License
This project is open-sourced under the [MIT License](LICENSE).
