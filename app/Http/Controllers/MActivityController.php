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
use App\Services\KpiCalculator;
class MActivityController extends Controller
{

/*
|--------------------------------------------------------------------------
| INDEX
|--------------------------------------------------------------------------
*/

public function index()
{
    $userId = auth()->id();

    $startDate = Carbon::now('Asia/Kolkata')->subDays(3)->startOfDay();
    $endDate   = Carbon::now('Asia/Kolkata')->startOfDay();

    $activitiesRaw = ManagerActivity::where('user_id',$userId)
        ->whereBetween('activity_date',[$startDate,$endDate])
        ->with('task')
        ->get() ?? collect();

    /*
    | KPI Aggregation
    */

    $validActivities = $activitiesRaw->where('status','!=','Not Applicable Today');

    $receivedScore = $validActivities->sum('score');

    $totalPossibleScore = $validActivities->sum(function($activity){

        $task = $activity->task;

        if(!$task) return 0;

        if(strtolower($task->calculate) !== 'calculate'){
            return 0;
        }

        $multiplier = (strtolower($task->core) === 'core') ? 1 : 0.5;

        return $task->weightage * $multiplier;
    });

    $overallPercentage = ($totalPossibleScore > 0)
        ? round(($receivedScore / $totalPossibleScore) * 100,2)
        : 0;

    /*
    | Daily Score Mapping
    */

        $dailyScores = $activitiesRaw
        ->groupBy(fn($item)=>Carbon::parse($item->activity_date)->format('Y-m-d'))
        ->map(fn($group)=>$group->sum('score'));

    /*
    | Daily Total Possible Score Mapping
    */

    $dailyTotals = $activitiesRaw
        ->groupBy(fn($item)=>Carbon::parse($item->activity_date)->format('Y-m-d'))
        ->map(function($group){

            return $group->sum(function($activity){

                $task = $activity->task;

                if(!$task) return 0;

                /*
                | Only calculate KPI enabled tasks
                */
                if(strtolower($task->calculate) !== 'calculate'){
                    return 0;
                }

                $multiplier = (strtolower($task->core) === 'core') ? 1 : 0.5;

                return $task->weightage * $multiplier;
            });

        });    

    
        /*
        |--------------------------------------------------------------------------
        | Core & Non-Core Daily Breakdown
        |--------------------------------------------------------------------------
        */

        $coreActivities = $activitiesRaw->where('task.core','core')
            ->where('status','!=','Not Applicable Today');

        $notCoreActivities = $activitiesRaw->where('task.core','!=','core')
            ->where('status','!=','Not Applicable Today');

        /*
        | Received
        */

        $coreReceived = $coreActivities->sum('score');
        $notCoreReceived = $notCoreActivities->sum('score');

        /*
        | Possible Score
        */

        $corePossible = $coreActivities->sum(function($activity){

            $task = $activity->task;

            if(!$task || strtolower($task->calculate)!=='calculate'){
                return 0;
            }

            return $task->weightage;
        });

        $notCorePossible = $notCoreActivities->sum(function($activity){

            $task = $activity->task;

            if(!$task || strtolower($task->calculate)!=='calculate'){
                return 0;
            }

            return $task->weightage * 0.5;
        });
    

    // ---------- Daily / Weekly / Monthly Core & Not Core Breakdown ----------

$tz = 'Asia/Kolkata';
$today = Carbon::now($tz);

/*
|--------------------------------------------------------------------------
| Time Window Filters
|--------------------------------------------------------------------------
*/

/* Today */
$todayActivities = $activitiesRaw->filter(function($activity) use ($today){
    return Carbon::parse($activity->activity_date)
        ->setTimezone('Asia/Kolkata')
        ->isSameDay($today);
});

/* Current Week */
$weekStart = Carbon::now($tz)->startOfWeek()->startOfDay();
$weekEnd   = Carbon::now($tz)->endOfWeek()->endOfDay();

$weeklyActivities = $activitiesRaw->filter(function($activity) use ($weekStart,$weekEnd){
    $date = Carbon::parse($activity->activity_date)->setTimezone('Asia/Kolkata');
    return $date->between($weekStart,$weekEnd);
});

/* Current Month */
$monthStart = Carbon::now($tz)->startOfMonth()->startOfDay();
$monthEnd   = Carbon::now($tz)->endOfMonth()->endOfDay();

$monthlyActivities = $activitiesRaw->filter(function($activity) use ($monthStart,$monthEnd){
    $date = Carbon::parse($activity->activity_date)->setTimezone('Asia/Kolkata');
    return $date->between($monthStart,$monthEnd);
});

/*
|--------------------------------------------------------------------------
| Core / Not Core Score Aggregation
|--------------------------------------------------------------------------
*/

/* Daily */
$dailyCoreScore = $todayActivities
    ->filter(function($a){
        return strtolower($a->task->core ?? '') === 'core';
    })
    ->sum('score');

$dailyNotCoreScore = $todayActivities
    ->filter(function($a){
        return strtolower($a->task->core ?? '') === 'not_core';
    })
    ->sum('score');

/* Weekly */
$weeklyCoreScore = $weeklyActivities
    ->filter(function($a){
        return strtolower($a->task->core ?? '') === 'core';
    })
    ->sum('score');

$weeklyNotCoreScore = $weeklyActivities
    ->filter(function($a){
        return strtolower($a->task->core ?? '') === 'not_core';
    })
    ->sum('score');

/* Monthly */
$monthlyCoreScore = $monthlyActivities
    ->filter(function($a){
        return strtolower($a->task->core ?? '') === 'core';
    })
    ->sum('score');

$monthlyNotCoreScore = $monthlyActivities
    ->filter(function($a){
        return strtolower($a->task->core ?? '') === 'not_core';
    })
    ->sum('score');
            
    /*
    | Activity Lookup Map
    */

    $activities = $activitiesRaw->mapWithKeys(function($item){
        return [
            $item->task_id.'_'.Carbon::parse($item->activity_date)->format('Y-m-d')
            => $item
        ];
    });

    /*
    | Task List
    */

    $tasks = TaskActivity::where('user_id',$userId)
        ->where('status','active')
        ->select(
            'id','related_to','description','input_field',
            'frequency','frequency_date',
            'weightage','calculate','core'
        )
        ->orderBy('related_to')
        ->get();

    /*
    | Date Columns
    */

    $today = Carbon::now('Asia/Kolkata')->startOfDay();

    $dates = [];

    for($i=3;$i>=1;$i--){

        $date = $today->copy()->subDays($i);

        $isEditable = false;

        if($today->isMonday()){
            if($date->isSaturday() || $date->isSunday()){
                $isEditable = true;
            }
        } else {
            if($date->isSameDay($today->copy()->subDay())){
                $isEditable = true;
            }
        }

        $dates[] = [
            'date'=>$date,
            'is_editable'=>$isEditable
        ];
    }

    /*
    | Schedule Matrix
    */

    $scheduleDates = [];

    foreach($tasks as $task){

        $taskId = $task->id;

        $saved = $activities->filter(
            fn($item)=>$item->task_id == $taskId
        )->values();

        if(
            $task->frequency === 'Daily' ||
            $task->frequency === 'As and when' ||
            empty($task->frequency)
        ){
            $scheduleDates[$taskId] = $saved->map(
                fn($it)=>Carbon::parse($it->activity_date)->startOfDay()
            )->unique()->sort()->values();
        }
        elseif($task->frequency === 'Weekly'){

            $start = $task->frequency_date
                ? Carbon::parse($task->frequency_date)->startOfDay()
                : $today->copy()->startOfDay();

            while($start->lt($today)){
                $start->addWeek();
            }

            $occ = collect();

            for($i=0;$i<4;$i++){
                $occ->push($start->copy()->addWeeks($i));
            }

            $scheduleDates[$taskId] = $occ;
        }
        elseif($task->frequency === 'Monthly'){

            $start = $task->frequency_date
                ? Carbon::parse($task->frequency_date)->startOfDay()
                : $today->copy()->startOfDay();

            while($start->lt($today)){
                $start->addMonth();
            }

            $occ = collect();

            for($i=0;$i<4;$i++){
                $occ->push($start->copy()->addMonths($i));
            }

            $scheduleDates[$taskId] = $occ;
        }
        else{
            $scheduleDates[$taskId] = collect();
        }
    }

    return view('mactivity.index', compact(
        'tasks',
        'dates',
        'activities',
        'scheduleDates',
        'dailyScores',
        'dailyTotals',
        'receivedScore',
        'totalPossibleScore',
        'overallPercentage',
        'coreReceived',
        'corePossible',
        'notCoreReceived',
        'notCorePossible',
        'dailyCoreScore',
        'dailyNotCoreScore',
        'weeklyCoreScore',
        'weeklyNotCoreScore',
        'monthlyCoreScore',
        'monthlyNotCoreScore'
    ));
}

/*
|--------------------------------------------------------------------------
| STORE ACTIVITY
|--------------------------------------------------------------------------
*/

public function store(Request $request)
{
    $request->validate([
        'task_id'=>'required|integer',
        'user_id'=>'required|integer',
        'activity_date'=>'required|date',
        'status'=>'nullable|string',
        'completion_percentage'=>'nullable|numeric|min:0|max:100'
    ]);

    $task = TaskActivity::findOrFail($request->task_id);

    // $score = KpiCalculator::calculate(
    //     $task->weightage,
    //     $request->completion_percentage,
    //     $task->calculate,
    //     $task->core
    // );

        $status = null;
        $completionPercentage = null;
        $score = null;

        // ✅ If task is INPUT FIELD type
        if ($task->input_field == 'input') {

                $status = $request->completion_percentage; // store number in status
                $completionPercentage = null;
                $score = null;

        } 
        // ✅ If task is DROPDOWN type
        else {

            $status = $request->status;
            $completionPercentage = $request->completion_percentage;

            // Do NOT calculate for Not Applicable
            if (strtolower($status) !== 'not applicable today') {

                $score = KpiCalculator::calculate(
                    $task->weightage,
                    $completionPercentage,
                    $task->calculate,
                    $task->core
                );

            } else {
                $score = 0;
            }
        }

    ManagerActivity::updateOrCreate(
        [
            'task_id'=>$request->task_id,
            'user_id'=>$request->user_id,
            'activity_date'=>$request->activity_date
        ],
        [
            'status' => $status,
            'completion_percentage' => $completionPercentage,
            'score' => $score
        ]    
    );

    return response()->json([
        'success'=>true,
        'score'=>$score
    ]);
}

}