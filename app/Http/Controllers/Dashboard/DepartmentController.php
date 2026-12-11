<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\Department;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    /**
     * Display a listing of departments.
     */
    public function index(Request $request)
    {
        $departments = Department::query()
            ->with('company')
            ->withCount('employees')
            ->when($request->search, function ($query, $search) {
                $query->where('name', 'LIKE', "%{$search}%");
            })
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        return view('dashboard.department.index', compact('departments'));
    }

    /**
     * Show the form for creating a new department.
     */
    public function create()
    {
        $companies = Company::orderBy('name')->get(['id', 'name']);

        return view('dashboard.department.create', compact('companies'));
    }

    /**
     * Store a newly created department.
     */
    public function store(Request $request)
    {
        Department::create($request->only([
            'company_id',
            'name',
        ]));

        return redirect()->route('departments.index')->with('success', 'Department added successfully.');
    }

    /**
     * Display the specified department.
     */
    public function show(Department $department)
    {
        $department->loadCount('employees');

        $employees = $department->employees()
            ->orderBy('name')
            ->orderBy('id')
            ->paginate(10);

        return view('dashboard.department.show', compact('department', 'employees'));
    }

    /**
     * Show the form for editing the department.
     */
    public function edit(Department $department)
    {
        $companies = Company::orderBy('name')->get(['id', 'name']);

        return view('dashboard.department.edit',compact('department', 'companies'));
    }

    /**
     * Update the specified department.
     */
    public function update(Request $request, Department $department)
    {
        $department->update($request->only([
            'company_id',
            'name',
        ]));

        return redirect()->route('departments.index')->with('success', 'Department updated successfully.');
    }

    /**
     * Remove the specified department.
     */
    public function destroy(Department $department)
    {
        $employeesCount = $department->employees()->count();
        if ($employeesCount > 0) {
            return redirect()->route('departments.index')->with('error', "Cannot delete a department that has {$employeesCount} employees.");
        }
        $department->delete();

        return redirect()->route('departments.index')->with('success', 'Department deleted successfully.');
    }
}