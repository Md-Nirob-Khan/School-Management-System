<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Attendance;
use App\Models\Result;
use App\Models\Fee;
use App\Models\Timetable;
use Carbon\Carbon;

class StudentDashboardController extends Controller
{
    /**
     * Display the student dashboard.
     */
    public function index()
    {
        $user = auth()->user();
        $student = $user->student;
        
        if (!$student) {
            abort(404, 'Student profile not found.');
        }

        // Get student's attendance statistics
        $totalAttendance = $student->attendances->count();
        $presentAttendance = $student->attendances->where('status', 'present')->count();
        $attendancePercentage = $totalAttendance > 0 ? round(($presentAttendance / $totalAttendance) * 100, 2) : 0;

        // Get recent attendance records
        $recentAttendance = $student->attendances()
            ->latest('date')
            ->take(5)
            ->get();

        // Get recent results
        $recentResults = $student->results()
            ->with(['exam', 'subject'])
            ->latest()
            ->take(5)
            ->get();

        // Get pending fees
        $pendingFees = $student->fees()
            ->where('status', 'unpaid')
            ->get();

        // Get today's timetable
        $today = Carbon::now()->format('l'); // Monday, Tuesday, etc.
        $todayTimetable = $student->schoolClass->timetables()
            ->where('day', strtolower($today))
            ->with(['subject', 'teacher'])
            ->get();

        // Get student's subjects
        $subjects = $student->schoolClass->subjects;

        return view('student.dashboard', compact(
            'student',
            'attendancePercentage',
            'recentAttendance',
            'recentResults',
            'pendingFees',
            'todayTimetable',
            'subjects'
        ));
    }

    /**
     * Display student's attendance records.
     */
    public function attendance()
    {
        try {
            $user = auth()->user();
            $student = $user->student;
            
            if (!$student) {
                abort(404, 'Student profile not found.');
            }

            $attendances = $student->attendances()
                ->with(['markedBy'])
                ->latest('date')
                ->paginate(20);

            \Log::info("Student attendance page loaded. Student: {$student->full_name}, Records: {$attendances->count()}");

            return view('student.attendance', compact('student', 'attendances'));
        } catch (\Exception $e) {
            \Log::error('Student attendance error: ' . $e->getMessage());
            \Log::error('Stack trace: ' . $e->getTraceAsString());
            
            return redirect()->route('student.dashboard')
                ->with('error', 'Error loading attendance: ' . $e->getMessage());
        }
    }

    /**
     * Display student's results.
     */
    public function results()
    {
        try {
            $user = auth()->user();
            $student = $user->student;
            
            if (!$student) {
                abort(404, 'Student profile not found.');
            }

            $results = $student->results()
                ->with(['exam', 'subject'])
                ->latest()
                ->paginate(20);

            \Log::info("Student results page loaded. Student: {$student->full_name}, Records: {$results->count()}");

            return view('student.results', compact('student', 'results'));
        } catch (\Exception $e) {
            \Log::error('Student results error: ' . $e->getMessage());
            \Log::error('Stack trace: ' . $e->getTraceAsString());
            
            return redirect()->route('student.dashboard')
                ->with('error', 'Error loading results: ' . $e->getMessage());
        }
    }

    /**
     * Display student's fees.
     */
    public function fees()
    {
        try {
            $user = auth()->user();
            $student = $user->student;
            
            if (!$student) {
                abort(404, 'Student profile not found.');
            }

            $fees = $student->fees()
                ->latest()
                ->paginate(20);

            \Log::info("Student fees page loaded. Student: {$student->full_name}, Records: {$fees->count()}");

            return view('student.fees', compact('student', 'fees'));
        } catch (\Exception $e) {
            \Log::error('Student fees error: ' . $e->getMessage());
            \Log::error('Stack trace: ' . $e->getTraceAsString());
            
            return redirect()->route('student.dashboard')
                ->with('error', 'Error loading fees: ' . $e->getMessage());
        }
    }

    /**
     * Display student's timetable.
     */
    public function timetable()
    {
        try {
            $user = auth()->user();
            $student = $user->student;
            
            if (!$student) {
                abort(404, 'Student profile not found.');
            }

            $timetables = $student->schoolClass->timetables()
                ->with(['subject', 'teacher'])
                ->orderBy('day')
                ->orderBy('start_time')
                ->get()
                ->groupBy('day');

            \Log::info("Student timetable page loaded. Student: {$student->full_name}, Records: " . $timetables->flatten()->count());

            return view('student.timetable', compact('student', 'timetables'));
        } catch (\Exception $e) {
            \Log::error('Student timetable error: ' . $e->getMessage());
            \Log::error('Stack trace: ' . $e->getTraceAsString());
            
            return redirect()->route('student.dashboard')
                ->with('error', 'Error loading timetable: ' . $e->getMessage());
        }
    }

    /**
     * Display student's profile.
     */
    public function profile()
    {
        try {
            $user = auth()->user();
            $student = $user->student;
            
            if (!$student) {
                abort(404, 'Student profile not found.');
            }

            // Load relationships for profile display
            $student->load(['schoolClass', 'section', 'user']);

            \Log::info("Student profile page loaded. Student: {$student->full_name}");

            return view('student.profile', compact('student'));
        } catch (\Exception $e) {
            \Log::error('Student profile error: ' . $e->getMessage());
            \Log::error('Stack trace: ' . $e->getTraceAsString());
            
            return redirect()->route('student.dashboard')
                ->with('error', 'Error loading profile: ' . $e->getMessage());
        }
    }
}
