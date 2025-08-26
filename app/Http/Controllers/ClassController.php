<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\Subject;
use App\Models\Student;
use App\Models\Teacher;

class ClassController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = SchoolClass::with(['sections', 'students', 'subjects']);

        // Search functionality
        if ($request->has('search') && $request->search) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $classes = $query->latest()->paginate(10);

        return view('admin.classes.index', compact('classes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $subjects = Subject::active()->get();
        return view('admin.classes.create', compact('subjects'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:classes,name',
            'description' => 'nullable|string',
            'subjects' => 'nullable|array',
            'subjects.*' => 'exists:subjects,id',
            'is_active' => 'boolean',
        ]);

        $class = SchoolClass::create([
            'name' => $request->name,
            'description' => $request->description,
            'is_active' => $request->has('is_active'),
        ]);

        // Assign subjects to class
        if ($request->has('subjects')) {
            $class->subjects()->attach($request->subjects);
        }

        return redirect()->route('admin.classes.index')
            ->with('success', 'Class created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $class = SchoolClass::with(['sections', 'students', 'subjects', 'timetables'])
            ->findOrFail($id);
        
        // Get statistics
        $totalStudents = $class->students->count();
        $totalSections = $class->sections->count();
        $totalSubjects = $class->subjects->count();
        $totalTimetables = $class->timetables->count();
        
        return view('admin.classes.show', compact('class', 'totalStudents', 'totalSections', 'totalSubjects', 'totalTimetables'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $class = SchoolClass::with('subjects')->findOrFail($id);
        $subjects = Subject::active()->get();
        
        return view('admin.classes.edit', compact('class', 'subjects'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $class = SchoolClass::findOrFail($id);
        
        $request->validate([
            'name' => 'required|string|max:255|unique:classes,name,' . $id,
            'description' => 'nullable|string',
            'subjects' => 'nullable|array',
            'subjects.*' => 'exists:subjects,id',
            'is_active' => 'boolean',
        ]);

        $class->update([
            'name' => $request->name,
            'description' => $request->description,
            'is_active' => $request->has('is_active'),
        ]);

        // Update subjects
        if ($request->has('subjects')) {
            $class->subjects()->sync($request->subjects);
        } else {
            $class->subjects()->detach();
        }

        return redirect()->route('admin.classes.index')
            ->with('success', 'Class updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $class = SchoolClass::findOrFail($id);
        
        // Check if class has students
        if ($class->students->count() > 0) {
            return redirect()->route('admin.classes.index')
                ->with('error', 'Cannot delete class. It has students assigned to it.');
        }
        
        // Check if class has sections
        if ($class->sections->count() > 0) {
            return redirect()->route('admin.classes.index')
                ->with('error', 'Cannot delete class. It has sections assigned to it.');
        }
        
        // Delete class
        $class->delete();

        return redirect()->route('admin.classes.index')
            ->with('success', 'Class deleted successfully!');
    }

    /**
     * Get sections for a specific class
     */
    public function getSections($classId)
    {
        $sections = Section::where('class_id', $classId)->active()->get();
        return response()->json($sections);
    }

    /**
     * Get students for a specific class
     */
    public function getStudents($classId)
    {
        $students = Student::where('class_id', $classId)->with('section')->active()->get();
        return response()->json($students);
    }

    /**
     * Get subjects for a specific class
     */
    public function getSubjects($classId)
    {
        $class = SchoolClass::with('subjects')->findOrFail($classId);
        return response()->json($class->subjects);
    }
}
