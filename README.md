
# 🐳 Laravel + PostgreSQL Docker Application

A complete **Laravel** application with **PostgreSQL** database, **Nginx**, and **Docker containerization** for development and production-ready environments.

---

## ⚡ Quick Start

Follow these **3 easy steps** to get started:

### 1️⃣ Clone the Repository

```bash
git clone <your-repository-url> booking_togo_laravel
```

### 2️⃣ Go to Project Directory

```bash
cd booking_togo_laravel
```

### 3️⃣ Start with Docker Compose

```bash
docker-compose up -d
```

Then access your app at 👉 **[http://localhost:8080](http://localhost:8080)**

---

## ⚙️ Environment Setup

Before starting, copy the environment file:

```bash
cp src/.env.example src/.env
```

Update database credentials inside `.env`:

```env
APP_NAME=BookingTogo
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=pgsql
DB_HOST=postgres
DB_PORT=5432
DB_DATABASE=golang_db
DB_USERNAME=postgres
DB_PASSWORD=password
```

Generate the Laravel key:

```bash
docker exec -it laravel-app php artisan key:generate
```

## 📁 Project Structure

```
BOOKING_TOGO_LARAVEL/
├── docker-compose.yml          # Docker Compose configuration
├── nginx/                      # Nginx config
│   └── default.conf
├── php/                        # PHP-FPM Dockerfile
│   └── Dockerfile
├── src/                        # Laravel application source
│   ├── app/
│   ├── bootstrap/
│   ├── config/
│   ├── database/
│   ├── public/
│   ├── resources/
│   ├── routes/
│   ├── storage/
│   └── tests/
└── README.md
```

---

## 🧩 Docker Services

| Service       | Description               | Port |
| ------------- | ------------------------- | ---- |
| `laravel-app` | Laravel PHP-FPM container | 9000 |
| `nginx`       | Nginx web server          | 8080 |
| `db`          | PostgreSQL database       | 5432 |

---

## 🧠 Common Commands

| Command                                               | Description              |
| ----------------------------------------------------- | ------------------------ |
| `docker-compose up -d`                                | Start all containers     |
| `docker-compose down`                                 | Stop all containers      |
| `docker-compose exec laravel-app php artisan migrate` | Run migrations           |
| `docker-compose exec laravel-app composer install`    | Install dependencies     |
| `docker-compose exec laravel-app php artisan tinker`  | Open interactive console |



---

Apakah kamu mau saya bantu tambahkan bagian **contoh docker-compose.yml + Dockerfile (php dan nginx)** yang sesuai dengan struktur folder kamu (`nginx/`, `php/`, `src/`) biar bisa langsung jalan dari README ini?
