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
            <span class="badge bg-primary fs-6">{{ $teacher->full_name }}</span>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="card-title">Total Students</h6>
                            <h3 class="mb-0">{{ $totalStudents }}</h3>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-users fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="card-title">Classes Taught</h6>
                            <h3 class="mb-0">{{ $totalClasses }}</h3>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-chalkboard fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="card-title">Results Entered</h6>
                            <h3 class="mb-0">{{ $totalResults }}</h3>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-chart-line fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="card-title">Attendance Records</h6>
                            <h3 class="mb-0">{{ $totalAttendance }}</h3>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-clipboard-check fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Profile Section -->
    <div class="row">
        <div class="col-lg-4">
            <div class="card">
                <div class="card-body text-center">
                    <div class="position-relative mb-3">
                        @if($teacher->photo)
                            <img src="{{ Storage::url($teacher->photo) }}" 
                                 alt="{{ $teacher->full_name }}" 
                                 class="img-fluid rounded-circle border border-3 border-primary" 
                                 style="width: 180px; height: 180px; object-fit: cover;">
                        @else
                            <div class="bg-gradient-primary rounded-circle d-flex align-items-center justify-content-center mx-auto border border-3 border-primary" 
                                 style="width: 180px; height: 180px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                                <i class="fas fa-chalkboard-teacher fa-5x text-white"></i>
                            </div>
                        @endif
                        <div class="position-absolute bottom-0 end-0">
                            <span class="badge bg-success rounded-circle p-2">
                                <i class="fas fa-check"></i>
                            </span>
                        </div>
                    </div>
                    <h4 class="mb-1">{{ $teacher->full_name }}</h4>
                    <p class="text-muted mb-2">{{ $teacher->teacher_id }}</p>
                    <p class="text-success mb-3">
                        <i class="fas fa-circle me-1"></i>Online
                    </p>
                    <div class="d-grid gap-2">
                        <a href="{{ route('teacher.profile.edit') }}" class="btn btn-primary">
                            <i class="fas fa-edit me-2"></i>Edit Profile
                        </a>
                        <a href="{{ route('teacher.profile.cv') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-download me-2"></i>Download CV
                        </a>
                    </div>
                </div>
            </div>

            <!-- Quick Stats -->
            <div class="card mt-3">
                <div class="card-header">
                    <h6 class="mb-0">
                        <i class="fas fa-chart-bar me-2"></i>Quick Stats
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-6">
                            <h5 class="text-primary mb-1">{{ $totalStudents }}</h5>
                            <small class="text-muted">Students</small>
                        </div>
                        <div class="col-6">
                            <h5 class="text-success mb-1">{{ $totalClasses }}</h5>
                            <small class="text-muted">Classes</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-user me-2"></i>Profile Information
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label text-muted small">Full Name</label>
                                <p class="mb-0 fw-bold">{{ $teacher->full_name }}</p>
                            </div>
                            <div class="mb-3">
                                <label class="form-label text-muted small">Teacher ID</label>
                                <p class="mb-0 fw-bold text-primary">{{ $teacher->teacher_id }}</p>
                            </div>
                            <div class="mb-3">
                                <label class="form-label text-muted small">Email Address</label>
                                <p class="mb-0 fw-bold">{{ $teacher->email }}</p>
                            </div>
                            <div class="mb-3">
                                <label class="form-label text-muted small">Phone Number</label>
                                <p class="mb-0 fw-bold">{{ $teacher->phone ?? 'Not provided' }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label text-muted small">Date of Birth</label>
                                <p class="mb-0 fw-bold">{{ $teacher->date_of_birth ? $teacher->date_of_birth->format('F j, Y') : 'Not provided' }}</p>
                            </div>
                            <div class="mb-3">
                                <label class="form-label text-muted small">Gender</label>
                                <p class="mb-0 fw-bold">{{ ucfirst($teacher->gender) ?? 'Not specified' }}</p>
                            </div>
                            <div class="mb-3">
                                <label class="form-label text-muted small">Address</label>
                                <p class="mb-0 fw-bold">{{ $teacher->address ?? 'Not provided' }}</p>
                            </div>
                            <div class="mb-3">
                                <label class="form-label text-muted small">Account Status</label>
                                <p class="mb-0">
                                    @if($teacher->is_active)
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-danger">Inactive</span>
                                    @endif
                                </p>
                            </div>
                        </div>
                    </div>
                    
                    <hr>
                    
                    <div class="mb-3">
                        <label class="form-label text-muted small">Subjects Taught</label>
                        <div class="d-flex flex-wrap gap-2">
                            @forelse($teacher->subjects as $subject)
                                <span class="badge bg-primary fs-6">{{ $subject->name }}</span>
                            @empty
                                <span class="text-muted">No subjects assigned</span>
                            @endforelse
                        </div>
                    </div>

                    @if($teacher->user)
                    <hr>
                    
                    <div class="mb-3">
                        <label class="form-label text-muted small">Account Information</label>
                        <div class="row">
                            <div class="col-md-6">
                                <p class="mb-1"><strong>Username:</strong> {{ $teacher->user->name }}</p>
                                <p class="mb-1"><strong>Role:</strong> <span class="badge bg-info">{{ ucfirst($teacher->user->role) }}</span></p>
                            </div>
                            <div class="col-md-6">
                                <p class="mb-1"><strong>Member Since:</strong> {{ $teacher->user->created_at->format('M j, Y') }}</p>
                                <p class="mb-1"><strong>Last Login:</strong> {{ $teacher->user->updated_at->format('M j, Y H:i') }}</p>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
