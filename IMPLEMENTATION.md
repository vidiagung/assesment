# Online Store API & Hidden Item Game

This is a comprehensive PHP/Laravel application that implements both an Online Store API with race condition handling and a Hidden Item CLI game.

## Setup Instructions

### Prerequisites
- PHP 8.3+
- Composer
- SQLite (usually included with PHP)

### Installation

1. **Install dependencies:**
   ```bash
   composer install
   ```

2. **Set up environment:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

3. **Create database and run migrations:**
   ```bash
   php artisan migrate
   ```

4. **Seed test data (optional):**
   ```bash
   php artisan db:seed
   ```

## Task 1: Online Store API

### Overview
RESTful API for managing products, orders, and flash sales with built-in race condition protection using database locking.

### Key Features
- **Product Management**: List all products with pricing and inventory information
- **Flash Sales**: Automatic pricing based on active flash sale periods
- **Order Processing**: Create orders with one or more items, with automatic flash sale pricing applied
- **Race Condition Protection**: Uses pessimistic locking (SELECT...FOR UPDATE) to prevent inventory from going negative
- **Comprehensive Validation**: Input validation and error handling

### API Endpoints

#### Products
- `GET /api/products` - List all active products
- `GET /api/products/{id}` - Get product details with current pricing

#### Flash Sales
- `GET /api/flash-sales` - List products currently on flash sale

#### Inventory
- `GET /api/inventory/{productId}` - Check current inventory levels

#### Orders
- `POST /api/orders` - Create a new order
  - Request body:
    ```json
    {
      "customer_email": "customer@example.com",
      "items": [
        {"product_id": 1, "quantity": 2},
        {"product_id": 2, "quantity": 1}
      ]
    }
    ```
- `GET /api/orders/{id}` - Retrieve order details with all items and pricing

### How Race Condition Handling Works

The system uses Laravel's pessimistic locking (SELECT...FOR UPDATE) to prevent race conditions:

1. **Transaction Wrapper**: All order operations happen within a database transaction
2. **Inventory Lock**: Before checking inventory, a `lockForUpdate()` lock is acquired on the inventory row
3. **Atomic Operations**: Inventory validation and decrement happen atomically
4. **Flash Sale Pricing**: Product price is determined atomically within the transaction

This ensures that even with 50+ concurrent requests trying to purchase the same limited-stock item, the inventory will never go negative.

### Running the Race Condition Test

```bash
php artisan test tests/Feature/FlashSaleRaceConditionTest.php
```

This test:
- Creates a product with only 20 units in stock
- Simulates 50 concurrent order requests
- Verifies that exactly 20 orders succeed
- Verifies that 30 orders fail with insufficient inventory error
- Verifies final inventory is exactly 0
- Tests flash sale price application
- Tests multi-item orders
- Tests validation edge cases

## Task 2: Hidden Item CLI Game

### Overview
A command-line game where the player navigates a grid following specific directional movements to find all probable item locations.

### Game Rules

1. **Grid**: 
   - `#` = obstacle (wall)
   - `.` = clear path
   - `X` = player starting position

2. **Navigation**: 
   - First move UP **A** steps
   - Then move RIGHT **B** steps
   - Finally move DOWN **C** steps

3. **Goal**: Find all probable coordinates where the hidden item could be located

### Running the Game

```bash
php artisan game:hidden-item <grid-file> <up-steps> <right-steps> <down-steps>
```

#### Example 1: Using the test grid
```bash
php artisan game:hidden-item storage/test-grid.txt 2 3 2
```

#### Example 2: With your own grid file
```bash
php artisan game:hidden-item path/to/your/grid.txt 1 2 1
```

### Example Grid Format

Create a file `my-grid.txt`:
```
###########
#.........#
#...X....#
#.........#
#........#
###########
```

Then run:
```bash
php artisan game:hidden-item my-grid.txt 1 2 1
```

### Output

The game outputs:
1. List of all probable coordinates
2. Visual grid with probable locations marked with `$`
3. Total count of probable locations

Example output:
```
=== Hidden Item Game Results ===

Navigation: Up 1, Right 2, Down 1

Probable item locations:
  (2, 4)
  (2, 5)
  (2, 6)
  (3, 4)
  (3, 5)
  (3, 6)

=== Grid with Probable Locations ===

###########
#.........#
#...X$$$..#
#...$$$$..#
#...$$$$..#
###########

Total probable locations: 9
```

### Game Logic

The algorithm calculates all possible positions the item could be at by:
1. Starting from the player's position (X)
2. Moving up 0 to A steps
3. From each position, moving right 0 to B steps
4. From each position, moving down 0 to C steps
5. Recording each valid endpoint as a probable location
6. Stopping when hitting an obstacle or grid boundary

## Running Tests

### All Tests
```bash
php artisan test
```

### Specific Test Suites
```bash
# Unit tests only
php artisan test --testsuite=Unit

# Feature tests only
php artisan test --testsuite=Feature

# Race condition tests specifically
php artisan test tests/Feature/FlashSaleRaceConditionTest.php

# Hidden item game tests
php artisan test tests/Unit/HiddenItemGameTest.php
```

### With Coverage Report
```bash
php artisan test --coverage
```

## Database Schema

### Products Table
- `id`: Primary key
- `name`: Product name
- `sku`: Stock keeping unit (unique)
- `regular_price`: Normal price
- `flash_sale_price`: Sale price (nullable)
- `flash_sale_starts_at`: When sale begins (nullable)
- `flash_sale_ends_at`: When sale ends (nullable)
- `is_active`: Whether product is available
- `timestamps`: Created and updated timestamps

### Inventories Table
- `id`: Primary key
- `product_id`: Foreign key to products
- `quantity`: Current stock level
- `timestamps`: Created and updated timestamps

### Orders Table
- `id`: Primary key
- `customer_email`: Customer email
- `status`: Order status (pending, completed, cancelled)
- `total_amount`: Total order value
- `timestamps`: Created and updated timestamps

### Order Items Table
- `id`: Primary key
- `order_id`: Foreign key to orders
- `product_id`: Foreign key to products
- `quantity`: Items ordered
- `unit_price`: Price at time of order
- `timestamps`: Created and updated timestamps

## Code Structure

### API Controllers
- `App\Http\Controllers\Api\ProductController` - Product endpoints
- `App\Http\Controllers\Api\OrderController` - Order endpoints

### Services
- `App\Services\OrderService` - Business logic for order processing with race condition protection

### Models
- `App\Models\Product` - Product model with relationships
- `App\Models\Order` - Order model with items relationship
- `App\Models\OrderItem` - Order line items
- `App\Models\Inventory` - Inventory tracking
- `App\Models\HiddenItemGame` - Game logic for hidden item game

### Routes
- `routes/web.php` - API route definitions
- `routes/console.php` - Console commands (includes game:hidden-item command)

### Tests
- `tests/Feature/FlashSaleRaceConditionTest.php` - Race condition & order tests
- `tests/Unit/HiddenItemGameTest.php` - Hidden item game logic tests

## Error Handling

### API Error Responses

**422 - Validation Error**
```json
{
  "message": "Validation failed",
  "errors": {
    "customer_email": ["The customer_email field is required."],
    "items": ["The items field must have at least 1 items."]
  }
}
```

**404 - Not Found**
```json
{
  "message": "Product not found"
}
```

**409 - Conflict (Insufficient Inventory)**
```json
{
  "message": "Order failed",
  "error": "Stok tidak mencukupi untuk produk ID: 1. Tersedia: 5, Diminta: 10"
}
```

## Technical Highlights

1. **Race Condition Protection**: Uses database-level pessimistic locking (SELECT...FOR UPDATE) to ensure atomicity
2. **Transactional Operations**: All order processing happens in a single database transaction
3. **Active Record Pattern**: Uses Laravel Eloquent ORM for clean, readable code
4. **Type Hints**: Full PHP 8.3 type hints throughout
5. **Error Handling**: Comprehensive exception handling with meaningful error messages
6. **Testing**: Includes functional tests that simulate real race conditions
7. **Grid Parsing**: Flexible grid parsing that stops at obstacles and boundaries
8. **Console Commands**: Easy-to-use Artisan console commands

## Development Workflow

```bash
# Start development server
php artisan serve

# Start queue worker (for background jobs if configured)
php artisan queue:listen

# Run tests with watch mode (requires package)
php artisan test --watch

# Generate database migrations
php artisan make:migration create_products_table

# Generate models
php artisan make:model Product -m

# Generate controllers
php artisan make:controller Api/ProductController
```

## Troubleshooting

### Issue: "SQLSTATE[HY000]: General error: 1 database is locked"
**Solution**: This might occur with concurrent tests. Ensure you're using in-memory SQLite for tests (configured in phpunit.xml).

### Issue: "Table not found" during tests
**Solution**: Run `php artisan migrate` to create the database schema, or use `RefreshDatabase` trait in tests.

### Issue: API returning 404 for valid products
**Solution**: Ensure products have `is_active = true` and migrations have run successfully.

### Issue: Flash sale price not applying
**Solution**: Verify flash sale timestamps are correctly set and within the current date/time range.

## License

This project is part of an assessment and follows the MIT license terms of the Laravel framework.
