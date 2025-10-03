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

### 👨‍💼 **Admin Features**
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

## 🚀 Quick Start

### **Installation**
```bash
# Clone repository
git clone [repository-url]
cd nasigoreng-umkm

# Install dependencies
composer install
npm install

# Environment setup
cp .env.example .env
php artisan key:generate

# Database setup
php artisan migrate:fresh --seed

# Start development server
php artisan serve
```

### **Access Points**
- **Website**: `http://localhost:8000`
- **Admin Panel**: `http://localhost:8000/admin`

 Screenshots

Frontend
- ✅ Modern homepage with hero section
- ✅ Professional menu with filtering
- ✅ About page with company story
- ✅ Contact page with Google Maps
- ✅ Order system with cart

### Admin Panel
- ✅ Dashboard with statistics
- ✅ Product management
- ✅ Order tracking
- ✅ Professional sidebar navigation

## 🎨 Design System

- **Color Scheme**: Teal/Cyan gradient theme
- **Typography**: Clean and readable fonts
- **Components**: Reusable partials system
- **Icons**: FontAwesome integration
- **Animations**: Smooth transitions


## 🛠️ Tech Stack

- **Backend**: Laravel 12, PHP 8.3, MySQL
- **Frontend**: Blade Templates, Tailwind CSS, Vanilla JavaScript
- **Tools**: Composer, NPM, Artisan CLI

## 🎯 Project Goals

1. **Digitalisasi UMKM** - Transform traditional business to digital
2. **Professional UX** - Modern and user-friendly interface
3. **Mobile-First** - Responsive design for all devices
4. **Easy Management** - Simple admin panel for business owners
5. **Scalable Architecture** - Clean code structure for future enhancements

## 📈 Future Roadmap

- [ ] Payment Gateway Integration
- [ ] Email Notifications
- [ ] Customer Reviews System
- [ ] Inventory Management
- [ ] Sales Analytics
- [ ] PWA Implementation
