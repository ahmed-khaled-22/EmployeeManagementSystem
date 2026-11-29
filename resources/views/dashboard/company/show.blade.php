
@extends('layouts.dashboard')
@section('page-title', 'Company Details')

@section('content')

<section class="no-padding-top no-padding-bottom">
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="text-light bg-dark p-3">
                Company Details: {{ $company->name }}
            </h5>
            <div>
                <a class="btn btn-info"
                   href="{{ route('companies.edit', $company->id) }}">
                    Edit Company
                </a>
                <a class="btn btn-warning ml-2"
                   href="{{ route('companies.index') }}">
                    Back To Companies
                </a>
            </div>
        </div>
        <div class="row mb-4">
            <div class="col-md-4 mb-3">
                <div class="card bg-dark text-white">
                    <div class="card-body">
                        <h6>Number Of Departments</h6>
                        <h3>{{ $company->departments_count }}</h3>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card bg-dark text-white">
                    <div class="card-body">
                        <h6>Number Of Employees</h6>
                        <h3>{{ $company->employees_count }}</h3>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card bg-dark text-white">
                    <div class="card-body">
                        <h6>Created At</h6>
                        <h5>{{ $company->created_at->format('d M Y') }}</h5>
                    </div>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-header bg-dark text-white">
                <h5 class="mb-0">Company Departments</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-dark table-hover">
                        <thead>
                            <tr>
                                <th>Name Of Department</th>
                                <th>Number Of Employees</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($departments as $department)
                                <tr>
                                    <td>{{ $department->name }}</td>
                                    <td>
                                        {{ $department->employees_count }}
                                    </td>
                                    <td>
                                        
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center">
                                        No Departments Found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="d-flex justify-content-center">
                    {{ $departments->links() }}
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
