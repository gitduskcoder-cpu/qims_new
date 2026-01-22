<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use App\Helpers\TaskHelper; // ✅ Import helper

class TaskController extends Controller
{
    /**
     * List tasks (Admin & Employee)
     */
    public function index()
    {
        if (Auth::guard('web')->check()) {

        $tasks = Task::with(['employee','creatorEmployee'])
                    ->latest()
                    ->get();

        // ONLY Managers from employees table
        $employees = Employee::where('user_role', 'SManager')->get();

    }   
    else
    {

        $tasks = Task::where('employee_id', Auth::guard('employee')->id())
                    ->latest()
                    ->get();

        $employees = [];
    }

        return view('task.index', compact('tasks', 'employees'));
    }

    /**
     * Store task
     */
    public function store(Request $request)
    {
        $isAdmin = Auth::guard('web')->check();

        $rules = [
            'title'      => 'required|string|max:255',
            'category'   => 'required|string',
            'start_date' => 'required|date',
            'due_date'   => 'required|date|after_or_equal:start_date',
            'priority'   => 'required|string',
            'description'=> 'nullable|string',
        ];

        if ($isAdmin) {
            $rules['employee_id'] = 'required|exists:employees,id';
        }

        $data = $request->validate($rules);

        if (!$data) {
            throw ValidationException::withMessages(['message' => 'Validation failed']);
        }

        $data['employee_id'] = $isAdmin
            ? $request->employee_id
            : Auth::guard('employee')->id();

        $data['status'] = 'Open';
        $data['created_by'] = $isAdmin ? 'admin' : 'employee';
        $data['created_by_id'] = $isAdmin
            ? Auth::id()
            : Auth::guard('employee')->id();

        $task = Task::create($data);

        // ✅ Log task creation
        TaskHelper::logHistory($task);

        return redirect()->back()->with('success', 'Task created');
    }

    /**
     * Update task
     */
    public function update(Request $request, $id)
    {
        $task = Task::findOrFail($id);
        $employeeId = Auth::guard('employee')->id();

        // ---------------- ADMIN ----------------
        if (Auth::guard('web')->check()) {

            $data = $request->validate([
                'title'       => 'required',
                'category'    => 'required',
                'start_date'  => 'required|date',
                'due_date'    => 'required|date',
                'employee_id' => 'required|exists:employees,id',
                'priority'    => 'required',
                'status'      => 'required',
                'description' => 'nullable',
            ]);

            if (!$data) {
                throw ValidationException::withMessages(['message' => 'Validation failed']);
            }

            $task->update($data);

            // ✅ Log task update
            TaskHelper::logHistory($task);

            return back()->with('success', 'Task updated');
        }

        // ---------------- EMPLOYEE ----------------
        if ($task->employee_id !== $employeeId) {
            abort(403);
        }

        // Task created by admin → employee can update only status & description
        if ($task->created_by === 'admin') {
            $data = $request->validate([
                'status'      => 'required',
                'description' => 'nullable|string',
            ]);

            if (!$data) {
                throw ValidationException::withMessages(['message' => 'Validation failed']);
            }

            $task->update($data);

            // ✅ Log task update
            TaskHelper::logHistory($task);

            return back()->with('success', 'Task updated');
        }

        // Task created by same employee → can update everything
        if ($task->created_by === 'employee' && $task->created_by_id === $employeeId) {
            $data = $request->validate([
                'title'       => 'required',
                'category'    => 'required',
                'start_date'  => 'required|date',
                'due_date'    => 'required|date',
                'priority'    => 'required',
                'status'      => 'required',
                'description' => 'nullable',
            ]);

            if (!$data) {
                throw ValidationException::withMessages(['message' => 'Validation failed']);
            }

            $task->update($data);

            // ✅ Log task update
            TaskHelper::logHistory($task);

            return back()->with('success', 'Task updated');
        }

        abort(403);
    }

    /**
     * Delete task
     */
    public function destroy($id)
    {
        $task = Task::findOrFail($id);

        if (Auth::guard('web')->check()) {
            $task->delete();
            return back()->with('success', 'Task deleted');
        }

        if (
            Auth::guard('employee')->check() &&
            $task->created_by === 'employee' &&
            $task->created_by_id === Auth::guard('employee')->id()
        ) {
            $task->delete();
            return back()->with('success', 'Task deleted');
        }

        abort(403);
    }
}
