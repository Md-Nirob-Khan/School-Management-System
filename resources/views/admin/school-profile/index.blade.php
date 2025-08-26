@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">School Profile</h1>
        @if($schoolProfile)
            <a href="{{ route('admin.school-profile.edit', $schoolProfile->id) }}" class="btn btn-warning">
                <i class="fas fa-edit me-2"></i>Edit Profile
            </a>
        @else
            <a href="{{ route('admin.school-profile.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>Create Profile
            </a>
        @endif
    </div>

    @if($schoolProfile)
        <div class="row">
            <!-- School Information -->
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">School Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-3 text-center mb-3">
                                @if($schoolProfile->logo)
                                    <img src="{{ Storage::url($schoolProfile->logo) }}" 
                                         alt="{{ $schoolProfile->school_name }}" 
                                         class="img-fluid rounded" 
                                         style="max-width: 200px;">
                                @else
                                    <div class="bg-primary rounded d-flex align-items-center justify-content-center mx-auto" 
                                         style="width: 200px; height: 150px;">
                                        <i class="fas fa-school fa-4x text-white"></i>
                                    </div>
                                @endif
                            </div>
                            <div class="col-md-9">
                                <h4>{{ $schoolProfile->school_name }}</h4>
                                <p class="text-muted mb-3">Academic Year: {{ $schoolProfile->academic_year }}</p>
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <p><strong>Principal:</strong> {{ $schoolProfile->principal_name }}</p>
                                        <p><strong>Email:</strong> {{ $schoolProfile->email }}</p>
                                        <p><strong>Contact:</strong> {{ $schoolProfile->contact_number }}</p>
                                    </div>
                                    <div class="col-md-6">
                                        <p><strong>Created:</strong> {{ $schoolProfile->created_at->format('M j, Y') }}</p>
                                        <p><strong>Last Updated:</strong> {{ $schoolProfile->updated_at->format('M j, Y') }}</p>
                                    </div>
                                </div>
                                
                                <div class="mt-3">
                                    <strong>Address:</strong>
                                    <p class="mb-0">{{ $schoolProfile->address }}</p>
                                </div>

                                @if($schoolProfile->description)
                                <div class="mt-3">
                                    <strong>Description:</strong>
                                    <p class="mb-0">{{ $schoolProfile->description }}</p>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="card mt-4">
                    <div class="card-header">
                        <h5 class="mb-0">Quick Actions</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-3 mb-3">
                                <a href="{{ route('admin.students.index') }}" class="btn btn-outline-primary w-100">
                                    <i class="fas fa-user-graduate fa-2x mb-2"></i>
                                    <br>Manage Students
                                </a>
                            </div>
                            <div class="col-md-3 mb-3">
                                <a href="{{ route('admin.teachers.index') }}" class="btn btn-outline-success w-100">
                                    <i class="fas fa-chalkboard-teacher fa-2x mb-2"></i>
                                    <br>Manage Teachers
                                </a>
                            </div>
                            <div class="col-md-3 mb-3">
                                <a href="{{ route('admin.classes.index') }}" class="btn btn-outline-warning w-100">
                                    <i class="fas fa-school fa-2x mb-2"></i>
                                    <br>Manage Classes
                                </a>
                            </div>
                            <div class="col-md-3 mb-3">
                                <a href="#" class="btn btn-outline-info w-100">
                                    <i class="fas fa-cog fa-2x mb-2"></i>
                                    <br>Settings
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Statistics & Info -->
            <div class="col-lg-4">
                <!-- System Statistics -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">System Statistics</h5>
                    </div>
                    <div class="card-body">
                        <div class="row text-center">
                            <div class="col-6 mb-3">
                                <div class="bg-primary text-white rounded p-3">
                                    <h4 class="mb-0">{{ \App\Models\Student::count() }}</h4>
                                    <small>Students</small>
                                </div>
                            </div>
                            <div class="col-6 mb-3">
                                <div class="bg-success text-white rounded p-3">
                                    <h4 class="mb-0">{{ \App\Models\Teacher::count() }}</h4>
                                    <small>Teachers</small>
                                </div>
                            </div>
                            <div class="col-6 mb-3">
                                <div class="bg-warning text-white rounded p-3">
                                    <h4 class="mb-0">{{ \App\Models\SchoolClass::count() }}</h4>
                                    <small>Classes</small>
                                </div>
                            </div>
                            <div class="col-6 mb-3">
                                <div class="bg-info text-white rounded p-3">
                                    <h4 class="mb-0">{{ \App\Models\Subject::count() }}</h4>
                                    <small>Subjects</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Contact Information -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Contact Information</h5>
                    </div>
                    <div class="card-body">
                        <p><i class="fas fa-envelope me-2"></i>{{ $schoolProfile->email }}</p>
                        <p><i class="fas fa-phone me-2"></i>{{ $schoolProfile->contact_number }}</p>
                        <p><i class="fas fa-map-marker-alt me-2"></i>{{ $schoolProfile->address }}</p>
                    </div>
                </div>

                <!-- System Information -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">System Information</h5>
                    </div>
                    <div class="card-body">
                        <p><strong>Application:</strong> Bayes Vai School Management System</p>
                        <p><strong>Version:</strong> 1.0.0</p>
                        <p><strong>Framework:</strong> Laravel {{ app()->version() }}</p>
                        <p><strong>Database:</strong> MySQL</p>
                        <p><strong>Last Updated:</strong> {{ $schoolProfile->updated_at->diffForHumans() }}</p>
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="card">
            <div class="card-body text-center py-5">
                <i class="fas fa-school fa-4x text-muted mb-3"></i>
                <h4 class="text-muted">No School Profile Found</h4>
                <p class="text-muted mb-4">Please create a school profile to get started with the system.</p>
                <a href="{{ route('admin.school-profile.create') }}" class="btn btn-primary btn-lg">
                    <i class="fas fa-plus me-2"></i>Create School Profile
                </a>
            </div>
        </div>
    @endif
</div>
@endsection
