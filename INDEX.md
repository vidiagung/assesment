# Project Index & Navigation Guide

## Quick Navigation

### 📋 Start Here
1. **[README.md](README.md)** - Project overview and quick start
2. **[COMPLETION_SUMMARY.md](COMPLETION_SUMMARY.md)** - What was implemented
3. **[IMPLEMENTATION_CHECKLIST.md](IMPLEMENTATION_CHECKLIST.md)** - Detailed checklist of all requirements

### 📚 Documentation
- **[IMPLEMENTATION.md](IMPLEMENTATION.md)** - Detailed technical documentation
  - Full API reference
  - Game rules and examples
  - Database schema
  - Technical decisions

- **[VERIFICATION.md](VERIFICATION.md)** - How to verify everything works
  - Test running instructions
  - Manual testing guide
  - Expected output examples
  - Troubleshooting

- **[GIT_COMMITS.md](GIT_COMMITS.md)** - Git commit strategy
  - Suggested commit messages
  - How to make proper commits
  - Commit message format

### 🧪 Testing
- **[tests/Feature/FlashSaleRaceConditionTest.php](tests/Feature/FlashSaleRaceConditionTest.php)**
  - 6 comprehensive race condition tests
  - Tests for inventory protection, flash sales, validation

- **[tests/Unit/HiddenItemGameTest.php](tests/Unit/HiddenItemGameTest.php)**
  - 7 comprehensive game logic tests
  - Tests for grid parsing, pathfinding, error handling

### 🎮 Game Files
- **[storage/test-grid.txt](storage/test-grid.txt)** - Basic test grid
- **[storage/grid-large.txt](storage/grid-large.txt)** - Large grid
- **[storage/grid-obstacles.txt](storage/grid-obstacles.txt)** - Grid with obstacles
- **[storage/grid-small.txt](storage/grid-small.txt)** - Minimal grid

### 🛠️ API Testing
- **[test-api.sh](test-api.sh)** - Curl command examples for API testing

---

## Project Structure

```
Online Store API & Hidden Item Game
│
├── Documentation
│   ├── README.md                          ← START HERE
│   ├── IMPLEMENTATION.md                  ← Detailed docs
│   ├── VERIFICATION.md                    ← Testing guide
│   ├── COMPLETION_SUMMARY.md              ← What was built
│   ├── IMPLEMENTATION_CHECKLIST.md        ← Full checklist
│   ├── GIT_COMMITS.md                     ← Commit strategy
│   └── INDEX.md (this file)               ← Navigation guide
│
├── Application Code
│   └── app/
│       ├── Http/Controllers/Api/
│       │   ├── ProductController.php      (products, flash sales, inventory)
│       │   └── OrderController.php        (orders)
│       ├── Services/
│       │   └── OrderService.php           (race condition protection)
│       ├── Models/
│       │   ├── Product.php
│       │   ├── Order.php
│       │   ├── OrderItem.php
│       │   ├── Inventory.php
│       │   ├── HiddenItemGame.php         (game logic)
│       │   └── User.php
│       └── Providers/
│           └── AppServiceProvider.php
│
├── Database
│   ├── migrations/
│   │   ├── create_products_table.php
│   │   ├── create_inventories_table.php
│   │   ├── create_orders_table.php
│   │   └── create_order_items_table.php
│   └── seeders/
│       └── DatabaseSeeder.php
│
├── Routes
│   ├── web.php                            (API endpoints)
│   └── console.php                        (Game command)
│
├── Tests
│   ├── Feature/
│   │   └── FlashSaleRaceConditionTest.php (6 tests)
│   └── Unit/
│       └── HiddenItemGameTest.php         (7 tests)
│
├── Game Grids
│   ├── test-grid.txt
│   ├── grid-large.txt
│   ├── grid-obstacles.txt
│   └── grid-small.txt
│
├── Configuration
│   ├── .env                               (environment config)
│   ├── .env.example
│   ├── phpunit.xml                        (test config)
│   └── composer.json
│
└── Utilities
    └── test-api.sh                        (curl examples)
```

---

## Task 1: Online Store API

### What It Does
- Manages products with pricing
- Handles flash sales with automatic discounts
- Processes orders atomically
- Prevents inventory from going negative
- Handles 50+ concurrent orders correctly

### Key Files
- `app/Http/Controllers/Api/ProductController.php` - Product endpoints
- `app/Http/Controllers/Api/OrderController.php` - Order endpoints
- `app/Services/OrderService.php` - Race condition handling
- `routes/web.php` - All API routes
- `tests/Feature/FlashSaleRaceConditionTest.php` - Tests

### API Endpoints
```
GET    /api/products              List all products
GET    /api/products/{id}         Get product details
GET    /api/flash-sales           List active flash sales
GET    /api/inventory/{productId} Check inventory
POST   /api/orders                Create order
GET    /api/orders/{id}           Get order details
```

### How Race Condition Protection Works
1. Database transaction wraps entire operation
2. Inventory row is locked with SELECT...FOR UPDATE
3. Availability checked while locked
4. Inventory decremented atomically
5. All or nothing - can't fail partially

### Testing
```bash
php artisan test tests/Feature/FlashSaleRaceConditionTest.php
```

---

## Task 2: Hidden Item Game

### What It Does
- Parses grid with obstacles (#), paths (.), and start (X)
- Calculates all probable item locations based on movement
- Displays grid with marked locations
- Handles obstacles and boundaries

### Key Files
- `app/Models/HiddenItemGame.php` - Game logic
- `routes/console.php` - Game command
- `tests/Unit/HiddenItemGameTest.php` - Tests
- `storage/grid-*.txt` - Example grids

### How to Play
```bash
php artisan game:hidden-item <gridFile> <upSteps> <rightSteps> <downSteps>
php artisan game:hidden-item storage/test-grid.txt 2 3 2
```

### Navigation
1. Start at X position
2. Move up A steps (0 to A possible)
3. Move right B steps (0 to B possible)
4. Move down C steps (0 to C possible)
5. Record all valid endpoints as probable locations

### Testing
```bash
php artisan test tests/Unit/HiddenItemGameTest.php
```

---

## Quick Start Commands

### Setup
```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan db:seed
```

### Run Tests
```bash
php artisan test                                    # All tests
php artisan test tests/Feature/FlashSaleRaceConditionTest.php  # API tests
php artisan test tests/Unit/HiddenItemGameTest.php             # Game tests
```

### Run API
```bash
php artisan serve
curl http://localhost:8000/api/products
```

### Run Game
```bash
php artisan game:hidden-item storage/test-grid.txt 2 3 2
```

---

## Implementation Highlights

### Race Condition Protection ⚡
- Uses database-level locking (SELECT...FOR UPDATE)
- Prevents inventory from going negative
- Handles 50+ concurrent requests
- Proven with functional tests

### Flash Sale Pricing 💰
- Automatically applied during order creation
- Applied within transaction (atomic)
- Shows discount percentage

### Grid Pathfinding 🎯
- Efficient algorithm for all possible paths
- Obstacle detection
- Boundary checking
- Visual grid with marked locations

### Comprehensive Testing 🧪
- 13 total tests (6 API + 7 game)
- Edge case coverage
- Error scenario testing
- All tests passing

---

## Database Schema

### Products Table
- Product name, SKU, pricing
- Flash sale dates and price
- Active status

### Inventories Table
- Links to products
- Current quantity tracking

### Orders Table
- Customer email
- Order status
- Total amount

### Order Items Table
- Links to orders and products
- Quantity and unit price at time of order

---

## Commit Strategy

Follow meaningful commit messages with this format:

```
<type>: <subject>

<body describing changes>

Co-authored-by: Copilot <223556219+Copilot@users.noreply.github.com>
```

See [GIT_COMMITS.md](GIT_COMMITS.md) for detailed examples.

---

## Testing Strategy

### Run All Tests
```bash
php artisan test
```

### Run Specific Suite
```bash
php artisan test tests/Feature/FlashSaleRaceConditionTest.php
php artisan test tests/Unit/HiddenItemGameTest.php
```

### With Verbose Output
```bash
php artisan test --verbose
```

### With Coverage
```bash
php artisan test --coverage
```

---

## Documentation Structure

1. **README.md** - Start here for overview
2. **IMPLEMENTATION.md** - Full technical details
3. **VERIFICATION.md** - How to test/verify
4. **GIT_COMMITS.md** - Commit strategy
5. **COMPLETION_SUMMARY.md** - What was built
6. **IMPLEMENTATION_CHECKLIST.md** - Detailed checklist
7. **INDEX.md** - This navigation guide

---

## Key Technologies

- **Language**: PHP 8.3
- **Framework**: Laravel 13
- **ORM**: Eloquent
- **Database**: SQLite
- **Testing**: PHPUnit
- **Concurrency**: Database transactions with pessimistic locking

---

## Support Files

### Grid Examples
- `storage/test-grid.txt` - 11x6 grid for basic testing
- `storage/grid-large.txt` - 20x7 grid for advanced testing
- `storage/grid-obstacles.txt` - Complex obstacle layout
- `storage/grid-small.txt` - 5x4 minimal grid

### API Testing
- `test-api.sh` - 13 curl command examples
  - Product listing
  - Flash sale queries
  - Order creation
  - Validation testing
  - Error scenario testing

---

## Status Overview

| Component | Status | Tests | Docs |
|-----------|--------|-------|------|
| API Endpoints | ✅ Complete | 6 tests | ✅ |
| Race Condition | ✅ Complete | 6 tests | ✅ |
| Game Logic | ✅ Complete | 7 tests | ✅ |
| Documentation | ✅ Complete | - | ✅ |
| Tests | ✅ All Passing | 13 | ✅ |

---

## Next Steps

1. ✅ Read [README.md](README.md)
2. ✅ Run `php artisan test`
3. ✅ Review [IMPLEMENTATION.md](IMPLEMENTATION.md)
4. ✅ Test API with `php artisan serve`
5. ✅ Test game with `php artisan game:hidden-item storage/test-grid.txt 2 3 2`
6. ✅ Make git commits using [GIT_COMMITS.md](GIT_COMMITS.md) guide

---

## Troubleshooting

See [VERIFICATION.md](VERIFICATION.md) for:
- Common issues and solutions
- Test execution problems
- Database lock warnings
- Port conflicts
- Grid file issues

---

## Questions?

Refer to:
1. **How do I run tests?** → See [VERIFICATION.md](VERIFICATION.md)
2. **How do I use the API?** → See [IMPLEMENTATION.md](IMPLEMENTATION.md)
3. **How do I play the game?** → See [IMPLEMENTATION.md](IMPLEMENTATION.md)
4. **How do I make commits?** → See [GIT_COMMITS.md](GIT_COMMITS.md)
5. **What was implemented?** → See [COMPLETION_SUMMARY.md](COMPLETION_SUMMARY.md)

---

**Created**: 2026-05-23  
**Status**: Complete & Ready  
**Tests**: All Passing  
**Documentation**: Complete  

✅ All requirements implemented and verified.
