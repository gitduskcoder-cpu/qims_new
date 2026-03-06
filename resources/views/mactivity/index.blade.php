    @include('employees.header')

    <div class="page-wrapper">
    <div class="content">

    <!-- Breadcrumb -->
    <div class="d-flex justify-content-between page-breadcrumb mb-3">
    <h2>[DWM] - Daily Work Management</h2>

    <div class="dropdown">
    <a class="btn btn-white dropdown-toggle" data-bs-toggle="dropdown">
    <i class="ti ti-file-export"></i> Export
    </a>

    <ul class="dropdown-menu p-2">
    <li>
    <a href="{{ route('activities.export.excel') }}" class="dropdown-item">
    Export as Excel
    </a>
    </li>
    </ul>
    </div>

    </div>

    <!-- KPI SUMMARY -->
    <div class="row mb-4 g-3">

        <div class="col-md-2 d-flex">
            <div class="card shadow-sm w-100">
                <div class="card-body text-center">
                    <div class="text-muted large"><strong>Received Score</strong></div>
                    <div class="fs-20 fw-semibold text-primary mt-2">
                        {{ $receivedScore ?? 0 }}
                    </div>
                </div>
            </div>
        </div>


    <div class="col-md-2 d-flex">
            <div class="card shadow-sm w-100">
                <div class="card-body text-center">
                    <div class="text-muted large"><strong>Total Possible Score</strong></div>
                    <div class="fs-20 fw-semibold text-success mt-2">
                        {{ $totalPossibleScore ?? 0 }}
                    </div>
                </div>
            </div>
        </div>

    <div class="col-md-2">
    <div class="card p-3 text-center shadow-sm">

    @php
    $overallPercentage = 0;

    if(($totalPossibleScore ?? 0) > 0){
    $overallPercentage = round(($receivedScore / $totalPossibleScore) * 100,2);
    }

    if($overallPercentage >= 90){
    $badgeClass = 'bg-success';
    $statusText = 'Excellent';
    }
    elseif($overallPercentage >= 70){
    $badgeClass = 'bg-primary';
    $statusText = 'Good';
    }
    elseif($overallPercentage >= 50){
    $badgeClass = 'bg-warning';
    $statusText = 'Average';
    }
    else{
    $badgeClass = 'bg-danger';
    $statusText = 'Risk';
    }
    @endphp

    <h6>Overall Completion</h6>
    <h3 class="text-warning">{{ $overallPercentage }} %</h3>

    <span class="badge {{ $badgeClass }} mt-2">
    KPI Status : {{ $statusText }}
    </span>

    </div>
    </div>

    </div>

    <div class="row mt-3 g-3">

    <!-- Core Score -->
    <div class="col-md-2 d-flex">
        <div class="card shadow-sm w-100">
            <div class="card-body text-center">

                <div class="text-muted small fw-semibold">
                    Core Score
                </div>

                <div class="fs-20 fw-bold mt-2 text-dark">
                    {{ $coreReceived ?? 0 }} / {{ $corePossible ?? 0 }}
                </div>

            </div>
        </div>
    </div>

    <!-- Not Core Score -->
    <div class="col-md-2 d-flex">
        <div class="card shadow-sm w-100">
            <div class="card-body text-center">

                <div class="text-muted small fw-semibold">
                    Not Core Score
                </div>

                <div class="fs-20 fw-bold mt-2 text-dark">
                    {{ $notCoreReceived ?? 0 }} / {{ $notCorePossible ?? 0 }}
                </div>

            </div>
        </div>
    </div>

    <!-- Daily -->
    <div class="col-md-2 d-flex">
        <div class="card shadow-sm w-100">
            <div class="card-body text-center">

                <div class="text-muted small fw-semibold">
                    Daily Core / Not Core
                </div>

                <div class="fs-20 fw-bold mt-2 text-success">
                    {{ $dailyCoreScore ?? 0 }}
                    <span>/</span>
                    {{ $dailyNotCoreScore ?? 0 }}
                </div>

            </div>
        </div>
    </div>

    <!-- Weekly -->
    <div class="col-md-2 d-flex">
        <div class="card shadow-sm w-100">
            <div class="card-body text-center">

                <div class="text-muted small fw-semibold">
                    Weekly Core / Not Core
                </div>

                <div class="fs-20 fw-bold mt-2 text-primary">
                    {{ $weeklyCoreScore ?? 0 }}
                    <span>/</span>
                    {{ $weeklyNotCoreScore ?? 0 }}
                </div>

            </div>
        </div>
    </div>

    <!-- Monthly -->
    <div class="col-md-2 d-flex">
        <div class="card shadow-sm w-100">
            <div class="card-body text-center">

                <div class="text-muted small fw-semibold">
                    Monthly Core / Not Core
                </div>

                <div class="fs-20 fw-bold mt-2 text-warning">
                    {{ $monthlyCoreScore ?? 0 }}
                    <span>/</span>
                    {{ $monthlyNotCoreScore ?? 0 }}
                </div>

            </div>
        </div>
    </div>

</div>

    <!-- TABLE -->
    <div class="card">
    <div class="card-body p-0 table-responsive">

    <table class="table table-bordered datatable" data-page-length="100">

    <!-- HEADER -->
    <thead>
    <tr>

    <th>RELATED TO</th>
    <th style="max-width:400px;">DESCRIPTION</th>
    <th>FREQUENCY</th>

    @foreach($dates as $d)

    @php
    $dateKey = $d['date']->format('Y-m-d');
    $dayScore = $dailyScores[$dateKey] ?? 0;
    $dayTotal = $dailyTotals[$dateKey] ?? 0;
    @endphp

    <th class="text-center">
    {{ $d['date']->format('D, d-M') }}

    @php
        $isSunday = $d['date']->isSunday();
    @endphp

    @if($isSunday)
        <br>
        <label style="font-size:12px; cursor:pointer;">
            <input type="checkbox" class="skip-day-checkbox"
                   data-date="{{ $dateKey }}">
            Skip
        </label>
    @endif

    <br>

    <span class="badge bg-primary">
        {{ $dayScore }} / {{ $dayTotal }}
    </span>

    @if(!$d['is_editable'])
        <i class="ti ti-lock ms-1"></i>
    @endif
</th>
    @endforeach

    </tr>
    </thead>

    <!-- BODY -->
    <tbody>

    @foreach($tasks as $task)

    <tr>

    <td>{{ $task->related_to }}</td>
    <td style="max-width:400px; white-space:normal; word-break:break-word;">
        {{ $task->description }}

        @php
            $coreType = strtolower($task->core ?? '');
        @endphp

        @if($coreType === 'core')
            <span class="badge rounded-pill bg-success px-3">CORE</span>
        @elseif($coreType === 'not_core')
            <span class="badge rounded-pill bg-secondary px-3">NOT CORE</span>
        @endif
    </td>

    <td>
    {{ $task->frequency ?? '-' }}

    @if(!empty($task->frequency_date))
    <br>
    <small class="text-muted">
    {{ \Carbon\Carbon::parse($task->frequency_date)->format('d-M') }}
    </small>
    @endif
    </td>

    @foreach($dates as $d)

    @php
    $date = $d['date'];
    $dateKey = $date->format('Y-m-d');

    $activity = $activities[$task->id.'_'.$dateKey] ?? null;

    $savedStatus = $activity->status ?? '';
    $savedCompletion = null;

    if($task->input_field === 'input'){
        $savedCompletion = $activity->status ?? '';
    }else{
        $savedCompletion = $activity->completion_percentage ?? 0;
    }

    $isEditable = $d['is_editable'];
    @endphp

    <td>

    @if($task->input_field === 'dropdown')

    <select class="form-control task-status"
    data-taskid="{{ $task->id }}"
    data-date="{{ $dateKey }}"
    data-userid="{{ auth()->id() }}"
    {{ $isEditable ? '' : 'disabled' }}>

    <option value="">Select</option>

    @foreach(['Yes','No','Not Applicable Today'] as $opt)

    <option value="{{ $opt }}"
    {{ $savedStatus === $opt ? 'selected' : '' }}>
    {{ $opt }}
    </option>

    @endforeach

    </select>

    @else

    <div class="input-group">
    <input type="number"
    class="form-control completion-input"
    value="{{ $savedCompletion }}"
    data-taskid="{{ $task->id }}"
    data-date="{{ $dateKey }}"
    data-userid="{{ auth()->id() }}"
    @if(!$isEditable) disabled @endif>
    </div>

    @endif

    </td>

    @endforeach

    </tr>

    @endforeach

    </tbody>

    </table>

    </div>
    </div>

    </div>
    </div>

    @include('footer')

    let saveTimer;

    function debounceSave(callback, delay = 500){
        clearTimeout(saveTimer);
        saveTimer = setTimeout(callback, delay);
    }
    <!-- AJAX SCRIPT -->
     <script>
$(document).ready(function() {

    let isSaving = false;

    /*
    |----------------------------------
    | Unified Change Handler
    |----------------------------------
    */
    $(document).on('change', '.task-status, .task-input', function() {

        if (isSaving) return;

        let element = $(this);
        let value = element.val();
        let oldValue = element.data('old');

        // Prevent duplicate save
        if (value == oldValue) return;

        element.data('old', value);

        let taskId = element.data('taskid');
        let date = element.data('date');
        let userId = element.data('userid');

        // Lock field
        isSaving = true;
        element.prop('disabled', true);

        let cell = element.closest('td');
        cell.addClass('cell-loading');

        $.ajax({
            url: "{{ route('manager.activity.store') }}",
            type: "POST",
            data: {
                _token: "{{ csrf_token() }}",
                task_id: taskId,
                user_id: userId,
                activity_date: date,
                status: value
            },
            success: function() {

                Swal.fire({
                    icon: 'success',
                    title: 'Saved',
                    timer: 1000,
                    showConfirmButton: false
                });

            },
            error: function(xhr) {

                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Something went wrong.'
                });

                console.error(xhr.responseText);

            },
            complete: function() {

                // Unlock field
                element.prop('disabled', false);
                cell.removeClass('cell-loading');
                isSaving = false;

            }
        });

    });

});
</script>