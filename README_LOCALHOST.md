# NextStep College Application System - PHP Version

This is a complete college application management system built with PHP, HTML, CSS, and MySQL for localhost deployment.

## Features

- User Authentication (Login/Signup)
- Dashboard with application statistics
- Profile Management
- Applications Tracking
- Universities & Colleges Browser
- Essay Helper with AI-powered reviews
- Document Management

## Requirements

- PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache or Nginx web server
- Web browser

## Installation Instructions

### 1. Install XAMPP/WAMP/MAMP (Choose one)

**For Windows:**
- Download XAMPP from https://www.apachefriends.org/
- Install and start Apache and MySQL services

**For Mac:**
- Download MAMP from https://www.mamp.info/
- Install and start servers

**For Linux:**
- Install LAMP stack:
  ```bash
  sudo apt update
  sudo apt install apache2 mysql-server php libapache2-mod-php php-mysql
  ```

### 2. Setup the Database

1. Open phpMyAdmin (usually at http://localhost/phpmyadmin)
2. Create a new database or import the SQL file:
   - Click "Import" tab
   - Choose `database_setup.sql` from this project
   - Click "Go"

**OR** Run manually:
```bash
mysql -u root -p < database_setup.sql
```

### 3. Configure Database Connection

Edit `config/database.php` and update these settings:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'nextstep_college');
define('DB_USER', 'root');        // Change if needed
define('DB_PASS', '');            // Add your MySQL password if set
```

### 4. Copy Files to Web Server Directory

**For XAMPP:**
- Copy all files to `C:\xampp\htdocs\nextstep\`

**For MAMP:**
- Copy all files to `/Applications/MAMP/htdocs/nextstep/`

**For Linux/Apache:**
- Copy all files to `/var/www/html/nextstep/`

### 5. Set Permissions (Linux/Mac only)

```bash
sudo chmod -R 755 /var/www/html/nextstep/
sudo chown -R www-data:www-data /var/www/html/nextstep/
```

### 6. Access the Application

Open your web browser and navigate to:
```
http://localhost/nextstep/
```

## Default File Structure

```
nextstep/
├── api/
│   ├── auth.php           # Authentication endpoints
│   ├── applications.php   # Applications CRUD
│   ├── documents.php      # Documents management
│   └── profile.php        # Profile management
├── assets/
│   └── css/
│       └── app.css        # Compiled styles
├── attached_assets/
│   └── generated_images/  # University images
├── config/
│   └── database.php       # Database configuration
├── dashboard/
│   ├── index.php          # Main dashboard
│   ├── profile.php        # User profile
│   ├── applications.php   # Applications list
│   ├── universities.php   # Universities browser
│   ├── colleges.php       # Colleges browser
│   ├── essay-helper.php   # Essay review tool
│   └── documents.php      # Documents management
├── includes/
│   ├── auth.php           # Authentication functions
│   ├── dashboard_layout_header.php
│   └── dashboard_layout_footer.php
├── index.php              # Login page
├── signup.php             # Registration page
├── database_setup.sql     # Database schema
└── README_LOCALHOST.md    # This file
```

## Usage

### Create an Account
1. Go to http://localhost/nextstep/
2. Click "Sign up"
3. Fill in your details
4. Click "Create Account"

### Login
1. Enter your email and password
2. Click "Sign In"

### Manage Profile
1. Click "My Profile" in the sidebar
2. Update your information
3. Click "Save Profile"

### Browse Universities
1. Click "Universities" or "Colleges" in the sidebar
2. Browse available institutions
3. View programs offered

### Submit Applications
1. Go to "Applications"
2. Your submitted applications will appear here

### Use Essay Helper
1. Click "Essay Helper"
2. Paste your essay
3. Click "Review Essay"
4. Review the feedback and suggestions

### Manage Documents
1. Click "My Documents"
2. Click "Add Document"
3. Fill in document details
4. Click "Add"

## Troubleshooting

### Cannot connect to database
- Check if MySQL is running
- Verify database credentials in `config/database.php`
- Make sure the database `nextstep_college` exists

### Page not found / 404 errors
- Check if files are in the correct directory
- Verify web server is running
- Check file permissions (Linux/Mac)

### Session issues / Cannot login
- Check if PHP sessions are enabled
- Clear browser cookies
- Restart web server

### CSS/Styling not loading
- Check if `assets/css/app.css` exists
- Verify file permissions
- Clear browser cache

## Security Notes

**For Production Use:**
- Change the session secret in `includes/auth.php`
- Use HTTPS
- Set strong database passwords
- Enable PHP error logging (disable display_errors)
- Add input validation and sanitization
- Implement CSRF protection
- Use prepared statements (already implemented)

## Support

For issues or questions:
1. Check the troubleshooting section above
2. Verify all installation steps were followed
3. Check PHP error logs
4. Check MySQL error logs

## License

MIT License - Free to use and modify
