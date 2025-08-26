@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Add New Result</h1>
        <div>
            <a href="{{ route('teacher.results') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-2"></i>Back to Results
            </a>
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
                            <h3 class="mb-2">Enter Student Result</h3>
                            <p class="mb-0">Add exam results for your students | {{ $subjects->count() }} Subjects | {{ $students->count() }} Students</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Result Form -->
    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-plus me-2"></i>Result Information
                    </h5>
                </div>
                <div class="card-body">
                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('teacher.results.store') }}" id="resultForm">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="student_id" class="form-label">
                                        <i class="fas fa-user-graduate me-2"></i>Student
                                    </label>
                                    <select class="form-select @error('student_id') is-invalid @enderror" 
                                            id="student_id" name="student_id" required>
                                        <option value="">Select Student</option>
                                        @foreach($students as $student)
                                            <option value="{{ $student->id }}" {{ old('student_id') == $student->id ? 'selected' : '' }}>
                                                {{ $student->full_name }} ({{ $student->student_id }}) - {{ $student->schoolClass->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('student_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="subject_id" class="form-label">
                                        <i class="fas fa-book me-2"></i>Subject
                                    </label>
                                    <select class="form-select @error('subject_id') is-invalid @enderror" 
                                            id="subject_id" name="subject_id" required>
                                        <option value="">Select Subject</option>
                                        @foreach($subjects as $subject)
                                            <option value="{{ $subject->id }}" {{ old('subject_id') == $subject->id ? 'selected' : '' }}>
                                                {{ $subject->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('subject_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="exam_id" class="form-label">
                                        <i class="fas fa-file-alt me-2"></i>Exam
                                    </label>
                                    <select class="form-select @error('exam_id') is-invalid @enderror" 
                                            id="exam_id" name="exam_id" required>
                                        <option value="">Select Exam</option>
                                        @foreach($exams as $exam)
                                            <option value="{{ $exam->id }}" {{ old('exam_id') == $exam->id ? 'selected' : '' }}>
                                                {{ $exam->name }} ({{ $exam->start_date->format('M j, Y') }} - {{ $exam->end_date->format('M j, Y') }})
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('exam_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="total_marks" class="form-label">
                                        <i class="fas fa-star me-2"></i>Total Marks
                                    </label>
                                    <input type="number" class="form-control @error('total_marks') is-invalid @enderror" 
                                           id="total_marks" name="total_marks" 
                                           value="{{ old('total_marks') }}" 
                                           min="1" step="0.01" required>
                                    @error('total_marks')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="marks_obtained" class="form-label">
                                        <i class="fas fa-trophy me-2"></i>Marks Obtained
                                    </label>
                                    <input type="number" class="form-control @error('marks_obtained') is-invalid @enderror" 
                                           id="marks_obtained" name="marks_obtained" 
                                           value="{{ old('marks_obtained') }}" 
                                           min="0" step="0.01" required>
                                    @error('marks_obtained')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="remarks" class="form-label">
                                        <i class="fas fa-comment me-2"></i>Remarks (Optional)
                                    </label>
                                    <input type="text" class="form-control @error('remarks') is-invalid @enderror" 
                                           id="remarks" name="remarks" 
                                           value="{{ old('remarks') }}" 
                                           placeholder="Any additional comments">
                                    @error('remarks')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Grade Preview -->
                        <div class="row">
                            <div class="col-12">
                                <div class="alert alert-info">
                                    <h6 class="mb-2">
                                        <i class="fas fa-calculator me-2"></i>Grade Preview
                                    </h6>
                                    <div id="gradePreview">
                                        <p class="mb-1">Enter marks to see calculated grade</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="text-end">
                            <button type="submit" class="btn btn-success btn-lg">
                                <i class="fas fa-save me-2"></i>Save Result
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-info-circle me-2"></i>Grade Scale
                    </h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Grade</th>
                                    <th>Percentage</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr><td><span class="badge bg-success">A+</span></td><td>90% - 100%</td></tr>
                                <tr><td><span class="badge bg-success">A</span></td><td>80% - 89%</td></tr>
                                <tr><td><span class="badge bg-primary">B+</span></td><td>70% - 79%</td></tr>
                                <tr><td><span class="badge bg-primary">B</span></td><td>60% - 69%</td></tr>
                                <tr><td><span class="badge bg-warning">C+</span></td><td>50% - 59%</td></tr>
                                <tr><td><span class="badge bg-warning">C</span></td><td>40% - 49%</td></tr>
                                <tr><td><span class="badge bg-info">D</span></td><td>33% - 39%</td></tr>
                                <tr><td><span class="badge bg-danger">F</span></td><td>Below 33%</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const marksObtained = document.getElementById('marks_obtained');
    const totalMarks = document.getElementById('total_marks');
    const gradePreview = document.getElementById('gradePreview');
    
    function calculateGrade() {
        const obtained = parseFloat(marksObtained.value) || 0;
        const total = parseFloat(totalMarks.value) || 1;
        
        if (obtained > 0 && total > 0) {
            const percentage = (obtained / total) * 100;
            let grade = '';
            let badgeClass = '';
            
            if (percentage >= 90) { grade = 'A+'; badgeClass = 'bg-success'; }
            else if (percentage >= 80) { grade = 'A'; badgeClass = 'bg-success'; }
            else if (percentage >= 70) { grade = 'B+'; badgeClass = 'bg-primary'; }
            else if (percentage >= 60) { grade = 'B'; badgeClass = 'bg-primary'; }
            else if (percentage >= 50) { grade = 'C+'; badgeClass = 'bg-warning'; }
            else if (percentage >= 40) { grade = 'C'; badgeClass = 'bg-warning'; }
            else if (percentage >= 33) { grade = 'D'; badgeClass = 'bg-info'; }
            else { grade = 'F'; badgeClass = 'bg-danger'; }
            
            gradePreview.innerHTML = `
                <div class="row">
                    <div class="col-md-4">
                        <strong>Percentage:</strong> ${percentage.toFixed(2)}%
                    </div>
                    <div class="col-md-4">
                        <strong>Grade:</strong> <span class="badge ${badgeClass}">${grade}</span>
                    </div>
                    <div class="col-md-4">
                        <strong>Status:</strong> ${percentage >= 33 ? '<span class="text-success">Pass</span>' : '<span class="text-danger">Fail</span>'}
                    </div>
                </div>
            `;
        } else {
            gradePreview.innerHTML = '<p class="mb-1">Enter marks to see calculated grade</p>';
        }
    }
    
    marksObtained.addEventListener('input', calculateGrade);
    totalMarks.addEventListener('input', calculateGrade);
    
    // Form validation
    const form = document.getElementById('resultForm');
    form.addEventListener('submit', function(e) {
        const obtained = parseFloat(marksObtained.value) || 0;
        const total = parseFloat(totalMarks.value) || 0;
        
        if (obtained > total) {
            e.preventDefault();
            alert('Marks obtained cannot be greater than total marks.');
            return false;
        }
    });
});
</script>
@endsection
