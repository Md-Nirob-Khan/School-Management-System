<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'first_name',
        'last_name',
        'email',
        'phone',
        'date_of_birth',
        'gender',
        'address',
        'photo',
        'class_id',
        'section_id',
        'user_id',
        'is_active',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'is_active' => 'boolean',
    ];

    /**
     * Get the user account associated with this student.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the class that this student belongs to.
     */
    public function schoolClass()
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }

    /**
     * Get the section that this student belongs to.
     */
    public function section()
    {
        return $this->belongsTo(Section::class, 'section_id');
    }

    /**
     * Get the attendance records for this student.
     */
    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    /**
     * Get the results for this student.
     */
    public function results()
    {
        return $this->hasMany(Result::class);
    }

    /**
     * Get the fees for this student.
     */
    public function fees()
    {
        return $this->hasMany(Fee::class);
    }

    /**
     * Get the full name of the student.
     */
    public function getFullNameAttribute()
    {
        return $this->first_name . ' ' . $this->last_name;
    }

    /**
     * Get the age of the student.
     */
    public function getAgeAttribute()
    {
        return $this->date_of_birth->age;
    }

    /**
     * Scope to get only active students
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope to search students by name
     */
    public function scopeSearchByName($query, $search)
    {
        return $query->where(function($q) use ($search) {
            $q->where('first_name', 'like', "%{$search}%")
              ->orWhere('last_name', 'like', "%{$search}%");
        });
    }

    /**
     * Get attendance status for a specific date
     */
    public function getAttendanceStatus($date)
    {
        $attendance = $this->attendances()
            ->where('date', $date)
            ->first();
        
        return $attendance ? $attendance->status : null;
    }

    /**
     * Get attendance remarks for a specific date
     */
    public function getAttendanceRemarks($date)
    {
        $attendance = $this->attendances()
            ->where('date', $date)
            ->first();
        
        return $attendance ? $attendance->remarks : null;
    }
}
