<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\Attendance;
use App\Models\Result;
use App\Models\Fee;
use App\Models\SchoolProfile;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $schoolProfile = SchoolProfile::getProfile();

        if ($user->isAdmin()) {
            return $this->adminDashboard($schoolProfile);
        } elseif ($user->isTeacher()) {
            return $this->teacherDashboard($user, $schoolProfile);
        } elseif ($user->isStudent()) {
            return $this->studentDashboard($user, $schoolProfile);
        } else {
            return $this->parentDashboard($user, $schoolProfile);
        }
    }

    private function adminDashboard($schoolProfile)
    {
        $stats = [
            'total_students' => Student::count(),
            'total_teachers' => Teacher::count(),
            'total_classes' => SchoolClass::count(),
            'total_subjects' => Subject::count(),
            'today_attendance' => Attendance::whereDate('date', today())->count(),
            'pending_fees' => Fee::where('status', 'unpaid')->count(),
        ];

        $recentStudents = Student::with(['schoolClass', 'section'])->latest()->take(5)->get();
        $recentTeachers = Teacher::latest()->take(5)->get();

        return view('dashboard.admin', compact('stats', 'recentStudents', 'recentTeachers', 'schoolProfile'));
    }

    private function teacherDashboard($user, $schoolProfile)
    {
        // Redirect teachers to their specific dashboard
        return redirect()->route('teacher.dashboard');
    }

    private function studentDashboard($user, $schoolProfile)
    {
        // Redirect students to their specific dashboard
        return redirect()->route('student.dashboard');
    }

    private function parentDashboard($user, $schoolProfile)
    {
        // For parent dashboard, we'll show information about their children
        // This is a simplified version - in a real system, you'd have parent-child relationships
        
        $stats = [
            'total_children' => 0, // Would be calculated based on parent-child relationship
            'attendance_percentage' => 0,
            'pending_fees' => 0,
        ];

        return view('dashboard.parent', compact('stats', 'schoolProfile'));
    }

    private function calculateAttendancePercentage($student)
    {
        $totalDays = $student->attendances()->count();
        if ($totalDays === 0) return 0;
        
        $presentDays = $student->attendances()->where('status', 'present')->count();
        return round(($presentDays / $totalDays) * 100, 2);
    }
}
