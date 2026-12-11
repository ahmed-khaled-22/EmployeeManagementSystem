@extends('layouts.dashboard')

@section('page-title', 'Update Department')

@section('content')

<section class="no-padding-top no-padding-bottom">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-8 col-lg-6">
                <h5 class="text-white mb-4">Update Department</h5>
                <div class="card bg-dark text-white">
                    <div class="card-body">
                        <form action="{{ route('departments.update', $department->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="form-group">
                                <label for="company_id">Company</label>
                                <select name="company_id" id="company_id" class="form-control">
                                    @foreach ($companies as $company)
                                        <option value="{{ $company->id }}" {{ $department->company_id == $company->id ? 'selected' : '' }}>
                                            {{ $company->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="name">Department Name</label>
                                <input type="text" name="name" id="name" class="form-control" value="{{ $department->name }}" placeholder="Enter Department Name">
                            </div>
                            <div class="form-group mt-4">
                                <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i>Update Department</button>
                                <a href="{{ route('departments.index') }}" class="btn btn-secondary ml-2">Cancel</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection