<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\SchoolProfile;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\Subject;
use App\Models\User;
use App\Models\Teacher;
use App\Models\Student;
use Illuminate\Support\Facades\Hash;

class SchoolDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create school profile
        SchoolProfile::create([
            'school_name' => 'Bayes Vai School',
            'address' => 'Malaysia',
            'contact_number' => '01128979705',
            'email' => 'nirob.auc@gmail.com',
            'academic_year' => '2025-2026',
            'principal_name' => 'Dr. John Smith',
            'description' => 'A leading educational institution committed to academic excellence and character development.',
        ]);

        // Create admin user
        $adminUser = User::create([
            'name' => 'Admin User',
            'email' => 'admin@school.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        // Create classes (1-12)
        $classes = [];
        for ($i = 1; $i <= 12; $i++) {
            $classes[] = SchoolClass::create([
                'name' => 'Class ' . $i,
                'description' => 'Class ' . $i . ' students',
                'is_active' => true,
            ]);
        }

        // Create sections (A, B, C) for each class
        foreach ($classes as $class) {
            foreach (['A', 'B', 'C'] as $sectionName) {
                Section::create([
                    'name' => $sectionName,
                    'class_id' => $class->id,
                    'description' => 'Section ' . $sectionName . ' of ' . $class->name,
                    'is_active' => true,
                ]);
            }
        }

        // Create subjects
        $subjects = [
            ['name' => 'Mathematics', 'code' => 'MATH'],
            ['name' => 'English', 'code' => 'ENG'],
            ['name' => 'Science', 'code' => 'SCI'],
            ['name' => 'History', 'code' => 'HIST'],
            ['name' => 'Geography', 'code' => 'GEO'],
            ['name' => 'Physics', 'code' => 'PHY'],
            ['name' => 'Chemistry', 'code' => 'CHEM'],
            ['name' => 'Biology', 'code' => 'BIO'],
            ['name' => 'Computer Science', 'code' => 'CS'],
            ['name' => 'Art', 'code' => 'ART'],
            ['name' => 'Physical Education', 'code' => 'PE'],
            ['name' => 'Music', 'code' => 'MUSIC'],
        ];

        foreach ($subjects as $subject) {
            Subject::create([
                'name' => $subject['name'],
                'code' => $subject['code'],
                'description' => $subject['name'] . ' subject',
                'is_active' => true,
            ]);
        }

        // Create teacher user and profile
        $teacherUser = User::create([
            'name' => 'Sarah Johnson',
            'email' => 'sarah.johnson@school.com',
            'password' => Hash::make('password'),
            'role' => 'teacher',
            'is_active' => true,
        ]);

        $teacher = Teacher::create([
            'teacher_id' => 'T001',
            'first_name' => 'Sarah',
            'last_name' => 'Johnson',
            'email' => 'sarah.johnson@school.com',
            'phone' => '0123456789',
            'address' => '123 Teacher Street, Malaysia',
            'qualification' => 'M.Ed in Mathematics',
            'joining_date' => '2020-01-15',
            'user_id' => $teacherUser->id,
            'is_active' => true,
        ]);

        // Create student user and profile
        $studentUser = User::create([
            'name' => 'Ahmed Hassan',
            'email' => 'ahmed.hassan@school.com',
            'password' => Hash::make('password'),
            'role' => 'student',
            'is_active' => true,
        ]);

        $student = Student::create([
            'student_id' => 'S001',
            'first_name' => 'Ahmed',
            'last_name' => 'Hassan',
            'email' => 'ahmed.hassan@school.com',
            'phone' => '0987654321',
            'date_of_birth' => '2010-05-15',
            'gender' => 'male',
            'address' => '456 Student Avenue, Malaysia',
            'class_id' => $classes[0]->id, // Class 1
            'section_id' => Section::where('class_id', $classes[0]->id)->first()->id,
            'user_id' => $studentUser->id,
            'is_active' => true,
        ]);

        // Assign subjects to classes
        $mathSubject = Subject::where('code', 'MATH')->first();
        $englishSubject = Subject::where('code', 'ENG')->first();
        $scienceSubject = Subject::where('code', 'SCI')->first();

        // Assign subjects to Class 1
        $classes[0]->subjects()->attach([$mathSubject->id, $englishSubject->id, $scienceSubject->id]);

        // Assign subjects to teacher
        $teacher->subjects()->attach([$mathSubject->id, $scienceSubject->id]);

        $this->command->info('School data seeded successfully!');
        $this->command->info('Admin: admin@school.com / password');
        $this->command->info('Teacher: sarah.johnson@school.com / password');
        $this->command->info('Student: ahmed.hassan@school.com / password');
    }
}
