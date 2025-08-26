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
        <h1 class="h3 mb-0">My Timetable</h1>
        <div>
            <span class="badge bg-primary fs-6">{{ $teacher->full_name }}</span>
        </div>
    </div>

    <!-- Welcome Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card bg-gradient-info text-white">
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
                            <h3 class="mb-2">My Class Schedule</h3>
                            <p class="mb-0">View your weekly timetable and class schedule</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Timetable Statistics -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="card-title">Total Classes</h6>
                            <h3 class="mb-0">{{ $timetables->flatten()->count() }}</h3>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-chalkboard-teacher fa-2x"></i>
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
                            <h6 class="card-title">Days with Classes</h6>
                            <h3 class="mb-0">{{ $timetables->count() }}</h3>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-calendar-day fa-2x"></i>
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
                            <h6 class="card-title">Subjects Taught</h6>
                            <h3 class="mb-0">{{ $timetables->flatten()->pluck('subject_id')->unique()->count() }}</h3>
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
                            <h6 class="card-title">Classes Taught</h6>
                            <h3 class="mb-0">{{ $timetables->flatten()->pluck('class_id')->unique()->count() }}</h3>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-users fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Timetable -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-calendar-alt me-2"></i>Weekly Timetable
                    </h5>
                    <div>
                        <span class="badge bg-primary">{{ $timetables->flatten()->count() }} Total Classes</span>
                    </div>
                </div>
                <div class="card-body">
                    @if($timetables->count() > 0)
                        <div class="row">
                            @foreach(['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday'] as $day)
                                <div class="col-md-6 col-lg-4 mb-4">
                                    <div class="card h-100">
                                        <div class="card-header bg-light">
                                            <h6 class="mb-0 text-primary">
                                                <i class="fas fa-calendar-day me-2"></i>{{ ucfirst($day) }}
                                            </h6>
                                        </div>
                                        <div class="card-body">
                                            @if(isset($timetables[$day]) && $timetables[$day]->count() > 0)
                                                @foreach($timetables[$day] as $timetable)
                                                    <div class="border-bottom pb-2 mb-2">
                                                        <div class="d-flex justify-content-between align-items-start mb-1">
                                                            <span class="badge bg-primary">{{ $timetable->time_slot }}</span>
                                                            <span class="badge {{ $timetable->is_active ? 'bg-success' : 'bg-secondary' }}">
                                                                {{ $timetable->is_active ? 'Active' : 'Inactive' }}
                                                            </span>
                                                        </div>
                                                        <div class="mb-1">
                                                            <strong>{{ $timetable->subject->name }}</strong>
                                                        </div>
                                                        <div class="text-muted small">
                                                            <i class="fas fa-users me-1"></i>{{ $timetable->schoolClass->name }}
                                                            @if($timetable->section)
                                                                - {{ $timetable->section->name }}
                                                            @endif
                                                        </div>
                                                        @if($timetable->room)
                                                            <div class="text-muted small">
                                                                <i class="fas fa-door-open me-1"></i>{{ $timetable->room }}
                                                            </div>
                                                        @endif
                                                    </div>
                                                @endforeach
                                            @else
                                                <div class="text-center text-muted py-3">
                                                    <i class="fas fa-calendar-times fa-2x mb-2"></i>
                                                    <p class="mb-0">No classes scheduled</p>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-calendar-alt fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">No timetable found</h5>
                            <p class="text-muted">Your class schedule will appear here once it's set up.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
