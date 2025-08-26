@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Class Details</h1>
        <div>
            <a href="{{ route('admin.classes.edit', $class->id) }}" class="btn btn-warning me-2">
                <i class="fas fa-edit me-2"></i>Edit Class
            </a>
            <a href="{{ route('admin.classes.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i>Back to Classes
            </a>
        </div>
    </div>

    <div class="row">
        <!-- Class Information -->
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Class Information</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3 text-center mb-3">
                            <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center mx-auto" 
                                 style="width: 150px; height: 150px;">
                                <i class="fas fa-school fa-4x text-white"></i>
                            </div>
                        </div>
                        <div class="col-md-9">
                            <h4>{{ $class->name }}</h4>
                            <p class="text-muted mb-3">Class ID: {{ $class->id }}</p>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <p><strong>Status:</strong> 
                                        @if($class->is_active)
                                            <span class="badge bg-success">Active</span>
                                        @else
                                            <span class="badge bg-danger">Inactive</span>
                                        @endif
                                    </p>
                                    <p><strong>Created:</strong> {{ $class->created_at->format('M j, Y') }}</p>
                                    <p><strong>Last Updated:</strong> {{ $class->updated_at->format('M j, Y') }}</p>
                                </div>
                                <div class="col-md-6">
                                    <p><strong>Total Students:</strong> {{ $totalStudents }}</p>
                                    <p><strong>Total Sections:</strong> {{ $totalSections }}</p>
                                    <p><strong>Total Subjects:</strong> {{ $totalSubjects }}</p>
                                </div>
                            </div>
                            
                            @if($class->description)
                            <div class="mt-3">
                                <strong>Description:</strong>
                                <p class="mb-0">{{ $class->description }}</p>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Statistics -->
            <div class="card mt-4">
                <div class="card-header">
                    <h5 class="mb-0">Class Statistics</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="text-center">
                                <h6 class="text-muted">Students</h6>
                                <h3 class="text-primary">{{ $totalStudents }}</h3>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="text-center">
                                <h6 class="text-muted">Sections</h6>
                                <h3 class="text-success">{{ $totalSections }}</h3>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="text-center">
                                <h6 class="text-muted">Subjects</h6>
                                <h3 class="text-warning">{{ $totalSubjects }}</h3>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="text-center">
                                <h6 class="text-muted">Timetables</h6>
                                <h3 class="text-info">{{ $totalTimetables }}</h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sections -->
            @if($class->sections->count() > 0)
            <div class="card mt-4">
                <div class="card-header">
                    <h5 class="mb-0">Sections</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        @foreach($class->sections as $section)
                        <div class="col-md-4 mb-3">
                            <div class="card border">
                                <div class="card-body">
                                    <h6 class="card-title">{{ $section->full_name }}</h6>
                                    <p class="card-text text-muted">{{ $section->description }}</p>
                                    <span class="badge bg-info">{{ $section->students->count() }} students</span>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif

            <!-- Subjects -->
            @if($class->subjects->count() > 0)
            <div class="card mt-4">
                <div class="card-header">
                    <h5 class="mb-0">Subjects</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        @foreach($class->subjects as $subject)
                        <div class="col-md-4 mb-3">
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

        <!-- Quick Actions & Info -->
        <div class="col-lg-4">
            <!-- Quick Actions -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Quick Actions</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="#" class="btn btn-outline-primary">
                            <i class="fas fa-layer-group me-2"></i>Manage Sections
                        </a>
                        <a href="#" class="btn btn-outline-success">
                            <i class="fas fa-user-graduate me-2"></i>View Students
                        </a>
                        <a href="#" class="btn btn-outline-warning">
                            <i class="fas fa-book me-2"></i>Manage Subjects
                        </a>
                        <a href="#" class="btn btn-outline-info">
                            <i class="fas fa-calendar-alt me-2"></i>View Timetable
                        </a>
                        <a href="#" class="btn btn-outline-secondary">
                            <i class="fas fa-chart-line me-2"></i>View Results
                        </a>
                    </div>
                </div>
            </div>

            <!-- Recent Students -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Recent Students</h5>
                </div>
                <div class="card-body">
                    @if($class->students->count() > 0)
                        <ul class="list-unstyled">
                            @foreach($class->students->take(5) as $student)
                                <li class="mb-2">
                                    <div class="d-flex align-items-center">
                                        @if($student->photo)
                                            <img src="{{ Storage::url($student->photo) }}" 
                                                 alt="{{ $student->full_name }}" 
                                                 class="rounded-circle me-2" 
                                                 width="30" height="30">
                                        @else
                                            <div class="bg-secondary rounded-circle me-2 d-flex align-items-center justify-content-center" 
                                                 style="width: 30px; height: 30px;">
                                                <i class="fas fa-user text-white"></i>
                                            </div>
                                        @endif
                                        <div>
                                            <strong>{{ $student->full_name }}</strong>
                                            <br>
                                            <small class="text-muted">{{ $student->section->name }}</small>
                                        </div>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                        @if($class->students->count() > 5)
                            <a href="#" class="btn btn-sm btn-outline-primary">View All Students</a>
                        @endif
                    @else
                        <p class="text-muted">No students in this class yet.</p>
                    @endif
                </div>
            </div>

            <!-- Class Information -->
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Class Information</h5>
                </div>
                <div class="card-body">
                    <div class="alert alert-info">
                        <h6><i class="fas fa-info-circle me-2"></i>Class Management</h6>
                        <p class="mb-2">This class contains:</p>
                        <ul class="mb-0">
                            <li><strong>{{ $totalSections }}</strong> sections</li>
                            <li><strong>{{ $totalStudents }}</strong> students</li>
                            <li><strong>{{ $totalSubjects }}</strong> subjects</li>
                            <li><strong>{{ $totalTimetables }}</strong> timetables</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
