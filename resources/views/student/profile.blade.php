@extends('layouts.app')

@section('content')
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">My Profile</h1>
        <div>
            <span class="badge bg-primary fs-6">{{ $student->full_name }}</span>
        </div>
    </div>

    <!-- Profile Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card bg-gradient-primary text-white">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-3 text-center">
                            @if($student->photo)
                                <img src="{{ Storage::url($student->photo) }}" 
                                     alt="{{ $student->full_name }}" 
                                     class="img-fluid rounded-circle" 
                                     style="width: 150px; height: 150px; object-fit: cover;">
                            @else
                                <div class="bg-white bg-opacity-25 rounded-circle d-flex align-items-center justify-content-center mx-auto" 
                                     style="width: 150px; height: 150px;">
                                    <i class="fas fa-user-graduate fa-4x"></i>
                                </div>
                            @endif
                        </div>
                        <div class="col-md-9">
                            <h2 class="mb-2">{{ $student->full_name }}</h2>
                            <p class="mb-1">
                                <i class="fas fa-graduation-cap me-2"></i>
                                {{ $student->schoolClass->name ?? 'N/A' }} - {{ $student->section->name ?? 'N/A' }}
                            </p>
                            <p class="mb-1">
                                <i class="fas fa-envelope me-2"></i>
                                {{ $student->email }}
                            </p>
                            <p class="mb-0">
                                <i class="fas fa-calendar me-2"></i>
                                Student ID: {{ $student->student_id ?? 'N/A' }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Profile Information -->
    <div class="row">
        <!-- Personal Information -->
        <div class="col-md-6 mb-4">
            <div class="card h-100">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-user me-2"></i>Personal Information
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-sm-4">
                            <strong>Full Name:</strong>
                        </div>
                        <div class="col-sm-8">
                            {{ $student->full_name }}
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-sm-4">
                            <strong>Date of Birth:</strong>
                        </div>
                        <div class="col-sm-8">
                            {{ $student->date_of_birth ? $student->date_of_birth->format('F j, Y') : 'N/A' }}
                            @if($student->date_of_birth)
                                <span class="badge bg-info ms-2">Age: {{ $student->age }} years</span>
                            @endif
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-sm-4">
                            <strong>Gender:</strong>
                        </div>
                        <div class="col-sm-8">
                            <span class="badge bg-{{ $student->gender === 'male' ? 'primary' : 'pink' }}">
                                {{ ucfirst($student->gender ?? 'N/A') }}
                            </span>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-sm-4">
                            <strong>Blood Group:</strong>
                        </div>
                        <div class="col-sm-8">
                            {{ $student->blood_group ?? 'N/A' }}
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-sm-4">
                            <strong>Phone:</strong>
                        </div>
                        <div class="col-sm-8">
                            {{ $student->phone ?? 'N/A' }}
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-sm-4">
                            <strong>Email:</strong>
                        </div>
                        <div class="col-sm-8">
                            {{ $student->email }}
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-sm-4">
                            <strong>Address:</strong>
                        </div>
                        <div class="col-sm-8">
                            {{ $student->address ?? 'N/A' }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Academic Information -->
        <div class="col-md-6 mb-4">
            <div class="card h-100">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-graduation-cap me-2"></i>Academic Information
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-sm-4">
                            <strong>Student ID:</strong>
                        </div>
                        <div class="col-sm-8">
                            <span class="badge bg-secondary">{{ $student->student_id ?? 'N/A' }}</span>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-sm-4">
                            <strong>Class:</strong>
                        </div>
                        <div class="col-sm-8">
                            <span class="badge bg-primary">{{ $student->schoolClass->name ?? 'N/A' }}</span>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-sm-4">
                            <strong>Section:</strong>
                        </div>
                        <div class="col-sm-8">
                            <span class="badge bg-success">{{ $student->section->name ?? 'N/A' }}</span>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-sm-4">
                            <strong>Roll Number:</strong>
                        </div>
                        <div class="col-sm-8">
                            {{ $student->roll_number ?? 'N/A' }}
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-sm-4">
                            <strong>Admission Date:</strong>
                        </div>
                        <div class="col-sm-8">
                            {{ $student->admission_date ? $student->admission_date->format('F j, Y') : 'N/A' }}
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-sm-4">
                            <strong>Status:</strong>
                        </div>
                        <div class="col-sm-8">
                            <span class="badge bg-{{ $student->is_active ? 'success' : 'danger' }}">
                                {{ $student->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-sm-4">
                            <strong>Account Status:</strong>
                        </div>
                        <div class="col-sm-8">
                            <span class="badge bg-{{ $student->user->is_active ? 'success' : 'danger' }}">
                                {{ $student->user->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Additional Information -->
    <div class="row">
        <!-- Parent Information -->
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-users me-2"></i>Parent Information
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-sm-4">
                            <strong>Father's Name:</strong>
                        </div>
                        <div class="col-sm-8">
                            {{ $student->father_name ?? 'N/A' }}
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-sm-4">
                            <strong>Mother's Name:</strong>
                        </div>
                        <div class="col-sm-8">
                            {{ $student->mother_name ?? 'N/A' }}
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-sm-4">
                            <strong>Guardian's Name:</strong>
                        </div>
                        <div class="col-sm-8">
                            {{ $student->guardian_name ?? 'N/A' }}
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-sm-4">
                            <strong>Guardian's Phone:</strong>
                        </div>
                        <div class="col-sm-8">
                            {{ $student->guardian_phone ?? 'N/A' }}
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-sm-4">
                            <strong>Guardian's Email:</strong>
                        </div>
                        <div class="col-sm-8">
                            {{ $student->guardian_email ?? 'N/A' }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Emergency Information -->
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-phone-alt me-2"></i>Emergency Information
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-sm-4">
                            <strong>Emergency Contact:</strong>
                        </div>
                        <div class="col-sm-8">
                            {{ $student->emergency_contact ?? 'N/A' }}
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-sm-4">
                            <strong>Relationship:</strong>
                        </div>
                        <div class="col-sm-8">
                            {{ $student->emergency_relationship ?? 'N/A' }}
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-sm-4">
                            <strong>Medical Info:</strong>
                        </div>
                        <div class="col-sm-8">
                            {{ $student->medical_info ?? 'No medical conditions' }}
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-sm-4">
                            <strong>Allergies:</strong>
                        </div>
                        <div class="col-sm-8">
                            {{ $student->allergies ?? 'No known allergies' }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Account Information -->
    <div class="row">
        <div class="col-12 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-user-cog me-2"></i>Account Information
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <div class="text-center">
                                <i class="fas fa-calendar-alt fa-2x text-primary mb-2"></i>
                                <h6>Created</h6>
                                <p class="text-muted">{{ $student->created_at->format('M j, Y') }}</p>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="text-center">
                                <i class="fas fa-clock fa-2x text-info mb-2"></i>
                                <h6>Last Updated</h6>
                                <p class="text-muted">{{ $student->updated_at->format('M j, Y') }}</p>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="text-center">
                                <i class="fas fa-sign-in-alt fa-2x text-success mb-2"></i>
                                <h6>Last Login</h6>
                                <p class="text-muted">{{ $student->user->last_login_at ? $student->user->last_login_at->format('M j, Y H:i') : 'Never' }}</p>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="text-center">
                                <i class="fas fa-shield-alt fa-2x text-warning mb-2"></i>
                                <h6>Role</h6>
                                <p class="text-muted">{{ ucfirst($student->user->roles->first()->name ?? 'Student') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
