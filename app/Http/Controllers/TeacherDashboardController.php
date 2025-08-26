<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Teacher;
use App\Models\Student;
use App\Models\Attendance;
use App\Models\Result;
use App\Models\Exam;
use App\Models\Timetable;
use App\Models\SchoolClass;
use App\Models\Subject;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;

class TeacherDashboardController extends Controller
{
    /**
     * Display the teacher dashboard.
     */
    public function index()
    {
        $user = auth()->user();
        $teacher = $user->teacher;
        
        if (!$teacher) {
            abort(404, 'Teacher profile not found.');
        }

        // Get teacher's subjects
        $subjects = $teacher->subjects;
        
        // Get classes taught by this teacher
        $classes = $teacher->subjects->flatMap->classes->unique();
        
        // Get total students taught by this teacher
        $totalStudents = Student::whereIn('class_id', $classes->pluck('id'))->count();
        
        // Get today's attendance marked by this teacher
        $todayAttendance = Attendance::where('marked_by', $user->id)
            ->whereDate('date', today())
            ->count();
        
        // Get total results entered by this teacher
        $totalResults = Result::where('entered_by', $user->id)->count();
        
        // Get recent attendance records
        $recentAttendance = Attendance::where('marked_by', $user->id)
            ->with(['student', 'schoolClass'])
            ->latest('date')
            ->take(5)
            ->get();
        
        // Get recent results entered
        $recentResults = Result::where('entered_by', $user->id)
            ->with(['student', 'exam', 'subject'])
            ->latest()
            ->take(5)
            ->get();
        
        // Get today's timetable for this teacher
        $today = Carbon::now()->format('l'); // Monday, Tuesday, etc.
        $todayTimetable = Timetable::where('teacher_id', $teacher->id)
            ->where('day', strtolower($today))
            ->with(['schoolClass', 'subject'])
            ->orderBy('start_time')
            ->get();
        
        // Get upcoming classes (next 3 days)
        $upcomingClasses = collect();
        for ($i = 1; $i <= 3; $i++) {
            $date = Carbon::now()->addDays($i);
            $day = $date->format('l');
            $classes = Timetable::where('teacher_id', $teacher->id)
                ->where('day', strtolower($day))
                ->with(['schoolClass', 'subject'])
                ->get();
            
            if ($classes->count() > 0) {
                $upcomingClasses->push([
                    'date' => $date->format('M j, Y'),
                    'day' => $day,
                    'classes' => $classes
                ]);
            }
        }

        return view('teacher.dashboard', compact(
            'teacher',
            'subjects',
            'classes',
            'totalStudents',
            'todayAttendance',
            'totalResults',
            'recentAttendance',
            'recentResults',
            'todayTimetable',
            'upcomingClasses'
        ));
    }

    /**
     * Display teacher's attendance management.
     */
    public function attendance()
    {
        $user = auth()->user();
        $teacher = $user->teacher;
        
        if (!$teacher) {
            abort(404, 'Teacher profile not found.');
        }

        $classes = $teacher->subjects->flatMap->classes->unique();
        
        // Filter students based on class selection
        $query = Student::whereIn('class_id', $classes->pluck('id'))
            ->with(['schoolClass', 'section']);
            
        if (request('class_id')) {
            $query->where('class_id', request('class_id'));
        }
        
        $students = $query->get();

        // Get recent attendance records
        $recentAttendance = Attendance::where('marked_by', $user->id)
            ->with(['student', 'schoolClass', 'markedBy'])
            ->latest('date')
            ->take(10)
            ->get();

        return view('teacher.attendance', compact('teacher', 'classes', 'students', 'recentAttendance'));
    }

    /**
     * Store attendance records.
     */
    public function storeAttendance(Request $request)
    {
        try {
            $user = auth()->user();
            $teacher = $user->teacher;
            
            if (!$teacher) {
                abort(404, 'Teacher profile not found.');
            }

            // Log the request data for debugging
            \Log::info('Attendance store request:', $request->all());

            $request->validate([
                'date' => 'required|date',
                'attendance' => 'required|array',
                'attendance.*' => 'required|in:present,absent,late,leave',
                'remarks' => 'nullable|array',
                'remarks.*' => 'nullable|string|max:255',
            ]);

            $date = $request->date;
            $attendanceData = $request->attendance;
            $remarksData = $request->remarks ?? [];

            // Delete existing attendance records for this date and teacher
            Attendance::where('date', $date)
                ->where('marked_by', $user->id)
                ->delete();

            // Create new attendance records
            $createdCount = 0;
            $teacherClassIds = $teacher->subjects->flatMap->classes->pluck('id');
            
            foreach ($attendanceData as $studentId => $status) {
                $student = Student::find($studentId);
                if ($student && $teacherClassIds->contains($student->class_id)) {
                    Attendance::create([
                        'student_id' => $studentId,
                        'class_id' => $student->class_id,
                        'section_id' => $student->section_id,
                        'date' => $date,
                        'status' => $status,
                        'remarks' => $remarksData[$studentId] ?? null,
                        'marked_by' => $user->id,
                    ]);
                    $createdCount++;
                }
            }

            \Log::info("Attendance saved successfully. Created {$createdCount} records for date: {$date}");

            return redirect()->route('teacher.attendance')
                ->with('success', "Attendance saved successfully for {$date}. {$createdCount} records created.");

        } catch (\Exception $e) {
            \Log::error('Attendance store error: ' . $e->getMessage());
            \Log::error('Stack trace: ' . $e->getTraceAsString());
            
            return redirect()->route('teacher.attendance')
                ->with('error', 'Error saving attendance: ' . $e->getMessage());
        }
    }

    /**
     * Display teacher's results management.
     */
    public function results()
    {
        $user = auth()->user();
        $teacher = $user->teacher;
        
        if (!$teacher) {
            abort(404, 'Teacher profile not found.');
        }

        $subjects = $teacher->subjects;
        $classes = $teacher->subjects->flatMap->classes->unique();
        $results = Result::where('entered_by', $user->id)
            ->with(['student', 'exam', 'subject'])
            ->latest()
            ->paginate(20);

        return view('teacher.results', compact('teacher', 'subjects', 'classes', 'results'));
    }

    /**
     * Show the form for creating a new result.
     */
    public function createResult()
    {
        $user = auth()->user();
        $teacher = $user->teacher;
        
        if (!$teacher) {
            abort(404, 'Teacher profile not found.');
        }

        $subjects = $teacher->subjects;
        $classes = $teacher->subjects->flatMap->classes->unique();
        $students = Student::whereIn('class_id', $classes->pluck('id'))
            ->with(['schoolClass', 'section'])
            ->get();
        $exams = Exam::whereIn('class_id', $classes->pluck('id'))->get();

        return view('teacher.results.create', compact('teacher', 'subjects', 'classes', 'students', 'exams'));
    }

    /**
     * Store a newly created result.
     */
    public function storeResult(Request $request)
    {
        $user = auth()->user();
        $teacher = $user->teacher;
        
        if (!$teacher) {
            abort(404, 'Teacher profile not found.');
        }

        $request->validate([
            'student_id' => 'required|exists:students,id',
            'subject_id' => 'required|exists:subjects,id',
            'exam_id' => 'required|exists:exams,id',
            'marks_obtained' => 'required|numeric|min:0',
            'total_marks' => 'required|numeric|min:1',
            'remarks' => 'nullable|string|max:255',
        ]);

        // Check if teacher can enter results for this student/subject
        $student = Student::find($request->student_id);
        $teacherClassIds = $teacher->subjects->flatMap->classes->pluck('id');
        
        if (!$student || !$teacherClassIds->contains($student->class_id)) {
            return redirect()->back()->with('error', 'You can only enter results for students in your classes.');
        }

        // Get student details for class_id and section_id
        $student = Student::find($request->student_id);
        
        // Calculate grade
        $percentage = ($request->marks_obtained / $request->total_marks) * 100;
        $grade = $this->calculateGrade($percentage);

        Result::create([
            'student_id' => $request->student_id,
            'subject_id' => $request->subject_id,
            'exam_id' => $request->exam_id,
            'class_id' => $student->class_id,
            'section_id' => $student->section_id,
            'marks_obtained' => $request->marks_obtained,
            'total_marks' => $request->total_marks,
            'grade' => $grade,
            'remarks' => $request->remarks,
            'entered_by' => $user->id,
        ]);

        return redirect()->route('teacher.results')
            ->with('success', 'Result added successfully.');
    }

    /**
     * Show the form for editing a result.
     */
    public function editResult(Result $result)
    {
        $user = auth()->user();
        $teacher = $user->teacher;
        
        if (!$teacher) {
            abort(404, 'Teacher profile not found.');
        }

        // Check if teacher can edit this result
        if ($result->entered_by !== $user->id) {
            abort(403, 'You can only edit results you entered.');
        }

        $subjects = $teacher->subjects;
        $classes = $teacher->subjects->flatMap->classes->unique();
        $students = Student::whereIn('class_id', $classes->pluck('id'))
            ->with(['schoolClass', 'section'])
            ->get();
        $exams = Exam::whereIn('class_id', $classes->pluck('id'))->get();

        return view('teacher.results.edit', compact('teacher', 'result', 'subjects', 'classes', 'students', 'exams'));
    }

    /**
     * Update the specified result.
     */
    public function updateResult(Request $request, Result $result)
    {
        $user = auth()->user();
        $teacher = $user->teacher;
        
        if (!$teacher) {
            abort(404, 'Teacher profile not found.');
        }

        // Check if teacher can edit this result
        if ($result->entered_by !== $user->id) {
            abort(403, 'You can only edit results you entered.');
        }

        $request->validate([
            'student_id' => 'required|exists:students,id',
            'subject_id' => 'required|exists:subjects,id',
            'exam_id' => 'required|exists:exams,id',
            'marks_obtained' => 'required|numeric|min:0',
            'total_marks' => 'required|numeric|min:1',
            'remarks' => 'nullable|string|max:255',
        ]);

        // Get student details for class_id and section_id
        $student = Student::find($request->student_id);
        
        // Calculate grade
        $percentage = ($request->marks_obtained / $request->total_marks) * 100;
        $grade = $this->calculateGrade($percentage);

        $result->update([
            'student_id' => $request->student_id,
            'subject_id' => $request->subject_id,
            'exam_id' => $request->exam_id,
            'class_id' => $student->class_id,
            'section_id' => $student->section_id,
            'marks_obtained' => $request->marks_obtained,
            'total_marks' => $request->total_marks,
            'grade' => $grade,
            'remarks' => $request->remarks,
        ]);

        return redirect()->route('teacher.results')
            ->with('success', 'Result updated successfully.');
    }

    /**
     * Remove the specified result.
     */
    public function destroyResult(Result $result)
    {
        $user = auth()->user();
        $teacher = $user->teacher;
        
        if (!$teacher) {
            abort(404, 'Teacher profile not found.');
        }

        // Check if teacher can delete this result
        if ($result->entered_by !== $user->id) {
            abort(403, 'You can only delete results you entered.');
        }

        $result->delete();

        return redirect()->route('teacher.results')
            ->with('success', 'Result deleted successfully.');
    }

    /**
     * Calculate grade based on percentage.
     */
    private function calculateGrade($percentage)
    {
        if ($percentage >= 90) return 'A+';
        if ($percentage >= 80) return 'A';
        if ($percentage >= 70) return 'B+';
        if ($percentage >= 60) return 'B';
        if ($percentage >= 50) return 'C+';
        if ($percentage >= 40) return 'C';
        if ($percentage >= 33) return 'D';
        return 'F';
    }

    /**
     * Display teacher's timetable.
     */
    public function timetable()
    {
        try {
            $user = auth()->user();
            $teacher = $user->teacher;
            
            if (!$teacher) {
                abort(404, 'Teacher profile not found.');
            }

            $timetables = Timetable::where('teacher_id', $teacher->id)
                ->with(['schoolClass', 'subject', 'section'])
                ->orderBy('day')
                ->orderBy('start_time')
                ->get()
                ->groupBy('day');

            \Log::info("Teacher timetable page loaded. Teacher: {$teacher->full_name}, Timetable entries: " . $timetables->flatten()->count());

            return view('teacher.timetable', compact('teacher', 'timetables'));
        } catch (\Exception $e) {
            \Log::error('Teacher timetable error: ' . $e->getMessage());
            \Log::error('Stack trace: ' . $e->getTraceAsString());
            
            return redirect()->route('teacher.dashboard')
                ->with('error', 'Error loading timetable: ' . $e->getMessage());
        }
    }

    /**
     * Display teacher's profile.
     */
    public function profile()
    {
        try {
            $user = auth()->user();
            $teacher = $user->teacher;
            
            if (!$teacher) {
                abort(404, 'Teacher profile not found.');
            }

            // Load additional data for the profile
            $teacher->load(['subjects', 'user']);
            
            // Get statistics
            $totalStudents = Student::whereIn('class_id', $teacher->subjects->flatMap->classes->pluck('id'))->count();
            $totalClasses = $teacher->subjects->flatMap->classes->unique()->count();
            $totalResults = Result::where('entered_by', $user->id)->count();
            $totalAttendance = Attendance::where('marked_by', $user->id)->count();

            \Log::info("Teacher profile page loaded. Teacher: {$teacher->full_name}");

            return view('teacher.profile', compact('teacher', 'totalStudents', 'totalClasses', 'totalResults', 'totalAttendance'));
        } catch (\Exception $e) {
            \Log::error('Teacher profile error: ' . $e->getMessage());
            \Log::error('Stack trace: ' . $e->getTraceAsString());
            
            return redirect()->route('teacher.dashboard')
                ->with('error', 'Error loading profile: ' . $e->getMessage());
        }
    }

    /**
     * Show the form for editing teacher's profile.
     */
    public function editProfile()
    {
        try {
            $user = auth()->user();
            $teacher = $user->teacher;
            
            if (!$teacher) {
                abort(404, 'Teacher profile not found.');
            }

            $teacher->load(['subjects', 'user']);
            $subjects = Subject::where('is_active', true)->get();

            return view('teacher.edit-profile', compact('teacher', 'subjects'));
        } catch (\Exception $e) {
            \Log::error('Teacher edit profile error: ' . $e->getMessage());
            
            return redirect()->route('teacher.profile')
                ->with('error', 'Error loading edit form: ' . $e->getMessage());
        }
    }

    /**
     * Update teacher's profile.
     */
    public function updateProfile(Request $request)
    {
        try {
            $user = auth()->user();
            $teacher = $user->teacher;
            
            if (!$teacher) {
                abort(404, 'Teacher profile not found.');
            }

            $request->validate([
                'first_name' => 'required|string|max:255',
                'last_name' => 'required|string|max:255',
                'email' => 'required|email|unique:teachers,email,' . $teacher->id,
                'phone' => 'nullable|string|max:20',
                'date_of_birth' => 'nullable|date',
                'gender' => 'nullable|in:male,female,other',
                'address' => 'nullable|string|max:500',
                'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
                'subjects' => 'nullable|array',
                'subjects.*' => 'exists:subjects,id',
            ]);

            // Update teacher information
            $teacher->update([
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'email' => $request->email,
                'phone' => $request->phone,
                'date_of_birth' => $request->date_of_birth,
                'gender' => $request->gender,
                'address' => $request->address,
            ]);

            // Handle photo upload
            if ($request->hasFile('photo')) {
                // Delete old photo if exists
                if ($teacher->photo) {
                    Storage::delete($teacher->photo);
                }
                
                $photoPath = $request->file('photo')->store('teachers/photos', 'public');
                $teacher->update(['photo' => $photoPath]);
            }

            // Update subjects if provided
            if ($request->has('subjects')) {
                $teacher->subjects()->sync($request->subjects);
            }

            // Update user email if changed
            if ($user->email !== $request->email) {
                $user->update(['email' => $request->email]);
            }

            \Log::info("Teacher profile updated. Teacher: {$teacher->full_name}");

            return redirect()->route('teacher.profile')
                ->with('success', 'Profile updated successfully!');
        } catch (\Exception $e) {
            \Log::error('Teacher profile update error: ' . $e->getMessage());
            
            return redirect()->back()
                ->withInput()
                ->with('error', 'Error updating profile: ' . $e->getMessage());
        }
    }

    /**
     * Download teacher's CV.
     */
    public function downloadCV()
    {
        try {
            $user = auth()->user();
            $teacher = $user->teacher;
            
            if (!$teacher) {
                abort(404, 'Teacher profile not found.');
            }

            // Generate CV content
            $cvContent = $this->generateCVContent($teacher);
            
            $filename = 'CV_' . $teacher->teacher_id . '_' . date('Y-m-d') . '.pdf';
            
            // For now, we'll return a text file. In a real application, you'd use a PDF library
            return response($cvContent)
                ->header('Content-Type', 'text/plain')
                ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
        } catch (\Exception $e) {
            \Log::error('Teacher CV download error: ' . $e->getMessage());
            
            return redirect()->route('teacher.profile')
                ->with('error', 'Error downloading CV: ' . $e->getMessage());
        }
    }

    /**
     * Generate CV content for teacher.
     */
    private function generateCVContent($teacher)
    {
        $content = "CURRICULUM VITAE\n";
        $content .= "================\n\n";
        
        $content .= "PERSONAL INFORMATION\n";
        $content .= "--------------------\n";
        $content .= "Name: {$teacher->full_name}\n";
        $content .= "Teacher ID: {$teacher->teacher_id}\n";
        $content .= "Email: {$teacher->email}\n";
        $content .= "Phone: " . ($teacher->phone ?? 'Not provided') . "\n";
        $content .= "Date of Birth: " . ($teacher->date_of_birth ? $teacher->date_of_birth->format('F j, Y') : 'Not provided') . "\n";
        $content .= "Gender: " . (ucfirst($teacher->gender) ?? 'Not specified') . "\n";
        $content .= "Address: " . ($teacher->address ?? 'Not provided') . "\n\n";
        
        $content .= "TEACHING SUBJECTS\n";
        $content .= "-----------------\n";
        if ($teacher->subjects->count() > 0) {
            foreach ($teacher->subjects as $subject) {
                $content .= "- {$subject->name}\n";
            }
        } else {
            $content .= "No subjects assigned\n";
        }
        
        $content .= "\nTEACHING STATISTICS\n";
        $content .= "-------------------\n";
        $totalStudents = Student::whereIn('class_id', $teacher->subjects->flatMap->classes->pluck('id'))->count();
        $totalClasses = $teacher->subjects->flatMap->classes->unique()->count();
        $totalResults = Result::where('entered_by', $teacher->user->id)->count();
        $totalAttendance = Attendance::where('marked_by', $teacher->user->id)->count();
        
        $content .= "Total Students: {$totalStudents}\n";
        $content .= "Classes Taught: {$totalClasses}\n";
        $content .= "Results Entered: {$totalResults}\n";
        $content .= "Attendance Records: {$totalAttendance}\n\n";
        
        $content .= "Generated on: " . now()->format('F j, Y \a\t g:i A') . "\n";
        
        return $content;
    }

    /**
     * Display teacher's students.
     */
    public function students()
    {
        try {
            $user = auth()->user();
            $teacher = $user->teacher;
            
            if (!$teacher) {
                abort(404, 'Teacher profile not found.');
            }

            $classes = $teacher->subjects->flatMap->classes->unique();
            
            // Build query with filters
            $query = Student::whereIn('class_id', $classes->pluck('id'))
                ->with(['schoolClass', 'section', 'attendances', 'results']);
            
            // Search filter
            if (request('search')) {
                $search = request('search');
                $query->where(function($q) use ($search) {
                    $q->where('first_name', 'like', "%{$search}%")
                      ->orWhere('last_name', 'like', "%{$search}%")
                      ->orWhere('student_id', 'like', "%{$search}%");
                });
            }
            
            // Class filter
            if (request('class_filter')) {
                $query->where('class_id', request('class_filter'));
            }
            
            // Status filter
            if (request('status_filter')) {
                if (request('status_filter') === 'active') {
                    $query->where('is_active', true);
                } elseif (request('status_filter') === 'inactive') {
                    $query->where('is_active', false);
                }
            }
            
            $students = $query->paginate(20)->withQueryString();

            \Log::info("Teacher students page loaded. Teacher: {$teacher->full_name}, Classes: {$classes->count()}, Students: {$students->count()}");

            return view('teacher.students', compact('teacher', 'classes', 'students'));
        } catch (\Exception $e) {
            \Log::error('Teacher students error: ' . $e->getMessage());
            \Log::error('Stack trace: ' . $e->getTraceAsString());
            
            return redirect()->route('teacher.dashboard')
                ->with('error', 'Error loading students: ' . $e->getMessage());
        }
    }
}
