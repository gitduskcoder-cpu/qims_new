<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Project::with('subProjects')->get(); // eager load
        return view('projects.index', compact('projects'));
    }

    public function create()
    {
        return view('projects.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'project_code' => 'required|unique:projects,project_code',
            'name' => 'required',
            'sub_projects' => 'required|array',
            'sub_projects.*.sub_project_code' => 'required|distinct',
            'sub_projects.*.name' => 'required',
        ]);

        try {
            DB::transaction(function () use ($request) {
                $project = Project::create([
                    'project_code' => $request->project_code,
                    'name' => $request->name,
                    'description' => $request->description,
                ]);

                foreach ($request->sub_projects as $sub) {
                    $project->subProjects()->create($sub);
                }
            });

            return redirect()->route('projects.index')
                ->with('success', 'Project created successfully.');

        } catch (\Illuminate\Database\QueryException $e) {
            if ($e->errorInfo[1] == 1062) { // duplicate entry error
                return back()
                    ->withInput()
                    ->withErrors(['sub_projects' => 'One of the Sub Project Codes already exists.']);
            }
            throw $e; // other DB errors
        }
    }

    public function show(Project $project)
    {
        $project->load('subProjects');
        return view('projects.show', compact('project'));
    }

    public function edit(Project $project)
    {
        $project->load('subProjects');
        return view('projects.edit', compact('project'));
    }

    public function update(Request $request, Project $project)
    {
        $request->validate([
            'project_code' => 'required',
            'name' => 'required',
            'sub_projects' => 'required|array',
            'sub_projects.*.sub_project_code' => 'required',
            'sub_projects.*.name' => 'required',
        ]);

        // Duplicate check in other projects
        if(Project::where('project_code', $request->project_code)
            ->where('id', '!=', $project->id)
            ->exists()) {
            return back()->withInput()
                        ->withErrors(['project_code' => 'Project Code already exists in another project.']);
        }

        // Duplicate check inside the form
        $codes = array_map(fn($sub) => $sub['sub_project_code'], $request->sub_projects);
        if(count($codes) !== count(array_unique($codes))) {
            return back()->withInput()
                        ->withErrors(['sub_projects' => 'Duplicate Sub Project Code found in the form.']);
        }

        // Duplicate check in other projects DB
        foreach ($request->sub_projects as $sub) {
            $exists = \App\Models\SubProject::where('sub_project_code', $sub['sub_project_code'])
                ->where('project_id', '!=', $project->id)
                ->exists();

            if ($exists) {
                return back()->withInput()
                            ->withErrors(['sub_projects' => 'Sub Project Code "' . $sub['sub_project_code'] . '" already exists in another project.']);
            }
        }

        try {
            DB::transaction(function () use ($request, $project) {
                $project->update([
                    'project_code' => $request->project_code,
                    'name' => $request->name,
                    'description' => $request->description,
                ]);

                $project->subProjects()->delete();

                foreach ($request->sub_projects as $sub) {
                    $project->subProjects()->create($sub);
                }
            });

            return redirect()->route('projects.index')
                ->with('success', 'Project updated successfully.');

        } catch (\Illuminate\Database\QueryException $e) {
            if ($e->errorInfo[1] == 1062) {
                return back()
                    ->withInput()
                    ->withErrors(['sub_projects' => 'One of the Sub Project Codes already exists.']);
            }
            throw $e;
        }
    }

    public function destroy(Project $project)
    {
        $project->delete();

        return redirect()->route('projects.index')
            ->with('success', 'Project deleted successfully.');
    }
}
