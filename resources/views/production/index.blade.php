@include('header')

<div class="page-wrapper">
    <div class="content container-fluid mt-4">

        <!-- Page Header -->
        <div class="d-flex justify-content-between mb-3">
            <h2>Production Entry</h2>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addProduction">
                <i class="ti ti-circle-plus me-1"></i> Add Production
            </button>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif


        <!-- Production Table -->
        <div class="card">
            <div class="card-body">
                <table class="table table-bordered" id="productionTable">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Employee</th>
                            <th>Project</th>
                            <th>Sub Project</th>
                            <th>Hours</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($productions as $row)
                            <tr>
                                <td>{{ \Carbon\Carbon::parse($row->production_date)->format('d-m-Y') }}</td>
                                <td>{{ $row->employee->username }} -- {{ $row->employee->employee_id }}</td>
                                <td>{{ $row->project->project_code }}</td>
                                <td>
                                    {{ $row->subProject->sub_project_code }}
                                    - {{ $row->subProject->name }}
                                </td>
                                <td>{{ $row->production_hours }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>

<!-- ================= ADD PRODUCTION MODAL ================= -->
<div class="modal fade" id="addProduction" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">

            <form method="POST" action="{{ route('production.store') }}">
                @csrf

                <div class="modal-header">
                    <h5 class="modal-title">Add Production Entry</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="row">

                        <!-- Date -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Production Date</label>
                                <input
                                    type="date"
                                    name="production_date"
                                    class="form-control"
                                    required
                                    max="{{ date('Y-m-d') }}"
                                >
                        </div>

                        <!-- Employee -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Employee</label>
                            <select name="employee_id" class="form-control" required>
                                <option value="">-- Select Employee --</option>
                                @foreach($employees as $emp)
                                    <option value="{{ $emp->id }}">{{ $emp->username }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Project -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Project</label>
                            <select name="project_id" id="project_id" class="form-control" required>
                                <option value="">-- Select Project --</option>
                                @foreach($projects as $project)
                                    <option value="{{ $project->id }}">
                                        {{ $project->project_code }} - {{ $project->name ?? '' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Sub Project -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Sub Project</label>
                            <select name="sub_project_id" id="sub_project_id" class="form-control" required>
                                <option value="">-- Select Sub Project --</option>
                            </select>
                        </div>

                        <!-- Hours -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Production Hours</label>
                            <input type="number" step="0.01" name="production_hours" class="form-control" required>
                        </div>

                        <!-- Remarks -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Remarks</label>
                            <textarea name="remarks" class="form-control"></textarea>
                        </div>

                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>

            </form>

        </div>
    </div>
</div>

@include('footer')

<!-- ================= SCRIPT ================= -->
<script>
$(document).ready(function () {

    $('#productionTable').DataTable();

    $('#project_id').on('change', function () {
        let projectId = $(this).val();
        let subProject = $('#sub_project_id');

        subProject.html('<option value="">Loading...</option>');

        if (!projectId) {
            subProject.html('<option value="">-- Select Sub Project --</option>');
            return;
        }

        $.ajax({
            url: "{{ url('projects') }}/" + projectId + "/sub-projects",
            type: "GET",
            success: function (data) {
                let options = '<option value="">-- Select Sub Project --</option>';

                data.forEach(function (item) {
                    options += `
                        <option value="${item.id}">
                            ${item.sub_project_code} | ${item.name} | ${item.description ?? ''}
                        </option>
                    `;
                });

                subProject.html(options);
            },
            error: function () {
                subProject.html('<option value="">Failed to load sub projects</option>');
            }
        });
    });

});
</script>
