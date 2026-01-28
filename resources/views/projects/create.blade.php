@include('header')

<div class="page-wrapper">
    <div class="content">

        <!-- Breadcrumb -->
        <div class="d-md-flex d-block align-items-center justify-content-between page-breadcrumb mb-3">
            <div class="my-auto mb-2">
                <h2 class="mb-1">Create Project</h2>
            </div>
            <div class="d-flex my-xl-auto right-content align-items-center flex-wrap">
                <a href="{{ route('projects.index') }}" class="btn btn-light">
                    <i class="ti ti-arrow-left me-1"></i> Back
                </a>
            </div>
        </div>

        <!-- Validation Errors -->
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Card -->
        <div class="card">
            <div class="card-body">

                <form method="POST" action="{{ route('projects.store') }}" id="createProjectForm">
                    @csrf

                    <!-- ================= Project Info ================= -->
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Project Code <span class="text-danger">*</span></label>
                            <input type="text" name="project_code" class="form-control"
                                   value="{{ old('project_code') }}" required>
                        </div>

                        <div class="col-md-8 mb-3">
                            <label class="form-label">Project Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control"
                                   value="{{ old('name') }}" required>
                        </div>

                        <div class="col-md-12 mb-3">
                            <label class="form-label">Description</label>
                            <textarea name="description" class="form-control"
                                      rows="2">{{ old('description') }}</textarea>
                        </div>
                    

                    <!-- ================= Client / Yard / Representative ================= -->
                    <!-- Client -->
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Client <span class="text-danger">*</span></label>
                            <select name="client_id" id="client_id" class="form-control" required>
                                <option value="">Select Client</option>
                                @foreach($clients as $client)
                                    <option value="{{ $client->id }}"
                                        {{ old('client_id') == $client->id ? 'selected' : '' }}>
                                        {{ $client->company_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Yard -->
                        <div class="col-md-4 mb-3">
                        <label class="form-label">Yard</label>
                            <select name="yard_id" class="form-control" id="yardSelect">
                                <option value="">Select Yard</option>
                                @foreach($yards as $yard)
                                    <option value="{{ $yard->id }}" {{ old('yard_id') == $yard->id ? 'selected' : '' }}>
                                        {{ $yard->yard_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Representative -->
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Representative</label>
                            <select name="representative_id" class="form-control">
                                <option value="">Select Manager</option>
                                @foreach($employees as $employee)
                                    <option value="{{ $employee->id }}"
                                        {{ old('representative_id') == $employee->id ? 'selected' : '' }}>
                                        {{ $employee->username }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Work Order -->
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Work Order No</label>
                            <input type="text" name="work_order_no" class="form-control"
                                   value="{{ old('work_order_no') }}">
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label">Work Order Date</label>
                            <input type="date" name="work_order_date" class="form-control"
                                   value="{{ old('work_order_date') }}">
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label">Start Date</label>
                            <input type="date" name="start_date" class="form-control"
                                   value="{{ old('start_date') }}">
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label">End Date</label>
                            <input type="date" name="end_date" class="form-control"
                                   value="{{ old('end_date') }}">
                        </div>
                   </div> 
                    <!-- ================= Sub Projects ================= -->
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h5 class="mb-0">Sub Projects (Optional)</h5>
                        <button type="button" class="btn btn-primary btn-sm" id="addRow">
                            <i class="ti ti-plus"></i> Add Sub Project
                        </button>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered" id="subProjectTable">
                            <thead>
                                <tr>
                                    <th>Sub Project Code</th>
                                    <th>Name</th>
                                    <th>Description</th>
                                    <th width="5%">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>
                                        <input type="text" name="sub_projects[0][sub_project_code]" class="form-control">
                                    </td>
                                    <td>
                                        <input type="text" name="sub_projects[0][name]" class="form-control">
                                    </td>
                                    <td>
                                        <input type="text" name="sub_projects[0][description]" class="form-control">
                                    </td>
                                    <td class="text-center">
                                        <button type="button" class="btn btn-danger btn-sm removeRow">
                                            <i class="ti ti-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- Submit -->
                    <div class="text-end mt-4">
                        <button type="submit" class="btn btn-success">
                            <i class="ti ti-device-floppy me-1"></i> Save Project
                        </button>
                    </div>

                </form>

            </div>
        </div>

    </div>
</div>

@include('footer')

<!-- ================= Scripts ================= -->
<script>
$(document).ready(function () {

    let rowIndex = 1;

    // Add Sub Project Row
    $('#addRow').click(function () {
        $('#subProjectTable tbody').append(`
            <tr>
                <td><input type="text" name="sub_projects[${rowIndex}][sub_project_code]" class="form-control"></td>
                <td><input type="text" name="sub_projects[${rowIndex}][name]" class="form-control"></td>
                <td><input type="text" name="sub_projects[${rowIndex}][description]" class="form-control"></td>
                <td class="text-center">
                    <button type="button" class="btn btn-danger btn-sm removeRow">
                        <i class="ti ti-trash"></i>
                    </button>
                </td>
            </tr>
        `);
        rowIndex++;
    });

    // Remove Row
    $(document).on('click', '.removeRow', function () {
        $(this).closest('tr').remove();
    });

    // Client → Yard Dropdown
    $('#client_id').on('change', function () {
        let clientId = $(this).val();
        $('#yardSelect').html('<option value="">Loading...</option>');

        if (clientId) {
            $.get("{{ route('projects.yardsByClient') }}", { client_id: clientId })
                .done(function (data) {
                    let options = '<option value="">Select Yard</option>';
                    data.forEach(function (yard) {
                        options += `<option value="${yard.id}">${yard.yard_name}</option>`;
                    });
                    $('#yardSelect').html(options);
                })
                .fail(function () {
                    $('#yardSelect').html('<option value="">Error loading yards</option>');
                });
        } else {
            $('#yardSelect').html('<option value="">Select Yard</option>');
        }
    });

});
</script>
