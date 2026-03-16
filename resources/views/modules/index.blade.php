@include('header')

<!-- Page Wrapper -->
<div class="page-wrapper">

    <div class="content">

        <!-- Page Header -->
        <div class="d-md-flex d-block align-items-center justify-content-between page-breadcrumb mb-3">
            <div class="my-auto">
                <h2 class="mb-1">Modules</h2>
            </div>
        </div>

        <!-- Module List -->
        <div class="card">

            <div class="card-header">
                <h5 class="mb-0">Module List</h5>
            </div>

            <div class="card-body">

                <div class="table-responsive">

                    <table id="modulesTable" class="table table-hover table-bordered">

                        <thead class="thead-light">
                            <tr>
                                <th width="60">#</th>
                                <th>Module Name</th>
                                <th>Slug</th>
                                <th>Route</th>
                                <th>Parent</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($modules as $module)

                                <tr>

                                    <td>{{ $loop->iteration }}</td>

                                    <td>
                                        <div class="d-flex align-items-center">

                                            @if($module->icon)
                                                <i class="{{ $module->icon }} me-2"></i>
                                            @endif

                                            <span>
                                                @if($module->parent_id)
                                                    &nbsp;&nbsp;&nbsp;&nbsp;↳
                                                @endif

                                                {{ $module->name }}
                                            </span>

                                        </div>
                                    </td>

                                    <td>{{ $module->slug }}</td>

                                    <td>
                                        <span class="badge bg-info">
                                            {{ $module->route }}
                                        </span>
                                    </td>

                                    <td>
                                        {{ $module->parent->name ?? '-' }}
                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="5" class="text-center">
                                        No modules found
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>

</div>
<!-- /Page Wrapper -->

@include('footer')


<!-- DataTable CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<!-- DataTable JS -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>


<script>

$(document).ready(function () {

    $('#modulesTable').DataTable({

        pageLength: 10,

        lengthMenu: [10, 25, 50, 100],

        ordering: true,

        searching: true,

        responsive: true,

        columnDefs: [
            { orderable: false, targets: 0 }
        ]

    });

});

</script>