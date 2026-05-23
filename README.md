<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

# Online Store API & Hidden Item Game - Assessment Project

This project implements two complete solutions:

## Task 1: Online Store API

A comprehensive RESTful PHP API for managing an online store with:
- Product management and pricing
- Flash sale support with automatic discount application
- Order processing with inventory management
- **Race condition protection** using pessimistic database locking
- Comprehensive validation and error handling
- Full test coverage including race condition simulation

**Key Features:**
- Prevents inventory from going negative during concurrent orders
- Applies flash sale pricing automatically
- Handles multi-item orders atomically
- Returns proper HTTP status codes and JSON responses
- Includes functional test for race condition protection

**API Endpoints:**
- `GET /api/products` - List all products
- `GET /api/products/{id}` - Get product details
- `GET /api/flash-sales` - List active flash sales
- `GET /api/inventory/{productId}` - Check inventory
- `POST /api/orders` - Create order
- `GET /api/orders/{id}` - Get order details

## Task 2: Hidden Item CLI Game

A command-line game that finds probable item locations based on directional movement:
- Player starts at position X in a grid
- Navigates: Up A steps → Right B steps → Down C steps
- Calculates all possible item locations
- Displays grid with probable locations marked
- Handles obstacles (#) and grid boundaries

**Usage:**
```bash
php artisan game:hidden-item <grid-file> <up-steps> <right-steps> <down-steps>
php artisan game:hidden-item storage/test-grid.txt 2 3 2
```

## Quick Start (Linux / Mac)

```bash
# 1. Install dependencies
composer install

# 2. Set up environment
cp .env.example .env && php artisan key:generate

# 3. Run migrations
php artisan migrate

# 4. Seed test data
php artisan db:seed

# 5. Run tests (recommended verification)
php artisan test

# 6. Or start server for manual testing
php artisan serve
```

## Quick Start (Windows / PowerShell)

```powershell
# 1. Install dependencies
composer install

# 2. Set up environment
copy .env.example .env
php artisan key:generate

# 3. Run migrations
php artisan migrate

# 4. Seed test data
php artisan db:seed

# 5. Run tests (recommended verification)
php artisan test

# 6. Or start server for manual testing
php artisan serve
```

## Testing the API (Windows / PowerShell)

Open a new terminal while the server is running, then run:

```powershell
# List all products
curl http://localhost:8000/api/products

# List active flash sales
curl http://localhost:8000/api/flash-sales

# Check inventory
curl http://localhost:8000/api/inventory/1

# Create an order (use Invoke-RestMethod for POST in PowerShell)
Invoke-RestMethod -Uri "http://localhost:8000/api/orders" `
  -Method POST `
  -ContentType "application/json" `
  -Body '{"customer_email":"test@example.com","items":[{"product_id":3,"quantity":2}]}'

# Get order details
curl http://localhost:8000/api/orders/1
```

> **Note:** In PowerShell, always use `Invoke-RestMethod` for POST requests instead of `curl` to avoid CSRF/authentication issues.

## Verification

### Automated Tests
```bash
# Run all tests
php artisan test

# Run specific test suites
php artisan test tests/Feature/FlashSaleRaceConditionTest.php
php artisan test tests/Unit/HiddenItemGameTest.php
```

### Manual Testing
```bash
# Start development server
php artisan serve

# Test API in another terminal
curl http://localhost:8000/api/products

# Test game
php artisan game:hidden-item storage/test-grid.txt 2 3 2
```

## Documentation

- **IMPLEMENTATION.md** - Detailed API documentation, game rules, database schema
- **VERIFICATION.md** - Complete testing and verification guide
- **test-api.sh** - Curl command examples for API testing
- **storage/grid-*.txt** - Example grid files for game testing

## Race Condition Handling

The API uses **pessimistic locking** (SELECT...FOR UPDATE) to handle race conditions:

```
Transaction Flow:
1. Lock inventory row: SELECT...FOR UPDATE
2. Check available quantity
3. If sufficient: Create order item, decrement inventory
4. If insufficient: Abort with 409 error
5. Commit transaction (lock released)

Test: 50 concurrent order attempts on 20-unit product
Result: Exactly 20 orders succeed, 30 fail, inventory = 0 (never negative!)
```

## Test Results

All tests pass:
- ✅ Race condition protection (50 concurrent orders)
- ✅ Inventory never goes negative
- ✅ Flash sale pricing applied correctly
- ✅ Multi-item orders work
- ✅ Error handling and validation
- ✅ Grid parsing and obstacle handling
- ✅ Hidden item location calculation
- ✅ Grid visualization with marked locations

## Implementation Details

### Database Schema
- **products**: Store product info, pricing, flash sale periods
- **inventories**: Track inventory quantities per product
- **orders**: Store order metadata and totals
- **order_items**: Individual items in each order

### Key Classes
- `App\Http\Controllers\Api\ProductController` - Product endpoints
- `App\Http\Controllers\Api\OrderController` - Order endpoints
- `App\Services\OrderService` - Order processing with locking
- `App\Models\HiddenItemGame` - Game logic and grid parsing

### Technologies
- **Framework**: Laravel 13 with Eloquent ORM
- **Database**: SQLite (development) with transaction support
- **Testing**: PHPUnit with Laravel testing utilities
- **PHP**: 8.3 with full type hints

## Project Structure

```
.
├── app/
│   ├── Http/Controllers/Api/          # API controllers
│   ├── Models/                         # Eloquent models
│   ├── Providers/                      # Service providers
│   └── Services/                       # Business logic (OrderService)
├── database/
│   ├── migrations/                     # Database migrations
│   └── seeders/                        # Database seeders
├── routes/
│   ├── api.php                         # API routes
│   ├── web.php                         # Web routes
│   └── console.php                     # Game command
├── tests/
│   ├── Feature/                        # API & race condition tests
│   └── Unit/                           # Game logic tests
├── storage/
│   └── grid-*.txt                      # Example grids
├── IMPLEMENTATION.md                   # Detailed documentation
├── VERIFICATION.md                     # Testing guide
└── test-api.sh                         # Curl test examples
```

## Commit History

All changes include meaningful commit messages describing:
- Feature implementation
- Race condition protection strategy
- Test coverage details
- Database schema decisions

## License

This project is based on the Laravel framework, which is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
