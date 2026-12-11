@extends('layouts.dashboard')

@section('page-title', 'Employees')

@section('content')

<section class="no-padding-top no-padding-bottom">
    <div class="container-fluid">
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif
        <div class="row">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center flex-wrap mb-3">
                    <form action="{{ route('employees.index') }}" method="GET" class="form-inline mb-2">
                        <input type="search" name="search" class="form-control mr-2" placeholder="Search Employee" value="{{ request('search') }}">
                        <button type="submit" class="btn btn-success"><i class="fa fa-search"></i>Search</button>
                        @if(request('search'))
                            <a href="{{ route('employees.index') }}" class="btn btn-secondary ml-2">Reset</a>
                        @endif
                    </form>

                    <a href="{{ route('employees.create') }}" class="btn btn-info mb-2"><i class="fa fa-plus"></i>Add Employee</a>
                </div>

                <div class="table-responsive">
                    <table class="table table-dark table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Company</th>
                                <th>Department</th>
                                <th>Email</th>
                                <th>Status</th>
                                <th>Hired On</th>
                                <th>Days Employed</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($employees as $employee)
                                <tr>
                                    <td>{{ $employee->id }}</td>
                                    <td>{{ $employee->name }}</td>
                                    <td>{{ $employee->company->name }}</td>
                                    <td>{{ $employee->department->name }}</td>
                                    <td>{{ $employee->email }}</td>
                                    <td>
                                        @if ($employee->status == 'hired')
                                            <span class="badge badge-success">Hired</span>
                                        @elseif ($employee->status == 'rejected')
                                            <span class="badge badge-danger">Rejected</span>
                                        @else
                                            <span class="badge badge-warning">Pending</span>
                                        @endif

                                    </td>
                                    <td>
                                        {{ $employee->status == 'hired' && $employee->hired_on
                                            ? \Carbon\Carbon::parse($employee->hired_on)->format('d M Y')
                                            : '-' }}
                                    </td>
                                    <td>
                                        @if ($employee->status == 'hired' && $employee->hired_on)
                                            {{ \Carbon\Carbon::parse($employee->hired_on)->diffInDays(now()) }}
                                            Days
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('employees.edit', $employee->id) }}" class="btn btn-info btn-sm">
                                            <i class="fa fa-edit"></i>Edit
                                        </a>
                                        <a href="{{ route('employees.show', $employee->id) }}"class="btn btn-success btn-sm"><i class="fa fa-eye"></i>View
                                        </a>
                                        <button type="button" class="btn btn-danger btn-sm" data-toggle="modal" data-target="#deleteModal{{ $employee->id }}"><i class="fa fa-trash"></i>Delete
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center py-4">
                                        <i class="fa fa-users fa-2x mb-2"></i>
                                        <h5>No Employees Found</h5>
                                        <p class="mb-0">Start by adding a new Employee.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="d-flex justify-content-center mt-3">
                    {{ $employees->links() }}
                </div>
            </div>
        </div>
    </div>
</section>
@foreach ($employees as $employee)

    <div class="modal fade" id="deleteModal{{ $employee->id }}" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Delete Employee</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    Are you sure you want to delete:
                    <strong>{{ $employee->name }}</strong>?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <form action="{{ route('employees.destroy', $employee->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Delete</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endforeach

@endsection