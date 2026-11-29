
@extends('layouts.dashboard')

@section('page-title', 'Add Company')

@section('content')

<section class="no-padding-top no-padding-bottom">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-8 col-lg-6">
                <h5 class="text-white mb-4">Add Company</h5>
                <form action="{{ route('companies.store') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label for="name" class="text-white">Company Name</label>
                        <input type="text" name="name" id="name" class="form-control" placeholder="Enter company name">
                    </div>
                    <div class="form-group mt-4">
                        <button type="submit" class="btn btn-primary">
                            Add Company
                        </button>
                        <a href="{{ route('companies.index') }}"
                           class="btn btn-secondary ml-2">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection
