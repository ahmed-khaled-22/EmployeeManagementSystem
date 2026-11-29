<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Company;
use Illuminate\Http\Request;

class CompanyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
         $companies = Company::query()
        ->withCount(['departments', 'employees'])
        ->when($request->search, function ($query, $search) {
            $query->where('name', 'LIKE', "%{$search}%");
        })
        ->orderBy('name')
        ->paginate(10)
        ->withQueryString();

        return view('dashboard.company.index', compact('companies'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dashboard.company.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $company = Company::create($request->all());
        
        return redirect()->route('companies.index')->with('success', 'Company added successfully ');
    }

    /**
     * Display the specified resource.
     */
   
    public function show(Company $company){
        $company->loadCount([
            'departments',
            'employees'
        ]);

        $departments = $company->departments()
            ->withCount('employees')->orderBy('name')
            ->paginate(10);

        return view('dashboard.company.show', compact(
            'company',
            'departments'
        ));
    }
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Company $company)
    {
    
        return view('dashboard.company.edit', compact('company'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Company $company)
    {
        
        $company->update($request->all());
        return redirect()->route('companies.index')->with('success', 'Company updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Company $company)
    {
        
        if($company->departments()->exists()){
            return redirect()->route('companies.index')->with('error', 'Cannot delete a company that has departments or employees');
        }
    
        $company->delete();
        return redirect()->route('companies.index')->with('success', 'Company deleted successfully.');
    }
}
