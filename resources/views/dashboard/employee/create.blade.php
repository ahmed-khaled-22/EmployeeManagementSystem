@extends('layouts.dashboard')

@section('page-title', 'Add Employee')

@section('content')

<section class="no-padding-top no-padding-bottom">
    <div class="container-fluid">

        <div class="row">
            <div class="col-md-8 col-lg-6">

                <h5 class="text-white mb-4">Add Employee</h5>

                <div class="card bg-dark text-white">
                    <div class="card-body">

                        <form action="{{ route('employees.store') }}" method="POST">
                            @csrf

                            {{-- Company --}}
                            <div class="form-group">
                                <label for="company_id">Company</label>

                                <select name="company_id"
                                        id="company_id"
                                        class="form-control">

                                    <option value="">Select Company</option>

                                    @foreach ($companies as $company)
                                        <option value="{{ $company->id }}">
                                            {{ $company->name }}
                                        </option>
                                    @endforeach

                                </select>
                            </div>

                            {{-- Department --}}
                            <div class="form-group">
                                <label for="department_id">Department</label>

                                <select name="department_id"
                                        id="department_id"
                                        class="form-control"
                                        disabled>

                                    <option value="">Select Department</option>

                                </select>
                            </div>

                            {{-- Employee Name --}}
                            <div class="form-group">
                                <label for="name">Employee Name</label>

                                <input type="text"
                                       name="name"
                                       id="name"
                                       class="form-control"
                                       placeholder="Enter Employee Name">
                            </div>

                            {{-- Email --}}
                            <div class="form-group">
                                <label for="email">Email Address</label>

                                <input type="email"
                                       name="email"
                                       id="email"
                                       class="form-control"
                                       placeholder="Enter Email Address">
                            </div>

                            {{-- Mobile --}}
                            <div class="form-group">
                                <label for="mobile">Mobile Number</label>

                                <input type="text"
                                       name="mobile"
                                       id="mobile"
                                       class="form-control"
                                       placeholder="Enter Mobile Number">
                            </div>

                            {{-- Address --}}
                            <div class="form-group">
                                <label for="address">Address</label>

                                <textarea name="address"
                                          id="address"
                                          class="form-control"
                                          rows="3"
                                          placeholder="Enter Address"></textarea>
                            </div>

                            {{-- Designation --}}
                            <div class="form-group">
                                <label for="designation">Designation</label>

                                <input type="text"
                                       name="designation"
                                       id="designation"
                                       class="form-control"
                                       placeholder="Enter Designation">
                            </div>

                            {{-- Status --}}
                            <div class="form-group">
                                <label for="status">Employee Status</label>

                                <select name="status"
                                        id="status"
                                        class="form-control">

                                    <option value="pending">Pending</option>
                                    <option value="hired">Hired</option>
                                    <option value="rejected">Rejected</option>

                                </select>
                            </div>

                            {{-- Hired On --}}
                            <div class="form-group" id="hired_on_group">
                                <label for="hired_on">Hired On</label>

                                <input type="date"
                                       name="hired_on"
                                       id="hired_on"
                                       class="form-control">
                            </div>

                            <div class="form-group mt-4">

                                <button type="submit" class="btn btn-primary">
                                    <i class="fa fa-plus"></i>
                                    Add Employee
                                </button>

                                <a href="{{ route('employees.index') }}"
                                   class="btn btn-secondary ml-2">
                                    Cancel
                                </a>

                            </div>

                        </form>

                    </div>
                </div>

            </div>
        </div>

    </div>
</section>

@endsection

@push('scripts')
<script>
    const companySelect = document.getElementById('company_id');
    const departmentSelect = document.getElementById('department_id');

    companySelect.addEventListener('change', function () {

        const companyId = this.value;

        departmentSelect.innerHTML =
            '<option value="">Select Department</option>';

        departmentSelect.disabled = true;

        if (!companyId) {
            return;
        }

        fetch("{{ url('companies') }}/" + companyId + "/departments")
            .then(response => response.json())
            .then(departments => {

                departments.forEach(department => {

                    const option = document.createElement('option');

                    option.value = department.id;
                    option.textContent = department.name;

                    departmentSelect.appendChild(option);

                });

                departmentSelect.disabled = false;

            });

    });

    const statusSelect = document.getElementById('status');
    const hiredOnGroup = document.getElementById('hired_on_group');

    function toggleHiredDate() {
        hiredOnGroup.style.display =
            statusSelect.value === 'hired' ? 'block' : 'none';
    }

    statusSelect.addEventListener('change', toggleHiredDate);

    toggleHiredDate();
</script>
@endpush