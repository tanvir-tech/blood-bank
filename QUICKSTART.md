# Blood Bank System - Quick Start Guide

## 🚀 Quick Start (5 minutes)

### 1. Install Dependencies
```bash
cd "/home/tanvir/tanvir_pc/workspace/web-dev/Masters 2025/blood-bank"
composer install
npm install
```

### 2. Setup Environment
```bash
cp .env.example .env
php artisan key:generate
```

### 3. Database Setup
```bash
# Create database
php artisan migrate

# Seed with test data
php artisan db:seed
```

### 4. Compile Assets
```bash
npm run build
```

### 5. Run Server
```bash
php artisan serve --port 8001
```

### 6. Access Application
- **Home**: http://localhost:8001
- **Admin Dashboard**: http://localhost:8001/admin/dashboard
- **Register as Donor**: http://localhost:8001/register

---

## 🔐 Test Accounts

### Admin Account
```
Email: admin@bloodbank.test
Password: admin123
Access: Full admin dashboard with statistics
```

### Donor Account
```
Email: donor@bloodbank.test
Password: donor123
Access: Donor profile, blood search, donation history
```

---

## 📊 Dashboard Overview

**Location**: `/admin/dashboard`

### Key Statistics
- **Total Donors**: 50 (seeded)
- **Total Donations**: 176 (seeded)
- **Active Donors**: 19
- **Inactive Donors**: 31

### Dashboard Sections
1. **Statistics Cards** - Color-coded metrics
2. **Quick Actions** - Manage donors, track donations, view reports
3. **Blood Type Distribution** - Per-type count and percentage
4. **System Status** - Database, API, Email status

---

## 🎨 Design Features

### Color Scheme
- **Background**: Dark gradient (slate-900 to purple-900)
- **Header**: Red/orange gradient
- **Stat Cards**: Blue, Green, Purple, Red gradients
- **Text**: White with drop shadow for readability
- **Hover Effects**: Scale (105%) on interaction

### Responsive
- Mobile-friendly layout
- Tablet-optimized
- Desktop-enhanced

---

## 📋 Main Features

### For Donors
- ✅ User registration
- ✅ Donation eligibility tracking
- ✅ 120-day donation rule
- ✅ Donation history
- ✅ Privacy controls

### For Blood Bank (Admin)
- ✅ Donor management
- ✅ Donation tracking
- ✅ Blood request processing
- ✅ Real-time statistics
- ✅ Comprehensive reports

### For Users
- ✅ Search donors by blood type
- ✅ GPS-based location search
- ✅ Privacy-aware contact
- ✅ Donation request system

---

## 🗺️ Bangladesh Support

### Divisions Supported
1. Dhaka
2. Chittagong
3. Khulna
4. Rajshahi
5. Rangpur
6. Mymensingh
7. Barishal
8. Sylhet

### Blood Types
All 8 types: O+, O-, A+, A-, B+, B-, AB+, AB-

---

## 📁 Important Files

### Key Controllers
- `app/Http/Controllers/AdminController.php` - Dashboard & admin features
- `app/Http/Controllers/DonorController.php` - Donor management
- `app/Http/Controllers/BloodSearchController.php` - Search functionality

### Models
- `app/Models/Donor.php` - Core donor logic
- `app/Models/Donation.php` - Donation records
- `app/Models/BloodType.php` - Blood type reference
- `app/Models/BloodRequest.php` - Blood requests
- `app/Models/User.php` - Authentication

### Views
- `resources/views/admin/dashboard.blade.php` - Admin dashboard
- `resources/views/donors/` - Donor-related pages
- `resources/views/blood/` - Blood search pages
- `resources/views/welcome.blade.php` - Landing page

### Database
- `database/migrations/` - Schema definitions
- `database/seeders/` - Test data

---

## 🔧 Common Tasks

### View Database Statistics
```bash
php artisan tinker
>>> \App\Models\Donor::count()  // Total donors
>>> \App\Models\Donation::count()  // Total donations
>>> exit
```

### Create New Seeder
```bash
php artisan make:seeder YourSeederName
php artisan db:seed --class=YourSeederName
```

### Fresh Database
```bash
php artisan migrate:refresh
php artisan db:seed
```

### Check Routes
```bash
php artisan route:list
```

---

## 🐛 Troubleshooting

### "Route [login] not defined"
- Ensure `Auth::routes()` is in `routes/web.php`
- Already fixed in this project ✅

### "Vite manifest not found"
- Run `npm run build` to compile assets
- Check `public/build/manifest.json` exists

### Database connection error
- Verify `.env` has correct DB_HOST, DB_USER, DB_PASSWORD
- Ensure MySQL server is running
- Run `php artisan migrate` again

### Seeder not working
- Check `database/seeders/DatabaseSeeder.php` calls all seeders
- Already configured ✅
- Run `php artisan db:seed --force`

---

## 📚 Project Structure

```
blood-bank/
├── app/
│   ├── Http/
│   │   ├── Controllers/       (Admin, Donor, BloodSearch)
│   │   └── Middleware/        (AdminMiddleware)
│   ├── Models/                (Donor, BloodType, Donation, etc.)
│   └── Providers/
├── database/
│   ├── migrations/            (10 migrations)
│   └── seeders/               (3 seeders)
├── resources/
│   ├── views/                 (19 blade templates)
│   └── css/ + js/
├── routes/
│   ├── web.php                (35+ routes)
│   └── api.php
├── public/
│   └── build/                 (Vite compiled assets)
├── config/
├── storage/
├── tests/
├── vendor/
└── artisan
```

---

## 🎯 Next Steps

1. **Explore Admin Dashboard**
   - Login with admin account
   - View statistics (50 donors, 176 donations)
   - Navigate to donor management

2. **Test Donor Features**
   - Login as donor
   - Update profile
   - Search for blood donors

3. **Check Database**
   - 50 dummy donors with realistic data
   - 176 donation records
   - All 8 blood types represented

4. **Customize**
   - Edit views in `resources/views/`
   - Modify colors in Tailwind classes
   - Add new features to controllers

---

## 📞 Support Information

### Database Credentials (Local Development)
- **Host**: localhost (or 127.0.0.1)
- **User**: root (default)
- **Port**: 3306 (default MySQL port)

### Application Ports
- **Development**: http://localhost:8001
- **API**: http://localhost:8001/api/

### Admin Routes
All routes starting with `/admin/` require admin role

---

## ✅ Verification Checklist

Before using in production:
- [ ] Database migrations completed
- [ ] All seeders have run
- [ ] Assets compiled (npm run build)
- [ ] Test accounts working
- [ ] Admin dashboard displays statistics
- [ ] Donor search functional
- [ ] Email configured (if needed)
- [ ] SSL certificate installed
- [ ] File permissions set correctly
- [ ] Backups configured

---

## 📈 Statistics (Current Database)

```
Total Users:     52
Total Donors:    50
- Active:        19
- Inactive:      31

Total Donations: 176
Avg per Donor:   3-4

Blood Types:
- Distributed across all 8 types
- Geographic spread across 8 divisions

Age Range:       18-65 years
Gender Mix:      Balanced
```

---

**Everything is ready to go! Happy coding!** 🚀

Last Updated: December 16, 2025
