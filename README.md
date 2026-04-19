# Barangay Sikatuna - Geographic Information System

A complete **Barangay Information Management System** built with **PHP** and **MySQL**, pre-loaded with real data from **Barangay Sikatuna, Guipos, Zamboanga Del Sur**.

---

## 📋 Features

### ✅ Information Management
- **Barangay Officials** (Current & Previous Terms)
- **Purok Information** (3 Puroks with sanitation & water data)
- **Demographics** (Population, households, housing, electricity)
- **Organizations** (Senior Citizens, 4Ps, Farmers, etc.)
- **Barangay Tanod** Directory
- **Lupong Tagapamayapa** Directory
- **Barangay Health Workers** Directory
- **School Teaching Staff** (Elementary & High School)

### ✅ Data from GIS.docx (Pre-loaded)
- Population: **432** (223 Male, 209 Female)
- Total Households: **104** across 3 Puroks
- Land Area: **1.98 sq km** (197.6 hectares)
- Government Employees, PCA Coconut Plantations
- Age Distribution (7 age groups)
- Infrastructure & Services

### ✅ System Features
- 🔐 Secure Login Authentication
- 📊 Dashboard with Statistics
- 📱 Responsive Design (Mobile-Friendly)
- 🎨 Modern UI with Card-Based Layout

---

## 🛠️ Requirements

- **XAMPP** or **WAMP** (Apache + MySQL + PHP 7.4+)
- Web Browser (Chrome, Firefox, Edge)
- MySQL 5.7+ or MariaDB

---

## 🚀 Installation Guide

### Step 1: Install XAMPP/WAMP

1. Download **XAMPP** from [https://www.apachefriends.org](https://www.apachefriends.org)
2. Install XAMPP to `C:\xampp`
3. Start **Apache** and **MySQL** from XAMPP Control Panel

### Step 2: Copy Project Files

1. Copy the `barangay-system` folder to your web server directory:
   - **XAMPP**: `C:\xampp\htdocs\barangay-system`
   - **WAMP**: `C:\wamp64\www\barangay-system`

### Step 3: Create Database

1. Open your browser and go to: **http://localhost/phpmyadmin**
2. Click **"Import"** tab
3. Click **"Choose File"** and select: `C:\xampp\htdocs\barangay-system\database.sql`
4. Click **"Go"** to import
5. Database `barangay_db` will be created automatically with all data

### Step 4: Configure Database Connection (Optional)

If your MySQL has a password, edit `includes/config.php`:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');        // Change if needed
define('DB_PASS', 'your_password'); // Add your MySQL password
define('DB_NAME', 'barangay_db');
```

### Step 5: Access the System

Open your browser and go to:

**http://localhost/barangay-system**

---

## 🔑 Default Login Credentials

| Username | Password | Role |
|----------|----------|------|
| admin    | admin123 | Admin |

⚠️ **Important**: Change the default password after first login!

---

## 📁 Project Structure

```
barangay-system/
├── api/                      # PHP Backend API (Data Handling Only)
│   ├── auth.php             # Login/Logout authentication
│   ├── get-stats.php        # Dashboard statistics
│   ├── get-officials.php    # Barangay officials data
│   ├── get-puroks.php       # Purok information
│   ├── get-demographics.php # Demographics data
│   └── get-data.php         # Generic data fetcher
│
├── Frontend (HTML Files)
├── index.html               # Dashboard with Google Map
├── login.html               # Login page
├── officials.html           # Barangay Officials page
├── puroks.html              # Purok Information page
├── demographics.html        # Demographics & statistics
├── organizations.html       # Organizations directory
├── tanod.html               # Barangay Tanod directory
├── lupon.html               # Lupong Tagapamayapa directory
├── health-workers.html      # Health Workers directory
└── schools.html             # School staff directory
│
├── css/
│   └── style.css            # Main stylesheet
├── js/
│   ├── main.js              # Common JavaScript utilities
│   └── dashboard.js         # Dashboard-specific logic
├── includes/
│   └── config.php           # Database connection
└── database.sql             # Database schema + data
```

---

## 📊 Database Tables

| Table | Description |
|-------|-------------|
| `users` | System users (login/authentication) |
| `officials` | Barangay officials (current & previous) |
| `puroks` | Purok data (households, sanitation, water) |
| `purok_officials` | Purok-level officials |
| `demographics` | Overall barangay demographics |
| `age_distribution` | Population by age group |
| `organizations` | Community organizations |
| `barangay_tanod` | Tanod members |
| `lupong_tagapamayapa` | Lupon members |
| `health_workers` | Barangay health workers |
| `school_staff_elementary` | Elementary school staff |
| `school_staff_highschool` | High school staff |
| `infrastructure` | Barangay facilities |
| `services` | Barangay services |

---

## 🎨 Pages Overview

### 1. Dashboard (`index.php`)
- Population statistics
- Household distribution by purok
- Gender population chart
- Age distribution table
- Organizations list
- Infrastructure overview

### 2. Barangay Officials (`officials.php`)
- Current officials (2023-2026)
- Previous officials (2019-2023)
- Position-based display

### 3. Purok Information (`puroks.php`)
- Sanitation & water access per purok
- Toilet facilities
- Government employees
- PCA coconut land area
- Link to purok officials

### 4. Demographics (`demographics.php`)
- Location details
- Special groups (4Ps, IPs, PWD, Seniors)
- Household ownership
- Electricity access
- Housing types
- Land & water formations

### 5. Directory Pages
- **Organizations**: Community groups with member counts
- **Barangay Tanod**: Peacekeeping officers
- **Lupong Tagapamayapa**: Justice committee members
- **Health Workers**: BHW, BNS, BS1 personnel
- **Schools**: Elementary & High School teaching staff

---

## 🔧 Customization

### Add New User

```sql
INSERT INTO users (username, password, full_name, role) VALUES 
('newuser', '$2y$10$...', 'Full Name', 'admin');
```

To generate password hash:
```php
<?php echo password_hash('your_password', PASSWORD_DEFAULT); ?>
```

### Add New Purok

```sql
INSERT INTO puroks (purok_name, households, ...) VALUES 
('Purok 4', 50, ...);
```

### Update Demographics

```sql
UPDATE demographics SET total_population = 500 WHERE id = 1;
```

---

## 📱 Screenshots

The system features:
- ✅ Clean sidebar navigation
- ✅ Stat cards with icons
- ✅ Responsive tables
- ✅ Color-coded badges
- ✅ Modern card layouts
- ✅ Mobile-friendly design

---

## 🔐 Security Notes

1. **Change default password** immediately
2. Use `password_hash()` for new passwords
3. All queries use prepared statements (SQL injection protection)
4. Session-based authentication
5. Input sanitization enabled

---

## 🐛 Troubleshooting

### "Connection failed" Error
- Make sure MySQL is running in XAMPP
- Check database credentials in `includes/config.php`

### "Database not found" Error
- Import `database.sql` via phpMyAdmin
- Ensure database name is `barangay_db`

### Blank Page
- Enable error reporting in PHP: `error_reporting(E_ALL);`
- Check Apache error logs in `C:\xampp\apache\logs\error.log`

### CSS/JS Not Loading
- Check if path is correct: `http://localhost/barangay-system/`
- Clear browser cache (Ctrl + F5)

---

## 📞 Support

For issues or questions about this system, check:
- `database.sql` for all pre-loaded data
- `includes/config.php` for database settings
- `css/style.css` for styling customization

---

## 📄 License

This project is created as a final requirement for **IT 205 - Information Management** at **J.H. Cerilles State College**.

**Submitted By:**
- Armada, Hafley Rey, R.
- Mag-usara, Mary Clair C.

**Submitted To:**
- Edilberta G. Naparan, MSIT

---

## 🎓 Technologies Used

- **Backend**: PHP 7.4+
- **Database**: MySQL 5.7+
- **Frontend**: HTML5, CSS3, JavaScript
- **Icons**: Font Awesome 6.4.0
- **Server**: Apache (XAMPP)

---

**Built with ❤️ for Barangay Sikatuna, Guipos, Zamboanga Del Sur**
