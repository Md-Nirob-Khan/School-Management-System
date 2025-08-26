@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Student Details</h1>
        <div>
            <a href="{{ route('admin.students.edit', $student->id) }}" class="btn btn-warning me-2">
                <i class="fas fa-edit me-2"></i>Edit Student
            </a>
            <a href="{{ route('admin.students.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i>Back to Students
            </a>
        </div>
    </div>

    <div class="row">
        <!-- Student Information -->
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Student Information</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3 text-center mb-3">
                            @if($student->photo)
                                <img src="{{ Storage::url($student->photo) }}" 
                                     alt="{{ $student->full_name }}" 
                                     class="img-fluid rounded-circle" 
                                     style="width: 150px; height: 150px; object-fit: cover;">
                            @else
                                <div class="bg-secondary rounded-circle d-flex align-items-center justify-content-center mx-auto" 
                                     style="width: 150px; height: 150px;">
                                    <i class="fas fa-user fa-4x text-white"></i>
                                </div>
                            @endif
                        </div>
                        <div class="col-md-9">
                            <h4>{{ $student->full_name }}</h4>
                            <p class="text-muted mb-3">Student ID: {{ $student->student_id }}</p>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <p><strong>Email:</strong> {{ $student->email }}</p>
                                    <p><strong>Phone:</strong> {{ $student->phone ?? 'N/A' }}</p>
                                    <p><strong>Date of Birth:</strong> {{ $student->date_of_birth->format('M j, Y') }}</p>
                                    <p><strong>Age:</strong> {{ $student->age }} years</p>
                                </div>
                                <div class="col-md-6">
                                    <p><strong>Gender:</strong> {{ ucfirst($student->gender) }}</p>
                                    <p><strong>Class:</strong> {{ $student->schoolClass->name }}</p>
                                    <p><strong>Section:</strong> {{ $student->section->name }}</p>
                                    <p><strong>Status:</strong> 
                                        @if($student->is_active)
                                            <span class="badge bg-success">Active</span>
                                        @else
                                            <span class="badge bg-danger">Inactive</span>
                                        @endif
                                    </p>
                                </div>
                            </div>
                            
                            <div class="mt-3">
                                <strong>Address:</strong>
                                <p class="mb-0">{{ $student->address }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Academic Information -->
            <div class="card mt-4">
                <div class="card-header">
                    <h5 class="mb-0">Academic Information</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="text-center">
                                <h6 class="text-muted">Total Attendance</h6>
                                <h3 class="text-primary">{{ $student->attendances->count() }}</h3>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="text-center">
                                <h6 class="text-muted">Total Results</h6>
                                <h3 class="text-success">{{ $student->results->count() }}</h3>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="text-center">
                                <h6 class="text-muted">Pending Fees</h6>
                                <h3 class="text-warning">{{ $student->fees->where('status', 'unpaid')->count() }}</h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions & Account Info -->
        <div class="col-lg-4">
            <!-- Account Information -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Account Information</h5>
                </div>
                <div class="card-body">
                    @if($student->user)
                        <p><strong>Username:</strong> {{ $student->user->email }}</p>
                        <p><strong>Account Status:</strong> 
                            @if($student->user->is_active)
                                <span class="badge bg-success">Active</span>
                            @else
                                <span class="badge bg-danger">Inactive</span>
                            @endif
                        </p>
                        <p><strong>Created:</strong> {{ $student->user->created_at->format('M j, Y') }}</p>
                    @else
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            No user account found for this student.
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
                            <i class="fas fa-clipboard-list me-2"></i>View Attendance
                        </a>
                        <a href="#" class="btn btn-outline-success">
                            <i class="fas fa-chart-line me-2"></i>View Results
                        </a>
                        <a href="#" class="btn btn-outline-warning">
                            <i class="fas fa-dollar-sign me-2"></i>View Fees
                        </a>
                        <a href="#" class="btn btn-outline-info">
                            <i class="fas fa-calendar-alt me-2"></i>View Timetable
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
                    @if($student->attendances->count() > 0)
                        <h6>Recent Attendance</h6>
                        <ul class="list-unstyled">
                            @foreach($student->attendances->take(5) as $attendance)
                                <li class="mb-2">
                                    <small class="text-muted">{{ $attendance->date->format('M j, Y') }}</small>
                                    <br>
                                    @if($attendance->status === 'present')
                                        <span class="badge bg-success">Present</span>
                                    @elseif($attendance->status === 'absent')
                                        <span class="badge bg-danger">Absent</span>
                                    @elseif($attendance->status === 'late')
                                        <span class="badge bg-warning">Late</span>
                                    @else
                                        <span class="badge bg-info">Leave</span>
                                    @endif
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
