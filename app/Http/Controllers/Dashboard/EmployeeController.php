<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\Department;
use App\Models\Employee;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    /**
     * Display a listing of employees.
     */
    public function index(Request $request)
    {
        $employees = Employee::query()
            ->with(['company', 'department'])
            ->when($request->search, function ($query, $search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'LIKE', "%{$search}%")
                        ->orWhere('email', 'LIKE', "%{$search}%");
                });
            })
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        return view('dashboard.employee.index', compact('employees'));
    }

    /**
     * Show the form for creating a new employee.
     */
    public function create()
    {
        $companies = Company::all();
        $departments = collect();

        return view(
            'dashboard.employee.create',
            compact('companies', 'departments')
        );
    }

    /**
     * Store a newly created employee.
     */
    public function store(Request $request)
    {
        Employee::create($request->only([
            'company_id',
            'department_id',
            'name',
            'email',
            'mobile',
            'address',
            'designation',
            'status',
            'hired_on',
        ]));

        return redirect()
            ->route('employees.index')
            ->with('success', 'Employee added successfully.');
    }

    /**
     * Display the specified employee.
     */
    public function show(string $id)
    {
        $employee = Employee::with(['company', 'department'])
            ->findOrFail($id);

        return view('dashboard.employee.show', compact('employee'));
    }

    /**
     * Show the form for editing the specified employee.
     */
    public function edit(string $id)
    {
        $employee = Employee::findOrFail($id);

        $companies = Company::all();

        $departments = Department::where(
            'company_id',
            $employee->company_id
        )->get();

        return view(
            'dashboard.employee.edit',
            compact('employee', 'companies', 'departments')
        );
    }

    /**
     * Update the specified employee.
     */
    public function update(Request $request, string $id)
    {
        $employee = Employee::findOrFail($id);

        $employee->update($request->only([
            'company_id',
            'department_id',
            'name',
            'email',
            'mobile',
            'address',
            'designation',
            'status',
            'hired_on',
        ]));

        return redirect()
            ->route('employees.index')
            ->with('success', 'Employee updated successfully.');
    }

    /**
     * Remove the specified employee.
     */
    public function destroy(string $id)
    {
        $employee = Employee::findOrFail($id);

        $employee->delete();

        return redirect()
            ->route('employees.index')
            ->with('success', 'Employee deleted successfully.');
    }

    /**
     * Get departments by company.
     */
    public function getDepartments(string $companyId)
    {
        $departments = Department::where('company_id', $companyId)
            ->get(['id', 'name']);

        return response()->json($departments);
    }
}