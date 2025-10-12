# 🍛 Nasi Goreng Alif - UMKM Digital Platform

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-12-red?style=for-the-badge&logo=laravel" alt="Laravel 12">
  <img src="https://img.shields.io/badge/PHP-8.3-blue?style=for-the-badge&logo=php" alt="PHP 8.3">
  <img src="https://img.shields.io/badge/TailwindCSS-3.0-cyan?style=for-the-badge&logo=tailwindcss" alt="Tailwind CSS">
  <img src="https://img.shields.io/badge/MySQL-8.0-orange?style=for-the-badge&logo=mysql" alt="MySQL">
</p>

## 🎯 Project Overview

**Nasi Goreng Alif** adalah platform digital untuk UMKM yang mengusung tema **"Digitalisasi UMKM: Dari Pasar Lokal ke Pasar Online"**. Website ini membantu warung nasi goreng tradisional bertransformasi ke era digital dengan fitur-fitur modern dan user experience yang profesional.

## ✨ Key Features

### 🛒 **Customer Features**
- **Professional Menu Display** dengan filter kategori dan search
- **Real-time Cart System** dengan localStorage persistence
- **WhatsApp Integration** untuk pemesanan langsung
- **Responsive Design** untuk semua device
- **Smooth Animations** dan professional UI/UX

### 👨💼 **Admin Features**
- **Dashboard Analytics** dengan statistik bisnis
- **Product Management** (CRUD operations)
- **Order Management** dengan status tracking
- **Professional Admin Panel** dengan sidebar navigation

## 🏗️ Architecture

### **Clean Controller Structure**
```
├── HomeController      → Homepage functionality
├── MenuController      → Menu display, filter, search
├── AboutController     → Company information
├── ContactController   → Contact form and info
├── OrderController     → Customer orders
└── Admin/
    ├── DashboardController
    ├── ProductController
    └── OrderController
```

### **Organized Routes**
- **Frontend Routes**: `/`, `/menu`, `/about`, `/contact`, `/order`
- **Admin Routes**: `/admin/*` with proper grouping
- **API Routes**: AJAX endpoints for filtering and search

## 🚀 Installation Guide

### **Prerequisites**
- PHP 8.3 or higher
- Composer
- Node.js & NPM
- MySQL 8.0
- Git

### **Step 1: Clone Repository**
```bash
git clone https://github.com/your-username/nasigoreng-umkm.git
cd nasigoreng-umkm
```

### **Step 2: Install Dependencies**
```bash
# Install PHP dependencies
composer install

# Install Node.js dependencies
npm install
```

### **Step 3: Environment Configuration**
```bash
# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate
```

### **Step 4: Database Setup**
```bash
# Create database (MySQL)
mysql -u root -p
CREATE DATABASE nasigoreng_umkm;
exit

# Update .env file with your database credentials:
# DB_DATABASE=nasigoreng_umkm
# DB_USERNAME=your_username
# DB_PASSWORD=your_password

# Run migrations and seeders
php artisan migrate:fresh --seed
```

### **Step 5: Storage Link**
```bash
# Create symbolic link for file uploads
php artisan storage:link
```

### **Step 6: Build Assets**
```bash
# Compile CSS and JS assets
npm run build
# or for development
npm run dev
```

### **Step 7: Start Development Server**
```bash
php artisan serve
```

### **Access Points**
- **Website**: `http://localhost:8000`
- **Admin Panel**: `http://localhost:8000/admin`

### **Default Admin Credentials**
- **Email**: admin@nasigoreng.com
- **Password**: admin123

### **Troubleshooting**
```bash
# Clear cache if needed
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Fix permissions (Linux/Mac)
sudo chmod -R 775 storage bootstrap/cache
```

