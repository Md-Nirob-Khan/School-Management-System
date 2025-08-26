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
        <h1 class="h3 mb-0">My Attendance</h1>
        <div>
            <span class="badge bg-primary fs-6">{{ $student->full_name }}</span>
        </div>
    </div>

    <!-- Welcome Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card bg-gradient-info text-white">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-2 text-center">
                            @if($student->photo)
                                <img src="{{ Storage::url($student->photo) }}" 
                                     alt="{{ $student->full_name }}" 
                                     class="img-fluid rounded-circle" 
                                     style="width: 80px; height: 80px; object-fit: cover;">
                            @else
                                <div class="bg-white bg-opacity-25 rounded-circle d-flex align-items-center justify-content-center mx-auto" 
                                     style="width: 80px; height: 80px;">
                                    <i class="fas fa-user-graduate fa-2x"></i>
                                </div>
                            @endif
                        </div>
                        <div class="col-md-10">
                            <h3 class="mb-2">My Attendance Records</h3>
                            <p class="mb-0">View your attendance history and statistics</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Attendance Statistics -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="card-title">Total Days</h6>
                            <h3 class="mb-0">{{ $attendances->total() }}</h3>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-calendar-alt fa-2x"></i>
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
                            <h6 class="card-title">Present</h6>
                            <h3 class="mb-0">{{ $attendances->where('status', 'present')->count() }}</h3>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-check-circle fa-2x"></i>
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
                            <h6 class="card-title">Absent</h6>
                            <h3 class="mb-0">{{ $attendances->where('status', 'absent')->count() }}</h3>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-times-circle fa-2x"></i>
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
                            <h6 class="card-title">Late/Leave</h6>
                            <h3 class="mb-0">{{ $attendances->whereIn('status', ['late', 'leave'])->count() }}</h3>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-clock fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Attendance Records -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-clipboard-list me-2"></i>Attendance Records
                    </h5>
                    <div>
                        <span class="badge bg-primary">{{ $attendances->total() }} Total Records</span>
                    </div>
                </div>
                <div class="card-body">
                    @if($attendances->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Day</th>
                                        <th>Status</th>
                                        <th>Remarks</th>
                                        <th>Marked By</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($attendances as $attendance)
                                    <tr>
                                        <td>
                                            <strong>{{ $attendance->date->format('M j, Y') }}</strong>
                                        </td>
                                        <td>
                                            <span class="text-muted">{{ $attendance->date->format('l') }}</span>
                                        </td>
                                        <td>
                                            @if($attendance->status === 'present')
                                                <span class="badge bg-success">
                                                    <i class="fas fa-check me-1"></i>Present
                                                </span>
                                            @elseif($attendance->status === 'absent')
                                                <span class="badge bg-danger">
                                                    <i class="fas fa-times me-1"></i>Absent
                                                </span>
                                            @elseif($attendance->status === 'late')
                                                <span class="badge bg-warning">
                                                    <i class="fas fa-clock me-1"></i>Late
                                                </span>
                                            @elseif($attendance->status === 'leave')
                                                <span class="badge bg-info">
                                                    <i class="fas fa-calendar-minus me-1"></i>Leave
                                                </span>
                                            @else
                                                <span class="badge bg-secondary">{{ ucfirst($attendance->status) }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($attendance->remarks)
                                                <span class="text-muted">{{ $attendance->remarks }}</span>
                                            @else
                                                <span class="text-muted">No remarks</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($attendance->markedBy)
                                                <span class="text-muted">{{ $attendance->markedBy->name }}</span>
                                            @else
                                                <span class="text-muted">System</span>
                                            @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        
                        <!-- Pagination -->
                        <div class="d-flex justify-content-center mt-4">
                            {{ $attendances->links() }}
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-clipboard-list fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">No attendance records found</h5>
                            <p class="text-muted">Your attendance records will appear here once they are marked by your teachers.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Attendance Summary -->
    @if($attendances->count() > 0)
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h6 class="mb-0">
                        <i class="fas fa-chart-pie me-2"></i>Attendance Summary
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6>Monthly Overview</h6>
                            <div class="progress mb-3" style="height: 25px;">
                                @php
                                    $totalDays = $attendances->count();
                                    $presentDays = $attendances->where('status', 'present')->count();
                                    $percentage = $totalDays > 0 ? round(($presentDays / $totalDays) * 100, 1) : 0;
                                @endphp
                                <div class="progress-bar bg-success" role="progressbar" 
                                     style="width: {{ $percentage }}%" 
                                     aria-valuenow="{{ $percentage }}" 
                                     aria-valuemin="0" 
                                     aria-valuemax="100">
                                    {{ $percentage }}%
                                </div>
                            </div>
                            <p class="text-muted small">
                                Present: {{ $presentDays }} / {{ $totalDays }} days ({{ $percentage }}%)
                            </p>
                        </div>
                        <div class="col-md-6">
                            <h6>Status Breakdown</h6>
                            <div class="row text-center">
                                <div class="col-3">
                                    <div class="border rounded p-2">
                                        <h6 class="text-success mb-1">{{ $attendances->where('status', 'present')->count() }}</h6>
                                        <small class="text-muted">Present</small>
                                    </div>
                                </div>
                                <div class="col-3">
                                    <div class="border rounded p-2">
                                        <h6 class="text-danger mb-1">{{ $attendances->where('status', 'absent')->count() }}</h6>
                                        <small class="text-muted">Absent</small>
                                    </div>
                                </div>
                                <div class="col-3">
                                    <div class="border rounded p-2">
                                        <h6 class="text-warning mb-1">{{ $attendances->where('status', 'late')->count() }}</h6>
                                        <small class="text-muted">Late</small>
                                    </div>
                                </div>
                                <div class="col-3">
                                    <div class="border rounded p-2">
                                        <h6 class="text-info mb-1">{{ $attendances->where('status', 'leave')->count() }}</h6>
                                        <small class="text-muted">Leave</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection
