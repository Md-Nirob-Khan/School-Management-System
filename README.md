# Bayes Vai School Management System

A comprehensive Laravel-based school management system designed for educational institutions to manage students, teachers, classes, attendance, results, and more.

## 🎓 Features

### Core Modules
- **School Profile Management** - Store and manage school information
- **User Authentication & Authorization** - Role-based access control (Admin, Teacher, Student, Parent)
- **Student Management** - Complete student lifecycle management
- **Teacher Management** - Teacher profiles and assignments
- **Class & Section Management** - Academic structure organization
- **Subject Management** - Curriculum and subject tracking
- **Attendance Management** - Daily attendance tracking with reports
- **Exam & Result Management** - Exam creation and result processing
- **Fee Management** - Student fee tracking and payment management
- **Timetable Management** - Class schedule management
- **Notification System** - School announcements and communications

### Role-Based Access

#### 👨‍💼 Admin
- Full access to all modules
- Manage school profile
- Add/Edit/Delete students, teachers, classes
- Generate reports
- System configuration

#### 👨‍🏫 Teacher
- View assigned students
- Mark attendance
- Enter exam results
- View class timetables
- Generate class reports

#### 👨‍🎓 Student
- View personal profile
- Check attendance history
- View exam results
- Access class timetable
- View fee status

#### 👨‍👩‍👧‍👦 Parent
- Monitor child's progress
- View attendance reports
- Check academic results
- Access fee information
- View school announcements

## 🚀 Installation

### Prerequisites
- PHP 8.1 or higher
- Composer
- MySQL 5.7 or higher
- Node.js (for asset compilation)

### Setup Instructions

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd school-management-system
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Install Node.js dependencies**
   ```bash
   npm install
   ```

4. **Environment configuration**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

5. **Configure database in `.env`**
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=your_database_name
   DB_USERNAME=your_username
   DB_PASSWORD=your_password
   ```

6. **Run migrations and seeders**
   ```bash
   php artisan migrate:fresh --seed
   ```

7. **Build assets**
   ```bash
   npm run build
   ```

8. **Start the development server**
   ```bash
   php artisan serve
   ```

## 🔐 Default Login Credentials

After running the seeder, you can login with these default accounts:

### Admin Account
- **Email:** admin@school.com
- **Password:** password
- **Role:** Admin

### Teacher Account
- **Email:** sarah.johnson@school.com
- **Password:** password
- **Role:** Teacher

### Student Account
- **Email:** ahmed.hassan@school.com
- **Password:** password
- **Role:** Student

## 📊 Database Structure

### Core Tables
- `users` - User authentication and roles
- `school_profiles` - School information
- `classes` - Academic classes (1-12)
- `sections` - Class sections (A, B, C)
- `subjects` - Academic subjects
- `students` - Student profiles
- `teachers` - Teacher profiles
- `attendances` - Daily attendance records
- `exams` - Exam information
- `results` - Student exam results
- `fees` - Fee management
- `timetables` - Class schedules
- `notifications` - School announcements

### Pivot Tables
- `class_subject` - Many-to-many relationship between classes and subjects
- `teacher_subject` - Many-to-many relationship between teachers and subjects

## 🎨 Technology Stack

- **Backend:** Laravel 11 (PHP Framework)
- **Frontend:** Bootstrap 5, Blade Templates
- **Database:** MySQL
- **Authentication:** Laravel Breeze
- **Authorization:** Spatie Laravel Permission
- **Icons:** Font Awesome
- **Styling:** Custom CSS with Bootstrap

## 📁 Project Structure

```
school-management-system/
├── app/
│   ├── Http/Controllers/     # Application controllers
│   ├── Models/              # Eloquent models
│   └── Http/Middleware/     # Custom middleware
├── database/
│   ├── migrations/          # Database migrations
│   └── seeders/            # Database seeders
├── resources/
│   └── views/              # Blade templates
│       ├── dashboard/      # Dashboard views
│       ├── admin/          # Admin views
│       ├── students/       # Student views
│       └── teachers/       # Teacher views
├── routes/
│   └── web.php            # Web routes
└── public/                # Public assets
```

## 🔧 Configuration

### School Profile
The system comes pre-configured with:
- **School Name:** Bayes Vai School
- **Address:** Malaysia
- **Contact:** 01128979705
- **Email:** nirob.auc@gmail.com
- **Academic Year:** 2025-2026

### Sample Data
The seeder creates:
- 12 classes (Class 1-12)
- 3 sections per class (A, B, C)
- 12 subjects (Mathematics, English, Science, etc.)
- Sample admin, teacher, and student accounts

## 📈 Features in Detail

### Student Management
- Add/Edit/Delete students
- Assign to classes and sections
- Upload student photos
- Search and filter students
- Generate student reports

### Attendance Management
- Daily attendance marking
- Multiple status options (Present, Absent, Late, Leave)
- Attendance reports by class, section, or individual
- Monthly attendance summaries

### Result Management
- Create exams for different classes
- Enter marks for each subject
- Automatic grade calculation
- Generate report cards
- Performance analytics

### Fee Management
- Set up fee structures
- Track payments
- Generate fee receipts
- Payment status reports

## 🚀 Deployment

### Production Setup
1. Set `APP_ENV=production` in `.env`
2. Configure production database
3. Set up web server (Apache/Nginx)
4. Configure SSL certificate
5. Set up backup procedures

### Security Considerations
- Use strong passwords
- Enable HTTPS
- Regular security updates
- Database backups
- Input validation and sanitization

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Add tests if applicable
5. Submit a pull request

## 📝 License

This project is licensed under the MIT License.

## 📞 Support

For support and questions:
- **Email:** nirob.auc@gmail.com
- **Phone:** 01128979705

## 🔄 Version History

- **v1.0.0** - Initial release with core modules
- Role-based authentication
- Student and teacher management
- Attendance and result tracking
- Fee management system

---

**Developed for Bayes Vai School** 🎓
*Empowering education through technology*
