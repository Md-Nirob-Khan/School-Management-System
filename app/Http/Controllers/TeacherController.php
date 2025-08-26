<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Teacher;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class TeacherController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Teacher::with(['user', 'subjects']);

        // Search functionality
        if ($request->has('search') && $request->search) {
            $query->searchByName($request->search);
        }

        // Filter by subject
        if ($request->has('subject_id') && $request->subject_id) {
            $query->whereHas('subjects', function($q) use ($request) {
                $q->where('subjects.id', $request->subject_id);
            });
        }

        $teachers = $query->latest()->paginate(10);
        $subjects = Subject::active()->get();

        return view('admin.teachers.index', compact('teachers', 'subjects'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $subjects = Subject::active()->get();
        return view('admin.teachers.create', compact('subjects'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:teachers,email',
            'phone' => 'nullable|string|max:20',
            'address' => 'required|string',
            'qualification' => 'required|string',
            'joining_date' => 'required|date',
            'subjects' => 'required|array|min:1',
            'subjects.*' => 'exists:subjects,id',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Handle photo upload
        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('teachers', 'public');
        }

        // Create user account
        $user = User::create([
            'name' => $request->first_name . ' ' . $request->last_name,
            'email' => $request->email,
            'password' => Hash::make('password'), // Default password
            'role' => 'teacher',
            'is_active' => true,
        ]);

        // Create teacher profile
        $teacher = Teacher::create([
            'teacher_id' => 'T' . str_pad(Teacher::count() + 1, 3, '0', STR_PAD_LEFT),
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address,
            'photo' => $photoPath,
            'qualification' => $request->qualification,
            'joining_date' => $request->joining_date,
            'user_id' => $user->id,
            'is_active' => true,
        ]);

        // Assign subjects to teacher
        $teacher->subjects()->attach($request->subjects);

        return redirect()->route('admin.teachers.index')
            ->with('success', 'Teacher created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $teacher = Teacher::with(['user', 'subjects', 'timetables', 'markedAttendances', 'enteredResults'])
            ->findOrFail($id);
        
        return view('admin.teachers.show', compact('teacher'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $teacher = Teacher::with('subjects')->findOrFail($id);
        $subjects = Subject::active()->get();
        
        return view('admin.teachers.edit', compact('teacher', 'subjects'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $teacher = Teacher::findOrFail($id);
        
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:teachers,email,' . $id,
            'phone' => 'nullable|string|max:20',
            'address' => 'required|string',
            'qualification' => 'required|string',
            'joining_date' => 'required|date',
            'subjects' => 'required|array|min:1',
            'subjects.*' => 'exists:subjects,id',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_active' => 'boolean',
        ]);

        // Handle photo upload
        if ($request->hasFile('photo')) {
            // Delete old photo
            if ($teacher->photo) {
                Storage::disk('public')->delete($teacher->photo);
            }
            $photoPath = $request->file('photo')->store('teachers', 'public');
        } else {
            $photoPath = $teacher->photo;
        }

        // Update teacher
        $teacher->update([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address,
            'photo' => $photoPath,
            'qualification' => $request->qualification,
            'joining_date' => $request->joining_date,
            'is_active' => $request->has('is_active'),
        ]);

        // Update user account
        if ($teacher->user) {
            $teacher->user->update([
                'name' => $request->first_name . ' ' . $request->last_name,
                'email' => $request->email,
                'is_active' => $request->has('is_active'),
            ]);
        }

        // Update subjects
        $teacher->subjects()->sync($request->subjects);

        return redirect()->route('admin.teachers.index')
            ->with('success', 'Teacher updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $teacher = Teacher::findOrFail($id);
        
        // Delete photo
        if ($teacher->photo) {
            Storage::disk('public')->delete($teacher->photo);
        }
        
        // Delete user account
        if ($teacher->user) {
            $teacher->user->delete();
        }
        
        // Delete teacher
        $teacher->delete();

        return redirect()->route('admin.teachers.index')
            ->with('success', 'Teacher deleted successfully!');
    }
}
