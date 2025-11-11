# 🔐 Admin Login Setup Guide

## Quick Start

### Step 1: Set Up Admin Account
1. Open your browser and go to:
   ```
   http://localhost/stu%20event%20management/setup_admin.php
   ```
   This will automatically create the admin account in your database.

2. You should see a success message with credentials.

### Step 2: Access Admin Login Page
Once the admin account is set up, you can login at:
```
http://localhost/stu%20event%20management/admin_login.php
```

### Default Admin Credentials

| Field | Value |
|-------|-------|
| **Email** | `admin@uni.lk` |
| **Password** | `Admin@123` |

### ✅ What You Can Do as Admin

After logging in, you'll access the **Admin Dashboard** where you can:
- 📊 View statistics (total events, students, registrations)
- ➕ Add new events
- ✏️ Edit existing events
- 🗑️ Delete events
- 👥 View event registrations
- 👁️ See all student registrations

### Navigation

From the homepage:
- **Regular User Login**: `Login` button
- **Admin Login**: `Admin` button (visible in navigation)
- **Home**: `Home` button

### Database Setup

If the database doesn't exist, run this in phpMyAdmin:

1. Go to http://localhost/phpmyadmin
2. Create a new database named `event_management`
3. Import the SQL file: `database/event_management.sql`

Or run from terminal:
```bash
mysql -u root -p < database/event_management.sql
```

### 🔒 Security Tips

1. **Change the default password** after your first login
2. **Use strong passwords** (mix of uppercase, lowercase, numbers, symbols)
3. **Don't share admin credentials**
4. **Remove setup_admin.php** from production environments

### Troubleshooting

**Problem**: "Database connection failed"
- **Solution**: Make sure MySQL is running in XAMPP
- Open XAMPP Control Panel and click "Start" next to MySQL

**Problem**: "Admin account not created"
- **Solution**: Ensure the database `event_management` exists
- Create it manually in phpMyAdmin first

**Problem**: "Invalid email or password"
- **Solution**: Make sure you're using the correct credentials:
  - Email: `admin@uni.lk`
  - Password: `Admin@123`

### Files Created/Modified

✨ **New Files:**
- `admin_login.php` - Dedicated admin login page
- `setup_admin.php` - Admin account setup/reset page
- `database/event_management.sql` - Complete database schema

📝 **Modified Files:**
- `index.php` - Added "Admin" link to navigation

---

**Need help?** Check the documentation or contact support.
Last Updated: November 2025
