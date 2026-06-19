# Laravel Product Management — Module 15 Assignment (Batch 12)

## 🎥 Project Video
📺 **Video Link:** [Click here to watch](https://www.youtube.com/watch?v=mwgKoI7YsRU)
> *(Replace this with your Google Drive or YouTube link before submission)*

---

## 📋 Tasks Completed

| # | Task | Marks | Status |
|---|------|-------|--------|
| 1 | Routes, Controllers & Responses (View / JSON / Redirect) | 10 | ✅ |
| 2 | Blade Template (Layout, Partials, Directives) | 15 | ✅ |
| 3 | Migration (categories + products with FK) | 10 | ✅ |
| 4 | Session & Logging (Create Form + Confirmation) | 10 | ✅ |
| 5 | Query Builder (List, Search, Sort, Count) | 10 | ✅ |
| 6 | Eloquent ORM (One-to-Many, Eager Loading) | 10 | ✅ |
| 7 | Dashboard (Stats from DB) | 15 | ✅ |

---

## ⚙️ Setup Instructions

### 1. Clone & Install
```bash
git clone <your-repo-url>
cd laravel-assignment
composer install
```

### 2. Environment Setup
```bash
cp .env.example .env
php artisan key:generate
```

### 3. Configure Database in `.env`
```env
DB_DATABASE=DatabaseName
DB_USERNAME=root
DB_PASSWORD=password
```

### 4. Run Migrations & Seed
```bash
php artisan migrate
php artisan db:seed
```

### 5. Start Server
```bash
php artisan serve
```
Visit: `http://127.0.0.1:8000`

---

## 📁 File Structure

```
├── routes/web.php
├── app/
│   ├── Http/Controllers/
│   │   ├── CategoryController.php
│   │   └── ProductController.php
│   └── Models/
│       ├── Category.php
│       └── Product.php
├── database/
│   ├── migrations/
│   │   ├── ..._create_categories_table.php
│   │   └── ..._create_products_table.php
│   └── seeders/DatabaseSeeder.php
└── resources/views/
    ├── layouts/master.blade.php
    ├── partials/
    │   ├── header.blade.php
    │   ├── navbar.blade.php
    │   └── footer.blade.php
    ├── categories/
    │   ├── index.blade.php
    │   ├── create.blade.php
    │   └── edit.blade.php
    ├── products/
    │   ├── index.blade.php
    │   ├── show.blade.php
    │   ├── create.blade.php
    │   ├── edit.blade.php
    │   └── confirmation.blade.php
    └── dashboard/index.blade.php
```

---

## 🔗 Key Routes

| Route | Method | Description |
|-------|--------|-------------|
| `/dashboard` | GET | Dashboard with stats |
| `/categories` | GET | Category list |
| `/categories/create` | GET | Add category form |
| `/categories/store` | POST | Save category |
| `/categories/{id}/edit` | GET | Edit category form |
| `/categories/{id}` | PUT | Update category |
| `/categories/{id}` | DELETE | Delete category |
| `/products` | GET | Product list with search & sort |
| `/products/create` | GET | Add product form |
| `/products/store` | POST | Save + Session + Log |
| `/products/confirmation` | GET | Session confirmation page |
| `/products/{id}` | GET | Product detail (View response) |
| `/products/{id}/edit` | GET | Edit product form |
| `/products/{id}` | PUT | Update product |
| `/products/{id}` | DELETE | Delete product |
| `/api/products/{id}` | GET | JSON response |
