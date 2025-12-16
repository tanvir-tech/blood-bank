# 🚀 QUICK START GUIDE - Blood Bank Management System

Get the Blood Bank system up and running in **5 minutes**!

## ⚡ Quick Setup (5 Minutes)

### 1. Clone & Install (2 min)
```bash
git clone https://github.com/tanvir-tech/blood-bank.git
cd blood-bank
composer install
npm install
```

### 2. Configure Environment (1 min)
```bash
cp .env.example .env
php artisan key:generate
```

Edit `.env` and set your database:
```
DB_DATABASE=blood_bank
DB_USERNAME=root
DB_PASSWORD=
```

### 3. Setup Database (1 min)
```bash
php artisan migrate --seed
```

### 4. Start Server (1 min)
```bash
php artisan serve
```

✅ **Visit** `http://localhost:8000`

---

## 🧪 Test Credentials

### Admin Account
- **Email**: admin@example.com
- **Password**: password
- **Role**: Admin (Full access)

### Donor Account
- **Email**: donor@example.com
- **Password**: password
- **Role**: User (Donor)

---

## 🎯 Quick Test Flow

### 1. **Register as New Donor** (30 sec)
1. Click "Register" on homepage
2. Fill in basic info (name, email, password)
3. Click "Register"

### 2. **Complete Donor Profile** (1 min)
1. Fill blood type, age, gender
2. Add health information
3. Select division, district, upazila
4. Enter your GPS coordinates
5. Set status to "Active"
6. Save

### 3. **Search Donors** (30 sec)
1. Go to "Search Donors"
2. Enter your GPS coordinates
3. Select blood type
4. View nearby donors sorted by distance

### 4. **View Admin Dashboard** (as admin)
1. Login with admin credentials
2. View donor statistics
3. Check donation history
4. View reports

---

## 📍 Finding GPS Coordinates

### Method 1: Google Maps
1. Go to [Google Maps](https://maps.google.com)
2. Right-click on your location
3. Click coordinates to copy
4. Format: `23.8103, 90.4125`

### Method 2: Mobile Phone
- **iPhone**: Open Maps, press and hold location
- **Android**: Open Google Maps, long-tap location, tap the coordinates

### Common Bangladesh Coordinates
- **Dhaka**: 23.8103, 90.4125
- **Chittagong**: 22.3569, 91.7832
- **Khulna**: 22.8456, 89.5403
- **Rajshahi**: 24.3745, 88.6042
- **Sylhet**: 24.9137, 91.8711

---

## 🔧 Configuration Files

### Important Files to Know

**`.env`** - Environment configuration
```
APP_NAME=BloodBank
DB_DATABASE=blood_bank
DB_USERNAME=root
DB_PASSWORD=
```

**`config/app.php`** - App configuration
```
'name' => env('APP_NAME', 'Blood Bank BD'),
'timezone' => 'Asia/Dhaka',
'locale' => 'en',
```

---

## 📱 Main Features Quick Access

| Feature | URL | Access |
|---------|-----|--------|
| Homepage | `/` | Public |
| Register | `/register` | Public |
| Login | `/login` | Public |
| Donor Register | `/donor/register` | Auth Users |
| Blood Search | `/blood/search` | Auth Users |
| Admin Dashboard | `/admin/dashboard` | Admin Only |
| Donor List | `/admin/donors` | Admin Only |
| Donations Log | `/admin/donations` | Admin Only |
| Reports | `/admin/reports` | Admin Only |

---

## 🐛 Troubleshooting

### Problem: "SQLSTATE[HY000]"
**Solution**: Check database credentials in `.env`
```bash
php artisan config:cache
```

### Problem: "No such file or directory" (migrations)
**Solution**: Run migrations
```bash
php artisan migrate --seed
```

### Problem: Assets not loading
**Solution**: Build assets
```bash
npm run build
```

### Problem: "Route [login] not defined"
**Solution**: Ensure Auth::routes() is in `routes/web.php`

### Problem: Database already exists
**Solution**: Rollback and re-migrate
```bash
php artisan migrate:reset
php artisan migrate --seed
```

---

## 📊 Database Tables Created

| Table | Purpose |
|-------|---------|
| `users` | User accounts (donors, admins) |
| `blood_types` | All 8 blood types |
| `donors` | Donor profiles with location |
| `donations` | Donation history |
| `blood_requests` | Blood requests from hospitals |

---

## 🔒 User Roles

### Regular User (Donor)
```
✅ Register as donor
✅ Edit own profile
✅ Search for donors
✅ View donation history
❌ Cannot access admin panel
```

### Admin
```
✅ View all donors
✅ Manage donors
✅ Record donations
✅ View statistics
✅ Access all admin features
```

---

## 🧑‍💻 For Developers

### Run Tests
```bash
php artisan test
```

### Clear Cache
```bash
php artisan cache:clear
php artisan config:clear
php artisan view:clear
```

### Generate App Key
```bash
php artisan key:generate
```

### Check Routes
```bash
php artisan route:list
```

### Database Info
```bash
php artisan tinker
>>> DB::connection()->getPDO();
```

---

## 📚 Next Steps

1. **Customize**: Edit views in `resources/views/`
2. **Add Features**: Create new controllers and models
3. **Deploy**: Follow Laravel deployment guide for production
4. **Backup**: Keep regular database backups
5. **Monitor**: Check logs in `storage/logs/`

---

## 🤝 Need Help?

- Check `README.md` for detailed documentation
- Review routes in `routes/web.php`
- Check controllers in `app/Http/Controllers/`
- View models in `app/Models/`

---

## 🎉 You're Ready!

Your Blood Bank system is now running. Start registering donors and saving lives! 🩸

**Questions?** Email: support@bloodbank.bd

---

*Last updated: December 16, 2025*
