@include('header')

<div class="page-wrapper">
    <div class="content">

        <!-- Breadcrumb -->
        <div class="d-md-flex d-block align-items-center justify-content-between page-breadcrumb mb-3">
            <div class="my-auto mb-2">
                <h2 class="mb-1">Projects</h2>
            </div>
            <div class="d-flex my-xl-auto right-content align-items-center flex-wrap">
                <div class="mb-2">
                    <a href="{{ route('projects.create') }}" class="btn btn-primary d-flex align-items-center">
                        <i class="ti ti-circle-plus me-2"></i>Add Project
                    </a>
                </div>
            </div>
        </div>
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif
        <!-- Project Table -->
        <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between flex-wrap row-gap-3">
                <h5>Project List</h5>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table" id="projectsTable">
                        <thead>
                            <tr>
                                <th>Project Code</th>
                                <th>Project Name</th>
                                <th>Sub Projects</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($projects as $project)
                                <tr data-id="{{ $project->id }}">
                                    <td>{{ $project->project_code }}</td>
                                    <td>{{ $project->name }}</td>
                                    <td>
                                        <strong>{{ $project->subProjects->count() }} Sub Project(s)</strong>
                                        @if($project->subProjects->count() > 0)
                                            <ul class="mb-0 ps-3">
                                                @foreach($project->subProjects as $sub)
                                                    <li>{{ $sub->sub_project_code }} - {{ $sub->name }}</li>
                                                @endforeach
                                            </ul>
                                        @endif
                                    </td>                                    <td>
                                        <div class="action-icon d-inline-flex">
                                            <a href="{{ route('projects.show',$project->id) }}" class="me-2">
                                                <i class="ti ti-eye"></i>
                                            </a>

                                            <a href="{{ route('projects.edit',$project->id) }}" class="me-2">
                                                <i class="ti ti-edit"></i>
                                            </a>

                                            <form method="POST"
                                                  action="{{ route('projects.destroy',$project->id) }}"
                                                  class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        onclick="return confirm('Delete this project?')"
                                                        class="border-0 bg-transparent p-0">
                                                    <i class="ti ti-trash"></i>
                                                </button>
                                            </form>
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
</div>

@include('footer')
<script>
$(document).ready(function() {
    $('#projectsTable').DataTable({
        responsive: true,
        autoWidth: false,
        columnDefs: [
            { orderable: false, targets: 3 }
        ]
    });
});
</script>
