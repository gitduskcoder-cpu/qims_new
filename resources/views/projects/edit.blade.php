@include('header')

<div class="page-wrapper">
    <div class="content">

        <!-- Breadcrumb -->
        <div class="d-md-flex d-block align-items-center justify-content-between page-breadcrumb mb-3">
            <div class="my-auto mb-2">
                <h2 class="mb-1">Edit Project</h2>
            </div>
            <div>
                <a href="{{ route('projects.index') }}" class="btn btn-light">
                    <i class="ti ti-arrow-left"></i> Back
                </a>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('projects.update', $project->id) }}" id="editProjectForm">
            @csrf
            @method('PUT')

            <!-- Project Details -->
            <div class="card mb-3">
                <div class="card-header"><h5>Project Information</h5></div>
                <div class="card-body">
                    <div class="row">

                        <div class="col-md-4 mb-3">
                            <label class="form-label">Project Code <span class="text-danger">*</span></label>
                            <input type="text" name="project_code" class="form-control"
                                   value="{{ old('project_code', $project->project_code) }}" required>
                        </div>

                        <div class="col-md-8 mb-3">
                            <label class="form-label">Project Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control"
                                   value="{{ old('name', $project->name) }}" required>
                        </div>

                        <div class="col-md-12 mb-3">
                            <label class="form-label">Description</label>
                            <textarea name="description" class="form-control" rows="3">{{ old('description', $project->description) }}</textarea>
                        </div>

                        <!-- Client -->
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Client <span class="text-danger">*</span></label>
                            <select name="client_id" class="form-control" required>
                                <option value="">Select Client</option>
                                @foreach($clients as $client)
                                    <option value="{{ $client->id }}" {{ old('client_id', $project->client_id) == $client->id ? 'selected' : '' }}>
                                        {{ $client->company_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Yards -->
                        <div class="col-md-4 mb-3">
                        <label class="form-label">Yard Name<span class="text-danger">*</span></label>
                        <select name="yard_id" id="yardSelect" class="form-control">
                            <option value="">Select Yard</option>
                            @foreach($yards as $yard)
                                <option value="{{ $yard->id }}"
                                    {{ $project->yard_id == $yard->id ? 'selected' : '' }}>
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
                                    <option value="{{ $employee->id }}" {{ old('representative_id', $project->representative_id) == $employee->id ? 'selected' : '' }}>
                                        {{ $employee->username }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Work Order No -->
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Work Order No</label>
                            <input type="text" name="work_order_no" class="form-control"
                                   value="{{ old('work_order_no', $project->work_order_no) }}">
                        </div>

                        <!-- Work Order Date -->
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Work Order Date</label>
                            <input type="date" name="work_order_date" class="form-control"
                                   value="{{ old('work_order_date', $project->work_order_date?->format('Y-m-d')) }}">
                        </div>

                        <!-- Start Date -->
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Start Date</label>
                            <input type="date" name="start_date" class="form-control"
                                   value="{{ old('start_date', $project->start_date?->format('Y-m-d')) }}">
                        </div>

                        <!-- End Date -->
                        <div class="col-md-4 mb-3">
                            <label class="form-label">End Date</label>
                            <input type="date" name="end_date" class="form-control"
                                   value="{{ old('end_date', $project->end_date?->format('Y-m-d')) }}">
                        </div>

                    </div>
                </div>
            </div>

            <!-- Sub Projects -->
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <h5>Sub Projects</h5>
                    <button type="button" class="btn btn-sm btn-primary" id="addSub">
                        <i class="ti ti-plus"></i> Add Sub Project
                    </button>
                </div>
                <div class="card-body" id="subWrapper">
                    @foreach($project->subProjects as $i => $sub)
                        <div class="row sub-row mb-2">
                            <div class="col-md-3">
                                <input type="text" name="sub_projects[{{ $i }}][sub_project_code]"
                                       value="{{ old("sub_projects.$i.sub_project_code", $sub->sub_project_code) }}"
                                       class="form-control" required>
                            </div>
                            <div class="col-md-4">
                                <input type="text" name="sub_projects[{{ $i }}][name]"
                                       value="{{ old("sub_projects.$i.name", $sub->name) }}"
                                       class="form-control" required>
                            </div>
                            <div class="col-md-4">
                                <input type="text" name="sub_projects[{{ $i }}][description]"
                                       value="{{ old("sub_projects.$i.description", $sub->description) }}"
                                       class="form-control">
                            </div>
                            <div class="col-md-1">
                                <button type="button" class="btn btn-danger removeSub">
                                    <i class="ti ti-trash"></i>
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Submit -->
            <div class="text-end mt-3">
                <button type="submit" class="btn btn-success">Update Project</button>
            </div>

        </form>
    </div>
</div>

@include('footer')

<script>
$(document).ready(function () {
    let index = {{ $project->subProjects->count() }};

    $('#addSub').click(function () {
        $('#subWrapper').append(`
            <div class="row sub-row mb-2">
                <div class="col-md-3">
                    <input type="text" name="sub_projects[${index}][sub_project_code]"
                           class="form-control" placeholder="Code" required>
                </div>
                <div class="col-md-4">
                    <input type="text" name="sub_projects[${index}][name]"
                           class="form-control" placeholder="Name" required>
                </div>
                <div class="col-md-4">
                    <input type="text" name="sub_projects[${index}][description]"
                           class="form-control" placeholder="Description">
                </div>
                <div class="col-md-1">
                    <button type="button" class="btn btn-danger removeSub">
                        <i class="ti ti-trash"></i>
                    </button>
                </div>
            </div>
        `);
        index++;
    });

    $(document).on('click', '.removeSub', function () {
        $(this).closest('.sub-row').remove();
    });

    // Form validation for duplicate sub_project_code
    $('#editProjectForm').submit(function(e) {
        let codes = [];
        let duplicateFound = false;

        $('#subWrapper .sub-row').each(function() {
            let code = $(this).find('input[name*="[sub_project_code]"]').val().trim();
            if(codes.includes(code)) {
                duplicateFound = true;
                return false; // break
            }
            codes.push(code);
        });

        if(duplicateFound) {
            alert("Duplicate Sub Project Code found! Please correct it.");
            e.preventDefault();
            return false;
        }

        if($('input[name="project_code"]').val().trim() === '') {
            alert("Project Code is required!");
            e.preventDefault();
            return false;
        }
    });
});
</script>
