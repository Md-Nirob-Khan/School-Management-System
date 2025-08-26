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
        <h1 class="h3 mb-0">My Fees</h1>
        <div>
            <span class="badge bg-primary fs-6">{{ $student->full_name }}</span>
        </div>
    </div>

    <!-- Welcome Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card bg-gradient-warning text-white">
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
                            <h3 class="mb-2">My Fee Records</h3>
                            <p class="mb-0">View your fee details and payment history</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Fees Statistics -->
    <div class="row mb-4">
        @php
            $totalFees = $fees->total();
            $totalAmount = $fees->sum('amount');
            $totalPaid = $fees->sum('paid_amount');
            $totalPending = $totalAmount - $totalPaid;
            $paidFees = $fees->where('status', 'paid')->count();
            $unpaidFees = $fees->where('status', 'unpaid')->count();
            $partialFees = $fees->where('status', 'partial')->count();
        @endphp
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="card-title">Total Fees</h6>
                            <h3 class="mb-0">{{ $totalFees }}</h3>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-receipt fa-2x"></i>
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
                            <h6 class="card-title">Total Amount</h6>
                            <h3 class="mb-0">${{ number_format($totalAmount, 2) }}</h3>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-dollar-sign fa-2x"></i>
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
                            <h6 class="card-title">Paid Amount</h6>
                            <h3 class="mb-0">${{ number_format($totalPaid, 2) }}</h3>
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
                            <h6 class="card-title">Pending Amount</h6>
                            <h3 class="mb-0">${{ number_format($totalPending, 2) }}</h3>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-exclamation-triangle fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Fee Status Summary -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card border-success">
                <div class="card-body text-center">
                    <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                    <h4 class="text-success">{{ $paidFees }}</h4>
                    <p class="text-muted mb-0">Paid Fees</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-warning">
                <div class="card-body text-center">
                    <i class="fas fa-clock fa-3x text-warning mb-3"></i>
                    <h4 class="text-warning">{{ $partialFees }}</h4>
                    <p class="text-muted mb-0">Partial Payments</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-danger">
                <div class="card-body text-center">
                    <i class="fas fa-times-circle fa-3x text-danger mb-3"></i>
                    <h4 class="text-danger">{{ $unpaidFees }}</h4>
                    <p class="text-muted mb-0">Unpaid Fees</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Fees Records -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-clipboard-list me-2"></i>Fee Records
                    </h5>
                    <div>
                        <span class="badge bg-primary">{{ $fees->total() }} Total Records</span>
                    </div>
                </div>
                <div class="card-body">
                    @if($fees->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Fee Type</th>
                                        <th>Amount</th>
                                        <th>Due Date</th>
                                        <th>Status</th>
                                        <th>Paid Amount</th>
                                        <th>Paid Date</th>
                                        <th>Remarks</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($fees as $fee)
                                    <tr>
                                        <td>
                                            <strong>{{ ucfirst($fee->fee_type) }}</strong>
                                        </td>
                                        <td>
                                            <span class="fw-bold">${{ number_format($fee->amount, 2) }}</span>
                                        </td>
                                        <td>
                                            <span class="text-muted">{{ $fee->due_date->format('M j, Y') }}</span>
                                            @if($fee->due_date->isPast() && $fee->status !== 'paid')
                                                <span class="badge bg-danger ms-1">Overdue</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($fee->status === 'paid')
                                                <span class="badge bg-success">
                                                    <i class="fas fa-check me-1"></i>Paid
                                                </span>
                                            @elseif($fee->status === 'partial')
                                                <span class="badge bg-warning">
                                                    <i class="fas fa-clock me-1"></i>Partial
                                                </span>
                                            @else
                                                <span class="badge bg-danger">
                                                    <i class="fas fa-times me-1"></i>Unpaid
                                                </span>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="text-muted">${{ number_format($fee->paid_amount, 2) }}</span>
                                        </td>
                                        <td>
                                            @if($fee->paid_date)
                                                <span class="text-muted">{{ $fee->paid_date->format('M j, Y') }}</span>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($fee->remarks)
                                                <span class="text-muted">{{ Str::limit($fee->remarks, 30) }}</span>
                                            @else
                                                <span class="text-muted">No remarks</span>
                                            @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        
                        <!-- Pagination -->
                        <div class="d-flex justify-content-center mt-4">
                            {{ $fees->links() }}
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-receipt fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">No fee records found</h5>
                            <p class="text-muted">Your fee records will appear here once they are added by the administration.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Payment Summary -->
    @if($fees->count() > 0)
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h6 class="mb-0">
                        <i class="fas fa-chart-pie me-2"></i>Payment Summary
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6>Payment Progress</h6>
                            <div class="progress mb-3" style="height: 25px;">
                                @php
                                    $paymentPercentage = $totalAmount > 0 ? round(($totalPaid / $totalAmount) * 100, 1) : 0;
                                @endphp
                                <div class="progress-bar bg-success" role="progressbar" 
                                     style="width: {{ $paymentPercentage }}%" 
                                     aria-valuenow="{{ $paymentPercentage }}" 
                                     aria-valuemin="0" 
                                     aria-valuemax="100">
                                    {{ $paymentPercentage }}%
                                </div>
                            </div>
                            <p class="text-muted small">
                                Paid: ${{ number_format($totalPaid, 2) }} / ${{ number_format($totalAmount, 2) }} ({{ $paymentPercentage }}%)
                            </p>
                        </div>
                        <div class="col-md-6">
                            <h6>Fee Status Breakdown</h6>
                            <div class="row text-center">
                                <div class="col-4">
                                    <div class="border rounded p-2">
                                        <h6 class="text-success mb-1">{{ $paidFees }}</h6>
                                        <small class="text-muted">Paid</small>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="border rounded p-2">
                                        <h6 class="text-warning mb-1">{{ $partialFees }}</h6>
                                        <small class="text-muted">Partial</small>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="border rounded p-2">
                                        <h6 class="text-danger mb-1">{{ $unpaidFees }}</h6>
                                        <small class="text-muted">Unpaid</small>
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
