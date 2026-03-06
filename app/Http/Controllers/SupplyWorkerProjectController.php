<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SupplyWorkerProject;
use App\Models\Client;
use App\Models\Employee;

class SupplyWorkerProjectController extends Controller
{
    /*
    |---------------------------------------------------------
    | INDEX
    |---------------------------------------------------------
    */
    public function index()
    {
        $projects = SupplyWorkerProject::with(['client','representative'])
            ->latest()
            ->get();

        return view('supply_worker_projects.index', compact('projects'));
    }

    /*
    |---------------------------------------------------------
    | CREATE
    |---------------------------------------------------------
    */
    public function create()
    {
        $clients = Client::select('id','company_name as client_name')->get();

        $employees = Employee::select('id','username')->get();

        return view('supply_worker_projects.create', compact(
            'clients',
            'employees'
        ));
    }

    /*
    |---------------------------------------------------------
    | STORE
    |---------------------------------------------------------
    */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'project_code'      => 'required|string|max:100|unique:supply_worker_projects,project_code',
            'project_name'      => 'required|string|max:255',
            'client_id'         => 'nullable|exists:clients,id',
            'representative_id' => 'nullable|exists:employees,id',
            'status'            => 'nullable|string|max:50',
            'start_date'        => 'nullable|date',
            'end_date'          => 'nullable|date|after_or_equal:start_date',
        ]);

        SupplyWorkerProject::create($validated);

        return redirect()
            ->route('supply.projects.index')
            ->with('success','Project Created Successfully.');
    }

    /*
    |---------------------------------------------------------
    | EDIT
    |---------------------------------------------------------
    */
    public function edit($id)
    {
        $project = SupplyWorkerProject::findOrFail($id);

        $clients = Client::select('id','company_name as client_name')->get();

        $employees = Employee::select('id','username')->get();


        return view('supply_worker_projects.edit', compact(
            'project',
            'clients',
            'employees'
        ));
    }

    /*
    |---------------------------------------------------------
    | UPDATE
    |---------------------------------------------------------
    */
    public function update(Request $request,$id)
    {
        $project = SupplyWorkerProject::findOrFail($id);

        $validated = $request->validate([
            'project_code'      => 'required|string|max:100|unique:supply_worker_projects,project_code,'.$id,
            'project_name'      => 'required|string|max:255',
            'client_id'         => 'nullable|exists:clients,id',
            'representative_id' => 'nullable|exists:employees,id',
            'status'            => 'nullable|string|max:50',
            'start_date'        => 'nullable|date',
            'end_date'          => 'nullable|date|after_or_equal:start_date',
        ]);

        $project->update($validated);

        return redirect()
            ->route('supply.projects.index')
            ->with('success','Project Updated Successfully.');
    }

    /*
    |---------------------------------------------------------
    | DELETE
    |---------------------------------------------------------
    */
    public function destroy($id)
    {
        $project = SupplyWorkerProject::findOrFail($id);

        $project->delete();

        return redirect()
            ->route('supply.projects.index')
            ->with('success','Project Deleted Successfully.');
    }
}