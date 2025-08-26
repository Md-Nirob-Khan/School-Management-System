@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Teacher Dashboard</h1>
        <div>
            <span class="badge bg-success fs-6">{{ $teacher->subjects->count() }} Subjects</span>
        </div>
    </div>

    <!-- Welcome Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card bg-gradient-success text-white">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-2 text-center">
                            @if($teacher->photo)
                                <img src="{{ Storage::url($teacher->photo) }}" 
                                     alt="{{ $teacher->full_name }}" 
                                     class="img-fluid rounded-circle" 
                                     style="width: 100px; height: 100px; object-fit: cover;">
                            @else
                                <div class="bg-white bg-opacity-25 rounded-circle d-flex align-items-center justify-content-center mx-auto" 
                                     style="width: 100px; height: 100px;">
                                    <i class="fas fa-chalkboard-teacher fa-3x"></i>
                                </div>
                            @endif
                        </div>
                        <div class="col-md-10">
                            <h2 class="mb-2">Welcome back, {{ $teacher->first_name }}!</h2>
                            <p class="mb-0">Teacher ID: {{ $teacher->teacher_id }} | {{ $teacher->subjects->count() }} Subjects | {{ $classes->count() }} Classes</p>
                        </div>
                    </div>
                </div>
            </div>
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
                            <i class="fas fa-user-graduate fa-2x"></i>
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
                            <h6 class="card-title">Subjects</h6>
                            <h3 class="mb-0">{{ $subjects->count() }}</h3>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-book fa-2x"></i>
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
                            <h6 class="card-title">Today's Attendance</h6>
                            <h3 class="mb-0">{{ $todayAttendance }}</h3>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-clipboard-check fa-2x"></i>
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
    </div>

    <div class="row">
        <!-- Today's Timetable -->
        <div class="col-lg-8">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-calendar-day me-2"></i>Today's Classes
                    </h5>
                </div>
                <div class="card-body">
                    @if($todayTimetable->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Time</th>
                                        <th>Class</th>
                                        <th>Subject</th>
                                        <th>Room</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($todayTimetable as $timetable)
                                    <tr>
                                        <td>
                                            <strong>{{ \Carbon\Carbon::parse($timetable->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($timetable->end_time)->format('H:i') }}</strong>
                                        </td>
                                        <td>
                                            <span class="badge bg-primary">{{ $timetable->schoolClass->name }}</span>
                                        </td>
                                        <td>
                                            <span class="badge bg-info">{{ $timetable->subject->name }}</span>
                                        </td>
                                        <td>{{ $timetable->room ?? 'N/A' }}</td>
                                        <td>
                                            <a href="{{ route('teacher.attendance') }}" class="btn btn-sm btn-outline-primary">
                                                <i class="fas fa-clipboard-list me-1"></i>Attendance
                                            </a>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">No classes scheduled for today</h5>
                            <p class="text-muted">Enjoy your free time!</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Recent Results -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-chart-line me-2"></i>Recent Results Entered
                    </h5>
                </div>
                <div class="card-body">
                    @if($recentResults->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Student</th>
                                        <th>Subject</th>
                                        <th>Exam</th>
                                        <th>Marks</th>
                                        <th>Grade</th>
                                        <th>Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recentResults as $result)
                                    <tr>
                                        <td>{{ $result->student->full_name }}</td>
                                        <td>
                                            <span class="badge bg-primary">{{ $result->subject->name }}</span>
                                        </td>
                                        <td>{{ $result->exam->name ?? 'N/A' }}</td>
                                        <td>{{ $result->marks_obtained }}/{{ $result->total_marks }}</td>
                                        <td>
                                            @if($result->grade)
                                                <span class="badge bg-success">{{ $result->grade }}</span>
                                            @else
                                                <span class="text-muted">N/A</span>
                                            @endif
                                        </td>
                                        <td>{{ $result->created_at->format('M j, Y') }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-chart-line fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">No results entered yet</h5>
                            <p class="text-muted">Start entering exam results to see them here.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- Quick Actions -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Quick Actions</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('teacher.attendance') }}" class="btn btn-outline-primary">
                            <i class="fas fa-clipboard-list me-2"></i>Manage Attendance
                        </a>
                        <a href="{{ route('teacher.results') }}" class="btn btn-outline-success">
                            <i class="fas fa-chart-line me-2"></i>Manage Results
                        </a>
                        <a href="{{ route('teacher.students') }}" class="btn btn-outline-info">
                            <i class="fas fa-user-graduate me-2"></i>View Students
                        </a>
                        <a href="{{ route('teacher.timetable') }}" class="btn btn-outline-warning">
                            <i class="fas fa-calendar-alt me-2"></i>View Timetable
                        </a>
                        <a href="{{ route('teacher.profile') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-user me-2"></i>My Profile
                        </a>
                    </div>
                </div>
            </div>

            <!-- Recent Attendance -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Recent Attendance</h5>
                </div>
                <div class="card-body">
                    @if($recentAttendance->count() > 0)
                        <ul class="list-unstyled">
                            @foreach($recentAttendance as $attendance)
                            <li class="mb-2">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <small class="text-muted">{{ $attendance->date->format('M j, Y') }}</small>
                                        <br>
                                        <small>{{ $attendance->student->full_name }} - {{ $attendance->schoolClass->name }}</small>
                                    </div>
                                    <div>
                                        @if($attendance->status === 'present')
                                            <span class="badge bg-success">Present</span>
                                        @elseif($attendance->status === 'absent')
                                            <span class="badge bg-danger">Absent</span>
                                        @elseif($attendance->status === 'late')
                                            <span class="badge bg-warning">Late</span>
                                        @else
                                            <span class="badge bg-info">Leave</span>
                                        @endif
                                    </div>
                                </div>
                            </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-muted">No attendance records found.</p>
                    @endif
                </div>
            </div>

            <!-- Upcoming Classes -->
            @if($upcomingClasses->count() > 0)
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Upcoming Classes</h5>
                </div>
                <div class="card-body">
                    @foreach($upcomingClasses as $day)
                    <div class="mb-3">
                        <h6 class="text-primary">{{ $day['date'] }} ({{ $day['day'] }})</h6>
                        @foreach($day['classes'] as $class)
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <small>{{ \Carbon\Carbon::parse($class->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($class->end_time)->format('H:i') }}</small>
                            <span class="badge bg-info">{{ $class->subject->name }}</span>
                        </div>
                        <small class="text-muted">{{ $class->schoolClass->name }}</small>
                        @endforeach
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Teacher Info -->
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Teacher Information</h5>
                </div>
                <div class="card-body">
                    <p><strong>Name:</strong> {{ $teacher->full_name }}</p>
                    <p><strong>Teacher ID:</strong> {{ $teacher->teacher_id }}</p>
                    <p><strong>Email:</strong> {{ $teacher->email }}</p>
                    <p><strong>Phone:</strong> {{ $teacher->phone ?? 'N/A' }}</p>
                    <p><strong>Subjects:</strong> {{ $teacher->subjects->pluck('name')->implode(', ') }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
