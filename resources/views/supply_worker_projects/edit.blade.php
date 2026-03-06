@include('header')

<div class="page-wrapper">
    <div class="content">

        <!-- Breadcrumb -->
        <div class="d-md-flex d-block align-items-center justify-content-between page-breadcrumb mb-3">
            <div class="my-auto mb-2">
                <h2 class="mb-1">Edit Supply Worker Project</h2>
            </div>

            <div>
                <a href="{{ route('supply.projects.index') }}" class="btn btn-secondary">
                    <i class="ti ti-arrow-left me-2"></i> Back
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

        <!-- Form Card -->
        <div class="card">
            <div class="card-header">
                <h5>Edit Project</h5>
            </div>

            <div class="card-body">

                <form action="{{ route('supply.projects.update', $project->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row">

                        <!-- Project Code -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Project Code</label>
                            <input type="text"
                                   name="project_code"
                                   class="form-control"
                                   value="{{ old('project_code', $project->project_code) }}"
                                   required>
                        </div>

                        <!-- Project Name -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Project Name</label>
                            <input type="text"
                                   name="project_name"
                                   class="form-control"
                                   value="{{ old('project_name', $project->project_name) }}"
                                   required>
                        </div>

                        <!-- Client -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Client</label>
                            <select name="client_id" class="form-control">
                                <option value="">Select Client</option>

                                @foreach($clients as $client)
                                    <option value="{{ $client->id }}"
                                        {{ old('client_id', $project->client_id) == $client->id ? 'selected' : '' }}>
                                        {{ $client->name ?? $client->client_name }}
                                    </option>
                                @endforeach

                            </select>
                        </div>

                        <!-- Representative -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Representative</label>
                            <select name="representative_id" class="form-control">
                                <option value="">Select Representative</option>

                                @foreach($employees as $employee)
                                    <option value="{{ $employee->id }}"
                                        {{ old('representative_id', $project->representative_id) == $employee->id ? 'selected' : '' }}>
                                        {{ $employee->username }}
                                    </option>
                                @endforeach

                            </select>
                        </div>

                        <!-- Start Date -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Start Date</label>
                            <input type="date"
                                   name="start_date"
                                   class="form-control"
                                   value="{{ old('start_date', optional($project->start_date)->format('Y-m-d')) }}">
                        </div>

                        <!-- End Date -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">End Date</label>
                            <input type="date"
                                   name="end_date"
                                   class="form-control"
                                   value="{{ old('end_date', optional($project->end_date)->format('Y-m-d')) }}">
                        </div>

                         <!-- Status -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-control">
                                <option value="Active" {{ old('status', $project->status) == 'Active' ? 'selected' : '' }}>Active</option>
                                <option value="Closed" {{ old('status', $project->status) == 'Closed' ? 'selected' : '' }}>Closed</option>
                            </select>
                        </div>
                        
                    </div>

                    <div class="mt-3">
                        <button type="submit" class="btn btn-primary">
                            <i class="ti ti-device-floppy me-1"></i> Update Project
                        </button>

                        <a href="{{ route('supply.projects.index') }}" class="btn btn-light">
                            Cancel
                        </a>
                    </div>

                </form>

            </div>
        </div>

    </div>
</div>

@include('footer')