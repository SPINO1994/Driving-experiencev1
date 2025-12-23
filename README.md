# Supervised Driving Experience Tracker

A beautiful, responsive PHP web application for managing and tracking supervised driving experiences. This project was developed as a homework assignment focusing on database design, PHP backend development, and modern responsive web design.

##  Features

### Core Functionality
- **Add Driving Experiences**: Comprehensive form to record driving sessions with multiple variables
- **View All Records**: Beautiful table displaying all driving experiences with detailed information
- **Statistics & Reports**: Advanced analytics with charts and summaries by various criteria
- **Dashboard**: Quick overview with key metrics and statistics

### Database Design
- Relational database with proper foreign key relationships
- Multiple lookup tables (Weather, Traffic, Road Types, Vehicles, etc.)
- Many-to-many relationships support
- Data integrity and validation

### User Experience
- **Responsive Design**: Works perfectly on desktop, tablet, and mobile devices
- **Modern UI**: Beautiful gradient backgrounds, cards, and animations
- **Intuitive Navigation**: Easy-to-use menu system
- **Visual Feedback**: Success/error messages with animations
- **Data Visualization**: Charts using Chart.js library

##  Technical Specifications

### Technologies Used
- **Backend**: PHP 8+ with MySQLi
- **Database**: MySQL 8.0+
- **Frontend**: HTML5, CSS3 (Grid & Flexbox)
- **Charts**: Chart.js library (CDN)
- **Design**: Custom CSS with modern design patterns

### Features Implemented
 HTML5 semantic elements and W3C compliant code  
 Responsive design using CSS Grid and Flexbox  
 PHP-MySQL database connection with prepared statements  
 Multiple related tables with foreign keys  
 HTML forms with validation  
 Data display in responsive tables  
 Statistical analysis with multiple queries  
 Charts and graphs for data visualization  
 Session management ready  
 Security with prepared statements (SQL injection prevention)  

### Project Structure
```
Driving experience/
├── config.php              # Database configuration
├── index.php              # Home page with dashboard
├── add_experience.php     # Form to add new driving experience
├── view_experiences.php   # View all records in table format
├── statistics.php         # Statistics and charts page
├── styles.css             # Beautiful responsive CSS styling
├── DrivingExperienceRH.sql # Database schema and sample data
└── README.md              # This file
```

##  Installation & Setup

### Prerequisites
- XAMPP, WAMP, or any PHP development environment
- PHP 8.0 or higher
- MySQL 8.0 or higher
- Web browser (Chrome, Firefox, Edge, Safari)

### Step 1: Setup Database
1. Start your MySQL server (via XAMPP/WAMP control panel)
2. Open phpMyAdmin (http://localhost/phpmyadmin)
3. Create a new database named `DrivingExperienceRH`
4. Import the SQL file:
   - Click on the database name
   - Go to "Import" tab
   - Choose file: `DrivingExperienceRH.sql`
   - Click "Go" to import

### Step 2: Configure Database Connection
1. Open `config.php` in a text editor
2. Update the database credentials if needed:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'root');        // Your MySQL username
   define('DB_PASS', '');            // Your MySQL password
   define('DB_NAME', 'DrivingExperienceRH');
   ```

### Step 3: Deploy Application
1. Copy all project files to your web server directory:
   - **XAMPP**: `C:\xampp\htdocs\driving-experience\`
   - **WAMP**: `C:\wamp64\www\driving-experience\`
2. Ensure all files are in the same directory

### Step 4: Access Application
1. Open your web browser
2. Navigate to: `http://localhost/driving-experience/`
3. The application should load with the home page

## Usage Guide

### Adding a Driving Experience
1. Click "Add Experience" in the navigation menu
2. Fill in all required fields:
   - Select driver
   - Enter date (cannot be future date)
   - Enter start and end times (validated)
   - Enter distance in kilometers
   - Select conditions (weather, traffic, road type, etc.)
3. Click "Save Experience"
4. Success message confirms the record was added

### Viewing All Experiences
1. Click "View All" in the navigation menu
2. Browse through all recorded experiences
3. Table displays:
   - Driver information
   - Date and time details
   - Duration calculated automatically
   - Distance traveled
   - Route information
   - All conditions (weather, traffic, etc.)

### Analyzing Statistics
1. Click "Statistics" in the navigation menu
2. View comprehensive analytics:
   - Driver performance summary
   - Monthly activity trends (bar chart)
   - Weather conditions distribution (doughnut chart)
   - Traffic conditions analysis (pie chart)
   - Road type usage with progress bars
   - Vehicle type statistics
   - Time of day preferences
   - Most popular routes

##  Design Highlights

### Color Scheme
- Primary: Blue gradient (`#2563eb` to `#1e40af`)
- Success: Green (`#10b981`)
- Warning: Orange (`#f59e0b`)
- Danger: Red (`#ef4444`)
- Background: Purple gradient (`#667eea` to `#764ba2`)

### Responsive Breakpoints
- Desktop: 1200px+ (full features)
- Tablet: 768px - 1199px (optimized layout)
- Mobile: < 768px (stacked layout)

### UI Components
- Modern card-based layout
- Gradient stat cards with hover effects
- Responsive tables with overflow scrolling
- Animated alerts and messages
- Badge components for status indicators
- Progress bars for percentages
- Professional form styling

##  Security Features
- Prepared statements to prevent SQL injection
- Input validation on both client and server side
- XSS prevention with `htmlspecialchars()`
- Session management framework ready
- Database connection error handling

##  Database Schema

### Main Tables
- `Driving_Experience` - Main table storing all driving sessions
- `users` - User information
- `location` - Start and end locations
- `Weather_Conditions` - Weather types
- `Traffic_Conditions` - Traffic levels
- `Road_Types` - Types of roads
- `Vehicle_Type` - Vehicle categories
- `Time_Of_Day` - Time periods

### Relationships
- All lookup tables connected via foreign keys
- Referential integrity maintained
- Cascading updates and deletes supported

##  Project Requirements Met

 **Database**: MySQL with multiple related tables  
 **Backend**: PHP with MySQLi class for database operations  
 **Frontend**: HTML5 with semantic elements  
 **Forms**: Data entry with validation  
 **Display**: Responsive tables showing all records  
 **Statistics**: Multiple queries with aggregation  
 **Design**: CSS Grid and Flexbox (no frameworks)  
 **Responsiveness**: Mobile-friendly design  
 **UX**: Intuitive navigation and clear feedback  
 **Code Quality**: Clean, commented, and organized  

## 🌐 Browser Compatibility
-  Chrome 90+
-  Firefox 88+
-  Safari 14+
-  Edge 90+
-  Mobile browsers (iOS Safari, Chrome Mobile)

##  Future Enhancements
- User authentication system
- Edit and delete functionality for records
- Export data to PDF/Excel
- Advanced filtering and search
- Image upload for driving locations
- Real-time validation with AJAX
- Dark mode toggle
- Multi-language support

## Development Notes

### Key Implementation Details
1. **No PHP Frameworks**: Built from scratch as per requirements
2. **CSS Only**: No Bootstrap or other CSS frameworks
3. **Prepared Statements**: All queries use prepared statements
4. **Responsive**: Mobile-first approach
5. **Charts**: Chart.js for data visualization
6. **Validation**: Both client-side and server-side
7. **Clean Code**: Well-structured and documented

### Code Organization
- Separate files for each functionality
- Reusable database configuration
- Consistent header/footer across pages
- Modular CSS with CSS variables
- Clear naming conventions

##  Troubleshooting

### Database Connection Issues
- Verify MySQL is running
- Check credentials in `config.php`
- Ensure database is imported correctly

### Page Not Loading
- Check file permissions
- Verify PHP is enabled
- Check error logs in XAMPP/WAMP

### Styling Issues
- Clear browser cache
- Check `styles.css` is in same directory
- Verify file path is correct

##  Support
For issues or questions about this project, please refer to the code comments or review the database structure in the SQL file.

##  License
This is an educational project developed for learning purposes.

---

**Developed as part of the 2025 Database & Web Development Course**  
*Supervised Driving Experience Management System*
