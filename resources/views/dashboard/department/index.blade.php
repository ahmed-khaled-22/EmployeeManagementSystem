@extends('layouts.dashboard')

@section('page-title', 'Departments')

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
                    <form action="{{ route('departments.index') }}" method="GET" class="form-inline mb-2">
                        <input type="search" name="search" class="form-control mr-2" placeholder="Search Department" value="{{ request('search') }}">
                        <button type="submit" class="btn btn-success"><i class="fa fa-search"></i>Search</button>
                        @if(request('search'))
                            <a href="{{ route('departments.index') }}" class="btn btn-secondary ml-2">Reset</a>
                        @endif
                    </form>
                    <a class="btn btn-info mb-2" href="{{ route('departments.create') }}"><i class="fa fa-plus"></i>Add Department</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-dark table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Company</th>
                                <th>Department Name</th>
                                <th>Number Of Employees</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($departments as $department)
                                <tr>
                                    <td>{{ $department->id }}</td>
                                    <td>{{ $department->company->name }}</td>
                                    <td>{{ $department->name }}</td>
                                    <td>
                                        <span class="badge badge-success badge-pill">{{ $department->employees_count }}</span>
                                    </td>
                                    <td>
                                        <a class="btn btn-info btn-sm"
                                           href="{{ route('departments.edit', $department->id) }}">
                                            <i class="fa fa-edit"></i>
                                            Edit
                                        </a>
                                        <a class="btn btn-success btn-sm"
                                           href="{{ route('departments.show', $department->id) }}">
                                            <i class="fa fa-eye"></i>
                                            View
                                        </a>
                                        <button type="button" class="btn btn-danger btn-sm" data-toggle="modal" data-target="#deleteModal{{ $department->id }}">
                                            <i class="fa fa-trash"></i>
                                            Delete
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4">
                                        <i class="fa fa-building fa-2x mb-2"></i>
                                        <h5>No Departments Found</h5>
                                        <p class="mb-0">Start by adding a new Department.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="d-flex justify-content-center mt-3">
                    {{ $departments->links() }}
                </div>
            </div>
        </div>
    </div>
</section>

@foreach ($departments as $department)
    <div class="modal fade" id="deleteModal{{ $department->id }}" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Delete Department</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    Are you sure you want to delete:
                    <strong>{{ $department->name }}</strong>?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <form action="{{ route('departments.destroy', $department->id) }}" method="POST">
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