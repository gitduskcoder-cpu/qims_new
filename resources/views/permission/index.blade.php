@include('header')

<div class="page-wrapper">
    <div class="content">

```
    <!-- PAGE HEADER -->
    <div class="d-md-flex d-block align-items-center justify-content-between page-breadcrumb mb-3">
        <div class="my-auto mb-2">
            <h2 class="mb-1">Role Permission</h2>
        </div>

        <div class="mb-2">
            <a href="#" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addRole">
                <i class="ti ti-circle-plus me-2"></i> Add Role Permission
            </a>
        </div>
    </div>

    <!-- RESPONSE MESSAGE -->
    <div id="responseMessage" class="alert d-none"></div>


    <!-- ROLE TABLE -->
    <div class="card">

        <div class="card-header">
            <h5>Role Permission List</h5>
        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table id="roleTable" class="table table-bordered table-hover">

                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Role</th>
                            <th>Permissions</th>
                            <th width="80">Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach ($roles as $role)

                            <tr>

                                <td>{{ $loop->iteration }}</td>

                                <td>{{ $role->name }}</td>

                                <td>

                                    @if ($role->permissions->count())

                                        @php
                                            $grouped = [];

                                            foreach ($role->permissions as $perm) {

                                                [$module, $action] = explode('.', $perm->name);

                                                $moduleData = $modules->firstWhere('slug', $module);
                                                $moduleName = $moduleData->name ?? ucfirst($module);

                                                $grouped[$moduleName][] = ucfirst($action);
                                            }
                                        @endphp

                                        @foreach ($grouped as $module => $actions)

                                            <div class="mb-1">

                                                <strong>{{ $module }} :</strong>

                                                @foreach ($actions as $action)
                                                    <span class="badge bg-primary">
                                                        {{ $action }}
                                                    </span>
                                                @endforeach

                                            </div>

                                        @endforeach

                                    @endif

                                </td>

                                <td>
                                    <a href="#"
                                       class="text-primary editRoleBtn"
                                       data-id="{{ $role->id }}"
                                       data-bs-toggle="modal"
                                       data-bs-target="#editRole">

                                        <i class="ti ti-edit"></i>

                                    </a>
                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>
```

</div>

<!-- ADD ROLE MODAL -->

<div class="modal fade" id="addRole">

```
<div class="modal-dialog modal-lg modal-dialog-centered">

    <div class="modal-content">

        <div class="modal-header">
            <h4>Add Role Permission</h4>
            <button class="btn-close" data-bs-dismiss="modal"></button>
        </div>


        <form id="addRoleForm">

            @csrf

            <div class="modal-body">

                <div class="row">

                    <div class="col-md-6 mb-3">

                        <label>Role</label>

                        <select name="role" class="form-control" required>
                            <option value="">Select</option>
                            <option value="Admin">Admin</option>
                            <option value="Manager">Manager</option>
                            <option value="Employee">Employee</option>
                        </select>

                    </div>


                    @php
                        $actions = ['view', 'add', 'edit', 'delete'];
                    @endphp


                    <div class="col-md-12">

                        <table class="table table-bordered text-center">

                            <thead>
                                <tr>
                                    <th class="text-start">Module</th>

                                    @foreach ($actions as $action)
                                        <th>{{ ucfirst($action) }}</th>
                                    @endforeach
                                </tr>
                            </thead>

                            <tbody>

                                @foreach ($modules as $module)

                                    <tr>

                                        <td class="text-start">
                                            @if ($module->parent_id) ↳ @endif
                                            {{ $module->name }}
                                        </td>

                                        @foreach ($actions as $action)

                                            <td>
                                                <input type="checkbox"
                                                       name="permissions[]"
                                                       value="{{ $module->slug }}.{{ $action }}">
                                            </td>

                                        @endforeach

                                    </tr>

                                @endforeach

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>


            <div class="modal-footer">

                <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                    Cancel
                </button>

                <button type="submit" class="btn btn-primary">
                    Save
                </button>

            </div>

        </form>

    </div>

</div>
```

</div>

<!-- EDIT ROLE MODAL -->

<div class="modal fade" id="editRole">

```
<div class="modal-dialog modal-lg modal-dialog-centered">

    <div class="modal-content">

        <div class="modal-header">
            <h4>Edit Role Permission</h4>
            <button class="btn-close" data-bs-dismiss="modal"></button>
        </div>


        <form id="editRoleForm">

            @csrf

            <input type="hidden" id="edit_role_id">

            <div class="modal-body">

                <div class="row">

                    <div class="col-md-6 mb-3">

                        <label>Role</label>

                        <input type="text"
                               id="edit_role_name"
                               class="form-control">

                    </div>


                    <div class="col-md-12">

                        <table class="table table-bordered text-center">

                            <thead>
                                <tr>
                                    <th class="text-start">Module</th>
                                    <th>View</th>
                                    <th>Add</th>
                                    <th>Edit</th>
                                    <th>Delete</th>
                                </tr>
                            </thead>

                            <tbody>

                                @foreach ($modules as $module)

                                    <tr>

                                        <td class="text-start">
                                            {{ $module->name }}
                                        </td>

                                        <td>
                                            <input type="checkbox"
                                                   class="edit-permission"
                                                   value="{{ $module->slug }}.view"
                                                   data-permission="{{ $module->slug }}.view">
                                        </td>

                                        <td>
                                            <input type="checkbox"
                                                   class="edit-permission"
                                                   value="{{ $module->slug }}.add"
                                                   data-permission="{{ $module->slug }}.add">
                                        </td>

                                        <td>
                                            <input type="checkbox"
                                                   class="edit-permission"
                                                   value="{{ $module->slug }}.edit"
                                                   data-permission="{{ $module->slug }}.edit">
                                        </td>

                                        <td>
                                            <input type="checkbox"
                                                   class="edit-permission"
                                                   value="{{ $module->slug }}.delete"
                                                   data-permission="{{ $module->slug }}.delete">
                                        </td>

                                    </tr>

                                @endforeach

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>


            <div class="modal-footer">

                <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                    Cancel
                </button>

                <button type="submit" class="btn btn-primary">
                    Update
                </button>

            </div>

        </form>

    </div>

</div>
```

</div>

@include('footer')

<script>

$(document).ready(function () {

    $('#roleTable').DataTable({
        pageLength: 10,
        ordering: false
    });

});


/* MESSAGE FUNCTION */

function showMessage(message, type)
{
    $('#responseMessage')
        .removeClass('d-none alert-success alert-danger')
        .addClass('alert-' + type)
        .text(message);

    setTimeout(function () {
        $('#responseMessage').addClass('d-none');
    }, 4000);
}


/* CLOSE MODAL + SHOW MESSAGE */

function closeModalAndMessage(modalId, message, type)
{
    let modalElement = document.querySelector(modalId);

    let modal = bootstrap.Modal.getInstance(modalElement);

    if (!modal) {
        modal = new bootstrap.Modal(modalElement);
    }

    modal.hide();

    showMessage(message, type);

    setTimeout(function () {
        location.reload();
    }, 800);
}

/* ADD ROLE */

$('#addRoleForm').submit(function (e) {

    e.preventDefault();

    $.ajax({

        url: "{{ route('permissions.store') }}",
        type: "POST",
        data: $(this).serialize(),

        success: function (res) {

            closeModalAndMessage('#addRole', res.message, 'success');

        },

        error: function (xhr) {

            let msg = "Something went wrong";

            if (xhr.responseJSON && xhr.responseJSON.message) {
                msg = xhr.responseJSON.message;
            }

            closeModalAndMessage('#addRole', msg, 'danger');


        }

    });

});



/* LOAD EDIT DATA */

$(document).on('click', '.editRoleBtn', function () {

    let id = $(this).data('id');

    $('.edit-permission').prop('checked', false);

    $.get("{{ url('permissions') }}/" + id + "/edit", function (res) {

        $('#edit_role_id').val(res.data.id);
        $('#edit_role_name').val(res.data.name);

        res.permissions.forEach(function (permission) {

            $('.edit-permission[data-permission="' + permission + '"]')
                .prop('checked', true);

        });

    });

});



/* UPDATE ROLE */

$('#editRoleForm').submit(function (e) {

    e.preventDefault();

    let id = $('#edit_role_id').val();
    let permissions = [];

    $('.edit-permission:checked').each(function () {
        permissions.push($(this).val());
    });


    $.ajax({

        url: "{{ url('permissions') }}/" + id + "/update",
        type: "POST",

        data: {
            _token: "{{ csrf_token() }}",
            role: $('#edit_role_name').val(),
            permissions: permissions
        },

        success: function (res) {

            closeModalAndMessage('#editRole', res.message, 'success');

        },

        error: function (xhr) {

            let msg = "Update failed";

            if (xhr.responseJSON && xhr.responseJSON.message) {
                msg = xhr.responseJSON.message;
            }

            showMessage(msg, 'danger');

        }

    });

});

</script>
