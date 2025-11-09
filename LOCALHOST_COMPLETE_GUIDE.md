# NextStep - Complete Localhost Setup & Testing Guide

## 📋 System Requirements

### Minimum Requirements
- **PHP**: Version 7.4 or higher (8.0+ recommended)
- **MySQL**: Version 5.7 or higher
- **RAM**: 4GB minimum
- **Storage**: 500MB free space
- **Screen Resolution**: Works on all laptop sizes (1366x768 and above)

### Recommended Software
- **XAMPP** (Windows/Mac/Linux) - Includes Apache, MySQL, and PHP
- **Modern Web Browser** - Chrome, Firefox, Edge, or Safari
- **Text Editor** (optional) - VSCode, Sublime Text, or Notepad++

---

## 🚀 Installation Steps

### Step 1: Install XAMPP

#### Windows:
1. Download XAMPP from https://www.apachefriends.org/
2. Run the installer
3. Select components: Apache, MySQL, PHP (default selection is fine)
4. Install to `C:\xampp` (recommended)
5. Start Apache and MySQL from XAMPP Control Panel

#### Mac:
1. Download XAMPP for Mac from https://www.apachefriends.org/
2. Open the DMG file and drag XAMPP to Applications
3. Open XAMPP from Applications
4. Click "Start" for Apache and MySQL

#### Linux (Ubuntu/Debian):
```bash
sudo apt update
sudo apt install apache2 mysql-server php libapache2-mod-php php-mysql
sudo systemctl start apache2
sudo systemctl start mysql
```

---

### Step 2: Setup the Database

#### Option A: Using phpMyAdmin (Easiest)

1. **Open phpMyAdmin**:
   - Windows/Mac: Go to `http://localhost/phpmyadmin`
   - Login with username: `root`, password: (leave empty for default XAMPP)

2. **Import Database**:
   - Click "Import" tab at the top
   - Click "Choose File" button
   - Select `database_setup.sql` from the NextStep folder
   - Scroll down and click "Go" button
   - Wait for success message: "Import has been successfully finished"

3. **Verify Database**:
   - Click on `mydatabase` in the left sidebar
   - You should see 5 tables: `users`, `profiles`, `subjects`, `applications`, `documents`

#### Option B: Using Command Line

```bash
# Windows (XAMPP)
cd C:\xampp\mysql\bin
mysql -u root -p < C:\path\to\NextStep\database_setup.sql

# Mac (XAMPP)
cd /Applications/XAMPP/xamppfiles/mysql/bin
./mysql -u root -p < /path/to/NextStep/database_setup.sql

# Linux
mysql -u root -p < /path/to/NextStep/database_setup.sql
```

---

### Step 3: Copy Project Files

#### Windows (XAMPP):
1. Copy the entire `NextStep` folder
2. Paste into `C:\xampp\htdocs\`
3. Final path should be: `C:\xampp\htdocs\NextStep\`

#### Mac (XAMPP):
1. Copy the entire `NextStep` folder
2. Paste into `/Applications/XAMPP/htdocs/`
3. Final path should be: `/Applications/XAMPP/htdocs/NextStep/`

#### Linux:
```bash
sudo cp -r /path/to/NextStep /var/www/html/
sudo chmod -R 755 /var/www/html/NextStep
sudo chown -R www-data:www-data /var/www/html/NextStep
```

---

### Step 4: Configure Database Connection

1. Open `NextStep/config/database.php` in a text editor
2. Verify these settings:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'mydatabase');
define('DB_USER', 'root');
define('DB_PASS', '');  // Leave empty for default XAMPP
```

3. **If you set a MySQL password**, change `DB_PASS` to your password:
```php
define('DB_PASS', 'your_password_here');
```

4. Save the file

---

### Step 5: Test the Application

1. **Open your web browser**
2. Go to: `http://localhost/NextStep/`
3. You should see the NextStep login page

**Troubleshooting if page doesn't load:**
- Make sure Apache is running in XAMPP Control Panel
- Try: `http://127.0.0.1/NextStep/`
- Clear browser cache (Ctrl+Shift+Delete)

---

## ✅ Testing Checklist

### Test 1: Create an Account
- [ ] Click "Sign up" link
- [ ] Fill in: Full Name, Email, Password
- [ ] Click "Create Account"
- [ ] Should see success message
- [ ] Should redirect to login page

### Test 2: Login
- [ ] Enter your email and password
- [ ] Click "Sign In"
- [ ] Should see dashboard with welcome message

### Test 3: Dashboard Statistics
- [ ] Should see 4 stat cards (all showing 0 initially)
- [ ] Layout should adjust when resizing browser window
- [ ] Sidebar should remain visible on left side

### Test 4: Profile Management
- [ ] Click "My Profile" in sidebar
- [ ] Fill in personal information
- [ ] Add academic information (subjects and grades)
- [ ] Click "Save Changes"
- [ ] Refresh page - data should persist

### Test 5: Universities Page
- [ ] Click "Universities" in sidebar
- [ ] Should see grid of university cards with images
- [ ] Try search bar to filter universities
- [ ] Responsive: Cards should rearrange when resizing window

### Test 6: Applications
- [ ] Click "Applications" in sidebar
- [ ] Should see empty table initially
- [ ] Create test applications from universities page
- [ ] Verify applications appear in the table

### Test 7: Essay Helper
- [ ] Click "Essay Helper" in sidebar
- [ ] Paste sample essay text
- [ ] Click "Review My Essay"
- [ ] Should see AI-generated feedback

### Test 8: Documents
- [ ] Click "My Documents" in sidebar
- [ ] Click "Add Document"
- [ ] Fill in document details
- [ ] Click "Add"
- [ ] Document should appear in list

### Test 9: Responsive Design
- [ ] Test on full screen (F11)
- [ ] Test with browser width at 50%
- [ ] Test with browser maximized
- [ ] Test with browser minimized to 1366x768
- [ ] All elements should adjust smoothly

### Test 10: Logout
- [ ] Click user avatar in top right
- [ ] Click "Log out"
- [ ] Should redirect to login page
- [ ] Try accessing dashboard directly - should redirect to login

---

## 🎨 Responsive Design Features

The application automatically adjusts for different screen sizes:

### Desktop (1920x1080 and above)
- Full sidebar with icons and text
- 4-column grid for stat cards
- Wide university/college cards

### Laptop (1366x768 - 1920x1080)
- Full sidebar
- 2-4 column grids depending on space
- Optimized card layouts

### Small Laptops (1280x720)
- Compact sidebar
- 2-column grids
- Scrollable content areas

### Tablet/Mobile (below 1024px)
- Collapsible sidebar
- Single column layouts
- Touch-friendly buttons

---

## 🐛 Common Issues & Solutions

### Issue: "Database not available" error
**Solution:**
1. Check MySQL is running in XAMPP
2. Verify database `mydatabase` exists in phpMyAdmin
3. Check credentials in `config/database.php`
4. Run `database_setup.sql` again

### Issue: 404 Not Found
**Solution:**
1. Verify folder is at `C:\xampp\htdocs\NextStep\`
2. Check Apache is running
3. Try `http://localhost/NextStep/index.php` (with index.php)
4. Clear browser cache

### Issue: Blank white page
**Solution:**
1. Enable error display:
   - Open `C:\xampp\php\php.ini`
   - Find `display_errors = Off`
   - Change to `display_errors = On`
   - Restart Apache
2. Check browser console for JavaScript errors (F12)

### Issue: CSS not loading
**Solution:**
1. Check `/assets/css/app.css` exists
2. Clear browser cache (Ctrl+Shift+Delete)
3. Hard refresh (Ctrl+F5 or Cmd+Shift+R)

### Issue: Session/Login problems
**Solution:**
1. Check PHP sessions are enabled
2. Clear browser cookies
3. Restart Apache in XAMPP
4. Try a different browser

### Issue: Images not showing
**Solution:**
1. Check `attached_assets/generated_images/` folder exists
2. Verify file permissions (Linux: `chmod -R 755`)
3. Check browser console for 404 errors

### Issue: Database connection slow
**Solution:**
1. Restart MySQL in XAMPP
2. Check MySQL settings in XAMPP
3. Optimize database: In phpMyAdmin, click database → Operations → Optimize table

---

## 🔒 Security Notes for Production

If deploying to a real server (not localhost), please:

1. **Change database password**:
   ```php
   define('DB_PASS', 'strong_random_password_here');
   ```

2. **Disable error display**:
   - In `php.ini`: Set `display_errors = Off`
   - Set `log_errors = On`

3. **Enable HTTPS**: Use SSL certificate

4. **Set strong session security**:
   - Add session_regenerate_id() after login
   - Set secure session cookies

5. **Keep PHP and MySQL updated**

6. **Regular backups**: Export database weekly

---

## 📊 Database Structure

### Tables Overview

1. **users** - User accounts
   - id, email, password, full_name, created_at

2. **profiles** - User profile information
   - id, user_id, phone, id_number, profile_picture, preferences

3. **subjects** - Academic records
   - id, profile_id, period, name, grade

4. **applications** - University applications
   - id, user_id, university, program, status, date_submitted, feedback

5. **documents** - Uploaded documents
   - id, user_id, name, type, date_uploaded, file_path

---

## 🎯 Performance Tips

1. **Browser Optimization**:
   - Use Chrome or Firefox for best performance
   - Keep browser updated
   - Clear cache regularly

2. **XAMPP Optimization**:
   - Allocate more RAM to MySQL (edit my.ini)
   - Enable query caching
   - Close unnecessary applications

3. **Database Optimization**:
   - Run database optimization monthly
   - Delete old test data
   - Keep tables indexed

---

## 📞 Support

If you encounter issues:

1. Check this guide's "Common Issues & Solutions" section
2. Check browser console (F12) for errors
3. Check Apache/PHP error logs in XAMPP
4. Verify all installation steps were completed

---

## ✨ Features Summary

✅ User Authentication (Signup/Login)
✅ Responsive Dashboard
✅ Profile Management
✅ University & College Browser
✅ Application Tracking
✅ AI Essay Helper
✅ Document Management
✅ Fully Responsive Design
✅ Works on all laptop screen sizes

---

**Enjoy using NextStep! Your journey to higher education starts here. 🎓**
