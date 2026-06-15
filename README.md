# Sistem Manajemen Freelance Project

Tugas Besar Mata Kuliah *Cloud Computing* — Tema 4: Sistem Manajemen Freelance Project

Aplikasi dashboard manajemen proyek freelance dengan arsitektur *microservices*: tracking proyek per klien, milestone & deadline, status pembayaran, dan invoice generator.

## Identitas

- Nama: Muhammad Azzam Luthfiansyah
- NIM: 1101210208
- Program Studi: S1 Teknik Telekomunikasi, Universitas Telkom

## Arsitektur


                 +-----------------------------+
   Browser ----->|  Gateway (Laravel+Blade)    |  Port 80
                  |  Session-based auth         |
                  +----------+---------+--------+
                  JWT Bearer |         | JWT Bearer
                              v         v
                +-------------------+ +------------------------+
                |  Auth Service     | |  Project Service        |
                |  Laravel + JWT    | |  Laravel REST API        |
                |  Port 8001        | |  Port 8002               |
                +---------+---------+ +----------+---------------+
                          v                       v
                   +-------------+         +-------------------+
                   |  user-db     |         |  project-db        |
                   |  MySQL 8.0   |         |  MySQL 8.0         |
                   +-------------+         +-------------------+


- *Gateway*: UI (Blade + Tailwind). Menyimpan JWT di session (server-side), memanggil Auth/Project Service via HTTP client.
- *Auth Service*: register/login/logout/me, menerbitkan JWT (claim sub = user id, role = admin/freelancer).
- *Project Service*: CRUD clients/projects/milestones/invoices. Memverifikasi JWT dengan JWT_SECRET yang sama dengan Auth Service, tanpa akses ke User DB.

## Tech Stack

- Laravel 12 (PHP 8.4)
- MySQL 8.0 (User DB & Project DB)
- SQLite (Gateway — session/cache lokal)
- JWT Auth: tymon/jwt-auth
- Tailwind CSS (via CDN)
- Docker & Docker Compose

## Role-Based Access Control (RBAC)

| Role | Akses |
|---|---|
| admin | Full CRUD pada seluruh data (semua user) |
| freelancer | CRUD hanya pada data miliknya sendiri (user_id sesuai token JWT) |

Akun admin default (dibuat via seeder): admin@freelance.test / adminpass123.

## Struktur Folder


.
README.md
docker-compose.yml
docs/
  API_DOCS.md
auth-service/      (Laravel - Auth Service)
  Dockerfile
  .env.example
project-service/   (Laravel - Project Service)
  Dockerfile
  .env.example
gateway/            (Laravel - Gateway/Frontend)
  Dockerfile
  .env.example


## Prasyarat

- Ubuntu Server 22.04/24.04 (atau VM/VPS sejenis)
- Docker & Docker Compose plugin

## Cara Menjalankan

### 1. Clone repository

bash
git clone <repo-url> freelance-project-manager
cd freelance-project-manager


### 2. Siapkan file .env

bash
for svc in auth-service project-service gateway; do
  cp $svc/.env.example $svc/.env
done


### 3. Build image

bash
docker compose build


### 4. Generate APP_KEY untuk tiap service

bash
docker compose run --rm auth-service php artisan key:generate
docker compose run --rm project-service php artisan key:generate
docker compose run --rm gateway php artisan key:generate


### 5. Generate JWT_SECRET (harus sama di auth-service dan project-service)

bash
docker compose run --rm auth-service php artisan jwt:secret


Salin nilai JWT_SECRET yang baru ditulis ke auth-service/.env, lalu tempelkan nilai yang sama ke project-service/.env pada baris JWT_SECRET=.

### 6. Jalankan semua service

bash
docker compose up -d


### 7. Migrasi dan seeder

bash
docker compose exec auth-service php artisan migrate --force
docker compose exec auth-service php artisan db:seed --force
docker compose exec project-service php artisan migrate --force
docker compose exec gateway php artisan migrate --force


### 8. Akses aplikasi

Buka http://<ip-server>/ di browser. Login dengan akun admin default, atau daftar akun freelancer baru melalui halaman Register.

## API Documentation

Lihat [docs/API_DOCS.md](docs/API_DOCS.md) untuk daftar lengkap endpoint Auth Service dan Project Service.

## Port Mapping

| Service | Port (host) |
|---|---|
| Gateway | 80 |
| Auth Service | 8001 |
| Project Service | 8002 |
