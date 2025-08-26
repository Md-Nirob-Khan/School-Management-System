<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SchoolProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'school_name',
        'address',
        'contact_number',
        'email',
        'academic_year',
        'principal_name',
        'logo',
        'description',
    ];

    /**
     * Get the school profile (singleton)
     */
    public static function getProfile()
    {
        return static::first() ?? static::create([
            'school_name' => 'Bayes Vai School',
            'address' => 'Malaysia',
            'contact_number' => '01128979705',
            'email' => 'nirob.auc@gmail.com',
            'academic_year' => '2025-2026',
            'principal_name' => null,
        ]);
    }
}
