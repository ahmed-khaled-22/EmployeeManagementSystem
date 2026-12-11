@extends('layouts.dashboard')

@section('page-title', 'Department Details')

@section('content')

<section class="no-padding-top no-padding-bottom">
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
            <h5 class="text-light bg-dark p-3">Department Details: {{ $department->name }}</h5>
            <div class="mb-3">
                <a class="btn btn-info" href="{{ route('departments.edit', $department->id) }}">
                    <i class="fa fa-edit"></i>Edit Department
                </a>
                <a class="btn btn-warning ml-2" href="{{ route('departments.index') }}">Back To Departments</a>
            </div>
        </div>
        <div class="row mb-4">
            <div class="col-md-4 mb-3">
                <div class="card bg-dark text-white">
                    <div class="card-body">
                        <h6>Department Name</h6>
                        <h5>{{ $department->name }}</h5>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card bg-dark text-white">
                    <div class="card-body">
                        <h6>Company</h6>
                        <h5>{{ $department->company->name }}</h5>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card bg-dark text-white">
                    <div class="card-body">
                        <h6>Number Of Employees</h6>
                        <h3>{{ $department->employees_count }}</h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-header bg-dark text-white">
                <h5 class="mb-0">Department Employe</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-dark table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Employee Name</th>
                                <th>Email</th>
                                <th>Mobile</th>
                                <th>Designation</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($employees as $employee)
                                <tr>
                                    <td>{{ $employee->id }}</td>
                                    <td>{{ $employee->name }}</td>
                                    <td>{{ $employee->email }}</td>
                                    <td>{{ $employee->mobile }}</td>
                                    <td>{{ $employee->designation }}</td>
                                    <td>{{ $employee->status }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4">
                                        <h5>No Employees Found</h5>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="d-flex justify-content-center">{{ $employees->links() }}</div>
            </div>
        </div>
    </div>
</section>

@endsection