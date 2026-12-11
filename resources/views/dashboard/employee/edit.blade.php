@extends('layouts.dashboard')

@section('page-title', 'Update Employee')

@section('content')

<section class="no-padding-top no-padding-bottom">
    <div class="container-fluid">

        <div class="row">
            <div class="col-md-8 col-lg-6">

                <h5 class="text-white mb-4">Update Employee</h5>

                <div class="card bg-dark text-white">
                    <div class="card-body">

                        <form action="{{ route('employees.update', $employee->id) }}"
                              method="POST">

                            @csrf
                            @method('PUT')

                            {{-- Company --}}
                            <div class="form-group">
                                <label for="company_id">Company</label>

                                <select name="company_id"
                                        id="company_id"
                                        class="form-control">

                                    @foreach ($companies as $company)
                                        <option value="{{ $company->id }}"
                                            {{ $employee->company_id == $company->id ? 'selected' : '' }}>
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
                                        class="form-control">

                                    @foreach ($departments as $department)
                                        <option value="{{ $department->id }}"
                                            {{ $employee->department_id == $department->id ? 'selected' : '' }}>
                                            {{ $department->name }}
                                        </option>
                                    @endforeach

                                </select>
                            </div>

                            {{-- Name --}}
                            <div class="form-group">
                                <label for="name">Employee Name</label>

                                <input type="text"
                                       name="name"
                                       id="name"
                                       class="form-control"
                                       value="{{ $employee->name }}">
                            </div>

                            {{-- Email --}}
                            <div class="form-group">
                                <label for="email">Email Address</label>

                                <input type="email"
                                       name="email"
                                       id="email"
                                       class="form-control"
                                       value="{{ $employee->email }}">
                            </div>

                            {{-- Mobile --}}
                            <div class="form-group">
                                <label for="mobile">Mobile Number</label>

                                <input type="text"
                                       name="mobile"
                                       id="mobile"
                                       class="form-control"
                                       value="{{ $employee->mobile }}">
                            </div>

                            {{-- Address --}}
                            <div class="form-group">
                                <label for="address">Address</label>

                                <textarea name="address"
                                          id="address"
                                          class="form-control"
                                          rows="3">{{ $employee->address }}</textarea>
                            </div>

                            {{-- Designation --}}
                            <div class="form-group">
                                <label for="designation">Designation</label>

                                <input type="text"
                                       name="designation"
                                       id="designation"
                                       class="form-control"
                                       value="{{ $employee->designation }}">
                            </div>

                            {{-- Status --}}
                            <div class="form-group">
                                <label for="status">Employee Status</label>

                                <select name="status"
                                        id="status"
                                        class="form-control">

                                    <option value="pending"
                                        {{ $employee->status == 'pending' ? 'selected' : '' }}>
                                        Pending
                                    </option>

                                    <option value="hired"
                                        {{ $employee->status == 'hired' ? 'selected' : '' }}>
                                        Hired
                                    </option>

                                    <option value="rejected"
                                        {{ $employee->status == 'rejected' ? 'selected' : '' }}>
                                        Rejected
                                    </option>

                                </select>
                            </div>

                            {{-- Hired On --}}
                            <div class="form-group" id="hired_on_group">

                                <label for="hired_on">Hired On</label>

                                <input type="date"
                                       name="hired_on"
                                       id="hired_on"
                                       class="form-control"
                                       value="{{ $employee->hired_on ? \Carbon\Carbon::parse($employee->hired_on)->format('Y-m-d') : '' }}">

                            </div>

                            <div class="form-group mt-4">

                                <button type="submit" class="btn btn-primary">
                                    <i class="fa fa-save"></i>
                                    Update Employee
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

    function loadDepartments(companyId, selectedDepartment = null) {

        departmentSelect.innerHTML =
            '<option value="">Select Department</option>';

        if (!companyId) {
            departmentSelect.disabled = true;
            return;
        }

        departmentSelect.disabled = true;

        fetch("{{ url('companies') }}/" + companyId + "/departments")
            .then(response => response.json())
            .then(departments => {

                departments.forEach(department => {

                    const option = document.createElement('option');

                    option.value = department.id;
                    option.textContent = department.name;

                    if (String(department.id) === String(selectedDepartment)) {
                        option.selected = true;
                    }

                    departmentSelect.appendChild(option);

                });

                departmentSelect.disabled = false;

            });
    }

    companySelect.addEventListener('change', function () {
        loadDepartments(this.value);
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