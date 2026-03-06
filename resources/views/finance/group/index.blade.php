@include('header')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

<div class="page-wrapper">
    <div class="content">

        <!-- Breadcrumb -->
        <div class="d-md-flex d-block align-items-center justify-content-between page-breadcrumb mb-3">
            <h2 class="mb-1">Finance Groups</h2>
            <a href="#" data-bs-toggle="modal" data-bs-target="#add_group" class="btn btn-primary">
                <i class="ti ti-circle-plus me-2"></i>Add Group
            </a>
        </div>

        <!-- Groups Table -->
        <div class="card">
            <div class="card-header"><h5>All Groups</h5></div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table datatable">
                        <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Type</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($groups as $group)
                            <tr>
                                <td>{{ $group->id }}</td>
                                <td>{{ $group->name }}</td>
                               <td>{{ $group->type ?? '-' }}</td>
                                <td>
                                    @if($group->status)
                                        <span class="badge badge-success">Active</span>
                                    @else
                                        <span class="badge badge-danger">Inactive</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="action-icon d-inline-flex">
                                        <!-- Edit -->
                                        <a href="#" data-bs-toggle="modal" data-bs-target="#editGroupModal"
                                           data-id="{{ $group->id }}"
                                           data-name="{{ $group->name }}"
                                           data-type="{{ $group->type }}"
                                           data-status="{{ $group->status }}">
                                            <i class="ti ti-edit"></i>
                                        </a>
                                        <!-- Delete -->
                                        <form action="{{ route('finance.group.destroy', $group->id) }}" method="POST" class="ms-2" onsubmit="return confirm('Are you sure?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="border-0 bg-transparent"><i class="ti ti-trash"></i></button>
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

<!-- Add Group Modal -->
<div class="modal fade" id="add_group">
    <div class="modal-dialog modal-dialog-centered modal-md">
        <div class="modal-content">
            <form method="POST" action="{{ route('finance.group.store') }}">
                @csrf
                <div class="modal-header"><h4>Add Group</h4><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <input class="form-control mb-3" name="name" placeholder="Group Name" required>
                    <input class="form-control mb-3" name="type" placeholder="Type (Income/Expense)">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="status" value="1" checked>
                        <label class="form-check-label">Active Status</label>
                    </div>
                </div>
                <div class="modal-footer"><button class="btn btn-primary">Save</button></div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Group Modal -->
<div class="modal fade" id="editGroupModal">
    <div class="modal-dialog modal-dialog-centered modal-md">
        <div class="modal-content">
            <form method="POST" id="editGroupForm">
                @csrf
                @method('PUT')
                <div class="modal-header"><h4>Edit Group</h4><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <input class="form-control mb-3" id="edit_name" name="name" required>
                    <input class="form-control mb-3" id="edit_type" name="type" >
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" id="edit_status" name="status" value="1">
                        <label class="form-check-label">Active Status</label>
                    </div>
                </div>
                <div class="modal-footer"><button class="btn btn-primary">Update</button></div>
            </form>
        </div>
    </div>
</div>

@include('footer')

<script>
document.getElementById('editGroupModal').addEventListener('show.bs.modal', function(event) {
    const btn = event.relatedTarget;
    const form = document.getElementById('editGroupForm');

    // Fill form inputs
    document.getElementById('edit_name').value = btn.dataset.name;
    document.getElementById('edit_type').value = btn.dataset.type;
    document.getElementById('edit_status').checked = btn.dataset.status == 1;

    // Correct route for update
    form.action = "{{ route('finance.group.update', ':id') }}".replace(':id', btn.dataset.id);
});


@if(session('success'))
    toastr.success("{{ session('success') }}");
@endif
@if(session('error'))
    toastr.error("{{ session('error') }}");
@endif

toastr.options = {
    "closeButton": true,
    "progressBar": true,
    "positionClass": "toast-top-right",
    "timeOut": "3000"
};
</script>
