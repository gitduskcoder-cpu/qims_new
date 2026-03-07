<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class SWPAttendanceController extends Controller
{
    public function report(Request $request)
    {
        // ✅ Validate dates
        $request->validate([
            'from_date' => 'nullable|date',
            'to_date'   => 'nullable|date|after_or_equal:from_date',
        ]);

        // ✅ Project list
       $projects = DB::table('supply_worker_projects')
        ->select('id','project_name')
        ->orderBy('project_name')
        ->get();

        $report = collect();

        if ($request->filled(['from_date','to_date']))
        {
            $query = DB::table('attendances as a')

                ->join('employees as e','e.id','=','a.employee_id')

                ->join('supply_worker_projects as p','p.id','=','a.project_id')
                
                ->join('supply_worker_project_members as m', function($join){
                    $join->on('m.employee_id','=','a.employee_id')
                        ->on('m.project_id','=','a.project_id') // important
                        ->where(function($q){
                            $q->whereRaw('a.attendance_date >= m.start_date')
                            ->where(function($q2){
                                $q2->whereRaw('a.attendance_date <= m.end_date')
                                    ->orWhereNull('m.end_date');
                            });
                        });
                })
                
                ->whereBetween('a.attendance_date',[
                    $request->from_date,
                    $request->to_date
                ])

                ->select(
                    'a.attendance_date',
                    'a.status',
                    'a.check_in',
                    'a.check_out',
                    'a.break_hours',
                    'a.normal_hours',
                    'a.ot_hours',
                    'e.first_name',
                    'e.last_name',
                    'p.project_name',
                    'm.normal_hour_cost',
                    'm.ot_hour_cost'
                )
                ->orderBy('a.attendance_date','asc');

            // ✅ Optional project filter
            if ($request->project_id) {
                $query->where('p.id',$request->project_id);
            }

            $data = $query->get();
            // ✅ Billing Calculation
                $report = $data->map(function($row){

                $normalHours = $row->normal_hours ?? 0;
                $otHours     = $row->ot_hours ?? 0;

                $normalRate  = $row->normal_hour_cost ?? 0;
                $otRate      = $row->ot_hour_cost ?? 0;

                // ✅ Cost Calculation
                $normalCost = $normalHours * $normalRate;
                $otCost     = $otHours * $otRate;

                $totalCost  = round($normalCost + $otCost, 2);

                // Employee Name
                $row->employee_name = $row->first_name . ' ' . $row->last_name;

                // Hours
                $row->normal_hours = $normalHours;
                $row->ot_hours     = $otHours;

                // Costs
                $row->normal_cost  = round($normalCost,2);
                $row->ot_cost      = round($otCost,2);
                $row->total_cost   = $totalCost;

                return $row;
            });
            // ✅ Grand Totals
            $totals = [
                'total_normal_hours' => $report->sum('normal_hours'),
                'total_ot_hours'     => $report->sum('ot_hours'),
                'total_normal_cost'  => $report->sum('normal_cost'),
                'total_ot_cost'      => $report->sum('ot_cost'),
                'grand_total_cost'   => $report->sum('total_cost'),
            ];
        }

             return view('reports.swp_attendance_report',[
            'projects' => $projects,
            'report'   => $report,
            'totals'   => $totals ?? []
        ]);
    }
}