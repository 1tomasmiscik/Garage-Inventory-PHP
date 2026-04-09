<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

# Garage Inventory

A full-stack web application for managing car parts inventory, built with Laravel 11 and Vue 3.

## 📋 Features

### Core Functionality
- ✅ **Car Management**: Create, read, update, and delete cars
- ✅ **Part Management**: Create, read, update, and delete parts
- ✅ **Registration Tracking**: Track whether cars are registered with conditional validation
- ✅ **Relationships**: One car has many parts, one part belongs to one car
- ✅ **Cascade Delete**: Deleting a car automatically removes all associated parts

### Advanced Features
- 🔐 **Authentication**: Username-based login and registration system
- 🔍 **Filtering & Search**:
  - Cars: Search by name/registration, filter by registration status
  - Parts: Search by name/serial number, filter by car
- 📄 **Pagination**: Server-side pagination for all lists
- 🛡️ **Security**:
  - CSRF protection (session + cookie-based)
  - XSS protection headers
  - Rate limiting on auth and CRUD endpoints
  - Input sanitization and validation
  - Secure password hashing (bcrypt)
- 📚 **OpenAPI Documentation**: Interactive Swagger UI at `/docs`
- 🎨 **Responsive UI**: Bootstrap 5-based design
- ⚡ **SPA Experience**: Vue Router for seamless navigation

---

## 🛠️ Tech Stack

### Backend
- **Framework**: Laravel 11
- **Database**: MySQL 8.0+
- **Authentication**: Laravel session-based auth
- **Validation**: FormRequests with custom rules
- **API**: RESTful JSON API with Laravel Resources

### Frontend
- **Framework**: Vue 3 (Composition API)
- **Routing**: Vue Router
- **HTTP Client**: Axios
- **UI Framework**: Bootstrap 5.3
- **Build Tool**: Vite

### Testing
- **Unit Tests**: PHPUnit (12 tests covering models, scopes, validation, resources)
- **Feature Tests**: PHPUnit (40 tests covering CRUD, auth, filters, security)
- **Coverage**: Full coverage of critical paths

---

## 📦 Installation

### Prerequisites
- PHP 8.2+
- Composer 2.x
- Node.js 18+ & npm
- MySQL 8.0+

### Step 1: Clone Repository
```bash
git clone <repository-url>
cd GarageInventory
```

### Step 2: Install Dependencies
```bash
# Backend dependencies
composer install

# Frontend dependencies
npm install
```

### Step 3: Environment Configuration
```bash
# Copy example environment file
cp .env.example .env

# Generate application key
php artisan key:generate
```

Edit `.env` and configure your database:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=garage_inventory
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

### Step 4: Database Setup
```bash
# Create database
mysql -u root -p -e "CREATE DATABASE garage_inventory CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# Run migrations
php artisan migrate

# (Optional) Seed demo data
php artisan db:seed
```

### Step 5: Build Frontend Assets
```bash
# Development mode (with hot reload)
npm run dev

# Production build
npm run build
```

### Step 6: Start Development Server
```bash
# In one terminal: Laravel server
php artisan serve

# In another terminal: Vite dev server
npm run dev
```

Application will be available at `http://localhost:8000`

---

## 🚀 Usage

### Registration & Login
1. Visit `http://localhost:8000/register`
2. Create an account (username, name, password)
3. Login at `http://localhost:8000/login`

### Managing Cars
- **List**: Navigate to `/cars` (public)
- **Create**: Click "Create Car" (requires login)
- **Edit**: Click "Edit" button on any car row
- **Delete**: Click "Delete" button (confirms before deletion)
- **Filter**: Use search box or registration status dropdown

### Managing Parts
- **List**: Navigate to `/parts` (public)
- **Create**: Click "Create Part" (requires login)
- **Edit**: Click "Edit" button on any part row
- **Delete**: Click "Delete" button
- **Filter**: Search by name/serial or select a car from dropdown

### API Documentation
- Visit `http://localhost:8000/docs` (requires login)
- Interactive Swagger UI with "Try it out" functionality
- Automatically includes CSRF token handling

---

## 🧪 Testing

### Run All Tests
```bash
php artisan test
```

### Run Specific Test Suites
```bash
# Unit tests only
php artisan test --testsuite=Unit

# Feature tests only
php artisan test --testsuite=Feature
```

---

## 📂 Project Structure

```
GarageInventory/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Auth/
│   │   │   │   ├── LoginController.php
│   │   │   │   └── RegisterController.php
│   │   │   ├── CarController.php
│   │   │   ├── PartController.php
│   │   │   └── OpenApiController.php
│   │   ├── Middleware/
│   │   │   └── SetSecurityHeaders.php
│   │   ├── Requests/
│   │   │   ├── StoreCarRequest.php
│   │   │   ├── UpdateCarRequest.php
│   │   │   ├── StorePartRequest.php
│   │   │   └── UpdatePartRequest.php
│   │   └── Resources/
│   │       ├── CarResource.php
│   │       ├── PartResource.php
│   │       └── UserResource.php
│   └── Models/
│       ├── Car.php
│       ├── Part.php
│       └── User.php
├── database/
│   ├── factories/
│   │   ├── CarFactory.php
│   │   ├── PartFactory.php
│   │   └── UserFactory.php
│   ├── migrations/
│   │   ├── 0001_01_01_000000_create_users_table.php
│   │   ├── 2025_01_27_000001_create_sessions_table.php
│   │   ├── 2025_01_27_000003_create_cache_table.php
│   │   ├── 2025_10_26_164013_create_cars_table.php
│   │   └── [timestamp]_create_parts_table.php
│   └── seeders/
│       └── DemoSeeder.php
├── resources/
│   ├── js/
│   │   ├── router/
│   │   │   ├── components/
│   │   │   │   ├── auth/
│   │   │   │   │   ├── Login.vue
│   │   │   │   │   └── Register.vue
│   │   │   │   ├── cars/
│   │   │   │   │   ├── CarsIndex.vue
│   │   │   │   │   └── CarForm.vue
│   │   │   │   ├── parts/
│   │   │   │   │   ├── PartsIndex.vue
│   │   │   │   │   └── PartForm.vue
│   │   │   │   └── App.vue
│   │   │   └── index.js
│   │   ├── app.js
│   │   └── http.js
│   └── views/
│       └── app.blade.php
├── routes/
│   └── web.php
├── tests/
│   ├── Feature/
│   │   ├── AuthFlowTest.php
│   │   ├── AuthValidationTest.php
│   │   ├── CarCrudTest.php
│   │   ├── CarValidationTest.php
│   │   ├── CascadeDeleteTest.php
│   │   ├── FilteringTest.php
│   │   ├── GuestAuthorizationTest.php
│   │   ├── NotFoundTest.php
│   │   ├── OpenApiAccessTest.php
│   │   ├── PaginationBehaviorTest.php
│   │   ├── PartCrudTest.php
│   │   ├── PartValidationTest.php
│   │   ├── PartsEmbeddingTest.php
│   │   ├── ResponseHeadersTest.php
│   │   └── RouteAuthProtectionTest.php
│   └── Unit/
│       ├── CarModelScopesTest.php
│       ├── OpenApiSpecTest.php
│       ├── PartModelScopesTest.php
│       ├── RequestsValidationTest.php
│       ├── ResourcesTest.php
│       ├── SecurityHeadersMiddlewareTest.php
│       └── UserModelTest.php
├── .env.example
├── composer.json
├── package.json
├── phpunit.xml
├── vite.config.js
└── README.md
```

---

## 🔒 Security Features

### Authentication & Authorization
- Session-based authentication (secure cookies)
- CSRF protection on all state-changing requests
- Rate limiting (5 login attempts per minute)
- Authorization checks via FormRequests

### Input Validation
- Server-side validation using Laravel FormRequests
- Client-side validation with Vue reactive forms
- Conditional validation (e.g., `registration_number` required only if `is_registered`)
- Unique constraints on `registration_number` and `serialnumber`

### HTTP Security Headers
- `X-Frame-Options: DENY`
- `X-Content-Type-Options: nosniff`
- `X-XSS-Protection: 1; mode=block`
- `Referrer-Policy: strict-origin-when-cross-origin`
- `Content-Security-Policy` (production only)
- `Strict-Transport-Security` (production only)

### Database Security
- Prepared statements (Eloquent ORM prevents SQL injection)
- Mass assignment protection (`$fillable` whitelist)
- Password hashing (bcrypt)
- Foreign key constraints with cascade delete

---

## 📊 Database Schema

### Users Table
```sql
id (PK)
username (unique, max 50)
name
email (nullable)
password (hashed)
remember_token
created_at
updated_at
```

### Cars Table
```sql
id (PK)
name (max 150)
registration_number (nullable, unique, max 32)
is_registered (boolean, default false)
created_at
updated_at

CHECK CONSTRAINT: registration_number IS NOT NULL when is_registered = 1 (MySQL only)
```

### Parts Table
```sql
id (PK)
name (max 150)
serialnumber (unique, max 64)
car_id (FK -> cars.id, CASCADE ON DELETE)
created_at
updated_at
```

---

## 🎯 API Endpoints

### Authentication
- `POST /login` - Login with username/password
- `POST /register` - Create new user account
- `POST /logout` - Logout current user
- `GET /user` - Get current authenticated user

### Cars (Public Read, Auth Write)
- `GET /cars` - List cars (with filters & pagination)
- `GET /cars/{id}` - Show single car
- `POST /cars` - Create car (auth required)
- `PUT /cars/{id}` - Update car (auth required)
- `DELETE /cars/{id}` - Delete car (auth required)

### Parts (Public Read, Auth Write)
- `GET /parts` - List parts (with filters & pagination)
- `GET /parts/{id}` - Show single part
- `POST /parts` - Create part (auth required)
- `PUT /parts/{id}` - Update part (auth required)
- `DELETE /parts/{id}` - Delete part (auth required)

### Documentation
- `GET /docs` - Swagger UI (auth required)
- `GET /openapi.json` - OpenAPI 3.0 spec (auth required)

---

## 🧩 Model Relationships

```
User
 └─ (no direct relations in current version)

Car
 ├─ hasMany(Part)
 └─ Query Scopes:
     ├─ search($term) - name or registration_number LIKE
     └─ registered($flag) - filter by is_registered

Part
 ├─ belongsTo(Car)
 └─ Query Scopes:
     ├─ search($term) - name or serialnumber LIKE
     ├─ forCar($carId) - filter by car_id
     └─ forCarName($carName) - filter via car.name LIKE
```

---

## 📝 Validation Rules

### Car
- `name`: required, string, max 150
- `is_registered`: boolean (default false)
- `registration_number`: 
  - required **only if** `is_registered = 1`
  - nullable, string, max 32
  - unique across all cars
  - unique constraint ignores current record on update

### Part
- `name`: required, string, max 150
- `serialnumber`: required, string, max 64, unique
- `car_id`: required, integer, must exist in `cars` table

---

## 🚧 Development Notes

### Running Migrations
```bash
# Fresh migration (drops all tables)
php artisan migrate:fresh

# Fresh migration + seeders
php artisan migrate:fresh --seed
```

### Cache Clearing
```bash
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear
```

### Debugging
```bash
# Tail Laravel logs
tail -f storage/logs/laravel.log

# Check routes
php artisan route:list

# Tinker (interactive REPL)
php artisan tinker
```

---

## 🐛 Troubleshooting

### Issue: Vite manifest not found
**Solution**: Run `npm run dev` or `npm run build` before starting Laravel server.

### Issue: CSRF token mismatch (419)
**Solution**: 
- Clear browser cookies for `localhost`
- Restart Laravel server
- Ensure `APP_KEY` is set in `.env`

### Issue: Database connection failed
**Solution**:
- Verify MySQL is running: `mysql -u root -p`
- Check credentials in `.env`
- Ensure database exists: `CREATE DATABASE garage_inventory;`

### Issue: Tests fail on SQLite
**Solution**: Tests use SQLite in-memory. If CHECK constraint fails, ensure migration skips constraint on SQLite (already implemented).

---

## 📄 License

This project is open-source and available under the MIT License.

---

## 👤 Author

**Tomáš Miščík** (Interview Assignment)

---

## 🎓 Assignment Compliance Checklist

- ✅ Two models (Car, Part) with specified fields
- ✅ One-to-many relationship (Car hasMany Parts)
- ✅ Registration tracking (is_registered field)
- ✅ CRUD operations for both models
- ✅ Required field validation (name, serialnumber)
- ✅ Conditional validation (registration_number when registered)
- ✅ Database migrations
- ✅ Bootstrap UI design
- ✅ Laravel backend
- ✅ Vue.js frontend
- ✅ MySQL database
- ✅ **Bonus**: Filtering for Cars and Parts
- ✅ Code readability and best practices
- ✅ **Extra**: Authentication, OpenAPI docs, security headers, comprehensive tests

---

## 🔗 Quick Links

- [Laravel Documentation](https://laravel.com/docs/11.x)
- [Vue 3 Documentation](https://vuejs.org/)
- [Bootstrap 5 Documentation](https://getbootstrap.com/docs/5.3/)
- [OpenAPI Specification](https://swagger.io/specification/)

---

**Happy coding! 🚀**
