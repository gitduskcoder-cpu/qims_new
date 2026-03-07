@include('header')

<div class="page-wrapper">
    <div class="content">

        <!-- Page Header -->
        <div class="d-md-flex d-block align-items-center justify-content-between page-breadcrumb mb-3">
            <div class="my-auto mb-2">
                <h2 class="mb-1">SWP Attendance Billing Report</h2>
            </div>
        </div>

        <!-- Filter Card -->
        <div class="card mb-4">
            <div class="card-body">

                <form method="GET" action="{{ route('swp.attendance.report') }}">
                    <div class="row">

                        <div class="col-md-3">
                            <label class="form-label">Project</label>
                            <select name="project_id" class="form-control">
                                <option value="">All Projects</option>
                                @foreach($projects as $project)
                                    <option value="{{ $project->id }}"
                                        {{ request('project_id') == $project->id ? 'selected' : '' }}>
                                        {{ $project->project_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">From Date</label>
                            <input type="date"
                                   name="from_date"
                                   value="{{ request('from_date') }}"
                                   class="form-control"
                                   required>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">To Date</label>
                            <input type="date"
                                   name="to_date"
                                   value="{{ request('to_date') }}"
                                   class="form-control"
                                   required>
                        </div>

                        <div class="col-md-3 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary me-2">
                                Generate
                            </button>
                        </div>

                    </div>
                </form>

            </div>
        </div>

        <!-- Report Table -->
        @if($report->count())
        <div class="card">
            <div class="card-body table-responsive">

                <table class="table table-bordered table-striped">
                    <thead class="table-light">
                        <tr>
                            <th>Date</th>
                            <th>Project</th>
                            <th>Employee</th>
                            <th>Status</th>
                            <th>Check In</th>
                            <th>Check Out</th>
                            <th>Normal Hours</th>
                            <th>OT Hours</th>
                            <th>Normal Cost</th>
                            <th>OT Cost</th>
                            <th>Total Cost</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($report as $row)
                        <tr>
                            <td>{{ $row->attendance_date }}</td>
                            <td>{{ $row->project_name }}</td>
                            <td>{{ $row->first_name }} {{ $row->last_name }}</td>
                            <td>{{ $row->status }}</td>
                            <td>{{ $row->check_in }}</td>
                            <td>{{ $row->check_out }}</td>
                            <td>{{ number_format($row->normal_hours,2) }}</td>
                            <td>{{ number_format($row->ot_hours,2) }}</td>
                            <td>{{ number_format($row->normal_cost,2) }}</td>
                            <td>{{ number_format($row->ot_cost,2) }}</td>
                            <td><strong>{{ number_format($row->total_cost,2) }}</strong></td>
                        </tr>
                        @endforeach

                        <!-- Grand Total Row -->
                        @if(!empty($totals))
                        <tr class="table-secondary fw-bold">
                            <td colspan="6" class="text-end">GRAND TOTAL</td>
                            <td>{{ number_format($totals['total_normal_hours'],2) }}</td>
                            <td>{{ number_format($totals['total_ot_hours'],2) }}</td>
                            <td>{{ number_format($totals['total_normal_cost'],2) }}</td>
                            <td>{{ number_format($totals['total_ot_cost'],2) }}</td>
                            <td>{{ number_format($totals['grand_total_cost'],2) }}</td>
                        </tr>
                        @endif

                    </tbody>
                </table>

            </div>
        </div>
        @else
            @if(request()->filled(['from_date','to_date']))
                <div class="alert alert-warning">
                    No records found for selected date range.
                </div>
            @endif
        @endif

    </div>
</div>
@include('footer')