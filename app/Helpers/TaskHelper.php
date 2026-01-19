<?php

namespace App\Helpers;

use App\Models\TaskHistory;
use Illuminate\Support\Facades\Auth;

class TaskHelper
{
    public static function logHistory($task)
    {
        $userType = Auth::guard('web')->check() ? 'admin' : 'employee';
        $userId   = Auth::guard('web')->check() ? Auth::id() : Auth::guard('employee')->id();

        TaskHistory::create([
            'task_id'        => $task->id,
            'title'          => $task->title,
            'employee_id'    => $task->employee_id,
            'category'       => $task->category,
            'start_date'     => $task->start_date,
            'due_date'       => $task->due_date,
            'priority'       => $task->priority,
            'status'         => $task->status,
            'description'    => $task->description,
            'performed_by'   => $userType,
            'performed_by_id'=> $userId,
        ]);
    }
}
