# Quick Setup Guide - Blood Bank System

## Fast Setup (5 minutes)

### 1. Install Dependencies
```bash
cd "/home/tanvir/tanvir_pc/workspace/web-dev/Masters 2025/blood-bank"
composer install
npm install && npm run build
```

### 2. Environment Configuration
```bash
cp .env.example .env
php artisan key:generate
```

Edit `.env` and set your database:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=blood_bank
DB_USERNAME=root
DB_PASSWORD=
```

### 3. Database Setup
```bash
php artisan migrate
php artisan db:seed --class=BloodTypeSeeder
```

### 4. Create Admin User
```bash
php artisan tinker
>>> $user = \App\Models\User::create(['name' => 'Admin', 'email' => 'admin@example.com', 'password' => bcrypt('password'), 'role' => 'admin'])
>>> exit
```

### 5. Start Server
```bash
php artisan serve
```

Visit: `http://localhost:8000`

## Default Test Accounts

After seeding, create test accounts:

**Admin Account:**
- Email: admin@example.com
- Password: password
- Role: admin

**Regular User Account:**
- Email: donor@example.com
- Password: password
- Role: user

---

## Key Features Summary

### For Donors
1. Register at `/donor/register`
2. Set status to Active/Inactive
3. View profile and donation history
4. Update personal information

### For Searchers
1. Go to `/blood/search`
2. Select blood type
3. Enter your location or use GPS
4. View results sorted by distance
5. Call donors in active mode

### For Admins
1. Dashboard at `/admin/dashboard`
2. Manage donors at `/admin/donors`
3. Track donations at `/admin/donations`
4. View reports at `/admin/reports`

---

## Database Cleanup

To reset database:
```bash
php artisan migrate:refresh --seed
```

---

## Troubleshooting

**Issue**: "SQLSTATE[HY000] [2002]"
**Solution**: 
```bash
php artisan config:cache
php artisan cache:clear
```

**Issue**: Migrations not running
**Solution**:
```bash
php artisan migrate --force
```

**Issue**: Permission denied on storage
**Solution**:
```bash
chmod -R 775 storage bootstrap/cache
```

---

## Project Structure

```
app/
├── Http/Controllers/ → Controller logic
├── Models/ → Database models
└── Middleware/ → Admin middleware

database/
├── migrations/ → Database structure
└── seeders/ → Sample data

resources/views/
├── donors/ → Donor views
├── blood/ → Search views
└── admin/ → Admin dashboard

routes/
└── web.php → All application routes
```

---

## Key URLs

| Page | URL | Access |
|------|-----|--------|
| Home | / | Public |
| Register Donor | /donor/register | Authenticated |
| Find Donor | /blood/search | Authenticated |
| Search Results | /blood/results | Authenticated |
| Admin Dashboard | /admin/dashboard | Admin only |
| Manage Donors | /admin/donors | Admin only |
| Manage Donations | /admin/donations | Admin only |
| Reports | /admin/reports | Admin only |

---

## Features at a Glance

✅ Donor Registration & Profiles
✅ Active/Inactive Status Mode
✅ 120-Day Donation Eligibility Rule
✅ Distance-Based Search (GPS)
✅ Privacy Controls (Phone visibility)
✅ Donation History Tracking
✅ Admin Dashboard
✅ Blood Type Distribution
✅ Division-wise Statistics
✅ Bangladesh-specific Locations

---

**Ready to go!** 🩸
