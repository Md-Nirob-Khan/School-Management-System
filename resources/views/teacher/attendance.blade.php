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

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>Please fix the following errors:
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Attendance Management</h1>
        <div>
            <span class="badge bg-primary fs-6">{{ $teacher->full_name }}</span>
        </div>
    </div>

    <!-- Welcome Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card bg-gradient-primary text-white">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-2 text-center">
                            @if($teacher->photo)
                                <img src="{{ Storage::url($teacher->photo) }}" 
                                     alt="{{ $teacher->full_name }}" 
                                     class="img-fluid rounded-circle" 
                                     style="width: 80px; height: 80px; object-fit: cover;">
                            @else
                                <div class="bg-white bg-opacity-25 rounded-circle d-flex align-items-center justify-content-center mx-auto" 
                                     style="width: 80px; height: 80px;">
                                    <i class="fas fa-chalkboard-teacher fa-2x"></i>
                                </div>
                            @endif
                        </div>
                        <div class="col-md-10">
                            <h3 class="mb-2">Manage Student Attendance</h3>
                            <p class="mb-0">Mark and view attendance for your classes | {{ $classes->count() }} Classes | {{ $students->count() }} Students</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Class Selection -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-filter me-2"></i>Select Class & Date
                    </h5>
                </div>
                <div class="card-body">
                    <form method="GET" action="{{ route('teacher.attendance') }}" class="row g-3">
                        <div class="col-md-4">
                            <label for="class_id" class="form-label">Select Class</label>
                            <select class="form-select" id="class_id" name="class_id">
                                <option value="">All Classes</option>
                                @foreach($classes as $class)
                                    <option value="{{ $class->id }}" {{ request('class_id') == $class->id ? 'selected' : '' }}>
                                        {{ $class->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label for="date" class="form-label">Select Date</label>
                            <input type="date" class="form-control" id="date" name="date" 
                                   value="{{ request('date', date('Y-m-d')) }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">&nbsp;</label>
                            <div>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-search me-2"></i>Filter
                                </button>
                                <a href="{{ route('teacher.attendance') }}" class="btn btn-outline-secondary">
                                    <i class="fas fa-refresh me-2"></i>Reset
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Attendance Form -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-clipboard-list me-2"></i>Mark Attendance
                    </h5>
                </div>
                <div class="card-body">
                    @if($students->count() > 0)
                        <form method="POST" action="{{ route('teacher.attendance.store') }}" id="attendanceForm">
                            @csrf
                            <input type="hidden" name="date" value="{{ request('date', date('Y-m-d')) }}">
                            @if(request('class_id'))
                                <input type="hidden" name="class_id" value="{{ request('class_id') }}">
                            @endif
                            
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>Student</th>
                                            <th>Class</th>
                                            <th>Section</th>
                                            <th>Status</th>
                                            <th>Remarks</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($students as $student)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    @if($student->photo)
                                                        <img src="{{ Storage::url($student->photo) }}" 
                                                             alt="{{ $student->full_name }}" 
                                                             class="rounded-circle me-2" 
                                                             style="width: 40px; height: 40px; object-fit: cover;">
                                                    @else
                                                        <div class="bg-secondary rounded-circle d-flex align-items-center justify-content-center me-2" 
                                                             style="width: 40px; height: 40px;">
                                                            <i class="fas fa-user text-white"></i>
                                                        </div>
                                                    @endif
                                                    <div>
                                                        <strong>{{ $student->full_name }}</strong>
                                                        <br>
                                                        <small class="text-muted">{{ $student->student_id }}</small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="badge bg-primary">{{ $student->schoolClass->name }}</span>
                                            </td>
                                            <td>
                                                <span class="badge bg-info">{{ $student->section->name }}</span>
                                            </td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    <input type="radio" class="btn-check" name="attendance[{{ $student->id }}]" 
                                                           id="present_{{ $student->id }}" value="present" 
                                                           {{ $student->getAttendanceStatus(request('date', date('Y-m-d'))) == 'present' ? 'checked' : '' }}>
                                                    <label class="btn btn-outline-success btn-sm" for="present_{{ $student->id }}">
                                                        <i class="fas fa-check"></i> Present
                                                    </label>
                                                    
                                                    <input type="radio" class="btn-check" name="attendance[{{ $student->id }}]" 
                                                           id="absent_{{ $student->id }}" value="absent"
                                                           {{ $student->getAttendanceStatus(request('date', date('Y-m-d'))) == 'absent' ? 'checked' : '' }}>
                                                    <label class="btn btn-outline-danger btn-sm" for="absent_{{ $student->id }}">
                                                        <i class="fas fa-times"></i> Absent
                                                    </label>
                                                    
                                                    <input type="radio" class="btn-check" name="attendance[{{ $student->id }}]" 
                                                           id="late_{{ $student->id }}" value="late"
                                                           {{ $student->getAttendanceStatus(request('date', date('Y-m-d'))) == 'late' ? 'checked' : '' }}>
                                                    <label class="btn btn-outline-warning btn-sm" for="late_{{ $student->id }}">
                                                        <i class="fas fa-clock"></i> Late
                                                    </label>
                                                    
                                                    <input type="radio" class="btn-check" name="attendance[{{ $student->id }}]" 
                                                           id="leave_{{ $student->id }}" value="leave"
                                                           {{ $student->getAttendanceStatus(request('date', date('Y-m-d'))) == 'leave' ? 'checked' : '' }}>
                                                    <label class="btn btn-outline-info btn-sm" for="leave_{{ $student->id }}">
                                                        <i class="fas fa-calendar"></i> Leave
                                                    </label>
                                                </div>
                                            </td>
                                            <td>
                                                <input type="text" class="form-control form-control-sm" 
                                                       name="remarks[{{ $student->id }}]" 
                                                       placeholder="Optional remarks"
                                                       value="{{ $student->getAttendanceRemarks(request('date', date('Y-m-d'))) }}">
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            
                            <div class="text-end mt-3">
                                <button type="submit" class="btn btn-success btn-lg">
                                    <i class="fas fa-save me-2"></i>Save Attendance
                                </button>
                            </div>
                        </form>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-users fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">No students found</h5>
                            <p class="text-muted">There are no students assigned to your classes.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Attendance Records -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-history me-2"></i>Recent Attendance Records
                    </h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Student</th>
                                    <th>Class</th>
                                    <th>Status</th>
                                    <th>Remarks</th>
                                    <th>Marked By</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentAttendance ?? [] as $attendance)
                                <tr>
                                    <td>{{ $attendance->date->format('M j, Y') }}</td>
                                    <td>{{ $attendance->student->full_name }}</td>
                                    <td>{{ $attendance->schoolClass->name }}</td>
                                    <td>
                                        @if($attendance->status === 'present')
                                            <span class="badge bg-success">Present</span>
                                        @elseif($attendance->status === 'absent')
                                            <span class="badge bg-danger">Absent</span>
                                        @elseif($attendance->status === 'late')
                                            <span class="badge bg-warning">Late</span>
                                        @else
                                            <span class="badge bg-info">Leave</span>
                                        @endif
                                    </td>
                                    <td>{{ $attendance->remarks ?? 'N/A' }}</td>
                                    <td>{{ $attendance->markedBy->name ?? 'N/A' }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4">
                                        <i class="fas fa-clipboard-list fa-2x text-muted mb-2"></i>
                                        <p class="text-muted">No recent attendance records found.</p>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.btn-check:checked + .btn-outline-success {
    background-color: #198754;
    border-color: #198754;
    color: white;
}

.btn-check:checked + .btn-outline-danger {
    background-color: #dc3545;
    border-color: #dc3545;
    color: white;
}

.btn-check:checked + .btn-outline-warning {
    background-color: #ffc107;
    border-color: #ffc107;
    color: black;
}

.btn-check:checked + .btn-outline-info {
    background-color: #0dcaf0;
    border-color: #0dcaf0;
    color: white;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('attendanceForm');
    if (form) {
        form.addEventListener('submit', function(e) {
            console.log('Form submitted');
            
            // Check if at least one attendance status is selected
            const attendanceInputs = document.querySelectorAll('input[name^="attendance["]');
            let hasSelection = false;
            
            attendanceInputs.forEach(input => {
                if (input.checked) {
                    hasSelection = true;
                }
            });
            
            if (!hasSelection) {
                e.preventDefault();
                alert('Please select attendance status for at least one student.');
                return false;
            }
            
            // Show loading state
            const submitBtn = form.querySelector('button[type="submit"]');
            if (submitBtn) {
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Saving...';
                submitBtn.disabled = true;
            }
        });
    }
});
</script>
@endsection
