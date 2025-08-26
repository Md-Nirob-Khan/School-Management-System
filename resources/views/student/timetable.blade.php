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
            <span class="badge bg-primary fs-6">{{ $student->full_name }}</span>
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
                                     style="width: 80px; height: 80px; object-fit: cover;">
                            @else
                                <div class="bg-white bg-opacity-25 rounded-circle d-flex align-items-center justify-content-center mx-auto" 
                                     style="width: 80px; height: 80px;">
                                    <i class="fas fa-user-graduate fa-2x"></i>
                                </div>
                            @endif
                        </div>
                        <div class="col-md-10">
                            <h3 class="mb-2">My Class Schedule</h3>
                            <p class="mb-0">View your daily class timetable and schedule</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Class Information -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="card-title">Class</h6>
                            <h3 class="mb-0">{{ $student->schoolClass->name ?? 'N/A' }}</h3>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-graduation-cap fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="card-title">Section</h6>
                            <h3 class="mb-0">{{ $student->section->name ?? 'N/A' }}</h3>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-users fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="card-title">Total Subjects</h6>
                            <h3 class="mb-0">{{ $timetables->flatten()->unique('subject_id')->count() }}</h3>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-book fa-2x"></i>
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
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover">
                                <thead class="table-dark">
                                    <tr>
                                        <th style="width: 120px;">Time</th>
                                        <th>Monday</th>
                                        <th>Tuesday</th>
                                        <th>Wednesday</th>
                                        <th>Thursday</th>
                                        <th>Friday</th>
                                        <th>Saturday</th>
                                        <th>Sunday</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $days = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'];
                                        $timeSlots = [
                                            '08:00:00' => '08:00 - 09:00',
                                            '09:00:00' => '09:00 - 10:00',
                                            '10:00:00' => '10:00 - 11:00',
                                            '11:00:00' => '11:00 - 12:00',
                                            '12:00:00' => '12:00 - 13:00',
                                            '13:00:00' => '13:00 - 14:00',
                                            '14:00:00' => '14:00 - 15:00',
                                            '15:00:00' => '15:00 - 16:00',
                                        ];
                                    @endphp
                                    
                                    @foreach($timeSlots as $startTime => $timeSlot)
                                    <tr>
                                        <td class="table-secondary fw-bold">
                                            {{ $timeSlot }}
                                        </td>
                                        @foreach($days as $day)
                                            @php
                                                $dayTimetables = $timetables->get($day, collect());
                                                $currentSlot = $dayTimetables->where('start_time', $startTime)->first();
                                            @endphp
                                            <td class="text-center">
                                                @if($currentSlot)
                                                    <div class="p-2 border rounded bg-light">
                                                        <div class="fw-bold text-primary">
                                                            {{ $currentSlot->subject->name ?? 'N/A' }}
                                                        </div>
                                                        <div class="small text-muted">
                                                            {{ $currentSlot->teacher->full_name ?? 'N/A' }}
                                                        </div>
                                                        <div class="small text-muted">
                                                            Room: {{ $currentSlot->room ?? 'N/A' }}
                                                        </div>
                                                    </div>
                                                @else
                                                    <div class="p-2 text-muted">
                                                        <i class="fas fa-minus"></i>
                                                    </div>
                                                @endif
                                            </td>
                                        @endforeach
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-calendar-alt fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">No timetable found</h5>
                            <p class="text-muted">Your class timetable will appear here once it is set by the administration.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Today's Schedule -->
    @if($timetables->count() > 0)
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h6 class="mb-0">
                        <i class="fas fa-clock me-2"></i>Today's Schedule
                    </h6>
                </div>
                <div class="card-body">
                    @php
                        $today = strtolower(now()->format('l'));
                        $todayTimetables = $timetables->get($today, collect())->sortBy('start_time');
                    @endphp
                    
                    @if($todayTimetables->count() > 0)
                        <div class="row">
                            @foreach($todayTimetables as $timetable)
                            <div class="col-md-6 col-lg-4 mb-3">
                                <div class="card border-primary h-100">
                                    <div class="card-header bg-primary text-white">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <span class="fw-bold">{{ $timetable->subject->name ?? 'N/A' }}</span>
                                            <span class="badge bg-light text-dark">{{ $timetable->timeSlot }}</span>
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-6">
                                                <small class="text-muted">Teacher:</small>
                                                <div class="fw-bold">{{ $timetable->teacher->full_name ?? 'N/A' }}</div>
                                            </div>
                                            <div class="col-6">
                                                <small class="text-muted">Room:</small>
                                                <div class="fw-bold">{{ $timetable->room ?? 'N/A' }}</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-3">
                            <i class="fas fa-calendar-day fa-2x text-muted mb-2"></i>
                            <p class="text-muted mb-0">No classes scheduled for today.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Subject Summary -->
    @if($timetables->count() > 0)
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h6 class="mb-0">
                        <i class="fas fa-chart-pie me-2"></i>Subject Summary
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        @php
                            $subjects = $timetables->flatten()->groupBy('subject_id');
                        @endphp
                        @foreach($subjects as $subjectId => $subjectTimetables)
                            @php
                                $subject = $subjectTimetables->first()->subject;
                                $teacher = $subjectTimetables->first()->teacher;
                                $totalClasses = $subjectTimetables->count();
                            @endphp
                            <div class="col-md-6 col-lg-4 mb-3">
                                <div class="card border-info">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <div>
                                                <h6 class="card-title text-info">{{ $subject->name ?? 'N/A' }}</h6>
                                                <p class="card-text small text-muted mb-1">
                                                    Teacher: {{ $teacher->full_name ?? 'N/A' }}
                                                </p>
                                                <p class="card-text small text-muted mb-0">
                                                    Classes: {{ $totalClasses }} per week
                                                </p>
                                            </div>
                                            <div class="text-end">
                                                <span class="badge bg-info">{{ $totalClasses }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection
