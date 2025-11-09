# NextStep College Application System

A complete college application management system built with **PHP, HTML, CSS, and MySQL**.

## 🎓 Overview

NextStep is a full-featured college application management system that helps students organize their college applications, track progress, browse universities, and manage related documents and essays.

## ✨ Features

- **User Authentication** - Secure login and registration system
- **Dashboard** - Overview of application statistics and progress
- **Profile Management** - Manage personal information and preferences
- **Applications Tracking** - Track all college applications in one place
- **Universities & Colleges Browser** - Browse and search institutions
- **Essay Helper** - AI-powered essay review and feedback
- **Document Management** - Store and organize application documents

## 🛠 Technology Stack

- **Backend**: PHP 8.2+
- **Database**: MySQL
- **Frontend**: HTML5, CSS3, JavaScript
- **Server**: Apache/Nginx (localhost) or PHP Built-in Server (Replit)

## 📁 Project Structure

```
├── api/                    # API endpoints
│   ├── auth.php           # Authentication
│   ├── applications.php   # Applications CRUD
│   ├── documents.php      # Documents management
│   └── profile.php        # Profile management
├── assets/                # Static assets
│   └── css/
│       └── app.css       # Main stylesheet
├── config/                # Configuration files
│   └── database.php      # Database connection
├── dashboard/             # Dashboard pages
│   ├── index.php         # Main dashboard
│   ├── profile.php       # User profile
│   ├── applications.php  # Applications list
│   ├── universities.php  # Universities browser
│   ├── colleges.php      # Colleges browser
│   ├── essay-helper.php  # Essay review tool
│   └── documents.php     # Document management
├── includes/              # Shared PHP includes
│   ├── auth.php          # Auth functions
│   ├── dashboard_layout_header.php
│   └── dashboard_layout_footer.php
├── index.php             # Login page (entry point)
├── signup.php            # Registration page
├── database_setup.sql    # Database schema
└── README_LOCALHOST.md   # Localhost setup guide
```

## 🚀 Quick Start

### For Localhost Deployment (XAMPP/WAMP/MAMP)

See the complete installation guide in **[README_LOCALHOST.md](README_LOCALHOST.md)**

**Quick steps:**
1. Install XAMPP/WAMP/MAMP
2. Copy files to web server directory
3. Import `database_setup.sql` into MySQL
4. Configure `config/database.php`
5. Access at `http://localhost/nextstep/`

### For Replit (Demo/Preview Mode)

The application is configured to run on Replit for demonstration purposes:
- PHP 8.2 built-in server on port 5000
- **Demo Mode**: Runs without MySQL database (database features will be limited)
- Just click the "Run" button to preview the interface
- For full functionality with data persistence, follow the localhost deployment instructions below

**Note**: The Replit environment does not include MySQL by default. You can view the UI and interface, but features requiring database operations (login, signup, data storage) require a localhost setup with MySQL as described in [README_LOCALHOST.md](README_LOCALHOST.md).

## 📊 Database Schema

The system uses the following main tables:
- `users` - User accounts and authentication
- `applications` - College applications
- `documents` - User documents
- `universities` - University listings
- `colleges` - College information

See `database_setup.sql` for the complete schema.

## 🔧 Configuration

### Database Connection

Edit `config/database.php`:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'nextstep_college');
define('DB_USER', 'root');
define('DB_PASS', ''); // Your MySQL password
```

### Session Configuration

Sessions are configured in `includes/auth.php` with secure defaults.

## 🎨 Styling

The application uses a clean, modern design with:
- Responsive layout
- Sidebar navigation
- Card-based UI components
- Blue color scheme (#4A90E2)
- Custom CSS in `assets/css/app.css`

## 🔒 Security Features

- Password hashing with PHP's `password_hash()`
- Session-based authentication
- Prepared SQL statements (PDO)
- CSRF protection ready
- Input validation and sanitization

## 📝 Usage

1. **Create Account** - Sign up with full name, email, and password
2. **Login** - Access your dashboard
3. **Update Profile** - Add personal details (GPA, SAT scores, etc.)
4. **Browse Universities** - Explore colleges and universities
5. **Manage Applications** - Track application status
6. **Use Essay Helper** - Get feedback on essays
7. **Upload Documents** - Store transcripts, recommendation letters, etc.

## 🐛 Troubleshooting

Common issues and solutions are documented in **[README_LOCALHOST.md](README_LOCALHOST.md#troubleshooting)**

## 📄 License

MIT License - Free to use and modify

## 🤝 Contributing

This is a complete, standalone application ready for deployment. Feel free to customize it for your needs.

---

**Note**: This application was converted from a React/Node.js stack to pure PHP for easier localhost deployment and simplicity.
