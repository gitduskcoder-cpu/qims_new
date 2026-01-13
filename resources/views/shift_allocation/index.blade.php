@include('header')

<div class="page-wrapper">
    <div class="content">

        <!-- Breadcrumb -->
        <div class="d-md-flex d-block align-items-center justify-content-between page-breadcrumb mb-3">
            <div class="my-auto mb-2">
                <h2 class="mb-1">Shift Allocation</h2>
            </div>
            <div class="d-flex my-xl-auto right-content align-items-center flex-wrap">
                <div class="mb-2">
                    <a href="#" data-bs-toggle="modal" data-bs-target="#addShift" class="btn btn-primary d-flex align-items-center">
                        <i class="ti ti-circle-plus me-2"></i>Add Shift Allocation
                    </a>
                </div>
            </div>
        </div>

        <!-- Shift Allocation Table -->
        <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between flex-wrap row-gap-3">
                <h5>Employee Shift Allocation List</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table" id="shiftTable">
                        <thead>
                            <tr>
                                <th>Employee</th>
                                <th>Shift</th>
                                <th>Effective Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($allocations as $row)
                                <tr data-id="{{ $row->id }}">
                                    <td>{{ optional($row->employee)->first_name ?? '' }} {{ optional($row->employee)->last_name ?? '' }}</td>
                                    <td>{{ optional($row->shift)->shift_name ?? '' }}</td>
                                    <td>{{ $row->effective_date ? \Carbon\Carbon::parse($row->effective_date)->format('d-m-Y') : '' }}</td>
                                    <td>
                                        <div class="action-icon d-inline-flex">
                                            <a href="javascript:void(0);" class="me-2 editShiftBtn" 
                                               data-bs-toggle="modal" data-bs-target="#editShift" 
                                               data-id="{{ $row->id }}">
                                               <i class="ti ti-edit"></i>
                                            </a>
                                            <!-- <a href="javascript:void(0);" class="deleteShiftBtn" data-id="{{ $row->id }}">
                                               <i class="ti ti-trash"></i>
                                            </a> -->
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>

    <!-- Add Shift Modal -->
    <div class="modal fade" id="addShift">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <form id="shiftForm" method="POST" action="{{ route('shift.allocation.store') }}">
                    @csrf
                    <div class="modal-header">
                        <h4 class="modal-title">Add Shift Allocation</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body pb-0">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Employee <span class="text-danger">*</span></label>
                                <select name="employee_id" class="form-control" required>
                                    @foreach($employees as $emp)
                                        <option value="{{ $emp->id }}">{{ $emp->username }}</option>

                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Shift <span class="text-danger">*</span></label>
                                <select name="shift_id" class="form-control" required>
                                    @foreach($shifts as $shift)
                                        <option value="{{ $shift->id }}">{{ $shift->shift_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Effective Date <span class="text-danger">*</span></label>
                                <input type="date" name="effective_date" class="form-control" required min="{{ date('Y-m-d') }}">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light me-2" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Shift Modal -->
    <div class="modal fade" id="editShift">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <form id="editShiftForm" method="POST" data-action="{{ url('shift-allocations/:id/update') }}">
                    @csrf
                    <input type="hidden" id="edit_id" name="id">
                    <div class="modal-header">
                        <h4 class="modal-title">Edit Shift Allocation</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body pb-0">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Shift <span class="text-danger">*</span></label>
                                <select id="edit_shift_id" name="shift_id" class="form-control" required>
                                    @foreach($shifts as $shift)
                                        <option value="{{ $shift->id }}">{{ $shift->shift_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Effective Date <span class="text-danger">*</span></label>
                                <input type="date" id="edit_effective_date" name="effective_date" class="form-control" required min="{{ date('Y-m-d') }}">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light me-2" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@include('footer')

<!-- Moment.js for formatting dates -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.4/moment.min.js"></script>

<script>
$(document).ready(function() {
    var table = $('#shiftTable').DataTable({
        responsive: true,
        autoWidth: false,
        columnDefs: [{ orderable: false, targets: 3 }]
    });

    // Reset Edit modal when closed
    $('#editShift').on('hidden.bs.modal', function() {
        $('#editShiftForm')[0].reset();
        $('#edit_id').val('');
    });

    // Add Shift
    $('#shiftForm').submit(function(e) {
        e.preventDefault();
        let form = $(this);
        $.ajax({
            url: form.attr('action'),
            type: "POST",
            data: form.serialize(),
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            success: function(res) {
                $("#addShift").modal("hide");
                table.row.add([
                    res.employee_name,
                    res.shift_name,
                    moment(res.effective_date, 'YYYY-MM-DD').format('DD-MM-YYYY'),
                    `<div class="action-icon d-inline-flex">
                        <a href="javascript:void(0);" class="me-2 editShiftBtn" data-bs-toggle="modal" data-bs-target="#editShift" data-id="${res.id}">
                            <i class="ti ti-edit"></i>
                        </a>
                        <a href="javascript:void(0);" class="deleteShiftBtn" data-id="${res.id}">
                            <i class="ti ti-trash"></i>
                        </a>
                    </div>`
                ]).draw(false)
                .nodes()
                .to$()
                .attr('data-id', res.id);

                Swal.fire("Success!", res.message || "Shift allocated successfully!", "success");
            }
        });
    });

    // Populate Edit Modal
    $('#shiftTable').on('click', '.editShiftBtn', function() {
        let id = $(this).data('id');
        $('#edit_id').val(id);

        $.get(`{{ url('shift-allocations') }}/${id}/edit`, function(data) {
            $('#edit_shift_id').val(data.shift_id);

            // Set the date in YYYY-MM-DD format for the input
            $('#edit_effective_date').val(data.effective_date || '');
        });
    });


    // Update Shift
    $('#editShiftForm').submit(function(e) {
        e.preventDefault();
        let id = $('#edit_id').val();
        let url = $(this).data('action').replace(':id', id);

        $.ajax({
            url: url,
            type: "POST",
            data: $(this).serialize(),
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            success: function(res) {
                $("#editShift").modal("hide");

                // Remove old row
                table.row($(`tr[data-id='${id}']`)).remove().draw();

                // Add new row
                table.row.add([
                    res.employee_name,
                    res.shift_name,
                    moment(res.effective_date, 'YYYY-MM-DD').format('DD-MM-YYYY'),
                    `<div class="action-icon d-inline-flex">
                        <a href="javascript:void(0);" class="me-2 editShiftBtn" data-bs-toggle="modal" data-bs-target="#editShift" data-id="${res.id}">
                            <i class="ti ti-edit"></i>
                        </a>
                        <a href="javascript:void(0);" class="deleteShiftBtn" data-id="${res.id}">
                            <i class="ti ti-trash"></i>
                        </a>
                    </div>`
                ]).draw(false)
                .nodes()
                .to$()
                .attr('data-id', res.id);

                Swal.fire("Updated!", res.message || "Shift updated successfully!", "success");
            }
        });
    });

    // Delete Shift
    $('#shiftTable').on('click', '.deleteShiftBtn', function() {
        let id = $(this).data('id');
        Swal.fire({
            title: 'Are you sure?',
            text: "This will delete the shift allocation!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if(result.isConfirmed){
                $.ajax({
                    url: `/shift-allocations/${id}/delete`,
                    type: "POST",
                    data: {_token: '{{ csrf_token() }}'},
                    success: function(res) {
                        table.row($(`.deleteShiftBtn[data-id='${id}']`).closest('tr')).remove().draw();
                        Swal.fire("Deleted!", res.message || "Shift allocation deleted!", "success");
                    }
                });
            }
        });
    });
});
</script>
