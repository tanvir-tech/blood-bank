# Blood Bank Management System for Bangladesh

A comprehensive Laravel-based blood bank management system designed specifically for all types of citizens in Bangladesh. The system enables donors to register, manage their donation status, and allows users to search for compatible donors by blood type and proximity.

## Features

### 🩸 Core Features

1. **Donor Registration & Profile Management**
   - Complete donor profiles with Bangladesh-specific location data (Division, District, Upazila)
   - National ID (NID) tracking
   - Blood type assignment
   - Health information recording
   - GPS coordinates for distance-based search

2. **Donor Status Management**
   - **Active Mode**: Donors share phone numbers publicly for easier contact
   - **Inactive Mode**: Phone numbers are hidden from regular users (only admins can see)
   - Easy status switching

3. **120-Day Donation Rule**
   - Automatic eligibility tracking based on last donation date
   - Donors can only donate once every 120 days
   - System automatically updates eligibility status
   - Last donation date is tracked and displayed

4. **Distance-Based Search**
   - Search for donors by blood type and proximity
   - Haversine formula calculates distance between user and donors
   - Results sorted by nearest distance first
   - Configurable search radius (1-500 km)
   - Filter by division and donor status

5. **Privacy Controls**
   - Phone numbers hidden in inactive mode
   - Admins can always see contact information
   - Distinction between active and inactive donors

6. **Donation Tracking**
   - Record donation history
   - Track units donated
   - Store collection location
   - Monitor donor eligibility after each donation

7. **Admin Dashboard**
   - View total donors, active donors, eligible donors
   - Blood type distribution statistics
   - Manage donor statuses and eligibility
   - View all donations and records
   - Generate reports

## Technology Stack

- **Backend**: Laravel 11
- **Database**: MySQL/SQLite
- **Frontend**: Blade Templates with Tailwind CSS
- **Authentication**: Laravel Breeze/Sanctum
- **Location**: GPS coordinates with Haversine distance calculation

## Installation

### Prerequisites

- PHP 8.1+
- Composer
- MySQL or SQLite
- Node.js (for frontend assets)

### Setup Steps

1. **Clone the project**
   ```bash
   cd /home/tanvir/tanvir_pc/workspace/web-dev/Masters\ 2025/blood-bank
   ```

2. **Install dependencies**
   ```bash
   composer install
   npm install
   npm run build
   ```

3. **Environment Setup**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Database Configuration**
   Edit `.env` and configure your database:
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=blood_bank
   DB_USERNAME=root
   DB_PASSWORD=
   ```

5. **Run Migrations**
   ```bash
   php artisan migrate
   ```

6. **Seed Database**
   ```bash
   php artisan db:seed --class=BloodTypeSeeder
   ```

7. **Create Admin User** (Optional)
   Create a user and manually update their role to 'admin' in the database, or use tinker:
   ```bash
   php artisan tinker
   >>> \App\Models\User::first()->update(['role' => 'admin'])
   >>> exit
   ```

8. **Start Development Server**
   ```bash
   php artisan serve
   ```

Access the application at `http://localhost:8000`

## Database Schema

### Tables

#### users
- Standard Laravel users table with added `role` field (user/admin)

#### blood_types
- `id`: Primary key
- `name`: Blood type (O+, O-, A+, A-, B+, B-, AB+, AB-)
- `description`: Description
- `timestamps`: Created/Updated at

#### donors
- Complete donor profile with health and location information
- `status`: active/inactive
- `is_eligible_to_donate`: Boolean eligibility status
- `last_donation_date`: Timestamp of last donation
- `latitude`, `longitude`: GPS coordinates
- Indexes for fast searching by blood type, status, location

#### donations
- `id`: Primary key
- `donor_id`: Foreign key to donors
- `donation_date`: When donation occurred
- `units_donated`: Amount donated
- `status`: completed/cancelled/pending
- `collection_location`: Where donation was collected

#### blood_requests
- Track blood requests from hospitals/users
- Location information for matching with donors
- Status tracking (urgent/pending/fulfilled/cancelled)

## Routes

### Public Routes (Authenticated Users)

#### Donor Management
- `GET /donor/register` - Donor registration form
- `POST /donor/register` - Submit donor registration
- `GET /donor/{donor}` - View donor profile
- `GET /donor/{donor}/edit` - Edit donor profile
- `PUT /donor/{donor}` - Update donor profile

#### Blood Search
- `GET /blood/search` - Search form
- `GET /blood/results` - Search results with distance calculation
- `GET /blood/api/search` - API endpoint for AJAX searches
- `GET /blood/{donor}/contact` - Get donor contact info (with permission checks)

### Admin Routes

#### Dashboard
- `GET /admin/dashboard` - Admin dashboard with statistics

#### Donor Management
- `GET /admin/donors` - List all donors with filters
- `GET /admin/donors/{donor}` - View donor details
- `PUT /admin/donors/{donor}/status` - Update donor status
- `PUT /admin/donors/{donor}/eligibility` - Update eligibility
- `POST /admin/donors/{donor}/record-donation` - Record new donation

#### Donation Management
- `GET /admin/donations` - View all donations with filters

#### Reports
- `GET /admin/reports` - View blood bank statistics and reports

## Usage Guide

### For Donors

1. **Register as Donor**
   - Navigate to "Become a Donor" or `/donor/register`
   - Fill in personal, contact, location, and health information
   - Select blood type and status
   - Submit registration

2. **Manage Profile**
   - View your profile at `/donor/{id}`
   - Update status to active/inactive
   - Edit personal and contact information
   - View your donation history

3. **Privacy Settings**
   - **Active Mode**: Your phone number is visible to searchers
   - **Inactive Mode**: Only admins can see your phone number

### For Searchers/Blood Requesters

1. **Search for Donors**
   - Go to `/blood/search`
   - Select blood type
   - Enter your location (latitude/longitude) or use "Get My Location" button
   - Set search radius
   - Click "Search Donors"

2. **View Results**
   - Results sorted by distance (nearest first)
   - Only eligible donors with remaining donation capacity appear
   - In active mode, phone numbers are visible
   - Can view full donor profiles

3. **Contact Donor**
   - Click phone number to call (if visible)
   - View full profile for more details
   - Only active donors show phone numbers publicly

### For Admins

1. **Dashboard**
   - View statistics: total donors, active donors, eligible donors, total donations
   - See blood type distribution
   - Quick access to management areas

2. **Manage Donors**
   - List all donors with advanced filters
   - Search by name, email, phone, or NID
   - Filter by status, blood type, eligibility
   - Update donor status
   - Update eligibility and record reasons
   - Record new donations
   - View complete donation history

3. **Donation Tracking**
   - View all donations with donor information
   - Filter by donor, blood type, status
   - Track units and collection locations

4. **Reports**
   - Blood type statistics and distribution
   - Donor statistics by division
   - Active vs inactive donor counts
   - Donation tracking

## Key Business Logic

### 120-Day Donation Rule
```
If (last_donation_date + 120 days) <= today:
    Eligible to donate
Else:
    Not eligible
    Show days remaining and next eligible date
```

### Distance Calculation (Haversine Formula)
The system uses the Haversine formula to calculate distance between user's location and donor locations:
```
distance = 2 * R * atan2(√a, √(1-a))
where R = Earth radius (6371 km)
a = sin²(Δlat/2) + cos(lat1) * cos(lat2) * sin²(Δlon/2)
```

### Eligibility Checks
A donor is eligible if ALL conditions are met:
- Status is "active"
- Willing to donate
- No chronic disease
- Weight >= 50 kg
- Age between 18-65
- Last donation >= 120 days ago
- No other disqualifying medical conditions

### Privacy Rules
- **Active Donor**: Phone visible to all logged-in users
- **Inactive Donor**: Phone hidden from regular users, visible to admins
- **Admin**: Can always see contact information regardless of status

## API Endpoints (JSON)

### Search API
```
GET /blood/api/search?blood_type_id=1&latitude=23.8103&longitude=90.4260&radius=50&division=Dhaka&status_filter=active
```

Response:
```json
{
  "success": true,
  "count": 5,
  "donors": [
    {
      "id": 1,
      "name": "John Doe",
      "blood_type": "O+",
      "distance": 2.5,
      "address": "...",
      "division": "Dhaka",
      "district": "Dhaka",
      "upazila": "Mirpur",
      "status": "active",
      "phone": "01712345678",
      "is_eligible": true,
      "eligible_reason": null
    }
  ]
}
```

## File Structure

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── DonorController.php
│   │   ├── BloodSearchController.php
│   │   └── AdminController.php
│   ├── Middleware/
│   │   └── AdminMiddleware.php
│   └── Kernel.php
├── Models/
│   ├── User.php
│   ├── BloodType.php
│   ├── Donor.php
│   ├── Donation.php
│   └── BloodRequest.php
└── Providers/

database/
├── migrations/
│   ├── 2025_12_16_000001_create_blood_types_table.php
│   ├── 2025_12_16_000002_create_donors_table.php
│   ├── 2025_12_16_000003_create_donations_table.php
│   ├── 2025_12_16_000004_create_blood_requests_table.php
│   └── 2025_12_16_000005_add_role_to_users_table.php
├── seeders/
│   └── BloodTypeSeeder.php

resources/views/
├── donors/
│   ├── register.blade.php
│   ├── show.blade.php
│   └── edit.blade.php
├── blood/
│   ├── search.blade.php
│   └── results.blade.php
└── admin/
    ├── dashboard.blade.php
    ├── donors/
    │   ├── index.blade.php
    │   └── show.blade.php
    └── donations/
        └── index.blade.php

routes/
├── web.php (All application routes)
└── api.php
```

## Bangladesh Divisions & Districts

The system includes all major divisions:
- **Dhaka**: Dhaka, Narayanganj, Gazipur, Shariatpur, Manikganj, Munshiganj, Tangail, Rajbari, Madaripur
- **Chittagong**: Chittagong, Cox's Bazar, Rangamati, Khagrachari, Noakhali, Lakshmipur, Comilla, Feni
- **Khulna**: Khulna, Barisal, Patuakhali, Pirojpur, Jhalokati, Bhola, Jessore, Satkhira, Narail
- **Rajshahi**: Rajshahi, Pabna, Bogra, Natore, Naogaon, Chapainawabganj
- **Rangpur**: Rangpur, Dinajpur, Nilphamari, Kurigram, Lalmonirhat, Thakurgaon
- **Mymensingh**: Mymensingh, Sherpur, Jamalpur, Netrokona
- **Barishal**: Barishal, Patuakhali, Pirojpur, Jhalokati, Bhola
- **Sylhet**: Sylhet, Moulvibazar, Habiganj, Sunamganj

## Security Features

1. **Authentication**: Required for all features
2. **Authorization**: Role-based access control (user/admin)
3. **Privacy**: Phone numbers hidden based on donor status and user role
4. **Data Validation**: Comprehensive input validation on all forms
5. **CSRF Protection**: All forms protected with CSRF tokens
6. **SQL Injection Prevention**: Laravel's query builder and parameterized queries

## Future Enhancements

1. Email notifications for successful donations
2. SMS notifications for blood requests
3. Mobile app integration
4. Blood bank inventory management
5. Request matching with eligible donors
6. Donor reward/incentive system
7. Advanced reporting and analytics
8. Multi-language support
9. Hospital integration
10. Blood type compatibility chart

## Troubleshooting

### Migrations not running
```bash
php artisan migrate:refresh --seed
```

### Permissions error
```bash
chmod -R 775 storage bootstrap/cache
```

### Database connection error
- Check `.env` file database credentials
- Ensure MySQL/SQLite is running
- Run `php artisan config:cache`

### Admin dashboard not accessible
- Ensure user has `role = 'admin'` in database
- Check if `AdminMiddleware` is properly registered

## License

This project is built for educational purposes at Masters 2025.

## Support

For issues or questions, please contact the development team or create an issue in the project repository.

---

**Last Updated**: December 16, 2025
