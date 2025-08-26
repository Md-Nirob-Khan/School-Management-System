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
        <h1 class="h3 mb-0">Results Management</h1>
        <div>
            <a href="{{ route('teacher.results.create') }}" class="btn btn-success me-2">
                <i class="fas fa-plus me-2"></i>Add New Result
            </a>
            <span class="badge bg-primary fs-6">{{ $teacher->full_name }}</span>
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
                                     style="width: 80px; height: 80px; object-fit: cover;">
                            @else
                                <div class="bg-white bg-opacity-25 rounded-circle d-flex align-items-center justify-content-center mx-auto" 
                                     style="width: 80px; height: 80px;">
                                    <i class="fas fa-chalkboard-teacher fa-2x"></i>
                                </div>
                            @endif
                        </div>
                        <div class="col-md-10">
                            <h3 class="mb-2">Manage Student Results</h3>
                            <p class="mb-0">Enter and view exam results for your students | {{ $subjects->count() }} Subjects | {{ $classes->count() }} Classes</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Results List -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-chart-line me-2"></i>Results Entered
                    </h5>
                </div>
                <div class="card-body">
                    @if($results->count() > 0)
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
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($results as $result)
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
                                        <td>
                                            <a href="{{ route('teacher.results.edit', $result->id) }}" class="btn btn-sm btn-outline-primary me-1">
                                                <i class="fas fa-edit"></i> Edit
                                            </a>
                                            <form method="POST" action="{{ route('teacher.results.destroy', $result->id) }}" 
                                                  class="d-inline" onsubmit="return confirm('Are you sure you want to delete this result?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                                    <i class="fas fa-trash"></i> Delete
                                                </button>
                                            </form>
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
                            <h5 class="text-muted">No results entered yet</h5>
                            <p class="text-muted">Start entering exam results to see them here.</p>
                            <a href="{{ route('teacher.results.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus me-2"></i>Add New Result
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
