# Student Event Management System

A comprehensive web-based application for managing university events, enabling students to discover and register for events while providing administrators with tools to create, manage, and track event participation.

## 🎓 Project Overview

The Student Event Management System is a full-stack web application built using HTML5, CSS3, Bootstrap 5, JavaScript, PHP, and MySQL. It provides a user-friendly interface for students to browse and register for university events, while giving administrators complete control over event management and participant tracking.

## ✨ Features

### For Students:
- User registration and authentication
- Browse all available events
- Search events by title
- Register for events with one click
- View registration status
- Responsive design for mobile and desktop

### For Administrators:
- Secure admin dashboard
- Create new events
- Edit existing events
- Delete events
- View all registered participants for each event
- Print participant lists
- Track registration statistics

## 🛠️ Technologies Used

- **Front-End**: HTML5, CSS3, Bootstrap 5, JavaScript
- **Back-End**: PHP (No frameworks)
- **Database**: MySQL with PDO (Prepared Statements)
- **Authentication**: PHP Sessions
- **Security**: Password hashing, SQL injection prevention

## 📋 Prerequisites

Before running this project, ensure you have:

- PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache/Nginx web server (XAMPP, WAMP, or LAMP recommended)
- Web browser (Chrome, Firefox, Safari, or Edge)

## 🚀 Installation Instructions

### Step 1: Clone or Download the Project

Download the project files and place them in your web server's document root:
- XAMPP: `C:\xampp\htdocs\student_event_management`
- WAMP: `C:\wamp\www\student_event_management`
- LAMP: `/var/www/html/student_event_management`

### Step 2: Create the Database

1. Open phpMyAdmin (http://localhost/phpmyadmin)
2. Click on "New" to create a new database
3. Name it `event_management`
4. Click on the "Import" tab
5. Choose the file `database/event_management.sql` from the project folder
6. Click "Go" to import

**Alternative Method:**
Run the SQL file directly from command line:
```bash
mysql -u root -p < database/event_management.sql
```

### Step 3: Configure Database Connection

Open `php/db_connect.php` and update the database credentials if needed:
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'event_management');
define('DB_USER', 'root');
define('DB_PASS', ''); // Add your MySQL password if any
```

### Step 4: Start Your Web Server

- For XAMPP: Start Apache and MySQL from the XAMPP Control Panel
- For WAMP: Start All Services from the WAMP menu
- For LAMP: Services should start automatically

### Step 5: Access the Application

Open your web browser and navigate to:
```
http://localhost/student_event_management/
```

## 🔐 Default Login Credentials

### Administrator Account:
- **Email**: admin@uni.lk
- **Password**: 123456

### Student Account (for testing):
- **Email**: john@student.lk
- **Password**: 123456

**⚠️ Important**: Change these default passwords in a production environment!

## 📁 Project Structure
```
student_event_management/
│
├── index.php                 # Home page
├── login.php                 # User login
├── register.php              # User registration
├── events.php                # Events listing
├── logout.php                # Logout handler
├── README.md                 # Project documentation
│
├── css/
│   └── styles.css           # Custom styles
│
├── js/
│   └── validate.js          # Client-side validation
│
├── php/
│   ├── db_connect.php       # Database connection
│   ├── auth_check.php       # Session management
│   ├── register_user.php    # Registration handler
│   ├── login_user.php       # Login handler
│   ├── register_event.php   # Event registration handler
│   └── logout_user.php      # Logout handler
│
├── admin/
│   ├── dashboard.php        # Admin dashboard
│   ├── add_event.php        # Create new event
│   ├── edit_event.php       # Edit event
│   ├── delete_event.php     # Delete event
│   └── view_registrations.php # View participants
│
└── database/
    └── event_management.sql  # Database schema
```

## 🔒 Security Features

- **Password Hashing**: Uses PHP's `password_hash()` function with bcrypt
- **Prepared Statements**: All database queries use PDO prepared statements
- **Session Management**: Secure PHP session handling
- **Input Validation**: Both client-side (JavaScript) and server-side (PHP) validation
- **SQL Injection Prevention**: PDO with parameterized queries
- **Access Control**: Role-based authentication for admin features

## 🎯 Key Functionalities

### User Management
- Secure registration with email validation
- Password strength requirements (minimum 6 characters)
- Login authentication with session management
- Role-based access (Admin/Student)

### Event Management
- CRUD operations for events (Create, Read, Update, Delete)
- Event details include title, date, venue, and description
- Search functionality for filtering events
- Registration tracking for each event

### Registration System
- One-click event registration for students
- Prevention of duplicate registrations
- Real-time registration status display
- Admin view of all participants per event

## 🐛 Troubleshooting

### Database Connection Error
- Verify MySQL is running
- Check database credentials in `php/db_connect.php`
- Ensure the database `event_management` exists

### Page Not Found (404)
- Verify files are in the correct web server directory
- Check that Apache/Nginx is running
- Ensure mod_rewrite is enabled (if using .htaccess)

### Login Issues
- Clear browser cookies and cache
- Verify user exists in the database
- Check session configuration in php.ini

### Cannot Register for Events
- Ensure you're logged in as a student
- Check if already registered for the event
- Verify database foreign key constraints

## 📧 Support

For issues or questions, please contact:
- **Developer**: P.G.G.D Wickramapala
- **Student ID**: 23it0549

## 📄 License

This project is developed for educational purposes as part of a university coursework assignment.

## 🙏 Acknowledgments

- Bootstrap 5 for responsive UI components
- PHP community for security best practices
- University faculty for project guidance

---

**Last Updated**: November 2025
**Version**: 1.0.0