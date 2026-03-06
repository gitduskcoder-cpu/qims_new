@include('header')

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

<div class="page-wrapper">
    <div class="content">

        <!-- Breadcrumb -->
        <div class="d-md-flex d-block align-items-center justify-content-between page-breadcrumb mb-3">
            <div>
                <h2 class="mb-1">Finance Categories</h2>
            </div>
            <div>
                <a href="#" data-bs-toggle="modal" data-bs-target="#add_category"
                   class="btn btn-primary d-flex align-items-center">
                    <i class="ti ti-circle-plus me-2"></i>Add Category
                </a>
            </div>
        </div>

        <!-- Table -->
        <div class="card">
            <div class="card-header">
                <h5>All Categories</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table datatable" data-page-length="25">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>Type</th>
                                <th>Group</th>
                                <th>Status</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($categories as $category)
                            <tr>
                                <td>{{ $category->id }}</td>
                                <td>{{ $category->name }}</td>
                                <td>
                                    <span class="badge bg-info">
                                        {{ $category->type }}
                                    </span>
                                </td>
                                <td>{{ $category->group->name ?? '-' }}</td>
                                <td>
                                    @if($category->status)
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-danger">Inactive</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <div class="action-icon d-inline-flex">

                                        <!-- Edit -->
                                        <a href="#"
                                           data-bs-toggle="modal"
                                           data-bs-target="#editCategoryModal"
                                           data-id="{{ $category->id }}"
                                           data-name="{{ $category->name }}"
                                           data-type="{{ $category->type }}"
                                           data-group="{{ $category->finance_group_id }}"
                                           data-status="{{ $category->status }}">
                                            <i class="ti ti-edit"></i>
                                        </a>

                                        <!-- Delete -->
                                        <form action="{{ route('finance.category.destroy',$category->id) }}"
                                              method="POST"
                                              class="ms-2"
                                              onsubmit="return confirm('Are you sure?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="border-0 bg-transparent">
                                                <i class="ti ti-trash text-danger"></i>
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

<!-- ================= ADD MODAL ================= -->

<div class="modal fade" id="add_category">
    <div class="modal-dialog modal-dialog-centered modal-md">
        <div class="modal-content">

            <form method="POST" action="{{ route('finance.category.store') }}">
                @csrf

                <div class="modal-header">
                    <h4>Add Category</h4>
                    <button type="button" class="btn-close"
                            data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <div class="mb-3">
                        <label class="form-label">Category Name</label>
                        <input type="text" name="name"
                               class="form-control"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Type</label>
                        <select name="type" class="form-control" required>
                            <option value="">Select Type</option>
                            <option value="Fixed">Fixed</option>
                            <option value="Variable">Variable</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Finance Group</label>
                        <select name="finance_group_id"
                                class="form-control" required>
                            <option value="">Select Group</option>
                            @foreach($groups as $group)
                                <option value="{{ $group->id }}">
                                    {{ $group->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-check form-switch">
                        <input class="form-check-input"
                               type="checkbox"
                               name="status"
                               value="1"
                               checked>
                        <label class="form-check-label">
                            Active Status
                        </label>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="submit"
                            class="btn btn-primary">
                        Save
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>

<!-- ================= EDIT MODAL ================= -->

<div class="modal fade" id="editCategoryModal">
    <div class="modal-dialog modal-dialog-centered modal-md">
        <div class="modal-content">

            <form method="POST" id="editCategoryForm">
                @csrf
                @method('PUT')

                <div class="modal-header">
                    <h4>Edit Category</h4>
                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <div class="mb-3">
                        <label class="form-label">Category Name</label>
                        <input type="text"
                               id="edit_name"
                               name="name"
                               class="form-control"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Type</label>
                        <select id="edit_type"
                                name="type"
                                class="form-control"
                                required>
                            <option value="Fixed">Fixed</option>
                            <option value="Variable">Variable</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Finance Group</label>
                        <select id="edit_group"
                                name="finance_group_id"
                                class="form-control"
                                required>
                            @foreach($groups as $group)
                                <option value="{{ $group->id }}">
                                    {{ $group->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-check form-switch">
                        <input class="form-check-input"
                               type="checkbox"
                               id="edit_status"
                               name="status"
                               value="1">
                        <label class="form-check-label">
                            Active Status
                        </label>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="submit"
                            class="btn btn-primary">
                        Update
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>

@include('footer')

<!-- ================= JS ================= -->

<script>
document.getElementById('editCategoryModal')
.addEventListener('show.bs.modal', function(event){

    const btn = event.relatedTarget;

    document.getElementById('edit_name').value = btn.dataset.name;
    document.getElementById('edit_type').value = btn.dataset.type;
    document.getElementById('edit_group').value = btn.dataset.group;
    document.getElementById('edit_status').checked =
        btn.dataset.status == 1;

    document.getElementById('editCategoryForm').action =
        "{{ route('finance.category.update', ':id') }}"
        .replace(':id', btn.dataset.id);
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
