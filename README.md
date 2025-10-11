
# 🏥 MediQuick - Complete PHP MySQL E-commerce Setup Guide

## 📁 Project Structure
```
mediquick/
├── index.php                    # Homepage
├── includes/
│   ├── config.php              # Database configuration
│   └── functions.php           # Reusable PHP functions
├── database/
│   └── setup.sql              # Database setup script
├── css/                       # CSS stylesheets (create your styles here)
├── js/                        # JavaScript files (create your scripts here)
│
├── Authentication:
├── login_selection.php        # Staff login selection page
├── pharmacist_login.php       # Pharmacist login
├── admin_login.php           # Admin login
├── logout.php                # Logout handler
│
├── Customer Pages:
├── categories.php            # All categories page
├── category.php             # Products in a category
├── search.php               # Search results
├── cart.php                 # Shopping cart
├── checkout.php             # Checkout process
├── order_success.php        # Order confirmation
├── add_to_cart.php          # Add item to cart handler
├── update_cart.php          # Update cart handler
├── remove_from_cart.php     # Remove from cart handler
│
├── Pharmacist Pages:
├── dashboard.php            # Pharmacist dashboard
├── manage_medicines.php     # Medicine management
├── add_medicine.php         # Add new medicine
├── edit_medicine.php        # Edit existing medicine
├── delete_medicine.php      # Delete medicine handler
├── inventory.php            # Inventory overview
│
└── Admin Pages:
    ├── admin_dashboard.php      # Admin dashboard
    ├── manage_pharmacists.php   # Pharmacist management
    ├── add_pharmacist.php       # Add new pharmacist
    ├── delete_pharmacist.php    # Delete pharmacist handler
    ├── transactions.php         # View all transactions
    └── admin_inventory.php      # Admin inventory overview
```

## 🚀 Setup Instructions

### Step 1: Install XAMPP
1. Download XAMPP from https://www.apachefriends.org/
2. Install XAMPP with Apache, MySQL, and PHP
3. Start Apache and MySQL services from XAMPP Control Panel

### Step 2: Set Up Database
1. Open phpMyAdmin: http://localhost/phpmyadmin
2. Create a new database called `mediquick_db`
3. Import the `database/setup.sql` file or run the SQL commands manually
4. The database will be populated with sample data

### Step 3: Configure Project
1. Place all project files in `C:\xampp\htdocs\mediquick\`
2. Update database credentials in `includes/config.php` if needed:
   ```php
   $host = 'localhost';
   $dbname = 'mediquick_db';
   $username = 'root';
   $password = '';  // Usually empty for XAMPP
   ```

### Step 4: Access the Website
- **Customer Interface**: http://localhost/mediquick/
- **Staff Login**: http://localhost/mediquick/login_selection.php

## 🔐 Default Login Credentials

### Admin Login:
- Username: `admin`
- Password: `admin123`

### Pharmacist Login:
- Username: `pharmacist`
- Password: `pharm123`

## 💾 Database Schema

### Tables Created:
1. **categories** - Medicine categories
2. **medicines** - All medicine inventory
3. **pharmacists** - Pharmacist user accounts
4. **admins** - Admin user accounts
5. **orders** - Customer orders
6. **order_items** - Individual items in each order

## 🎯 User Roles & Permissions

### 1. Customer (No Login Required):
✅ Browse medicines and categories
✅ Add items to cart
✅ Complete checkout with contact details
✅ Search for medicines

### 2. Pharmacist:
✅ Add new medicines (name, price, quantity, image, category)
✅ Edit existing medicines (all fields)
✅ Delete medicines
✅ View inventory with stock alerts
✅ Monitor low stock and out-of-stock items

### 3. Admin:
✅ Add new pharmacist accounts
✅ Remove pharmacist accounts
✅ View all customer transactions
✅ Monitor complete inventory
✅ Access system statistics and reports

## 🛠️ Key Features Implemented

### Authentication System:
- Secure password hashing with PHP password_hash()
- Session management for different user types
- Role-based access control

### Medicine Management:
- Complete CRUD operations for medicines
- Image/emoji support for medicine icons
- Category-based organization
- Inventory tracking with alerts

### Shopping Cart:
- Add/remove items from cart
- Update quantities
- Persistent cart during session
- Real-time total calculation

### Order Processing:
- Customer checkout without account creation
- Order confirmation and success page
- Automatic inventory updates
- Transaction logging for admin review

### Inventory Management:
- Real-time stock tracking
- Low stock alerts (≤20 units)
- Out of stock notifications
- Filter views for different stock levels

## 🔧 Customization

### Adding CSS Styles:
Create `css/style.css` and link it in your pages:
```html
<link rel="stylesheet" href="css/style.css">
```

### Adding JavaScript:
Create `js/main.js` for interactive features:
```html
<script src="js/main.js"></script>
```

### Password Updates:
To create new password hashes for users:
```php
$new_password = password_hash('your_password', PASSWORD_DEFAULT);
```

## 🔒 Security Features

- SQL injection prevention with prepared statements
- Password hashing and verification
- Session-based authentication
- Role-based access restrictions
- Input validation and sanitization

## 📝 Sample Data Included

The setup script includes:
- 6 medicine categories
- 18 sample medicines with different stock levels
- 1 admin account
- 2 pharmacist accounts
- Ready-to-use test data

## 🎉 Ready to Use!

Your complete MediQuick pharmacy e-commerce system is ready with:
- Professional 3-tier user system
- Complete medicine inventory management
- Customer shopping and checkout
- Admin oversight and reporting
- Secure authentication and permissions

Visit http://localhost/mediquick/ to start using your pharmacy website!
