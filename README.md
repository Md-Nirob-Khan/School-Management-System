# 🏫 Bayes Vai School Management System

A comprehensive Laravel-based school management system with role-based access control for administrators, teachers, and students.

## 🌟 Features

### 👨‍💼 **Admin Module**
- **Student Management** - Complete CRUD operations for student records
- **Teacher Management** - Full teacher profile and assignment management
- **Class Management** - Academic class and section administration
- **School Profile** - Institution information and settings management

### 👨‍🏫 **Teacher Module**
- **Dashboard** - Personalized statistics and overview
- **Attendance Management** - Mark and track student attendance
- **Results Management** - Create, edit, and manage exam results
- **Student List** - View assigned class students
- **Timetable** - Weekly class schedule management
- **Profile Management** - Personal information and CV management

### 👨‍🎓 **Student Module**
- **Dashboard** - Academic overview and statistics
- **Attendance History** - View personal attendance records
- **Results** - Exam results and performance tracking
- **Fees** - Fee records and payment status
- **Timetable** - Personal class schedule
- **Profile** - Complete student information

## 🛠️ Technology Stack

- **Backend:** Laravel 12.x
- **Database:** MySQL
- **Frontend:** Bootstrap 5 + Font Awesome
- **Authentication:** Laravel Breeze
- **Role Management:** Spatie Laravel Permission
- **File Storage:** Laravel Storage
- **Asset Compilation:** Vite

## 📋 Requirements

- PHP 8.2+
- Composer
- MySQL 8.0+
- Node.js & NPM
- Git

## 🚀 Installation

1. **Clone the repository**
   ```bash
   git clone https://github.com/Md-Nirob-Khan/School-Management-System.git
   cd School-Management-System
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Install Node.js dependencies**
   ```bash
   npm install
   ```

4. **Environment setup**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

5. **Configure database**
   - Update `.env` file with your database credentials
   - Set `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`

6. **Run migrations and seeders**
   ```bash
   php artisan migrate:fresh --seed
   ```

7. **Build assets**
   ```bash
   npm run build
   ```

8. **Start the server**
   ```bash
   php artisan serve
   ```

## 👥 Default User Accounts

### Admin Account
- **Email:** `admin@school.com`
- **Password:** `password`
- **Role:** Administrator

### Teacher Account
- **Email:** `teacher@school.com`
- **Password:** `password`
- **Role:** Teacher

### Student Account
- **Email:** `test@example.com`
- **Password:** `password`
- **Role:** Student

## 📁 Project Structure

```
school-management-system/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/          # Admin controllers
│   │   │   ├── Teacher/        # Teacher controllers
│   │   │   └── Student/        # Student controllers
│   │   └── Middleware/
│   └── Models/                 # Eloquent models
├── database/
│   ├── migrations/             # Database migrations
│   └── seeders/               # Database seeders
├── resources/
│   └── views/
│       ├── admin/             # Admin views
│       ├── teacher/           # Teacher views
│       ├── student/           # Student views
│       └── layouts/           # Layout templates
└── routes/
    └── web.php               # Web routes
```

## 🔐 Role-Based Access Control

The system implements role-based access control with the following roles:

- **Admin:** Full system access and management
- **Teacher:** Class and student management within assigned subjects
- **Student:** Personal academic information access

## 📊 Database Schema

### Core Tables
- `users` - User authentication and roles
- `students` - Student information and profiles
- `teachers` - Teacher information and assignments
- `school_classes` - Academic classes
- `sections` - Class sections
- `subjects` - Academic subjects
- `attendances` - Student attendance records
- `exams` - Examination information
- `results` - Student exam results
- `fees` - Student fee records
- `timetables` - Class schedules
- `school_profiles` - Institution information

## 🎨 UI Features

- **Responsive Design** - Works on all device sizes
- **Modern Interface** - Bootstrap 5 with custom styling
- **School Theme** - Educational color scheme and icons
- **Interactive Elements** - Dynamic forms and tables
- **Status Indicators** - Color-coded badges and alerts
- **Photo Management** - Profile picture upload and display

## 🔧 Key Features

### For Administrators
- Complete student and teacher management
- Class and section administration
- School profile configuration
- System statistics and reports

### For Teachers
- Attendance marking with remarks
- Result entry and management
- Class timetable viewing
- Student list management
- Profile and CV management

### For Students
- Personal dashboard with statistics
- Attendance history viewing
- Exam results tracking
- Fee status monitoring
- Class timetable access
- Profile information

## 🚀 Deployment

### Production Setup
1. Set `APP_ENV=production` in `.env`
2. Configure production database
3. Set up file storage (AWS S3 recommended)
4. Configure web server (Apache/Nginx)
5. Set up SSL certificate
6. Configure backup system

### Environment Variables
```env
APP_NAME="Bayes Vai School Management System"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-domain.com

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database
DB_USERNAME=your_username
DB_PASSWORD=your_password

SESSION_DRIVER=file
CACHE_DRIVER=file
QUEUE_CONNECTION=sync
```

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

## 📝 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

## 👨‍💻 Author

**Md Nirob Khan**
- GitHub: [@Md-Nirob-Khan](https://github.com/Md-Nirob-Khan)

## 🙏 Acknowledgments

- Laravel Framework
- Bootstrap Team
- Font Awesome
- Spatie Laravel Permission Package
- All contributors and testers

## 📞 Support

For support and questions:
- Create an issue on GitHub
- Contact: [Your Email]

---

**⭐ Star this repository if you find it helpful!**
