@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Teacher Details</h1>
        <div>
            <a href="{{ route('admin.teachers.edit', $teacher->id) }}" class="btn btn-warning me-2">
                <i class="fas fa-edit me-2"></i>Edit Teacher
            </a>
            <a href="{{ route('admin.teachers.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i>Back to Teachers
            </a>
        </div>
    </div>

    <div class="row">
        <!-- Teacher Information -->
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Teacher Information</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3 text-center mb-3">
                            @if($teacher->photo)
                                <img src="{{ Storage::url($teacher->photo) }}" 
                                     alt="{{ $teacher->full_name }}" 
                                     class="img-fluid rounded-circle" 
                                     style="width: 150px; height: 150px; object-fit: cover;">
                            @else
                                <div class="bg-secondary rounded-circle d-flex align-items-center justify-content-center mx-auto" 
                                     style="width: 150px; height: 150px;">
                                    <i class="fas fa-chalkboard-teacher fa-4x text-white"></i>
                                </div>
                            @endif
                        </div>
                        <div class="col-md-9">
                            <h4>{{ $teacher->full_name }}</h4>
                            <p class="text-muted mb-3">Teacher ID: {{ $teacher->teacher_id }}</p>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <p><strong>Email:</strong> {{ $teacher->email }}</p>
                                    <p><strong>Phone:</strong> {{ $teacher->phone ?? 'N/A' }}</p>
                                    <p><strong>Qualification:</strong> {{ $teacher->qualification }}</p>
                                    <p><strong>Joining Date:</strong> {{ $teacher->joining_date->format('M j, Y') }}</p>
                                </div>
                                <div class="col-md-6">
                                    <p><strong>Experience:</strong> {{ $teacher->joining_date->diffForHumans() }}</p>
                                    <p><strong>Status:</strong> 
                                        @if($teacher->is_active)
                                            <span class="badge bg-success">Active</span>
                                        @else
                                            <span class="badge bg-danger">Inactive</span>
                                        @endif
                                    </p>
                                    <p><strong>Subjects:</strong></p>
                                    <div>
                                        @foreach($teacher->subjects as $subject)
                                            <span class="badge bg-info me-1">{{ $subject->name }}</span>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                            
                            <div class="mt-3">
                                <strong>Address:</strong>
                                <p class="mb-0">{{ $teacher->address }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Teaching Information -->
            <div class="card mt-4">
                <div class="card-header">
                    <h5 class="mb-0">Teaching Information</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="text-center">
                                <h6 class="text-muted">Subjects Taught</h6>
                                <h3 class="text-primary">{{ $teacher->subjects->count() }}</h3>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="text-center">
                                <h6 class="text-muted">Classes Scheduled</h6>
                                <h3 class="text-success">{{ $teacher->timetables->count() }}</h3>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="text-center">
                                <h6 class="text-muted">Results Entered</h6>
                                <h3 class="text-warning">{{ $teacher->enteredResults->count() }}</h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Subjects Taught -->
            @if($teacher->subjects->count() > 0)
            <div class="card mt-4">
                <div class="card-header">
                    <h5 class="mb-0">Subjects Taught</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        @foreach($teacher->subjects as $subject)
                        <div class="col-md-6 mb-3">
                            <div class="card border">
                                <div class="card-body">
                                    <h6 class="card-title">{{ $subject->name }}</h6>
                                    <p class="card-text text-muted">Code: {{ $subject->code }}</p>
                                    <p class="card-text">{{ $subject->description }}</p>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif
        </div>

        <!-- Quick Actions & Account Info -->
        <div class="col-lg-4">
            <!-- Account Information -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Account Information</h5>
                </div>
                <div class="card-body">
                    @if($teacher->user)
                        <p><strong>Username:</strong> {{ $teacher->user->email }}</p>
                        <p><strong>Account Status:</strong> 
                            @if($teacher->user->is_active)
                                <span class="badge bg-success">Active</span>
                            @else
                                <span class="badge bg-danger">Inactive</span>
                            @endif
                        </p>
                        <p><strong>Created:</strong> {{ $teacher->user->created_at->format('M j, Y') }}</p>
                    @else
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            No user account found for this teacher.
                        </div>
                    @endif
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Quick Actions</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="#" class="btn btn-outline-primary">
                            <i class="fas fa-calendar-alt me-2"></i>View Timetable
                        </a>
                        <a href="#" class="btn btn-outline-success">
                            <i class="fas fa-chart-line me-2"></i>View Results
                        </a>
                        <a href="#" class="btn btn-outline-info">
                            <i class="fas fa-clipboard-list me-2"></i>View Attendance
                        </a>
                        <a href="#" class="btn btn-outline-warning">
                            <i class="fas fa-users me-2"></i>View Students
                        </a>
                    </div>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Recent Activity</h5>
                </div>
                <div class="card-body">
                    @if($teacher->enteredResults->count() > 0)
                        <h6>Recent Results Entered</h6>
                        <ul class="list-unstyled">
                            @foreach($teacher->enteredResults->take(5) as $result)
                                <li class="mb-2">
                                    <small class="text-muted">{{ $result->created_at->format('M j, Y') }}</small>
                                    <br>
                                    <span class="badge bg-success">{{ $result->subject->name }}</span>
                                    <small class="text-muted">- {{ $result->marks_obtained }}/{{ $result->total_marks }}</small>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-muted">No recent activity found.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
