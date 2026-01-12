@include('header')

<div class="page-wrapper">
    <div class="content">

        <!-- Breadcrumb -->
        <div class="d-md-flex d-block align-items-center justify-content-between page-breadcrumb mb-3">
            <div class="my-auto mb-2">
                <h2 class="mb-1">Project Details</h2>
            </div>
            <div>
                <a href="{{ route('projects.index') }}" class="btn btn-light">
                    <i class="ti ti-arrow-left"></i> Back
                </a>
            </div>
        </div>

        <!-- Project Info -->
        <div class="card mb-3">
            <div class="card-header">
                <h5>Project Information</h5>
            </div>
            <div class="card-body">
                <p><strong>Project Code:</strong> {{ $project->project_code }}</p>
                <p><strong>Project Name:</strong> {{ $project->name }}</p>
                <p><strong>Description:</strong> {{ $project->description ?? '-' }}</p>
            </div>
        </div>

        <!-- Sub Projects Table -->
        <div class="card">
            <div class="card-header">
                <h5>Sub Projects</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Sub Project Code</th>
                                <th>Name</th>
                                <th>Description</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($project->subProjects as $sub)
                                <tr>
                                    <td>{{ $sub->sub_project_code }}</td>
                                    <td>{{ $sub->name }}</td>
                                    <td>{{ $sub->description ?? '-' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center">No sub-projects found</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>

@include('footer')
