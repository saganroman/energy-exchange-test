# Laravel Company Versioning API

A simple REST API for creating and updating company information with **data versioning support**.

---

## 🚀 Quick Start

1. Clone the repository:

```bash
git clone https://github.com/saganroman/energy-exchange-test.git
cd energy-exchange-test
```

2. Create the `.env` file:

```bash
cp .env.example .env
```

3. Start the Docker environment:

```bash
docker compose up -d
```

4. Run migrations:

```bash
docker compose exec app php artisan migrate
```

5. Access the API at:

```text
http://localhost:8000/api/company
```

---

## 📦 Features

### 1️⃣ Model Versioning

- Uses the `Versionable` trait for any model that needs versioning.
- Every change in a company is stored in the `model_versions` table.
- Supports **any model**, not just Company.
- The `model_versions` table has the following fields:
  - `versionable_id`
  - `versionable_type`
  - `version`
  - `data` (JSON containing the model fields)
  - `created_at` / `updated_at`

### 2️⃣ API Route `POST /api/company`

JSON parameters:

```json
{
    "name": "Ukrainian Energy Exchange LLC",
    "edrpou": "37027819",
    "address": "01001, Kyiv, Khreshchatyk St, 44"
}
```

Logic:
1. If a company with this `edrpou` **does not exist** → create a new company + first version → `status: created`
2. If the company **exists** and data has changed → create a new version → `status: updated`
3. If the data **has not changed** → do nothing → `status: duplicate`

Response example:

```json
{
    "status": "updated",
    "company_id": 1,
    "version": 2
}
```

### 3️⃣ API Route `GET /api/company/{edrpou}/versions`

Returns all versions of the company. JSON Resource format:

```json
{
  "data": [
    {
      "version": 1,
      "name": "Ukrainian Energy Exchange LLC",
      "edrpou": "37027819",
      "address": "01001, Kyiv, Khreshchatyk St, 44",
      "created_at": "2026-03-15 18:02:08"
    },
    {
      "version": 2,
      "name": "Ukrainian Energy Exchange LLC",
      "edrpou": "37027819",
      "address": "01001, Kyiv, Khreshchatyk St, 44, 2nd floor",
      "created_at": "2026-03-15 18:05:10"
    }
  ]
}
```

### 4️⃣ Middleware

- **EnsureJsonRequest** — ensures the API only accepts JSON requests.
- **ApiVersionMiddleware** — demonstrates API versioning via HTTP header:

```http
Accept: application/vnd.api+json;version=1
```

### 5️⃣ Running Tests

Tests are located in the `tests/Feature` folder. To run:

```bash
docker compose exec app php artisan test
```

- Uses `RefreshDatabase` — database resets after each test.
- Feature tests cover:
  - Company creation
  - Company updates and creating new versions
  - Duplicate company requests
  - Validation errors
  - Retrieving all versions via Resource

### 6️⃣ Recommendations

- Use **Seeders** to create initial companies so that the first version is automatically created.
- For local testing, use **SQLite in-memory database** via `.env.testing`:

```env
DB_CONNECTION=sqlite
DB_DATABASE=:memory:
```

### 7️⃣ License

This project is open-source and free to use. The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
