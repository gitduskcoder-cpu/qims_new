@include('header')

<div class="page-wrapper">
    <div class="content">

        <!-- Breadcrumb -->
        <div class="d-md-flex d-block align-items-center justify-content-between page-breadcrumb mb-3">
            <div class="my-auto mb-2">
                <h2 class="mb-1">Attendance</h2>
            </div>

            <div class="d-flex my-xl-auto right-content align-items-center flex-wrap">
                <form method="GET" action="{{ route('attendance.index') }}" class="d-flex gap-2">
                    <input type="date"
                           name="date"
                           value="{{ $date }}"
                           class="form-control"
                           max="{{ date('Y-m-d') }}">
                    <button class="btn btn-primary">Filter</button>
                </form>
            </div>
        </div>

        <!-- Attendance Table -->
        <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between flex-wrap row-gap-3">
                <h5>Attendance List ({{ \Carbon\Carbon::parse($date)->format('d-m-Y') }})</h5>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table" id="attendanceTable">
                        <thead>
                            <tr>
                                <th>Employee ID</th>
                                <th>Employee</th>
                                <th>Shift</th>
                                <th>In Time</th>
                                <th>Out Time</th>
                                <th>Date</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($attendances as $row)
                            <tr>
                                <td>{{ optional($row->employee)->employee_id ?? '' }}</td>

                                <td>{{ optional($row->employee)->first_name ?? '' }} {{ optional($row->employee)->last_name ?? '' }}</td>

                                <td>
                                    {{ optional(optional($row->shiftAllocation)->shift)->shift_name ?? '-' }}
                                </td>

                               <td>
                                    {{
                                        optional(optional($row->shiftAllocation)->shift)->in_time
                                            ? \Carbon\Carbon::parse(optional($row->shiftAllocation)->shift->in_time)->format('h:i A')
                                            : '-'
                                    }}
                                </td>


                                <td>
                                    {{
                                        optional(optional($row->shiftAllocation)->shift)->out_time
                                            ? \Carbon\Carbon::parse(optional($row->shiftAllocation)->shift->out_time)->format('h:i A')
                                            : '-'
                                    }}
                                </td>


                                <td>{{ \Carbon\Carbon::parse($row->date)->format('d-m-Y') }}</td>

                                <td>
                                    <select class="form-control statusSelect" data-id="{{ $row->id }}">
                                        <option value="present" {{ $row->status == 'present' ? 'selected' : '' }}>
                                            Present
                                        </option>
                                        <option value="absent" {{ $row->status == 'absent' ? 'selected' : '' }}>
                                            Absent
                                        </option>
                                    </select>
                                </td>
                            </tr>
                            @endforeach
                            </tbody>

                    </table>
                </div>
            </div>
        </div>

    </div>
</div>

@include('footer')

<script>
$(document).ready(function() {

    $('#attendanceTable').DataTable({
        responsive: true,
        autoWidth: false,
        columnDefs: [
            { orderable: false, targets: [5] }
        ]
    });


    // Auto-save attendance status
    $('#attendanceTable').on('change', '.statusSelect', function() {

        let select = $(this);
        let id = select.data('id');
        let status = select.val();

        $.ajax({
            url: "{{ route('attendance.update-status', ':id') }}".replace(':id', id),
            type: "POST",
            data: {
                _token: '{{ csrf_token() }}',
                status: status
            },
            success: function(res) {
                Swal.fire({
                    icon: 'success',
                    title: 'Updated',
                    text: res.message || 'Attendance updated successfully',
                    timer: 1200,
                    showConfirmButton: false
                });
            },
            error: function() {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Failed to update attendance'
                });
            }
        });
    });

});
</script>
