<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index()
{
    $tasks = Task::with('employee')->latest()->get();

    $employees = Employee::with(['mcompany', 'department', 'designation'])
        ->whereHas('mcompany', fn ($q) => $q->where('name', 'LIKE', 'Quality%'))
        ->whereHas('designation', fn ($q) => $q->where('name', 'LIKE', '%Manager%'))
        ->get();

    return view('task.index', compact('tasks', 'employees'));
}

 public function store(Request $request)
{
    $data = $request->validate([
        'title'       => 'required|string|max:255',
        'category'    => 'required|string',
        'start_date'  => 'required|date',
        'due_date'    => 'required|date|after_or_equal:start_date',
        'employee_id' => 'required|exists:employees,id',
        'priority'    => 'required|string',
        'status'      => 'required|string',
        'description' => 'nullable|string',
    ]);

    Task::create($data);

    return redirect()->route('task.index')->with('success', 'Task Created');
}

    public function update(Request $request, $id)
{
    $task = Task::findOrFail($id);

    $data = $request->validate([
        'title'       => 'required|string|max:255',
        'category'    => 'required|string',
        'start_date'  => 'required|date',
        'due_date'    => 'required|date|after_or_equal:start_date',
        'employee_id' => 'required|exists:employees,id',
        'priority'    => 'required|string',
        'status'      => 'required|string',
        'description' => 'nullable|string',
    ]);

    $task->update($data);

    return redirect()->route('task.index')->with('success', 'Task Updated');
}
    public function destroy($id)
    {
        Task::findOrFail($id)->delete();

        return redirect()->route('task.index')->with('success', 'Task Deleted');
    }

   
}

