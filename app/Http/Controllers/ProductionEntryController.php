<?php

// app/Http/Controllers/ProductionEntryController.php

namespace App\Http\Controllers;

use App\Models\ProductionEntry;
use App\Models\Employee;
use App\Models\Project;
use App\Models\SubProject;
use Illuminate\Http\Request;

class ProductionEntryController extends Controller
{
    public function index()
    {
        return view('production.index', [
            'productions' => ProductionEntry::with(['employee','project','subCode'])->get(),
            'employees'   => Employee::all(),
            'projects'    => Project::all(),
            'subProjects'    => SubProject::all(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'production_date' => 'required|date',
            'employee_id' => 'required',
            'project_id' => 'required',
            'project_sub_code_id' => 'required',
            'production_hours' => 'required|numeric|min:0',
            'remarks' => 'nullable'
        ]);

        $entry = ProductionEntry::create($data);

        return response()->json([
            'id' => $entry->id,
            'employee' => $entry->employee->username,
            'project' => $entry->project->project_code,
            'sub_code' => $entry->subCode->sub_code,
            'hours' => $entry->production_hours,
            'date' => $entry->production_date,
            'message' => 'Production entry added successfully'
        ]);
    }

    public function edit($id)
    {
        return ProductionEntry::findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $entry = ProductionEntry::findOrFail($id);
        $entry->update($request->all());

        return response()->json([
            'message' => 'Production entry updated successfully'
        ]);
    }

    public function destroy($id)
    {
        ProductionEntry::findOrFail($id)->delete();
        return response()->json(['message' => 'Production entry deleted']);
    }
}

