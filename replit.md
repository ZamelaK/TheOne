# NextStep - College Application Management System

## Project Overview
NextStep is a comprehensive college application management system built with PHP, designed to help students manage their university applications, track documents, and get admission chance estimates.

## Technology Stack
- **Backend**: PHP 8.2
- **Frontend**: HTML, CSS, JavaScript
- **Database**: MySQL (localhost) / JSON file storage (Replit demo)
- **Styling**: Custom CSS with design system
- **Charts**: Chart.js for data visualization
- **Icons**: Lucide icons

## Design System
- **Primary Color**: #64B5F6 (Calming Blue)
- **Background**: #E3F2FD (Light Airy Blue)
- **Accent**: #FFB74D (Energetic Orange)
- **Fonts**: Poppins (headings), PT Sans (body)
- **Layout**: Card-based with soft shadows

## Key Features

### 1. Dashboard
- Statistics cards (Applications Submitted, Pending, Accepted, Decisions)
- **Pie Chart** visualization of application status
- Recent applications list
- Welcome message with user name

### 2. Universities Page
- **Search functionality** (filter by name/location)
- University cards with images
- Programs with admission requirements
- **"Estimate My Chance" modal** with AI reasoning

### 3. Applications Page
- **"Submit New Application" form** with:
  - University selection
  - Program details
  - Application type
  - Personal statement
  - Document checklist
- Applications table with status badges
- Feedback column

### 4. Profile Page
- Personal information section
- **Academic Information** with 3 sections:
  - Grade 11 Results
  - Grade 12 First Term
  - Grade 12 Second Term
- Dynamic subject management (add/remove)
- Preferred programs and location

### 5. Documents Page
- **File upload functionality**
- Document type categorization
- View and delete actions
- Upload modal with file input

### 6. Essay Helper
- Two-panel layout
- Essay review functionality
- AI-generated feedback

### 7. Colleges Page
- Similar to universities
- Search and filter
- Program listings

## Project Structure
```
NextStep/
├── index.php                 # Login page
├── signup.php               # Registration page
├── dashboard/               # Dashboard pages
│   ├── index.php           # Dashboard home (with pie chart)
│   ├── profile.php         # Profile with academic sections
│   ├── applications.php    # Applications with submit form
│   ├── universities.php    # Universities with search & chance estimator
│   ├── colleges.php        # Colleges listing
│   ├── essay-helper.php    # AI essay review
│   └── documents.php       # Document management with file upload
├── api/                     # API endpoints
│   ├── auth.php            # Authentication
│   ├── profile.php         # Profile management
│   ├── applications.php    # Application CRUD
│   └── documents.php       # Document CRUD
├── includes/               # Shared includes
│   ├── dashboard_layout_header.php
│   ├── dashboard_layout_footer.php
│   └── demo_storage.php    # JSON-based demo storage
├── assets/css/             # Stylesheets
│   └── app.css
├── config/                 # Configuration
│   └── database.php
└── data/                   # JSON storage (demo mode)
    ├── demo_users.json
    ├── demo_profiles.json
    ├── demo_applications.json
    └── demo_documents.json
```

## Recent Improvements (Latest Session)

### Added Features
1. **Dashboard Pie Chart** - Visual breakdown of application status using Chart.js
2. **Search Universities** - Real-time filtering by name or location
3. **Admission Chance Estimator** - Modal with percentage display and AI reasoning
4. **Submit Application Form** - Complete modal for new applications
5. **Academic Sections** - Grade 11, Grade 12 Term 1 & 2 with dynamic subjects
6. **File Upload** - Actual file input for documents with format validation
7. **Demo Data** - Auto-generated sample applications and documents for testing

### Design Enhancements
- Color-coded status badges
- Lucide icons throughout
- Responsive grid layouts
- Enhanced modals with proper styling
- Card-based information display

## Demo Mode (Replit)
- Uses JSON file storage instead of MySQL
- Auto-creates demo applications and documents on signup
- Fully functional for testing all features
- Data persists during session

## Localhost Deployment
1. Install XAMPP/WAMP
2. Copy files to `C:\xampp\htdocs\NextStep\`
3. Import `database_setup.sql` to create `mydatabase`
4. Update `config/database.php` if needed
5. Access via `http://localhost/NextStep/`

See `LOCALHOST_COMPLETE_GUIDE.md` for detailed setup instructions.

## Demo Credentials
- Email: student@nextstep.com
- Password: password

Or create a new account to see demo data auto-populate.

## Responsive Design
- Supports laptop screens from 1920x1080 to 1280x720
- Mobile sidebar that slides in/out
- Collapsible sidebar on desktop
- Grid layouts adapt to screen size

## Recent Changes Log
**November 9, 2025**
- Added pie chart to dashboard
- Implemented university search functionality
- Created admission chance estimator modal
- Added application submission form
- Implemented academic sections in profile
- Added file upload to documents page
- Created demo data system for new users
- Enhanced UI with icons and improved styling
