<?php

namespace App\Http\Controllers;

use App\Models\ManagerActivity;
use App\Models\TaskActivity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use App\Exports\ActivitiesExport;
use Maatwebsite\Excel\Facades\Excel;

class MActivityController extends Controller
{

public function index()
{
   $tasks = TaskActivity::where('user_id', auth()->id())
    ->select('id', 'related_to', 'description', 'input_field')
    ->orderBy('related_to')
    ->get();
    // Generate upcoming 7 days
    $dates = [];
    for ($i = 0; $i < 1; $i++) {
        $dates[] = Carbon::now()->addDays($i);
    }

   $activities = ManagerActivity::where('user_id', auth()->id())
    ->get()
    ->mapWithKeys(function ($item) {
        return [
            $item->task_id . '_' . \Carbon\Carbon::parse($item->activity_date)->format('Y-m-d')
                => $item
        ];
    });

    return view('mactivity.index', compact('tasks', 'dates', 'activities'));
}



public function store(Request $request)
{
    $request->validate([
        'task_id' => 'required',
        'user_id' => 'required',
        'activity_date' => 'required|date',
        'status' => 'nullable|string'
    ]);

    ManagerActivity::updateOrCreate(
        [
            'task_id'       => $request->task_id,   // static array key
            'user_id'       => $request->user_id,
            'activity_date' => $request->activity_date
        ],
        [
            'status' => $request->status
        ]
    );

    return response()->json(['success' => true]);
}

}
