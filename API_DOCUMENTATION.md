# Library Management API Documentation

Base URL: `http://127.0.0.1:8000/api`

---

## 📚 Books Endpoints

### 1. Get All Books

**Endpoint:** `GET /books`

**Description:** Mengambil daftar semua buku dengan opsi filter dan pencarian.

**Query Parameters:**

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| `search` | string | No | Cari berdasarkan judul, pengarang, atau penerbit |
| `category` | string | No | Filter berdasarkan kategori (Fiksi, Non-Fiksi, Komik, Biografi, Teknologi, Sejarah, Sains) |
| `status` | string | No | Filter berdasarkan status (Tersedia, Dipinjam) |
| `per_page` | integer | No | Jumlah data per halaman (default: 10) |
| `page` | integer | No | Nomor halaman (default: 1) |

**Example Request:**

```bash
# Get all books
curl http://127.0.0.1:8000/api/books

# Search books
curl "http://127.0.0.1:8000/api/books?search=harry"

# Filter by category
curl "http://127.0.0.1:8000/api/books?category=Komik"

# Filter by status
curl "http://127.0.0.1:8000/api/books?status=Tersedia"

# Combine filters
curl "http://127.0.0.1:8000/api/books?category=Fiksi&status=Tersedia&per_page=5"
```

**Success Response (200 OK):**

```json
{
  "success": true,
  "message": "Books retrieved successfully",
  "data": [
    {
      "id": 1,
      "title": "Laskar Pelangi",
      "author": "Andrea Hirata",
      "publisher": "Bentang Pustaka",
      "publication_year": 2005,
      "pages": 529,
      "category": "Fiksi",
      "isbn": "978-979-3062-79-2",
      "status": "Tersedia",
      "created_at": "2025-11-14T14:28:42.000000Z",
      "updated_at": "2025-11-14T14:28:42.000000Z"
    }
  ],
  "meta": {
    "total": 10,
    "current_page": 1,
    "per_page": 10,
    "last_page": 1
  }
}
```

---

### 2. Get Single Book

**Endpoint:** `GET /books/{id}`

**Description:** Mengambil detail buku berdasarkan ID.

**URL Parameters:**

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| `id` | integer | Yes | ID buku |

**Example Request:**

```bash
curl http://127.0.0.1:8000/api/books/1
```

**Success Response (200 OK):**

```json
{
  "success": true,
  "message": "Book retrieved successfully",
  "data": {
    "id": 1,
    "title": "Laskar Pelangi",
    "author": "Andrea Hirata",
    "publisher": "Bentang Pustaka",
    "publication_year": 2005,
    "pages": 529,
    "category": "Fiksi",
    "isbn": "978-979-3062-79-2",
    "status": "Tersedia",
    "created_at": "2025-11-14T14:28:42.000000Z",
    "updated_at": "2025-11-14T14:28:42.000000Z"
  }
}
```

**Error Response (404 Not Found):**

```json
{
  "success": false,
  "message": "Book not found"
}
```

---

### 3. Create New Book

**Endpoint:** `POST /books`

**Description:** Menambahkan buku baru ke database.

**Headers:**

```
Content-Type: application/json
Accept: application/json
```

**Request Body:**

| Field | Type | Required | Validation |
|-------|------|----------|------------|
| `title` | string | Yes | Max 255 characters |
| `author` | string | Yes | Max 255 characters |
| `publisher` | string | Yes | Max 255 characters |
| `publication_year` | integer | Yes | Between 1000 and current year + 1 |
| `pages` | integer | Yes | Minimum 1 |
| `category` | string | Yes | One of: Fiksi, Non-Fiksi, Komik, Biografi, Teknologi, Sejarah, Sains |
| `isbn` | string | Yes | Must be unique |
| `status` | string | Yes | One of: Tersedia, Dipinjam |

**Example Request:**

```bash
curl -X POST http://127.0.0.1:8000/api/books \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "title": "The Great Gatsby",
    "author": "F. Scott Fitzgerald",
    "publisher": "Scribner",
    "publication_year": 1925,
    "pages": 180,
    "category": "Fiksi",
    "isbn": "978-0-7432-7356-5",
    "status": "Tersedia"
  }'
```

**PowerShell Example:**

```powershell
$body = @{
    title = "The Great Gatsby"
    author = "F. Scott Fitzgerald"
    publisher = "Scribner"
    publication_year = 1925
    pages = 180
    category = "Fiksi"
    isbn = "978-0-7432-7356-5"
    status = "Tersedia"
} | ConvertTo-Json

Invoke-WebRequest -Uri "http://127.0.0.1:8000/api/books" `
  -Method POST `
  -Body $body `
  -ContentType "application/json"
```

**Success Response (201 Created):**

```json
{
  "success": true,
  "message": "Book created successfully",
  "data": {
    "title": "The Great Gatsby",
    "author": "F. Scott Fitzgerald",
    "publisher": "Scribner",
    "publication_year": 1925,
    "pages": 180,
    "category": "Fiksi",
    "isbn": "978-0-7432-7356-5",
    "status": "Tersedia",
    "updated_at": "2025-11-14T15:30:00.000000Z",
    "created_at": "2025-11-14T15:30:00.000000Z",
    "id": 11
  }
}
```

**Error Response (422 Unprocessable Entity):**

```json
{
  "message": "The isbn has already been taken.",
  "errors": {
    "isbn": [
      "The isbn has already been taken."
    ]
  }
}
```

---

### 4. Update Book

**Endpoint:** `PUT /books/{id}` or `PATCH /books/{id}`

**Description:** Mengupdate data buku yang sudah ada.

**URL Parameters:**

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| `id` | integer | Yes | ID buku yang akan diupdate |

**Headers:**

```
Content-Type: application/json
Accept: application/json
```

**Request Body:**

Semua field bersifat optional (gunakan `PATCH`), tapi jika menggunakan `PUT` semua field harus dikirim.

| Field | Type | Required | Validation |
|-------|------|----------|------------|
| `title` | string | No | Max 255 characters |
| `author` | string | No | Max 255 characters |
| `publisher` | string | No | Max 255 characters |
| `publication_year` | integer | No | Between 1000 and current year + 1 |
| `pages` | integer | No | Minimum 1 |
| `category` | string | No | One of: Fiksi, Non-Fiksi, Komik, Biografi, Teknologi, Sejarah, Sains |
| `isbn` | string | No | Must be unique (except current book) |
| `status` | string | No | One of: Tersedia, Dipinjam |

**Example Request (Update Status Only):**

```bash
curl -X PUT http://127.0.0.1:8000/api/books/1 \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "status": "Dipinjam"
  }'
```

**PowerShell Example:**

```powershell
$body = @{
    status = "Dipinjam"
} | ConvertTo-Json

Invoke-WebRequest -Uri "http://127.0.0.1:8000/api/books/1" `
  -Method PUT `
  -Body $body `
  -ContentType "application/json"
```

**Success Response (200 OK):**

```json
{
  "success": true,
  "message": "Book updated successfully",
  "data": {
    "id": 1,
    "title": "Laskar Pelangi",
    "author": "Andrea Hirata",
    "publisher": "Bentang Pustaka",
    "publication_year": 2005,
    "pages": 529,
    "category": "Fiksi",
    "isbn": "978-979-3062-79-2",
    "status": "Dipinjam",
    "created_at": "2025-11-14T14:28:42.000000Z",
    "updated_at": "2025-11-14T15:35:00.000000Z"
  }
}
```

**Error Response (404 Not Found):**

```json
{
  "success": false,
  "message": "Book not found"
}
```

---

### 5. Delete Book

**Endpoint:** `DELETE /books/{id}`

**Description:** Menghapus buku dari database.

**URL Parameters:**

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| `id` | integer | Yes | ID buku yang akan dihapus |

**Example Request:**

```bash
curl -X DELETE http://127.0.0.1:8000/api/books/1 \
  -H "Accept: application/json"
```

**PowerShell Example:**

```powershell
Invoke-WebRequest -Uri "http://127.0.0.1:8000/api/books/1" `
  -Method DELETE
```

**Success Response (200 OK):**

```json
{
  "success": true,
  "message": "Book deleted successfully"
}
```

**Error Response (404 Not Found):**

```json
{
  "success": false,
  "message": "Book not found"
}
```

---

## 📋 Response Format

Semua response menggunakan format JSON standar:

### Success Response

```json
{
  "success": true,
  "message": "Action successful",
  "data": { /* data object or array */ },
  "meta": { /* optional pagination info */ }
}
```

### Error Response

```json
{
  "success": false,
  "message": "Error description"
}
```

### Validation Error Response (422)

```json
{
  "message": "The given data was invalid.",
  "errors": {
    "field_name": [
      "Error message 1",
      "Error message 2"
    ]
  }
}
```

---

## 🔐 CORS Configuration

CORS sudah dikonfigurasi untuk menerima request dari frontend. Frontend URL yang diizinkan:

- `http://localhost:8080`
- `http://localhost:8081`
- `http://127.0.0.1:8080`
- `http://127.0.0.1:8081`

---

## 📊 Database Schema

### Books Table

| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| `id` | BIGINT | PRIMARY KEY, AUTO_INCREMENT | ID unik buku |
| `title` | VARCHAR(255) | NOT NULL | Judul buku |
| `author` | VARCHAR(255) | NOT NULL | Nama pengarang |
| `publisher` | VARCHAR(255) | NOT NULL | Nama penerbit |
| `publication_year` | YEAR | NOT NULL | Tahun terbit |
| `pages` | INTEGER | NOT NULL | Jumlah halaman |
| `category` | ENUM | NOT NULL | Kategori buku |
| `isbn` | VARCHAR(255) | UNIQUE, NOT NULL | Nomor ISBN |
| `status` | ENUM | DEFAULT 'Tersedia' | Status ketersediaan |
| `created_at` | TIMESTAMP | NULL | Waktu dibuat |
| `updated_at` | TIMESTAMP | NULL | Waktu diupdate |

**Category Values:**
- Fiksi
- Non-Fiksi
- Komik
- Biografi
- Teknologi
- Sejarah
- Sains

**Status Values:**
- Tersedia
- Dipinjam

---

## 🧪 Testing Examples

### Test with cURL

```bash
# 1. Get all books
curl http://127.0.0.1:8000/api/books

# 2. Search book by title
curl "http://127.0.0.1:8000/api/books?search=harry"

# 3. Create new book
curl -X POST http://127.0.0.1:8000/api/books \
  -H "Content-Type: application/json" \
  -d '{"title":"Test Book","author":"Test Author","publisher":"Test Pub","publication_year":2024,"pages":100,"category":"Teknologi","isbn":"978-1-234-56789-0","status":"Tersedia"}'

# 4. Update book status
curl -X PUT http://127.0.0.1:8000/api/books/1 \
  -H "Content-Type: application/json" \
  -d '{"status":"Dipinjam"}'

# 5. Delete book
curl -X DELETE http://127.0.0.1:8000/api/books/1
```

### Test with PowerShell

```powershell
# 1. Get all books
Invoke-WebRequest -Uri "http://127.0.0.1:8000/api/books" | Select-Object -ExpandProperty Content

# 2. Create new book
$body = @{
    title = "Test Book"
    author = "Test Author"
    publisher = "Test Publisher"
    publication_year = 2024
    pages = 100
    category = "Teknologi"
    isbn = "978-1-234-56789-0"
    status = "Tersedia"
} | ConvertTo-Json

Invoke-WebRequest -Uri "http://127.0.0.1:8000/api/books" -Method POST -Body $body -ContentType "application/json"

# 3. Update book
$updateBody = @{ status = "Dipinjam" } | ConvertTo-Json
Invoke-WebRequest -Uri "http://127.0.0.1:8000/api/books/1" -Method PUT -Body $updateBody -ContentType "application/json"

# 4. Delete book
Invoke-WebRequest -Uri "http://127.0.0.1:8000/api/books/1" -Method DELETE
```

---

## 🔗 Related Documentation

- **Frontend Documentation**: `library-app-frontend/README.md`
- **Laravel Framework**: https://laravel.com/docs/12.x
- **Database Migrations**: `library-app/database/migrations/`

---

## 📞 Support

Untuk pertanyaan atau issue, silakan hubungi developer atau buka issue di repository project.

**Version:** 1.0.0  
**Last Updated:** November 14, 2025
