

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


