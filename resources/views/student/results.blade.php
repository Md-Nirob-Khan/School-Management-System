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
        <h1 class="h3 mb-0">My Results</h1>
        <div>
            <span class="badge bg-primary fs-6">{{ $student->full_name }}</span>
        </div>
    </div>

    <!-- Welcome Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card bg-gradient-success text-white">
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
                            <h3 class="mb-2">My Academic Results</h3>
                            <p class="mb-0">View your exam results and academic performance</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Results Statistics -->
    <div class="row mb-4">
        @php
            $totalResults = $results->total();
            $totalMarks = $results->sum('marks_obtained');
            $totalMaxMarks = $results->sum('total_marks');
            $averagePercentage = $totalMaxMarks > 0 ? round(($totalMarks / $totalMaxMarks) * 100, 2) : 0;
            $highestMarks = $results->max('marks_obtained');
            $lowestMarks = $results->min('marks_obtained');
        @endphp
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="card-title">Total Results</h6>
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
            <div class="card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="card-title">Average</h6>
                            <h3 class="mb-0">{{ $averagePercentage }}%</h3>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-percentage fa-2x"></i>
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
                            <h6 class="card-title">Highest Marks</h6>
                            <h3 class="mb-0">{{ $highestMarks ?? 0 }}</h3>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-trophy fa-2x"></i>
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
                            <h6 class="card-title">Total Marks</h6>
                            <h3 class="mb-0">{{ $totalMarks }}/{{ $totalMaxMarks }}</h3>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-calculator fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Results Records -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-clipboard-list me-2"></i>Exam Results
                    </h5>
                    <div>
                        <span class="badge bg-primary">{{ $results->total() }} Total Results</span>
                    </div>
                </div>
                <div class="card-body">
                    @if($results->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Subject</th>
                                        <th>Exam</th>
                                        <th>Marks Obtained</th>
                                        <th>Max Marks</th>
                                        <th>Percentage</th>
                                        <th>Grade</th>
                                        <th>Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($results as $result)
                                    @php
                                        $percentage = $result->total_marks > 0 ? round(($result->marks_obtained / $result->total_marks) * 100, 1) : 0;
                                        $grade = $percentage >= 90 ? 'A+' : 
                                                ($percentage >= 80 ? 'A' : 
                                                ($percentage >= 70 ? 'B' : 
                                                ($percentage >= 60 ? 'C' : 
                                                ($percentage >= 50 ? 'D' : 'F'))));
                                        $gradeColor = $percentage >= 90 ? 'success' : 
                                                     ($percentage >= 80 ? 'info' : 
                                                     ($percentage >= 70 ? 'primary' : 
                                                     ($percentage >= 60 ? 'warning' : 'danger')));
                                    @endphp
                                    <tr>
                                        <td>
                                            <strong>{{ $result->subject->name ?? 'N/A' }}</strong>
                                        </td>
                                        <td>
                                            <span class="text-muted">{{ $result->exam->name ?? 'N/A' }}</span>
                                        </td>
                                        <td>
                                            <span class="fw-bold">{{ $result->marks_obtained }}</span>
                                        </td>
                                        <td>
                                            <span class="text-muted">{{ $result->total_marks }}</span>
                                        </td>
                                        <td>
                                            <span class="badge bg-{{ $gradeColor }}">
                                                {{ $percentage }}%
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge bg-{{ $gradeColor }}">
                                                {{ $grade }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="text-muted">{{ $result->created_at->format('M j, Y') }}</span>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        
                        <!-- Pagination -->
                        <div class="d-flex justify-content-center mt-4">
                            {{ $results->links() }}
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-chart-line fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">No results found</h5>
                            <p class="text-muted">Your exam results will appear here once they are entered by your teachers.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Performance Summary -->
    @if($results->count() > 0)
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h6 class="mb-0">
                        <i class="fas fa-chart-pie me-2"></i>Performance Summary
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6>Overall Performance</h6>
                            <div class="progress mb-3" style="height: 25px;">
                                <div class="progress-bar bg-success" role="progressbar" 
                                     style="width: {{ $averagePercentage }}%" 
                                     aria-valuenow="{{ $averagePercentage }}" 
                                     aria-valuemin="0" 
                                     aria-valuemax="100">
                                    {{ $averagePercentage }}%
                                </div>
                            </div>
                            <p class="text-muted small">
                                Average: {{ $averagePercentage }}% ({{ $totalMarks }}/{{ $totalMaxMarks }} marks)
                            </p>
                        </div>
                        <div class="col-md-6">
                            <h6>Grade Distribution</h6>
                            <div class="row text-center">
                                @php
                                    $gradeA = $results->filter(function($r) {
                                        $p = $r->total_marks > 0 ? round(($r->marks_obtained / $r->total_marks) * 100, 1) : 0;
                                        return $p >= 80;
                                    })->count();
                                    $gradeB = $results->filter(function($r) {
                                        $p = $r->total_marks > 0 ? round(($r->marks_obtained / $r->total_marks) * 100, 1) : 0;
                                        return $p >= 60 && $p < 80;
                                    })->count();
                                    $gradeC = $results->filter(function($r) {
                                        $p = $r->total_marks > 0 ? round(($r->marks_obtained / $r->total_marks) * 100, 1) : 0;
                                        return $p >= 50 && $p < 60;
                                    })->count();
                                    $gradeF = $results->filter(function($r) {
                                        $p = $r->total_marks > 0 ? round(($r->marks_obtained / $r->total_marks) * 100, 1) : 0;
                                        return $p < 50;
                                    })->count();
                                @endphp
                                <div class="col-3">
                                    <div class="border rounded p-2">
                                        <h6 class="text-success mb-1">{{ $gradeA }}</h6>
                                        <small class="text-muted">A Grade</small>
                                    </div>
                                </div>
                                <div class="col-3">
                                    <div class="border rounded p-2">
                                        <h6 class="text-primary mb-1">{{ $gradeB }}</h6>
                                        <small class="text-muted">B Grade</small>
                                    </div>
                                </div>
                                <div class="col-3">
                                    <div class="border rounded p-2">
                                        <h6 class="text-warning mb-1">{{ $gradeC }}</h6>
                                        <small class="text-muted">C Grade</small>
                                    </div>
                                </div>
                                <div class="col-3">
                                    <div class="border rounded p-2">
                                        <h6 class="text-danger mb-1">{{ $gradeF }}</h6>
                                        <small class="text-muted">F Grade</small>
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
