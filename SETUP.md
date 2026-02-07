# Setup Guide - Country Model School Result System

## Quick Start (5 Minutes)

### 1. Clone/Download the Project
```bash
git clone <your-repo-url>
cd result_checker_s3
```

### 2. Database Setup
```sql
-- Create database
CREATE DATABASE student_results_system;

-- Import schema
mysql -u root -p student_results_system < database_schema.sql
```

### 3. Configure Database
```bash
# Copy sample config
cp config/database.sample.php config/database.php

# Edit with your credentials
nano config/database.php
```

### 4. Setup Subjects (Required)
Navigate to: `http://localhost/result_checker_s3/setup_subjects.php`

### 5. Access Admin Panel
- URL: `http://localhost/result_checker_s3/admin/login.php`
- Username: `admin`
- Password: `admin123`

## Detailed Setup Instructions

### Prerequisites
- XAMPP/WAMP/LAMP stack
- PHP 7.4+
- MySQL 5.7+
- Modern web browser

### Step 1: Web Server Setup

#### For XAMPP (Windows/Mac/Linux)
1. Download and install XAMPP
2. Start Apache and MySQL services
3. Place project in `C:\xampp\htdocs\` (Windows) or `/opt/lampp/htdocs/` (Linux)

#### For WAMP (Windows)
1. Download and install WAMP
2. Start services
3. Place project in `C:\wamp64\www\`

#### For LAMP (Linux)
1. Install Apache, MySQL, PHP
2. Place project in `/var/www/html/`
3. Set proper permissions: `chmod -R 755 /var/www/html/result_checker_s3`

### Step 2: Database Configuration

#### Create Database
```sql
mysql -u root -p
CREATE DATABASE student_results_system CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
EXIT;
```

#### Import Schema
```bash
mysql -u root -p student_results_system < database_schema.sql
```

#### Configure Connection
1. Copy `config/database.sample.php` to `config/database.php`
2. Update credentials:
```php
private $host = 'localhost';
private $db_name = 'student_results_system';
private $username = 'root';  // Your MySQL username
private $password = '';      // Your MySQL password
```

### Step 3: Initialize System Data

#### Setup Subjects (Required)
Visit: `http://localhost/result_checker_s3/setup_subjects.php`

This will create:
- Subjects table
- Default subjects (Math, English, Physics, etc.)

#### Setup Sessions & Terms (Optional)
Visit: `http://localhost/result_checker_s3/setup_sessions_terms.php`

This will create:
- Academic sessions (2023-2024, 2024-2025, etc.)
- Terms (First, Second, Third)

### Step 4: Admin Access

#### Default Credentials
- **URL**: `http://localhost/result_checker_s3/admin/login.php`
- **Username**: `admin`
- **Password**: `admin123`

#### Change Default Password (Recommended)
1. Login to admin panel
2. Go to Settings (implement password change feature)
3. Or update directly in database:
```sql
UPDATE admin_users SET password = MD5('new_password') WHERE username = 'admin';
```

### Step 5: Test the System

#### Add Test Student
1. Go to Admin → Students
2. Click "Add Student"
3. Fill details:
   - Name: John Doe
   - Admission: STU001
   - Class: Grade 10
   - Email: john@example.com

#### Add Test Result
1. Go to Admin → Results
2. Click "Add Student Result"
3. Select the student
4. Add subjects and scores
5. Save result

#### Test Student Portal
1. Go to: `http://localhost/result_checker_s3/`
2. Enter student details
3. Use the result ID from admin panel
4. Check result display

## Configuration Options

### Environment Configuration
Create `.env` file for environment-specific settings:
```env
DB_HOST=localhost
DB_NAME=student_results_system
DB_USER=root
DB_PASS=
ADMIN_EMAIL=admin@school.com
SCHOOL_NAME=Country Model School
```

### Security Configuration
1. Change default admin password
2. Update session configuration in PHP
3. Enable HTTPS in production
4. Set proper file permissions

### Performance Configuration
1. Enable PHP OPcache
2. Configure MySQL query cache
3. Use CDN for static assets
4. Enable gzip compression

## Troubleshooting

### Common Issues

#### Database Connection Failed
```
Error: Connection Error: SQLSTATE[HY000] [1045] Access denied
```
**Solution**: Check database credentials in `config/database.php`

#### Tables Don't Exist
```
Error: Table 'student_results_system.students' doesn't exist
```
**Solution**: Import `database_schema.sql` and run setup scripts

#### Admin Login Failed
```
Error: Invalid credentials
```
**Solution**: Verify admin table exists and has default user

#### JavaScript Not Working
```
Error: editSession is not defined
```
**Solution**: Clear browser cache (Ctrl+F5)

#### Subjects Not Loading
```
Error: No subjects found
```
**Solution**: Run `setup_subjects.php` to create subjects table

### Debug Mode
Enable debug mode by adding to `config/database.php`:
```php
// Add after class definition
ini_set('display_errors', 1);
error_reporting(E_ALL);
```

### File Permissions (Linux/Mac)
```bash
# Set proper permissions
chmod -R 755 /path/to/project
chown -R www-data:www-data /path/to/project

# Make specific directories writable
chmod -R 777 logs/
chmod -R 777 uploads/
```

## Production Deployment

### Security Checklist
- [ ] Change default admin password
- [ ] Remove setup files (`setup_*.php`)
- [ ] Disable debug mode
- [ ] Enable HTTPS
- [ ] Set secure session configuration
- [ ] Update file permissions
- [ ] Configure firewall rules
- [ ] Regular database backups

### Performance Optimization
- [ ] Enable PHP OPcache
- [ ] Configure MySQL optimization
- [ ] Use CDN for assets
- [ ] Enable gzip compression
- [ ] Minify CSS/JS files
- [ ] Optimize images
- [ ] Set proper cache headers

### Backup Strategy
```bash
# Database backup
mysqldump -u root -p student_results_system > backup_$(date +%Y%m%d).sql

# File backup
tar -czf files_backup_$(date +%Y%m%d).tar.gz /path/to/project
```

## Maintenance

### Regular Tasks
1. **Database Backup**: Weekly automated backups
2. **Log Rotation**: Clear old log files
3. **Security Updates**: Keep PHP/MySQL updated
4. **Performance Monitoring**: Check query performance
5. **User Management**: Review admin access

### Monitoring
- Monitor disk space
- Check error logs
- Review access logs
- Monitor database performance
- Check SSL certificate expiry

## Support

### Getting Help
1. Check this setup guide
2. Review troubleshooting section
3. Check browser console for errors
4. Verify database configuration
5. Test with sample data

### Reporting Issues
When reporting issues, include:
- PHP version
- MySQL version
- Browser and version
- Error messages
- Steps to reproduce

## Next Steps

After successful setup:
1. Customize school branding
2. Add more subjects if needed
3. Configure academic sessions
4. Train admin users
5. Test with real data
6. Deploy to production server

---

**Need Help?** Check the main README.md for detailed feature documentation.