<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Client;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Yard;

class ProjectController extends Controller
{
            public function index()
            {
                if (Auth::guard('web')->check()) {

                    // Admin
                    $projects = Project::with(['subProjects', 'client', 'representative'])
                                        ->latest()
                                        ->get();

                    $employees = Employee::where('user_role', 'PManager')->get();

                } else {

                    // Employee
                    $projects = Project::with(['subProjects', 'client', 'representative'])
                                        ->where('representative_id', Auth::guard('employee')->id())
                                        ->latest()
                                        ->get();

                    $employees = [];
                }

                Project::with(['client', 'yard', 'representative'])->get();

                return view('projects.index', compact('projects', 'employees'));
            }

            public function create()
            {
                $clients = Client::all();

                $employees = Employee::where('user_role', 'PManager')->get();
                $yards = [];

                return view('projects.create', compact('clients', 'employees','yards'));
            }

   
            public function store(Request $request)
            {
                $request->validate([
                    'project_code' => 'required|unique:projects,project_code',
                    'name' => 'required',
                    'description' => 'nullable|string',
                    'client_id' => 'required|exists:clients,id',
                    'yard_id' => 'nullable|exists:yards,id',
                    'representative_id' => 'nullable|exists:employees,id',
                    'work_order_no' => 'nullable|string|max:100',
                    'work_order_date' => 'nullable|date',
                    'start_date' => 'nullable|date',
                    'end_date' => 'nullable|date',
                    'sub_projects' => 'nullable|array',
                    'sub_projects.*.sub_project_code' => 'nullable',
                    'sub_projects.*.name' => 'nullable',
                ]);

        DB::transaction(function () use ($request) {
            $project = Project::create([
                'project_code' => $request->project_code,
                'name' => $request->name,
                'description' => $request->description,
                'client_id' => $request->client_id,
                'yard_id' => $request->yard_id,
                'representative_id' => $request->representative_id,
                'work_order_no' => $request->work_order_no,
                'work_order_date' => $request->work_order_date,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
            ]);


            if ($request->filled('sub_projects')) {
                foreach ($request->sub_projects as $sub) {
                    if (!empty($sub['sub_project_code'])) {
                        $project->subProjects()->create($sub);
                    }
                }
            }
        });

        return redirect()->route('projects.index')
            ->with('success', 'Project created successfully.');
    }

    public function show(Project $project)
    {
        $project->load(['subProjects', 'client', 'representative']);
        return view('projects.show', compact('project'));
    }

    public function edit(Project $project)
    {
        $project->load(['subProjects', 'client', 'representative']);
        $clients = Client::all();
        
        $employees = Employee::where('user_role', 'PManager')->get();
        $yards = Yard::where('client_id', $project->client_id)->get();

        return view('projects.edit', compact(
            'project',
            'clients',
            'employees',
            'yards'
        ));
    }

    public function update(Request $request, Project $project)
    {
        $request->validate([
            'project_code' => 'required',
            'name' => 'required',
            'description' => 'nullable|string',
            'client_id' => 'required|exists:clients,id',
            'yard_id'=> 'nullable|exists:yards,id',
            'representative_id' => 'nullable|exists:employees,id',
            'work_order_no' => 'nullable|string|max:100',
            'work_order_date' => 'nullable|date',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date',
            'sub_projects' => 'nullable|array',
        ]);

        DB::transaction(function () use ($request, $project) {

            $project->update($request->only([
                'project_code',
                'name',
                'description',
                'client_id',
                'yard_id' => $request->yard_id,
                'representative_id',
                'work_order_no',
                'work_order_date',
                'start_date',
                'end_date',
            ]));

            $project->subProjects()->delete();

            if ($request->filled('sub_projects')) {
                foreach ($request->sub_projects as $sub) {
                    if (!empty($sub['sub_project_code'])) {
                        $project->subProjects()->create($sub);
                    }
                }
            }
        });

        return redirect()->route('projects.index')
            ->with('success', 'Project updated successfully.');
    }

    public function destroy(Project $project)
    {
        $project->delete();
        return redirect()->route('projects.index')
            ->with('success', 'Project deleted successfully.');
    }

    public function yardsByClient(Request $request)
    {
        $client_id = $request->client_id;

        if ($client_id) {
            $yards = Yard::where('client_id', $client_id)->get(['id','yard_name']);
        } else {
            $yards = collect(); // empty collection
        }

        return response()->json($yards);
    }
}
