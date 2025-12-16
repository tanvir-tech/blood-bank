# API Documentation - Blood Bank Management System

Complete API reference for the Blood Bank Management System.

## 📌 Base URL
```
http://localhost:8000
```

## 🔐 Authentication

All authenticated endpoints require the user to be logged in. Use Laravel's built-in session authentication.

```bash
# Login
POST /login
Content-Type: application/x-www-form-urlencoded

email=user@example.com&password=password
```

---

## 👤 User Authentication Endpoints

### Register New User
```
POST /register
Content-Type: application/x-www-form-urlencoded

name=John Doe
email=john@example.com
password=password
password_confirmation=password
```

**Response**: 200 OK
```json
{
  "id": 1,
  "name": "John Doe",
  "email": "john@example.com",
  "role": "user"
}
```

### Login
```
POST /login
Content-Type: application/x-www-form-urlencoded

email=john@example.com
password=password
```

**Response**: 200 OK (redirects to dashboard)

### Logout
```
POST /logout
```

**Response**: 200 OK (redirects to homepage)

### Reset Password
```
POST /password/reset
Content-Type: application/x-www-form-urlencoded

email=john@example.com
token=reset_token
password=newpassword
password_confirmation=newpassword
```

---

## 🩸 Donor Endpoints

### Get Donor Registration Form
```
GET /donor/register
```

**Response**: HTML Form (Authenticated users only)

### Register as Donor
```
POST /donor/register
Content-Type: application/x-www-form-urlencoded

blood_type_id=1
phone=01700000000
age=28
gender=male
health_conditions=None
status=active
division=Dhaka
district=Dhaka
upazila=Dhanmondi
latitude=23.8103
longitude=90.4125
```

**Response**: 201 Created
```json
{
  "id": 1,
  "user_id": 1,
  "blood_type_id": 1,
  "phone": "01700000000",
  "age": 28,
  "gender": "male",
  "status": "active",
  "division": "Dhaka",
  "district": "Dhaka",
  "upazila": "Dhanmondi",
  "latitude": 23.8103,
  "longitude": 90.4125,
  "is_eligible_to_donate": true,
  "next_eligible_date": null
}
```

### View Donor Profile
```
GET /donor/{donor_id}
```

**Response**: 200 OK
```json
{
  "id": 1,
  "user": {
    "id": 1,
    "name": "John Doe",
    "email": "john@example.com"
  },
  "blood_type": {
    "id": 1,
    "name": "O+",
    "description": "Universal Donor"
  },
  "phone": "01700000000",
  "age": 28,
  "gender": "male",
  "status": "active",
  "division": "Dhaka",
  "district": "Dhaka",
  "upazila": "Dhanmondi",
  "latitude": 23.8103,
  "longitude": 90.4125,
  "is_eligible_to_donate": true,
  "next_eligible_date": null,
  "last_donation_date": null,
  "donations_count": 0
}
```

### Get Donor Edit Form
```
GET /donor/{donor_id}/edit
```

**Response**: HTML Form (Only donor or admin can edit)

### Update Donor Profile
```
PUT /donor/{donor_id}
Content-Type: application/x-www-form-urlencoded

blood_type_id=1
phone=01700000001
age=28
gender=male
health_conditions=None
status=active
division=Dhaka
district=Dhaka
upazila=Dhanmondi
latitude=23.8104
longitude=90.4126
```

**Response**: 200 OK
```json
{
  "id": 1,
  "message": "Donor profile updated successfully",
  "donor": { /* updated donor object */ }
}
```

---

## 🔍 Blood Search Endpoints

### Get Search Form
```
GET /blood/search
```

**Response**: HTML Search Form (Authenticated users only)

### Search for Blood Donors
```
GET /blood/results?blood_type_id=1&latitude=23.8103&longitude=90.4125
```

**Parameters**:
- `blood_type_id` (required): Blood type ID (1-8)
- `latitude` (required): Your latitude
- `longitude` (required): Your longitude

**Response**: 200 OK
```json
{
  "search_criteria": {
    "blood_type": "O+",
    "latitude": 23.8103,
    "longitude": 90.4125
  },
  "results": [
    {
      "id": 1,
      "name": "John Doe",
      "blood_type": "O+",
      "distance_km": 2.5,
      "status": "active",
      "phone": "01700000000" // Only if active
    },
    {
      "id": 2,
      "name": "Jane Smith",
      "blood_type": "O+",
      "distance_km": 5.2,
      "status": "active",
      "phone": "01700000001"
    }
  ],
  "total_results": 2
}
```

### API Search Endpoint
```
GET /blood/api/search?blood_type_id=1&latitude=23.8103&longitude=90.4125
```

**Response**: JSON (Same as above)

### Get Donor Contact Information
```
GET /blood/{donor_id}/contact
```

**Response**: 200 OK
```json
{
  "id": 1,
  "name": "John Doe",
  "phone": "01700000000",
  "distance_km": 2.5,
  "blood_type": "O+",
  "status": "active"
}
```

**Note**: Returns contact only if donor is "active". If inactive, returns:
```json
{
  "error": "Donor has not made their contact information public",
  "status": 403
}
```

---

## 🛡️ Admin Endpoints

All admin endpoints require admin authentication (`role = admin`)

### Get Admin Dashboard
```
GET /admin/dashboard
```

**Response**: HTML Dashboard
```json
{
  "total_donors": 45,
  "total_donations": 120,
  "eligible_donors": 38,
  "ineligible_donors": 7,
  "blood_types": [
    {
      "name": "O+",
      "count": 10
    },
    /* ... other blood types ... */
  ],
  "recent_donations": [
    {
      "donor": "John Doe",
      "blood_type": "O+",
      "date": "2025-12-16",
      "units": 1
    }
  ]
}
```

### List All Donors
```
GET /admin/donors?page=1&per_page=15&status=active&blood_type=1
```

**Parameters**:
- `page` (optional): Page number (default: 1)
- `per_page` (optional): Results per page (default: 15)
- `status` (optional): Filter by status (active/inactive)
- `blood_type` (optional): Filter by blood type ID

**Response**: 200 OK
```json
{
  "data": [
    {
      "id": 1,
      "name": "John Doe",
      "email": "john@example.com",
      "blood_type": "O+",
      "status": "active",
      "is_eligible_to_donate": true,
      "last_donation_date": null,
      "next_eligible_date": null
    }
  ],
  "pagination": {
    "total": 45,
    "per_page": 15,
    "current_page": 1,
    "last_page": 3
  }
}
```

### View Donor Details (Admin)
```
GET /admin/donors/{donor_id}
```

**Response**: 200 OK
```json
{
  "id": 1,
  "user": {
    "id": 1,
    "name": "John Doe",
    "email": "john@example.com",
    "role": "user"
  },
  "blood_type": "O+",
  "phone": "01700000000",
  "age": 28,
  "gender": "male",
  "health_conditions": "None",
  "status": "active",
  "division": "Dhaka",
  "district": "Dhaka",
  "upazila": "Dhanmondi",
  "latitude": 23.8103,
  "longitude": 90.4125,
  "is_eligible_to_donate": true,
  "next_eligible_date": null,
  "last_donation_date": null,
  "donations": [
    {
      "id": 1,
      "date": "2025-12-15",
      "units": 1,
      "status": "completed"
    }
  ]
}
```

### Update Donor Status
```
PUT /admin/donors/{donor_id}/status
Content-Type: application/x-www-form-urlencoded

status=inactive
```

**Response**: 200 OK
```json
{
  "message": "Donor status updated successfully",
  "status": "inactive"
}
```

### Update Donor Eligibility
```
PUT /admin/donors/{donor_id}/eligibility
Content-Type: application/x-www-form-urlencoded

is_eligible_to_donate=true
next_eligible_date=2025-12-20
```

**Response**: 200 OK
```json
{
  "message": "Donor eligibility updated successfully",
  "is_eligible_to_donate": true,
  "next_eligible_date": "2025-12-20"
}
```

### Record Donation
```
POST /admin/donors/{donor_id}/record-donation
Content-Type: application/x-www-form-urlencoded

donation_date=2025-12-16
units_collected=1
collection_location=Red Crescent Society
status=completed
notes=Good condition
```

**Response**: 201 Created
```json
{
  "message": "Donation recorded successfully",
  "donation": {
    "id": 1,
    "donor_id": 1,
    "donation_date": "2025-12-16",
    "units_collected": 1,
    "collection_location": "Red Crescent Society",
    "status": "completed",
    "notes": "Good condition"
  },
  "donor_updated": {
    "is_eligible_to_donate": false,
    "next_eligible_date": "2026-03-16"
  }
}
```

### List All Donations
```
GET /admin/donations?page=1&per_page=20&status=completed
```

**Parameters**:
- `page` (optional): Page number
- `per_page` (optional): Results per page
- `status` (optional): Filter by status (completed/pending/rejected)

**Response**: 200 OK
```json
{
  "data": [
    {
      "id": 1,
      "donor": {
        "id": 1,
        "name": "John Doe"
      },
      "blood_type": "O+",
      "date": "2025-12-16",
      "units": 1,
      "location": "Red Crescent Society",
      "status": "completed"
    }
  ],
  "pagination": {
    "total": 120,
    "per_page": 20,
    "current_page": 1,
    "last_page": 6
  }
}
```

### Get Reports and Statistics
```
GET /admin/reports
```

**Response**: 200 OK
```json
{
  "statistics": {
    "total_donors": 45,
    "total_donations": 120,
    "total_units_collected": 120,
    "eligible_donors": 38,
    "ineligible_donors": 7,
    "active_donors": 40,
    "inactive_donors": 5
  },
  "blood_type_distribution": {
    "O+": 10,
    "O-": 5,
    "A+": 8,
    "A-": 4,
    "B+": 6,
    "B-": 3,
    "AB+": 2,
    "AB-": 1
  },
  "division_distribution": {
    "Dhaka": 25,
    "Chittagong": 10,
    "Khulna": 5,
    "Rajshahi": 3,
    "Rangpur": 2
  },
  "monthly_donations": [
    {
      "month": "December 2025",
      "donations": 15,
      "units": 15
    }
  ]
}
```

---

## 📊 Blood Type Endpoints

### Get All Blood Types
```
GET /api/blood-types
```

**Response**: 200 OK
```json
{
  "data": [
    {
      "id": 1,
      "name": "O+",
      "description": "Universal Donor"
    },
    {
      "id": 2,
      "name": "O-",
      "description": "Emergency Donor"
    },
    /* ... other blood types ... */
  ]
}
```

---

## ⚠️ Error Responses

### 401 Unauthorized
```json
{
  "error": "Unauthorized",
  "message": "You must be logged in to access this resource"
}
```

### 403 Forbidden
```json
{
  "error": "Forbidden",
  "message": "You do not have permission to access this resource"
}
```

### 404 Not Found
```json
{
  "error": "Not Found",
  "message": "The requested resource was not found"
}
```

### 422 Unprocessable Entity
```json
{
  "error": "Validation Error",
  "messages": {
    "email": ["The email field is required"],
    "blood_type_id": ["Invalid blood type"]
  }
}
```

### 500 Server Error
```json
{
  "error": "Server Error",
  "message": "An unexpected error occurred"
}
```

---

## 🔑 Available Blood Type IDs

| ID | Blood Type | Description |
|----|------------|-------------|
| 1 | O+ | Universal Donor |
| 2 | O- | Emergency Donor |
| 3 | A+ | Common Type |
| 4 | A- | Rare Type |
| 5 | B+ | Common Type |
| 6 | B- | Rare Type |
| 7 | AB+ | Universal Recipient |
| 8 | AB- | Rare Recipient |

---

## 🏙️ Available Divisions

- Dhaka
- Chittagong
- Khulna
- Rajshahi
- Rangpur
- Mymensingh
- Barishal
- Sylhet

---

## 📝 Status Codes

- `200` - OK (successful request)
- `201` - Created (resource created successfully)
- `204` - No Content (successful request with no response body)
- `301` - Moved Permanently (redirect)
- `302` - Found (redirect)
- `400` - Bad Request (invalid request format)
- `401` - Unauthorized (authentication required)
- `403` - Forbidden (insufficient permissions)
- `404` - Not Found (resource not found)
- `422` - Unprocessable Entity (validation error)
- `500` - Internal Server Error (server error)

---

## 🧪 Example cURL Requests

### Register User
```bash
curl -X POST http://localhost:8000/register \
  -H "Content-Type: application/x-www-form-urlencoded" \
  -d "name=John Doe&email=john@example.com&password=password&password_confirmation=password"
```

### Search Donors
```bash
curl -X GET "http://localhost:8000/blood/api/search?blood_type_id=1&latitude=23.8103&longitude=90.4125"
```

### Record Donation (Admin)
```bash
curl -X POST http://localhost:8000/admin/donors/1/record-donation \
  -H "Content-Type: application/x-www-form-urlencoded" \
  -d "donation_date=2025-12-16&units_collected=1&collection_location=Red Crescent&status=completed"
```

---

**Last Updated**: December 16, 2025
