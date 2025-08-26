@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Edit Class</h1>
        <a href="{{ route('admin.classes.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Back to Classes
        </a>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Edit Class Information</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.classes.update', $class->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-3">
                            <label for="name" class="form-label">Class Name *</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                   id="name" name="name" value="{{ old('name', $class->name) }}" 
                                   placeholder="e.g., Class 1, Class 2, etc." required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                      id="description" name="description" rows="3" 
                                      placeholder="Brief description of the class...">{{ old('description', $class->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="subjects" class="form-label">Subjects for this Class</label>
                            <select class="form-select @error('subjects') is-invalid @enderror" id="subjects" name="subjects[]" multiple>
                                @foreach($subjects as $subject)
                                    <option value="{{ $subject->id }}" 
                                            {{ in_array($subject->id, old('subjects', $class->subjects->pluck('id')->toArray())) ? 'selected' : '' }}>
                                        {{ $subject->name }} ({{ $subject->code }})
                                    </option>
                                @endforeach
                            </select>
                            <div class="form-text">Hold Ctrl (or Cmd on Mac) to select multiple subjects. You can assign subjects later.</div>
                            @error('subjects')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="is_active" name="is_active" 
                                       {{ old('is_active', $class->is_active) ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_active">
                                    Active Class
                                </label>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end">
                            <a href="{{ route('admin.classes.index') }}" class="btn btn-secondary me-2">Cancel</a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Update Class
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Current Information</h5>
                </div>
                <div class="card-body">
                    <p><strong>Class ID:</strong> {{ $class->id }}</p>
                    <p><strong>Current Status:</strong> 
                        @if($class->is_active)
                            <span class="badge bg-success">Active</span>
                        @else
                            <span class="badge bg-danger">Inactive</span>
                        @endif
                    </p>
                    <p><strong>Created:</strong> {{ $class->created_at->format('M j, Y') }}</p>
                    <p><strong>Last Updated:</strong> {{ $class->updated_at->format('M j, Y') }}</p>
                    
                    <hr>
                    
                    <div class="alert alert-info">
                        <h6><i class="fas fa-info-circle me-2"></i>Update Notes</h6>
                        <ul class="mb-0">
                            <li>Class name must be unique</li>
                            <li>Subject assignment is optional</li>
                            <li>Uncheck "Active Class" to deactivate</li>
                            <li>Changes will affect all related data</li>
                        </ul>
                    </div>

                    <div class="alert alert-warning">
                        <h6><i class="fas fa-exclamation-triangle me-2"></i>Current Subjects</h6>
                        <p class="mb-2">Currently assigned subjects:</p>
                        @if($class->subjects->count() > 0)
                            @foreach($class->subjects as $subject)
                                <span class="badge bg-info me-1">{{ $subject->name }}</span>
                            @endforeach
                        @else
                            <span class="text-muted">No subjects assigned</span>
                        @endif
                    </div>

                    <div class="alert alert-success">
                        <h6><i class="fas fa-check-circle me-2"></i>Class Statistics</h6>
                        <ul class="mb-0">
                            <li><strong>{{ $class->sections->count() }}</strong> sections</li>
                            <li><strong>{{ $class->students->count() }}</strong> students</li>
                            <li><strong>{{ $class->subjects->count() }}</strong> subjects</li>
                            <li><strong>{{ $class->timetables->count() }}</strong> timetables</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
