# AI Job Board (Dockerized)

> **Note**: This project heavily relies on **Docker (Laravel Sail)** for a seamless and standardized local development environment. 🐳

## 🚀 Overview

AI Job Board is a modern, SaaS-grade employment platform built with Laravel 11. It features a smart recommendation engine, an AI-powered interactive chatbot, real-time database notifications, and a beautiful, fully responsive user interface utilizing Glassmorphism and modern web aesthetics.

## 🛠 Tech Stack
- **Backend:** Laravel 11, PHP 8+
- **Frontend:** Blade, HTML5, Vanilla CSS (Variables, Flexbox, Grid), BoxIcons
- **Environment:** Docker, Laravel Sail
- **Database:** MySQL

## ⚙️ How to Install and Run Locally

Follow these steps to get the project up and running on your local machine using Docker:

### 1. Prerequisites
Make sure you have the following installed and running on your machine:
- [Docker Desktop](https://www.docker.com/products/docker-desktop/) (Must be running)
- [Git](https://git-scm.com/)

### 2. Clone the Repository
```bash
git clone https://github.com/haneen-elseidy/AI-Job-Board.git
cd AI-Job-Board
```

### 3. Install Dependencies
Run a temporary Docker container to install the PHP dependencies (this bypasses the need for local PHP):
```bash
docker run --rm \
    -u "$(id -u):$(id -g)" \
    -v "$(pwd):/var/www/html" \
    -w /var/www/html \
    laravelsail/php83-composer:latest \
    composer install --ignore-platform-reqs
```

### 4. Environment Configuration
Copy the example environment file:
```bash
cp .env.example .env
```
*Note: The default `.env` is already configured to work perfectly with Docker (Sail). No database configuration changes are needed.*

### 5. Start Docker Containers
Start the Laravel Sail environment in the background:
```bash
./vendor/bin/sail up -d
```

### 6. Setup Application & Database
Once the containers are successfully running, run the following commands to generate the app key, link the storage (for images/CVs), and run the database migrations along with the dummy data:
```bash
./vendor/bin/sail artisan key:generate
./vendor/bin/sail artisan storage:link
./vendor/bin/sail artisan migrate --seed --class=DummyDataSeeder
```
*Note: The seeder will populate the platform with categories, realistic jobs, fully-profiled candidates, and generate random job applications so the dashboards are filled with data!*

---

## 🔑 Test Accounts
You can test the platform using the pre-seeded accounts:

**👑 Admin Account:**
- **Email:** `haneen@aijobboard.com`
- **Password:** `password`

**👨‍💻 Candidate Accounts:**
- **Email:** `ahmed@test.com` | `sara@test.com`
- **Password:** `password`

---

## 🌟 Key Features
- **AI Recommendation Engine:** Automatically matches candidate skills and job titles to available jobs, providing compatibility percentages (Boosts for exact title/description matches).
- **Interactive AI Chatbot:** Queries the live database in real-time to advise candidates on missing skills based on market trends and suggests best-fit jobs.
- **Real-time Notifications:** Automated database notifications (with UI badges and dropdowns) for application status updates and new candidate submissions.
- **Modern Dashboards:** Separate, feature-rich dashboards for Admins (managing categories, jobs, candidates, and applications) and Candidates (managing profiles and applying to jobs).
