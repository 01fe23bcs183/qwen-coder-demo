# Project 4: Inventory Management System

## Overview
An inventory management system designed to help businesses track stock levels, orders, sales, and deliveries. The system provides real-time visibility into inventory operations and helps optimize stock levels.

## Features
- Product catalog management
- Real-time inventory tracking
- Supplier management
- Purchase order management
- Stock level alerts and notifications
- Barcode scanning support
- Batch and expiry date tracking
- Multi-location inventory
- Comprehensive reporting system
- Import/export functionality
- Audit trail for all transactions

## Technologies Used
- Laravel 10.x
- PHP 8.1+
- MySQL database
- Bootstrap 5 for frontend
- DataTables for dynamic tables
- Chart.js for reporting
- Laravel Sanctum for API authentication
- Spatie Laravel Permission for role management

## Database Schema

### Users Table
```sql
CREATE TABLE users (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    department VARCHAR(100),
    role ENUM('admin', 'manager', 'staff') DEFAULT 'staff',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
```

### Products Table
```sql
CREATE TABLE products (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    sku VARCHAR(100) UNIQUE NOT NULL,
    barcode VARCHAR(100) UNIQUE,
    description TEXT,
    category_id BIGINT UNSIGNED,
    unit_price DECIMAL(10, 2),
    reorder_level INT DEFAULT 0,
    min_stock_level INT DEFAULT 0,
    max_stock_level INT DEFAULT 0,
    supplier_id BIGINT UNSIGNED,
    status ENUM('active', 'inactive', 'discontinued') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id),
    FOREIGN KEY (supplier_id) REFERENCES suppliers(id)
);
```

### Categories Table
```sql
CREATE TABLE categories (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) UNIQUE NOT NULL,
    description TEXT,
    parent_id BIGINT UNSIGNED NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (parent_id) REFERENCES categories(id) ON DELETE SET NULL
);
```

### Suppliers Table
```sql
CREATE TABLE suppliers (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    company_name VARCHAR(255) NOT NULL,
    contact_person VARCHAR(255),
    email VARCHAR(255),
    phone VARCHAR(20),
    address TEXT,
    city VARCHAR(100),
    state VARCHAR(100),
    country VARCHAR(100),
    zip_code VARCHAR(10),
    tax_id VARCHAR(100),
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
```

### Warehouses Table
```sql
CREATE TABLE warehouses (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    location TEXT NOT NULL,
    capacity INT,
    manager_id BIGINT UNSIGNED,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (manager_id) REFERENCES users(id)
);
```

### Inventory Transactions Table
```sql
CREATE TABLE inventory_transactions (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    product_id BIGINT UNSIGNED NOT NULL,
    warehouse_id BIGINT UNSIGNED NOT NULL,
    transaction_type ENUM('in', 'out', 'adjustment', 'damage') NOT NULL,
    quantity INT NOT NULL,
    reference_type VARCHAR(50), -- purchase_order, sale, adjustment, etc.
    reference_id BIGINT UNSIGNED,
    batch_number VARCHAR(100),
    expiry_date DATE,
    cost_per_unit DECIMAL(10, 2),
    total_cost DECIMAL(10, 2),
    notes TEXT,
    created_by BIGINT UNSIGNED NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id),
    FOREIGN KEY (warehouse_id) REFERENCES warehouses(id),
    FOREIGN KEY (created_by) REFERENCES users(id)
);
```

### Purchase Orders Table
```sql
CREATE TABLE purchase_orders (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    po_number VARCHAR(50) UNIQUE NOT NULL,
    supplier_id BIGINT UNSIGNED NOT NULL,
    order_date DATE NOT NULL,
    expected_delivery_date DATE,
    status ENUM('pending', 'ordered', 'received', 'partial', 'cancelled') DEFAULT 'pending',
    subtotal DECIMAL(10, 2) NOT NULL,
    tax_amount DECIMAL(10, 2) DEFAULT 0.00,
    total_amount DECIMAL(10, 2) NOT NULL,
    notes TEXT,
    created_by BIGINT UNSIGNED NOT NULL,
    received_by BIGINT UNSIGNED NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (supplier_id) REFERENCES suppliers(id),
    FOREIGN KEY (created_by) REFERENCES users(id),
    FOREIGN KEY (received_by) REFERENCES users(id)
);
```

### Purchase Order Items Table
```sql
CREATE TABLE purchase_order_items (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    purchase_order_id BIGINT UNSIGNED NOT NULL,
    product_id BIGINT UNSIGNED NOT NULL,
    quantity_ordered INT NOT NULL,
    quantity_received INT DEFAULT 0,
    unit_price DECIMAL(10, 2) NOT NULL,
    total_price DECIMAL(10, 2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (purchase_order_id) REFERENCES purchase_orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id)
);
```

## Models

### Product.php
```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = [
        'name',
        'sku',
        'barcode',
        'description',
        'category_id',
        'unit_price',
        'reorder_level',
        'min_stock_level',
        'max_stock_level',
        'supplier_id',
        'status'
    ];

    protected $casts = [
        'unit_price' => 'decimal:2',
        'reorder_level' => 'integer',
        'min_stock_level' => 'integer',
        'max_stock_level' => 'integer'
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    public function inventoryTransactions(): HasMany
    {
        return $this->hasMany(InventoryTransaction::class);
    }

    public function purchaseOrderItems(): HasMany
    {
        return $this->hasMany(PurchaseOrderItem::class);
    }

    public function getCurrentStockAttribute()
    {
        $in = $this->inventoryTransactions()
                   ->where('transaction_type', 'in')
                   ->sum('quantity');
                   
        $out = $this->inventoryTransactions()
                    ->where('transaction_type', 'out')
                    ->sum('quantity');
                    
        return $in - $out;
    }

    public function getIsLowStockAttribute()
    {
        return $this->current_stock <= $this->reorder_level;
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}
```

### User.php (extends default Laravel User)
```php
<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'department',
        'role'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function warehouses()
    {
        return $this->hasMany(Warehouse::class, 'manager_id');
    }

    public function purchaseOrdersCreated()
    {
        return $this->hasMany(PurchaseOrder::class, 'created_by');
    }

    public function purchaseOrdersReceived()
    {
        return $this->hasMany(PurchaseOrder::class, 'received_by');
    }

    public function inventoryTransactions()
    {
        return $this->hasMany(InventoryTransaction::class, 'created_by');
    }
}
```

## Controllers

### ProductController.php
```php
<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with(['category', 'supplier'])
                        ->select('products.*')
                        ->leftJoin('inventory_transactions as it', 'products.id', '=', 'it.product_id')
                        ->groupBy('products.id');

        // Apply filters
        if ($request->has('category')) {
            $query->where('category_id', $request->category);
        }

        if ($request->has('status')) {
            $query->where('products.status', $request->status);
        }

        if ($request->has('search')) {
            $query->where(function($q) use ($request) {
                $q->where('products.name', 'LIKE', '%' . $request->search . '%')
                  ->orWhere('products.sku', 'LIKE', '%' . $request->search . '%')
                  ->orWhere('products.barcode', 'LIKE', '%' . $request->search . '%');
            });
        }

        if ($request->has('low_stock')) {
            $query->havingRaw('SUM(CASE WHEN it.transaction_type = "in" THEN it.quantity ELSE 0 END) - 
                             SUM(CASE WHEN it.transaction_type = "out" THEN it.quantity ELSE 0 END) <= products.reorder_level');
        }

        $products = $query->paginate(15);
        $categories = Category::all();
        $suppliers = Supplier::all();

        return view('products.index', compact('products', 'categories', 'suppliers'));
    }

    public function create()
    {
        $categories = Category::all();
        $suppliers = Supplier::all();
        return view('products.create', compact('categories', 'suppliers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'sku' => 'required|string|unique:products,sku',
            'barcode' => 'nullable|string|unique:products,barcode',
            'description' => 'nullable|string',
            'category_id' => 'nullable|exists:categories,id',
            'unit_price' => 'nullable|numeric|min:0',
            'reorder_level' => 'required|integer|min:0',
            'min_stock_level' => 'nullable|integer|min:0',
            'max_stock_level' => 'nullable|integer|min:0',
            'supplier_id' => 'nullable|exists:suppliers,id',
            'status' => 'required|in:active,inactive,discontinued'
        ]);

        Product::create($validated);

        return redirect()->route('products.index')->with('success', 'Product created successfully.');
    }

    public function edit(Product $product)
    {
        $categories = Category::all();
        $suppliers = Supplier::all();
        return view('products.edit', compact('product', 'categories', 'suppliers'));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'sku' => 'required|string|unique:products,sku,' . $product->id,
            'barcode' => 'nullable|string|unique:products,barcode,' . $product->id,
            'description' => 'nullable|string',
            'category_id' => 'nullable|exists:categories,id',
            'unit_price' => 'nullable|numeric|min:0',
            'reorder_level' => 'required|integer|min:0',
            'min_stock_level' => 'nullable|integer|min:0',
            'max_stock_level' => 'nullable|integer|min:0',
            'supplier_id' => 'nullable|exists:suppliers,id',
            'status' => 'required|in:active,inactive,discontinued'
        ]);

        $product->update($validated);

        return redirect()->route('products.index')->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product)
    {
        // Check if product has any transactions
        if ($product->inventoryTransactions()->count() > 0) {
            return redirect()->route('products.index')->with('error', 'Cannot delete product with existing transactions.');
        }

        $product->delete();

        return redirect()->route('products.index')->with('success', 'Product deleted successfully.');
    }

    public function show(Product $product)
    {
        $currentStock = $product->current_stock;
        $transactions = $product->inventoryTransactions()
                               ->with('warehouse', 'createdBy')
                               ->orderBy('created_at', 'desc')
                               ->paginate(10);

        return view('products.show', compact('product', 'currentStock', 'transactions'));
    }

    public function lowStockReport()
    {
        $products = Product::with(['category', 'supplier'])
                          ->select('products.*')
                          ->leftJoin('inventory_transactions as it', 'products.id', '=', 'it.product_id')
                          ->groupBy('products.id')
                          ->havingRaw('SUM(CASE WHEN it.transaction_type = "in" THEN it.quantity ELSE 0 END) - 
                                      SUM(CASE WHEN it.transaction_type = "out" THEN it.quantity ELSE 0 END) <= products.reorder_level')
                          ->get();

        return view('reports.low-stock', compact('products'));
    }
}
```

## Routes
In `routes/web.php`:
```php
Route::middleware(['auth'])->group(function () {
    // Product routes
    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
    Route::post('/products', [ProductController::class, 'store'])->name('products.store');
    Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');
    Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
    Route::put('/products/{product}', [ProductController::class, 'update'])->name('products.update');
    Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');
    
    // Inventory reports
    Route::get('/reports/low-stock', [ProductController::class, 'lowStockReport'])->name('reports.low-stock');
    
    // Purchase orders
    Route::get('/purchase-orders', [PurchaseOrderController::class, 'index'])->name('purchase-orders.index');
    Route::get('/purchase-orders/create', [PurchaseOrderController::class, 'create'])->name('purchase-orders.create');
    Route::post('/purchase-orders', [PurchaseOrderController::class, 'store'])->name('purchase-orders.store');
    Route::get('/purchase-orders/{purchase_order}', [PurchaseOrderController::class, 'show'])->name('purchase-orders.show');
    
    // Warehouses
    Route::resource('warehouses', WarehouseController::class);
    
    // Suppliers
    Route::resource('suppliers', SupplierController::class);
});
```

## Installation Instructions
1. Clone the repository
2. Run `composer install`
3. Copy `.env.example` to `.env` and configure database settings
4. Run `php artisan key:generate`
5. Run `php artisan migrate --seed`
6. Run `npm install` and `npm run build`
7. Start the server with `php artisan serve`

## Testing
Run the following command to execute tests:
```
php artisan test
```

## API Endpoints
- GET /api/products - Get all products
- POST /api/products - Create a new product
- GET /api/products/{id} - Get a specific product
- PUT /api/products/{id} - Update a product
- DELETE /api/products/{id} - Delete a product
- GET /api/inventory/transactions - Get inventory transactions
- POST /api/inventory/transactions - Record inventory transaction
- GET /api/reports/low-stock - Get low stock report
- GET /api/purchase-orders - Get purchase orders
- POST /api/purchase-orders - Create a purchase order