<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SchoolProfile;
use Illuminate\Support\Facades\Storage;

class SchoolProfileController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $schoolProfile = SchoolProfile::getProfile();
        return view('admin.school-profile.index', compact('schoolProfile'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $schoolProfile = SchoolProfile::getProfile();
        if ($schoolProfile) {
            return redirect()->route('admin.school-profile.edit', $schoolProfile->id);
        }
        return view('admin.school-profile.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'school_name' => 'required|string|max:255',
            'address' => 'required|string',
            'contact_number' => 'required|string|max:20',
            'email' => 'required|email',
            'academic_year' => 'required|string|max:20',
            'principal_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Handle logo upload
        $logoPath = null;
        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('school', 'public');
        }

        $schoolProfile = SchoolProfile::create([
            'school_name' => $request->school_name,
            'address' => $request->address,
            'contact_number' => $request->contact_number,
            'email' => $request->email,
            'academic_year' => $request->academic_year,
            'principal_name' => $request->principal_name,
            'description' => $request->description,
            'logo' => $logoPath,
        ]);

        return redirect()->route('admin.school-profile.index')
            ->with('success', 'School profile created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $schoolProfile = SchoolProfile::findOrFail($id);
        return view('admin.school-profile.show', compact('schoolProfile'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $schoolProfile = SchoolProfile::findOrFail($id);
        return view('admin.school-profile.edit', compact('schoolProfile'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $schoolProfile = SchoolProfile::findOrFail($id);
        
        $request->validate([
            'school_name' => 'required|string|max:255',
            'address' => 'required|string',
            'contact_number' => 'required|string|max:20',
            'email' => 'required|email',
            'academic_year' => 'required|string|max:20',
            'principal_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Handle logo upload
        if ($request->hasFile('logo')) {
            // Delete old logo
            if ($schoolProfile->logo) {
                Storage::disk('public')->delete($schoolProfile->logo);
            }
            $logoPath = $request->file('logo')->store('school', 'public');
        } else {
            $logoPath = $schoolProfile->logo;
        }

        $schoolProfile->update([
            'school_name' => $request->school_name,
            'address' => $request->address,
            'contact_number' => $request->contact_number,
            'email' => $request->email,
            'academic_year' => $request->academic_year,
            'principal_name' => $request->principal_name,
            'description' => $request->description,
            'logo' => $logoPath,
        ]);

        return redirect()->route('admin.school-profile.index')
            ->with('success', 'School profile updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $schoolProfile = SchoolProfile::findOrFail($id);
        
        // Delete logo
        if ($schoolProfile->logo) {
            Storage::disk('public')->delete($schoolProfile->logo);
        }
        
        $schoolProfile->delete();

        return redirect()->route('admin.school-profile.index')
            ->with('success', 'School profile deleted successfully!');
    }
}
