# API Documentation — Sistem Manajemen Freelance Project

Semua response dalam format JSON. Endpoint Project Service memerlukan header:

Authorization: Bearer <JWT_TOKEN>

JWT didapatkan dari Auth Service setelah login/register.

---

## Auth Service — http://localhost:8001/api

### POST /register
Mendaftarkan user baru.

Request body:
json
{
  "name": "Jane Doe",
  "email": "jane@example.com",
  "password": "password123",
  "password_confirmation": "password123",
  "role": "freelancer"
}

role opsional (admin | freelancer), default freelancer.

Response 201 Created:
json
{
  "message": "User registered successfully",
  "user": { "id": 1, "name": "Jane Doe", "email": "jane@example.com", "role": "freelancer" },
  "token": "eyJ..."
}


### POST /login
Request body:
json
{ "email": "jane@example.com", "password": "password123" }

Response 200 OK: sama seperti register (token + user).

### GET /me
Header: Authorization: Bearer <token>. Mengembalikan data user yang sedang login.

### POST /logout
Header: Authorization: Bearer <token>. Menginvalidasi token (blacklist).

---

## Project Service — http://localhost:8002/api

Semua endpoint di bawah memerlukan Authorization: Bearer <token>.

*RBAC*: role admin dapat mengakses seluruh data. Role freelancer hanya dapat mengakses data miliknya sendiri (user_id sesuai sub pada JWT). Akses ke data milik user lain menghasilkan 403 Forbidden.

### Clients

| Method | Endpoint | Deskripsi |
|---|---|---|
| GET | /clients | List clients (milik sendiri, atau semua jika admin) |
| POST | /clients | Buat client baru |
| GET | /clients/{id} | Detail client + daftar project |
| PUT | /clients/{id} | Update client |
| DELETE | /clients/{id} | Hapus client |

Request body (POST/PUT):
json
{ "name": "PT Maju Jaya", "company": "Maju Jaya Corp", "email": "contact@majujaya.com", "phone": "08123456789" }


### Projects

| Method | Endpoint | Deskripsi |
|---|---|---|
| GET | /projects | List projects |
| POST | /projects | Buat project baru |
| GET | /projects/{id} | Detail project + client, milestones, invoices |
| PUT | /projects/{id} | Update project |
| DELETE | /projects/{id} | Hapus project |

Request body (POST/PUT):
json
{
  "client_id": 1,
  "title": "Website Redesign",
  "description": "Redesign company website",
  "status": "ongoing",
  "start_date": "2026-06-15",
  "deadline": "2026-07-15"
}

status: ongoing | completed | cancelled

### Milestones (nested di bawah project)

| Method | Endpoint | Deskripsi |
|---|---|---|
| GET | /projects/{project}/milestones | List milestones |
| POST | /projects/{project}/milestones | Tambah milestone |
| PUT | /projects/{project}/milestones/{id} | Update milestone |
| DELETE | /projects/{project}/milestones/{id} | Hapus milestone |

Request body:
json
{ "title": "Wireframe selesai", "description": null, "due_date": "2026-06-25", "status": "pending" }

status: pending | in_progress | done

### Invoices (nested di bawah project)

| Method | Endpoint | Deskripsi |
|---|---|---|
| GET | /projects/{project}/invoices | List invoices |
| POST | /projects/{project}/invoices | Tambah invoice |
| PUT | /projects/{project}/invoices/{id} | Update invoice |
| DELETE | /projects/{project}/invoices/{id} | Hapus invoice |

Request body:
json
{ "amount": 5000000, "status": "unpaid", "issued_date": "2026-06-15", "due_date": "2026-06-30" }

status: unpaid | paid | overdue. Saat status diubah menjadi paid, field paid_at otomatis diisi timestamp saat itu.

---

## Error Responses

| Status | Arti |
|---|---|
| 401 | Token tidak ada / tidak valid / expired |
| 403 | Role/ownership tidak sesuai (RBAC) |
| 404 | Resource tidak ditemukan |
| 422 | Validasi input gagal (lihat field errors) |
| 500 | Internal server error |
