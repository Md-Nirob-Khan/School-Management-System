@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Student Dashboard</h1>
        <div>
            <span class="badge bg-primary fs-6">{{ $student->schoolClass->name }} - {{ $student->section->name }}</span>
        </div>
    </div>

    <!-- Welcome Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card bg-gradient-primary text-white">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-2 text-center">
                            @if($student->photo)
                                <img src="{{ Storage::url($student->photo) }}" 
                                     alt="{{ $student->full_name }}" 
                                     class="img-fluid rounded-circle" 
                                     style="width: 100px; height: 100px; object-fit: cover;">
                            @else
                                <div class="bg-white bg-opacity-25 rounded-circle d-flex align-items-center justify-content-center mx-auto" 
                                     style="width: 100px; height: 100px;">
                                    <i class="fas fa-user-graduate fa-3x"></i>
                                </div>
                            @endif
                        </div>
                        <div class="col-md-10">
                            <h2 class="mb-2">Welcome back, {{ $student->first_name }}!</h2>
                            <p class="mb-0">Student ID: {{ $student->student_id }} | {{ $student->schoolClass->name }} - {{ $student->section->name }}</p>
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
                            <h6 class="card-title">Attendance</h6>
                            <h3 class="mb-0">{{ $attendancePercentage }}%</h3>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-clipboard-check fa-2x"></i>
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
                            <h6 class="card-title">Results</h6>
                            <h3 class="mb-0">{{ $recentResults->count() }}</h3>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-chart-line fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-danger text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="card-title">Pending Fees</h6>
                            <h3 class="mb-0">{{ $pendingFees->count() }}</h3>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-dollar-sign fa-2x"></i>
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
                        <i class="fas fa-calendar-day me-2"></i>Today's Timetable
                    </h5>
                </div>
                <div class="card-body">
                    @if($todayTimetable->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Time</th>
                                        <th>Subject</th>
                                        <th>Teacher</th>
                                        <th>Room</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($todayTimetable as $timetable)
                                    <tr>
                                        <td>
                                            <strong>{{ \Carbon\Carbon::parse($timetable->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($timetable->end_time)->format('H:i') }}</strong>
                                        </td>
                                        <td>
                                            <span class="badge bg-info">{{ $timetable->subject->name }}</span>
                                        </td>
                                        <td>{{ $timetable->teacher->full_name ?? 'N/A' }}</td>
                                        <td>{{ $timetable->room ?? 'N/A' }}</td>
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
                        <i class="fas fa-chart-line me-2"></i>Recent Results
                    </h5>
                </div>
                <div class="card-body">
                    @if($recentResults->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Exam</th>
                                        <th>Subject</th>
                                        <th>Marks</th>
                                        <th>Grade</th>
                                        <th>Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recentResults as $result)
                                    <tr>
                                        <td>{{ $result->exam->name ?? 'N/A' }}</td>
                                        <td>
                                            <span class="badge bg-primary">{{ $result->subject->name }}</span>
                                        </td>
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
                            <h5 class="text-muted">No results available yet</h5>
                            <p class="text-muted">Your exam results will appear here once they are published.</p>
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
                        <a href="{{ route('student.attendance') }}" class="btn btn-outline-primary">
                            <i class="fas fa-clipboard-list me-2"></i>View Attendance
                        </a>
                        <a href="{{ route('student.results') }}" class="btn btn-outline-success">
                            <i class="fas fa-chart-line me-2"></i>View Results
                        </a>
                        <a href="{{ route('student.fees') }}" class="btn btn-outline-warning">
                            <i class="fas fa-dollar-sign me-2"></i>View Fees
                        </a>
                        <a href="{{ route('student.timetable') }}" class="btn btn-outline-info">
                            <i class="fas fa-calendar-alt me-2"></i>View Timetable
                        </a>
                        <a href="{{ route('student.profile') }}" class="btn btn-outline-secondary">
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

            <!-- Pending Fees -->
            @if($pendingFees->count() > 0)
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0 text-danger">Pending Fees</h5>
                </div>
                <div class="card-body">
                    <ul class="list-unstyled">
                        @foreach($pendingFees->take(3) as $fee)
                        <li class="mb-2">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <strong>{{ $fee->fee_type }}</strong>
                                    <br>
                                    <small class="text-muted">Due: {{ $fee->due_date->format('M j, Y') }}</small>
                                </div>
                                <div class="text-end">
                                    <strong class="text-danger">${{ $fee->amount }}</strong>
                                </div>
                            </div>
                        </li>
                        @endforeach
                    </ul>
                    @if($pendingFees->count() > 3)
                        <a href="{{ route('student.fees') }}" class="btn btn-sm btn-outline-danger">View All</a>
                    @endif
                </div>
            </div>
            @endif

            <!-- Student Info -->
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Student Information</h5>
                </div>
                <div class="card-body">
                    <p><strong>Name:</strong> {{ $student->full_name }}</p>
                    <p><strong>Class:</strong> {{ $student->schoolClass->name }}</p>
                    <p><strong>Section:</strong> {{ $student->section->name }}</p>
                    <p><strong>Student ID:</strong> {{ $student->student_id }}</p>
                    <p><strong>Email:</strong> {{ $student->email }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
