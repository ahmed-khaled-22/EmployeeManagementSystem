@extends('layouts.dashboard')

@section('page-title', 'Employee Details')

@section('content')

<section class="no-padding-top no-padding-bottom">
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
            <h5 class="text-light bg-dark p-3">Employee Details: {{ $employee->name }}</h5>
            <div class="mb-3">
                <a href="{{ route('employees.edit', $employee->id) }}" class="btn btn-info"><i class="fa fa-edit"></i>Edit Employee</a>
                <a href="{{ route('employees.index') }}" class="btn btn-warning ml-2">Back To Employees</a>
            </div>
        </div>
        {{-- Employee Information --}}
        <div class="card bg-dark text-white mb-4">
            <div class="card-header">
                <h5 class="mb-0">Personal Information</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <h6>Employee Name</h6>
                        <p>{{ $employee->name }}</p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <h6>Email Address</h6>
                        <p>{{ $employee->email }}</p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <h6>Mobile Number</h6>
                        <p>{{ $employee->mobile ?? '-' }}</p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <h6>Address</h6>
                        <p>{{ $employee->address ?? '-' }}</p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <h6>Designation</h6>
                        <p>{{ $employee->designation }}</p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <h6>Status</h6>
                        @if ($employee->status == 'hired')
                            <span class="badge badge-success">Hired</span>
                        @elseif ($employee->status == 'rejected')
                            <span class="badge badge-danger">Rejected</span>
                        @else
                            <span class="badge badge-warning">Pending</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        <div class="card bg-dark text-white mb-4">
            <div class="card-header">
                <h5 class="mb-0">Work Information</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <h6>Company</h6>
                        <p>{{ $employee->company->name }}</p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <h6>Department</h6>
                        <p>{{ $employee->department->name }}</p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <h6>Hired On</h6>
                        <p>
                            @if ($employee->status == 'hired' && $employee->hired_on)
                                {{ \Carbon\Carbon::parse($employee->hired_on)->format('d M Y') }}
                            @else
                                -
                            @endif
                        </p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <h6>Days Employed</h6>
                        <p>
                            @if ($employee->status == 'hired' && $employee->hired_on)
                                {{ \Carbon\Carbon::parse($employee->hired_on)->diffInDays(now()) }}
                                Days
                            @else
                                -
                            @endif
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection