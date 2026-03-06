<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SupplyWorkerProject;
use App\Models\Employee;
use Illuminate\Support\Facades\DB;

class SupplyWorkerProjectMemberController extends Controller
{
    /*
    |-------------------------------------------------------
    | Assign Employee To Project
    |-------------------------------------------------------
    */
    public function assign(Request $request)
    {
        $request->validate([
            'project_id'  => 'required|exists:supply_worker_projects,id',
            'employee_id' => 'required|exists:employees,id',
            'role'        => 'required|string',
            'normal_hour_cost' => 'nullable|numeric',
            'ot_hour_cost' => 'nullable|numeric',
            'start_date'  => 'nullable|date',
            'end_date'    => 'nullable|date'
        ]);

        $project = SupplyWorkerProject::findOrFail($request->project_id);

        /*
        | Prevent Duplicate Assignment
        */
          $project = SupplyWorkerProject::findOrFail($request->project_id);

            $project->members()->syncWithoutDetaching([
                $request->employee_id => [
                    'role' => $request->role,
                    'start_date' => $request->start_date,
                    'end_date' => $request->end_date,
                    'normal_hour_cost' => $request->normal_hour_cost ?? null,
                    'ot_hour_cost' => $request->ot_hour_cost ?? null
                ]
            ]);
        return back()->with('success','Employee Assigned Successfully');
    }

    /*
    |-------------------------------------------------------
    | Remove Employee From Project
    |-------------------------------------------------------
    */
    public function remove(Request $request)
    {
        $request->validate([
            'project_id'  => 'required|exists:supply_worker_projects,id',
            'employee_id' => 'required|exists:employees,id'
        ]);

        $project = SupplyWorkerProject::findOrFail($request->project_id);

        $project->members()->detach($request->employee_id);

        return back()->with('success','Employee Removed Successfully');
    }

    /*
    |-------------------------------------------------------
    | Member Assignment Page
    |-------------------------------------------------------
    */
    public function memberPage($projectId)
    {
        $project = SupplyWorkerProject::with(['members' => function($q){
    $q->select(
        'employees.id',
        DB::raw("CONCAT(first_name,' ',last_name) as full_name"),
        'supply_worker_project_members.role',
        'supply_worker_project_members.start_date',
        'supply_worker_project_members.end_date'
    );
}])->findOrFail($projectId);

        $employees = Employee::select('id',\DB::raw("CONCAT(first_name,' ',last_name) as full_name"))->get();

        return view('supply_worker_projects.member_assign',
            compact('project','employees'));
    }
}