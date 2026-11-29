
@extends('layouts.dashboard')

@section('page-title', 'Update Company')

@section('content')

<section class="no-padding-top no-padding-bottom">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-8 col-lg-6">
                <h5 class="text-white mb-4">Update Company</h5>
                <form action="{{ route('companies.update', $company->id) }}"
                      method="POST">
                    @csrf
                    @method('PUT')
                    <div class="form-group">
                        <label for="name" class="text-white">Company Name</label>
                        <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $company->name) }}" placeholder="Enter company name">
                        @error('name')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    <div class="form-group mt-4">
                        <button type="submit" class="btn btn-primary">
                            Update Company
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
