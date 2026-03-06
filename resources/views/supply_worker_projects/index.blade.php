@include('header')

<div class="page-wrapper">
    <div class="content">

        <!-- Breadcrumb -->
        <div class="d-md-flex d-block align-items-center justify-content-between page-breadcrumb mb-3">
            <div class="my-auto mb-2">
                <h2 class="mb-1">Supply Worker Projects</h2>
            </div>
            <div class="d-flex my-xl-auto right-content align-items-center flex-wrap">
                <div class="mb-2">
                    <a href="{{ route('supply.projects.create') }}" 
                       class="btn btn-primary d-flex align-items-center">
                        <i class="ti ti-circle-plus me-2"></i> Add Project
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
            <div class="card-header">
                <h5 class="mb-0">Project List</h5>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered" id="supplyProjectsTable">
                        <thead class="table-light">
                            <tr class="text-center">
                                <th>Project Code</th>
                                <th>Project Name</th>
                                <th>Client Name</th>
                                <th>Representative</th>
                                <th>Start Date</th>
                                <th>End Date</th>
                                <th>Status</th>
                                <th width="140">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($projects as $project)
                                <tr>
                                    <td>{{ $project->project_code }}</td>
                                    <td>{{ $project->project_name }}</td>
                                    <td>{{ $project->client->company_name ?? '-' }}</td>
                                    <td>{{ $project->representative->username ?? '-' }}</td>
                                    <td>{{ $project->start_date ? $project->start_date->format('d-m-Y') : '-' }}</td>
                                    <td>{{ $project->end_date ? $project->end_date->format('d-m-Y') : '-' }}</td>
                                    <td class="text-center">
                                        <span class="badge bg-{{ $project->status == 'Active' ? 'success' : 'secondary' }}">
                                            {{ $project->status ?? 'Active' }}
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <div class="d-flex align-items-center gap-2 justify-content-center">

                                            <!--Members-->
                                            <a href="{{ route('supply.project.member',$project->id) }}"
                                               class="text-primary" title="Assign Employees"><i class="ti ti-users"></i></a>

                                            <!-- Edit -->
                                            <a href="{{ route('supply.projects.edit', $project->id) }}" 
                                               class="text-decoration-none text-primary" 
                                               title="Edit Project">
                                                <i class="ti ti-edit"></i>
                                            </a>

                                            <!-- Delete -->
                                            <form action="{{ route('supply.projects.destroy', $project->id) }}" 
                                                  method="POST" 
                                                  class="d-inline delete-form">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button" 
                                                        class="btn btn-link p-0 text-danger delete-project" 
                                                        title="Delete Project">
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

    $('#supplyProjectsTable').DataTable({
        responsive: true,
        autoWidth: false,
        columnDefs: [
            { orderable: false, targets: 3 }
        ]
    });

    document.querySelectorAll('.delete-project').forEach(btn => {
        btn.addEventListener('click', function () {

            let form = this.closest('form');

            Swal.fire({
                title: 'Are you sure?',
                text: "This project will be permanently deleted.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                confirmButtonText: 'Yes, delete',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });

        });
    });

});
</script>