# Country Model School - Admin Dashboard

A complete admin dashboard for managing students, results, and school settings.

## Features

- **Dashboard**: Overview with statistics and quick actions
- **Students Management**: Add, edit, and delete students
- **Results Management**: Upload and manage student results
- **Settings**: Configure sessions and terms
- **Secure Authentication**: Login system for admin access

## Default Login Credentials

- **Username**: `admin`
- **Password**: `admin123`

⚠️ **Important**: Change these credentials in production!

## Installation

1. Make sure your database is set up with the required tables
2. Navigate to `admin/login.php` in your browser
3. Login with the default credentials
4. Start managing your school data

## File Structure

```
admin/
├── assets/
│   ├── css/
│   │   └── admin.css          # Admin dashboard styles
│   └── js/
│       ├── admin.js           # Core admin functionality
│       ├── students.js        # Student management
│       ├── results.js         # Results management
│       └── settings.js        # Settings functionality
├── api/
│   ├── students.php           # Student API endpoints
│   ├── results.php            # Results API endpoints
│   └── sessions.php           # Sessions API endpoints
├── includes/
│   ├── header.php             # Header component
│   └── sidebar.php            # Sidebar navigation
├── dashboard.php              # Main dashboard
├── students.php               # Students management page
├── results.php                # Results management page
├── settings.php               # Settings page
├── login.php                  # Login page
└── logout.php                 # Logout handler
```

## Color Scheme

The dashboard uses a blue color scheme for Country Model School:

- **Primary**: `#2563eb` (Blue)
- **Success**: `#10b981` (Green)
- **Warning**: `#f59e0b` (Orange)
- **Danger**: `#ef4444` (Red)
- **Purple**: `#a855f7` (Purple)

## Pages

### Dashboard (`dashboard.php`)
- Statistics cards showing total students, results, articles, and active sessions
- Quick action buttons for common tasks
- Recent activity feed

### Students Management (`students.php`)
- View all students in a table
- Add new students with a modal form
- Edit and delete existing students
- Fields: Name, Admission Number, Class, Email, Phone

### Results Management (`results.php`)
- Upload student results with file attachment
- Select student, session, and term
- Generate result codes for student verification
- View and manage uploaded results
- Search functionality

### Settings (`settings.php`)
- Manage academic sessions
- Configure terms
- Add new sessions with start and end dates

## API Endpoints

### Students API (`api/students.php`)
- `POST`: Add new student
- `PUT`: Update student
- `DELETE`: Delete student

### Results API (`api/results.php`)
- `POST`: Upload result (with file)
- `DELETE`: Delete result

### Sessions API (`api/sessions.php`)
- `POST`: Add new session
- `DELETE`: Delete session

## Security Features

- Session-based authentication
- Protected API endpoints
- SQL injection prevention with prepared statements
- File upload validation
- XSS protection with htmlspecialchars

## Browser Support

- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)

## Responsive Design

The dashboard is fully responsive and works on:
- Desktop (1920px and above)
- Laptop (1366px - 1920px)
- Tablet (768px - 1366px)
- Mobile (below 768px)

## Technologies Used

- **Frontend**: HTML5, CSS3, JavaScript (ES6+)
- **Backend**: PHP 7.4+
- **Database**: MySQL 5.7+
- **Icons**: Font Awesome 6.5.1
- **Fonts**: Inter (Google Fonts)

## Customization

To change the color scheme, edit the CSS variables in `assets/css/admin.css`:

```css
:root {
    --primary-color: #2563eb;
    --primary-dark: #1e40af;
    --primary-light: #3b82f6;
    /* ... other colors */
}
```

## Support

For issues or questions, contact the system administrator.
