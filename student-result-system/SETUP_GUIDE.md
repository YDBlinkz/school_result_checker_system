# Quick Setup Guide

## ✅ Completed Steps

1. ✅ Laravel 11 installed
2. ✅ Tailwind CSS configured
3. ✅ Database created
4. ✅ Migrations run
5. ✅ Initial data seeded

## 🚀 Start the Application

### Step 1: Start Laravel Development Server
```bash
cd student-result-system
php artisan serve
```

### Step 2: Access the Application

**Student Portal**: http://localhost:8000
- Check results by entering student information

**Admin Panel**: http://localhost:8000/login
- Email: admin@school.com
- Password: password

## 📝 What's Included

### Database (Already Created)
- Database name: `student_results_laravel`
- Admin user created
- 3 Academic sessions (2023/2024, 2024/2025, 2025/2026)
- 3 Terms (First, Second, Third)
- 10 Subjects pre-loaded

### Features Ready to Use

#### Student Portal
- Modern gradient design with Tailwind CSS
- Secure result checking
- Print-friendly result display
- Responsive on all devices

#### Admin Dashboard
- Dashboard with statistics
- Student management (CRUD)
- Subject management (CRUD)
- Result management (CRUD)
- Automatic grade calculation
- Session and term management

## 🎯 Next Steps

### 1. Create Test Data

Login to admin panel and:
1. Add students (Students → Add Student)
2. Create results for students (Results → Add Result)
3. Publish results to make them visible to students

### 2. Test Student Portal

1. Go to http://localhost:8000
2. Enter student details and result code
3. View the result

### 3. Customize

**Change School Name:**
- `resources/views/layouts/admin.blade.php`
- `resources/views/student/portal.blade.php`
- `resources/views/student/result-display.blade.php`

**Customize Colors:**
- Edit `tailwind.config.js`
- Rebuild assets: `npm run build`

**Change Admin Credentials:**
```bash
php artisan tinker
>>> $user = \App\Models\User::first();
>>> $user->email = 'newemail@example.com';
>>> $user->password = \Hash::make('newpassword');
>>> $user->save();
```

## 🔧 Development Commands

### Rebuild Assets (After CSS Changes)
```bash
npm run build
```

### Watch for Changes
```bash
npm run dev
```

### Clear Cache
```bash
php artisan cache:clear
php artisan config:clear
php artisan view:clear
```

### Reset Database (Fresh Start)
```bash
php artisan migrate:fresh --seed
```

## 📊 Grade System

- A+: 90-100%
- A: 80-89%
- B+: 70-79%
- B: 60-69%
- C+: 50-59%
- C: 40-49%
- D: 30-39%
- F: Below 30%

## ⚠️ Troubleshooting

**Issue: Styles not loading**
```bash
npm run build
php artisan cache:clear
```

**Issue: Database connection error**
- Check XAMPP MySQL is running
- Verify `.env` database credentials

**Issue: Permission denied**
```bash
chmod -R 775 storage bootstrap/cache
```

## 📞 Support

Check full documentation in `README.md`

---

**You're all set! 🎉**

Start the server with `php artisan serve` and visit http://localhost:8000
