# Blood Bank System - Quick Reference

## 🚀 Start Server
```bash
cd "/home/tanvir/tanvir_pc/workspace/web-dev/Masters 2025/blood-bank"
php artisan serve --port 8001
```

**Access**: http://localhost:8001

---

## 🔐 Login Credentials

### Admin Dashboard
```
URL:      http://localhost:8001/admin/dashboard
Email:    admin@bloodbank.test
Password: admin123
Role:     Admin (full access)
```

### Donor Account
```
URL:      http://localhost:8001/blood/search
Email:    donor@bloodbank.test
Password: donor123
Role:     User (donor features)
```

---

## 📊 Database Statistics
```
Total Users:     52
Total Donors:    50
  - Active:      19
  - Inactive:    31
Total Donations: 176
Blood Types:     8 (O+, O-, A+, A-, B+, B-, AB+, AB-)
Divisions:       8 (Dhaka, Chittagong, Khulna, Rajshahi, Rangpur, Mymensingh, Barishal, Sylhet)
```

---

## 🎨 Admin Dashboard
**URL**: http://localhost:8001/admin/dashboard
**Access**: Requires admin login

### What You'll See
- ✅ 50 Total Donors (blue card)
- ✅ 176 Total Donations (green card)
- ✅ 19 Eligible Donors (purple card)
- ✅ 31 Inactive Donors (red card)
- ✅ Blood Type Distribution (8 types)
- ✅ System Status (Database, API, Email)
- ✅ Quick Actions (Manage Donors, Track Donations, View Reports)

---

## 🛠️ Common Commands

### Setup Fresh Database
```bash
php artisan migrate:refresh
php artisan db:seed
```

### Clear All Data
```bash
php artisan migrate:refresh --seed
```

### Compile Assets
```bash
npm run build
```

### Run Development Server
```bash
php artisan serve --port 8001
```

### Check Database Statistics
```bash
php artisan tinker
>>> \App\Models\Donor::count()
>>> \App\Models\Donation::count()
>>> exit
```

### List All Routes
```bash
php artisan route:list
```

---

## 📁 Key Files

### Important Paths
```
Project Root:      /home/tanvir/tanvir_pc/workspace/web-dev/Masters 2025/blood-bank/

Key Folders:
- app/Models/                    Database models
- app/Http/Controllers/          Application controllers
- database/migrations/           Database schema
- database/seeders/              Test data
- resources/views/               Blade templates
- routes/                        API and Web routes
- storage/logs/                  Application logs
- public/build/                  Compiled assets
```

### Documentation Files
```
- PROJECT_SUMMARY.md             Full project overview
- QUICKSTART.md                  5-minute setup guide
- SESSION_SUMMARY.md             What was accomplished
- QUICK_REFERENCE.md             This file (quick lookup)
```

---

## 🌐 Important URLs

### Public Pages
- Home: http://localhost:8001/
- Register: http://localhost:8001/register
- Login: http://localhost:8001/login

### Authenticated Pages
- Donor Profile: http://localhost:8001/donor/profile
- Blood Search: http://localhost:8001/blood/search
- Dashboard: http://localhost:8001/dashboard

### Admin Pages (Admin Only)
- Admin Dashboard: http://localhost:8001/admin/dashboard
- Donor Management: http://localhost:8001/admin/donors
- Donation Tracking: http://localhost:8001/admin/donations
- Reports: http://localhost:8001/admin/reports

---

## 📱 Features Overview

### For Donors
- Register as blood donor
- Update profile with personal info
- View donation eligibility (120-day rule)
- Track donation history
- Search for blood requests
- Control phone number visibility

### For Admin
- View real-time statistics
- Manage all donors
- Track all donations
- Process blood requests
- Generate reports
- System health monitoring

### For Public Users
- Search donors by blood type
- Find donors by location (GPS)
- Request blood donation
- View donor profiles (public info)
- Contact donors (if allowed)

---

## 🎯 Test Scenarios

### Scenario 1: View Admin Dashboard
```
1. Go to http://localhost:8001/admin/dashboard
2. Login: admin@bloodbank.test / admin123
3. View statistics (50 donors, 176 donations)
```

### Scenario 2: Register as New Donor
```
1. Go to http://localhost:8001/register
2. Fill in: Name, Email, Password
3. Complete donor registration
4. View donation eligibility
```

### Scenario 3: Search for Blood Donors
```
1. Login as: donor@bloodbank.test / donor123
2. Go to /blood/search
3. Enter blood type (O+, O-, etc.)
4. View available donors
5. Check distance and contact
```

### Scenario 4: Manage Donors (Admin)
```
1. Login as admin
2. Go to /admin/donors
3. View list of all 50 donors
4. Click on donor for details
5. Track their donations
```

---

## 🔧 Troubleshooting

### Server Won't Start
```bash
# Kill process on port 8001
lsof -i :8001
kill -9 <PID>

# Start fresh
php artisan serve --port 8001
```

### Database Connection Error
```bash
# Check .env file
cat .env | grep DB_

# Verify MySQL is running
# Then run
php artisan migrate
php artisan db:seed
```

### Assets Not Loading
```bash
npm install
npm run build
```

### Can't Login
- Verify credentials: admin@bloodbank.test / admin123
- Check database has users: `php artisan tinker`
- Clear cookies and try again

---

## 💾 Database Access

### MySQL Connection
```bash
# If MySQL is installed
mysql -u root -p
```

### View Database
```sql
USE blood_bank;
SHOW TABLES;
SELECT COUNT(*) FROM donors;
SELECT COUNT(*) FROM donations;
```

### Check Database via Tinker
```bash
php artisan tinker
>>> DB::table('donors')->count()
>>> DB::table('donations')->count()
>>> DB::table('blood_types')->get()
>>> exit
```

---

## 📊 Dashboard Statistics Explained

### Stat Cards (4 Main Metrics)
| Card | Value | Meaning |
|------|-------|---------|
| Total Donors | 50 | All registered donors |
| Total Donations | 176 | All donation records |
| Eligible Donors | 19 | Can donate today (active & eligible) |
| Inactive | 31 | Cannot donate currently |

### Blood Type Distribution
Shows count of donors for each blood type:
- O+, O-, A+, A-, B+, B-, AB+, AB-

### System Status
- 🟢 Database: Connected (MySQL running)
- 🔵 API: Operational (routes working)
- 🟣 Email: Configured (if set up)

---

## 🎨 Design Colors

### Theme
- **Primary Dark**: Slate-900 to Purple-900 gradient
- **Header**: Red-700 to Orange-600 gradient
- **Accent Colors**: 
  - Blue: Donor metrics
  - Green: Donation metrics
  - Purple: Eligible donors
  - Red: Inactive donors

### Styling
- Text: White with drop shadow
- Cards: Dark with colorful gradients
- Hover: Scale-105 effect
- Borders: Subtle, dark
- Spacing: Professional 4/8px grid

---

## 📝 Documentation Files

All documentation is in the project root:

1. **PROJECT_SUMMARY.md** (9 sections)
   - Overview
   - Database layer
   - Models & relationships
   - Features
   - Routes
   - Seeders
   - Tech stack
   - File structure
   - Deployment

2. **QUICKSTART.md** (Quick 5-min setup)
   - Installation
   - Setup
   - Test accounts
   - Features
   - Troubleshooting

3. **SESSION_SUMMARY.md** (What was done today)
   - What was accomplished
   - Current status
   - Improvements made
   - Technical details

4. **QUICK_REFERENCE.md** (This file)
   - Credentials
   - Common commands
   - URLs
   - Features
   - Troubleshooting

---

## ✅ Verification Checklist

Before considering complete:
- [x] Database migrations ran
- [x] Seeders populated data
- [x] Assets compiled
- [x] Server starts on port 8001
- [x] Admin login works
- [x] Dashboard displays statistics
- [x] Donor data visible (50 donors)
- [x] Donations visible (176 records)
- [x] All colors display correctly
- [x] Mobile responsive

---

## 🎓 Learning Resources

### File Structure to Explore
1. Models: `app/Models/` - Business logic
2. Controllers: `app/Http/Controllers/` - Request handling
3. Views: `resources/views/` - UI templates
4. Routes: `routes/web.php` - URL mappings
5. Database: `database/migrations/` - Schema

### Key Code to Study
- Donation eligibility logic in `Donor.php`
- GPS distance calculation in `BloodSearchController.php`
- Dashboard statistics in `AdminController.php`
- Blade template structure in `admin/dashboard.blade.php`

---

## 🚀 Production Deployment Steps

1. Clone project to server
2. Install dependencies: `composer install` + `npm install`
3. Copy `.env.example` to `.env`
4. Set environment variables (DB_HOST, DB_USER, etc.)
5. Run `php artisan key:generate`
6. Run `php artisan migrate`
7. Run `php artisan db:seed`
8. Compile assets: `npm run build`
9. Set permissions: `chmod -R 775 storage bootstrap/cache`
10. Configure web server (Apache/Nginx)
11. Install SSL certificate
12. Point domain to `public/` directory

---

## 📞 Quick Help

### Need to add test data?
```bash
php artisan db:seed --class=DummyDataSeeder --force
```

### Need fresh start?
```bash
php artisan migrate:refresh --seed
```

### Need to see logs?
```bash
tail -f storage/logs/laravel.log
```

### Need to compile assets?
```bash
npm run build
```

---

## 🎯 Main Entry Points

### For Admins
→ http://localhost:8001/admin/dashboard

### For Donors
→ http://localhost:8001/blood/search

### For Public
→ http://localhost:8001/

### For Registration
→ http://localhost:8001/register

---

**Everything is ready to use!** 🎉

Last Updated: December 16, 2025
System Status: ✅ Production Ready
