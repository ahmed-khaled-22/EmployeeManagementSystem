
@extends('layouts.dashboard')

@section('page-title', 'Companies')

@section('content')

<section class="no-padding-top no-padding-bottom">
    <div class="container-fluid">
        <div class="row">
            @if (session('success'))
                <div class="col-12">
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                </div>
            @endif
            @if (session('error'))
                <div class="col-12">
                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>
                </div>
            @endif
            <div class="col-12 d-flex justify-content-between align-items-center flex-wrap mb-3">
                <form action="{{ route('companies.index') }}" method="GET" class="form-inline">
                    <input type="search" name="search" class="form-control mr-2" placeholder="Search" value="{{ request('search') }}">
                    <button type="submit" class="btn btn-success"> <i class="fa fa-search"></i> Search </button>
                    @if(request('search'))
                        <a href="{{ route('companies.index') }}"
                           class="btn btn-secondary ml-2">
                            Reset
                        </a>
                    @endif
                </form>
                <a class="btn btn-info" href="{{ route('companies.create') }}"><i class="fa fa-plus"></i>Add Company</a>
            </div>
            <div class="col-12">
                <div class="table-responsive">
                    <table class="table table-dark table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Number Of Departments</th>
                                <th>Number Of Employees</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($companies as $company)
                                <tr>
                                    <td>{{ $company->id }}</td>
                                    <td>{{ $company->name }}</td>
                                    <td>
                                        <span class="badge badge-primary badge-pill">
                                            {{ $company->departments_count }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge badge-success badge-pill">
                                            {{ $company->employees_count }}
                                        </span>
                                    </td>
                                    <td>
                                        <a class="btn btn-info btn-sm"
                                           href="{{ route('companies.edit', $company->id) }}">
                                            <i class="fa fa-edit"></i>
                                            Edit
                                        </a>
                                        <a class="btn btn-success btn-sm"
                                           href="{{ route('companies.show', $company->id) }}">
                                            <i class="fa fa-eye"></i>
                                            View
                                        </a>
                                        <button type="button" class="btn btn-danger btn-sm" data-toggle="modal" data-target="#deleteModal{{ $company->id }}">
                                            <i class="fa fa-trash"></i>
                                            Delete
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4">
                                        <i class="fa fa-building fa-2x mb-2"></i>
                                        <h5>No Companies Found</h5>
                                        <p class="mb-0">Start by adding a new company.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="mt-3">
    <div class="container-fluid">
        {{ $companies->links() }}
    </div>
</section>
@foreach ($companies as $company)
    <div class="modal fade" id="deleteModal{{ $company->id }}" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Delete Company</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">Are you sure you want to delete:<strong>{{ $company->name }}</strong>?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <form action="{{ route('companies.destroy', $company->id) }}" method="POST">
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
