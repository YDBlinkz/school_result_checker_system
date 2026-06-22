# Student Result Management System - Laravel

A modern, professional student result management system built with Laravel 11 and Tailwind CSS.

## Features

### Student Portal
- ✅ Secure result checking with multi-factor verification
- ✅ Modern gradient design with Tailwind CSS
- ✅ Fully responsive on all devices
- ✅ Print-friendly result display
- ✅ Grade calculation with color-coded results
- ✅ Real-time result verification

### Admin Dashboard
- ✅ Complete CRUD operations for students, subjects, and results
- ✅ Modern, professional UI with Tailwind CSS
- ✅ Dashboard with statistics
- ✅ Student management system
- ✅ Subject management
- ✅ Results management with automatic grade calculation
- ✅ Session and term management
- ✅ Secure authentication with Laravel Breeze

## Tech Stack

- **Backend**: Laravel 11
- **Frontend**: Blade Templates + Tailwind CSS
- **Authentication**: Laravel Breeze
- **Database**: MySQL
- **Icons**: Font Awesome

## Installation

### Prerequisites
- PHP 8.2 or higher
- Composer
- Node.js & NPM
- MySQL

### Setup Instructions

1. **Clone or navigate to the project directory**
   ```bash
   cd student-result-system
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Install NPM dependencies**
   ```bash
   npm install
   ```

4. **Configure environment**
   ```bash
   cp .env.example .env
   ```
   
   Update `.env` with your database credentials:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=student_results_laravel
   DB_USERNAME=root
   DB_PASSWORD=
   ```

5. **Generate application key**
   ```bash
   php artisan key:generate
   ```

6. **Create database**
   Create a MySQL database named `student_results_laravel`

7. **Run migrations**
   ```bash
   php artisan migrate
   ```

8. **Seed initial data**
   ```bash
   php artisan db:seed --class=InitialDataSeeder
   ```

9. **Build assets**
   ```bash
   npm run build
   ```

10. **Start development server**
    ```bash
    php artisan serve
    ```

11. **Access the application**
    - Student Portal: http://localhost:8000
    - Admin Panel: http://localhost:8000/login
    - Default Admin Credentials:
      - Email: admin@school.com
      - Password: password

## Project Structure

```
student-result-system/
├── app/
│   ├── Http/Controllers/
│   │   ├── Admin/
│   │   │   ├── DashboardController.php
│   │   │   ├── StudentController.php
│   │   │   ├── SubjectController.php
│   │   │   └── ResultController.php
│   │   └── StudentPortalController.php
│   └── Models/
│       ├── Student.php
│       ├── Subject.php
│       ├── Result.php
│       ├── SubjectScore.php
│       ├── AcademicSession.php
│       └── Term.php
├── database/
│   ├── migrations/
│   └── seeders/
├── resources/
│   ├── views/
│   │   ├── admin/
│   │   │   ├── dashboard.blade.php
│   │   │   ├── students/
│   │   │   ├── subjects/
│   │   │   └── results/
│   │   ├── student/
│   │   │   ├── portal.blade.php
│   │   │   └── result-display.blade.php
│   │   └── layouts/
│   │       └── admin.blade.php
│   └── css/
│       └── app.css
└── routes/
    └── web.php
```

## Usage Guide

### For Students

1. Visit the student portal homepage
2. Fill in:
   - Full name (as registered)
   - Admission number
   - Academic session
   - Term
   - Result code
3. Click "Verify & Check Result"
4. View, print, or download your result

### For Administrators

#### Login
1. Navigate to `/login`
2. Use admin credentials
3. Access the dashboard

#### Managing Students
1. Go to Students section
2. Click "Add Student" to create new student
3. Fill in student details
4. Click "Save Student"
5. Edit or delete students as needed

#### Managing Subjects
1. Go to Subjects section
2. Click "Add Subject"
3. Enter subject name, code, and description
4. Click "Save Subject"

#### Managing Results
1. Go to Results section
2. Click "Add Result"
3. Select student and academic details
4. Add subject scores
5. Choose status (draft or published)
6. Click "Save Result"
7. Only published results are visible to students

## Database Schema

### Tables
- `users` - Admin users
- `students` - Student information
- `subjects` - Subject master data
- `academic_sessions` - Academic years
- `terms` - Academic terms
- `results` - Result records
- `subject_scores` - Individual subject scores

## Grade Calculation

The system automatically calculates grades based on percentage:
- **A+**: 90% and above
- **A**: 80-89%
- **B+**: 70-79%
- **B**: 60-69%
- **C+**: 50-59%
- **C**: 40-49%
- **D**: 30-39%
- **F**: Below 30%

## Development

### Compile assets for development
```bash
npm run dev
```

### Watch for changes
```bash
npm run watch
```

### Build for production
```bash
npm run build
```

### Run tests
```bash
php artisan test
```

## Security Features

- ✅ CSRF protection on all forms
- ✅ SQL injection prevention with Eloquent ORM
- ✅ XSS protection with Blade templating
- ✅ Authentication with Laravel Breeze
- ✅ Password hashing with bcrypt
- ✅ Input validation on all forms

## Customization

### Change School Name
Update in:
- `resources/views/layouts/admin.blade.php`
- `resources/views/student/portal.blade.php`
- `resources/views/student/result-display.blade.php`

### Modify Colors
Edit `tailwind.config.js` to customize the color scheme

### Add New Features
1. Create controller: `php artisan make:controller ControllerName`
2. Create model: `php artisan make:model ModelName -m`
3. Create views in `resources/views/`
4. Add routes in `routes/web.php`

## Troubleshooting

### Issue: Assets not loading
**Solution**: Run `npm run build`

### Issue: Database connection error
**Solution**: Check `.env` file database credentials

### Issue: Permission denied
**Solution**: Run `chmod -R 775 storage bootstrap/cache`

### Issue: Styles not updating
**Solution**: Clear cache with `php artisan cache:clear` and rebuild assets

## Support

For issues or questions:
- Check Laravel documentation: https://laravel.com/docs
- Check Tailwind CSS documentation: https://tailwindcss.com/docs

## License

This project is open-source and available under the MIT License.

---

**Developed with Laravel 11 + Tailwind CSS**
