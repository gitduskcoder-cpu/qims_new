@include('header')

<div class="page-wrapper">
    <div class="content">

        <!-- PAGE HEADER -->
        <div class="d-md-flex d-block align-items-center justify-content-between page-breadcrumb mb-3">
            <div class="my-auto mb-2">
                <h2 class="mb-1">Users</h2>
            </div>
        </div>

        <!-- RESPONSE MESSAGE -->
        <div id="responseMessage" class="alert d-none"></div>

        <!-- USERS TABLE -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Users List</h5>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">

                    <table class="table table-striped mb-0 datatable">
                        <thead class="thead-light">
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Phone</th>
                                <th width="80">Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($users as $user)
                                <tr>
                                    <td>{{ $user->username }}</td>
                                    <td>{{ $user->email }}</td>
                                    <td>
                                        <span class="badge bg-primary">
                                            {{ $user->user_role }}
                                        </span>
                                    </td>
                                    <td>{{ $user->phone }}</td>
                                    <td>
                                        <a href="#"
                                           class="text-primary editUserBtn"
                                           data-id="{{ $user->id }}"
                                           data-bs-toggle="modal"
                                           data-bs-target="#edit_user">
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
</div>


<!-- EDIT USER MODAL -->
<div class="modal fade" id="edit_user">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h4 class="mb-0">Edit User</h4>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form id="editUserForm">
                @csrf

                <input type="hidden" id="edit_user_id">

                <div class="modal-body">
                    <div class="row">

                        <!-- NAME -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Name</label>
                            <input type="text" id="edit_name" class="form-control">
                        </div>

                        <!-- EMAIL -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" id="edit_email" class="form-control">
                        </div>

                        <!-- PHONE -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Phone</label>
                            <input type="text" id="edit_mobileno" class="form-control">
                        </div>

                        <!-- ROLE -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Role</label>
                            <select id="edit_role" class="form-control">
                                <option value="">Select Role</option>
                                @foreach($roles as $role)
                                    <option value="{{ $role }}">{{ $role }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- PERMISSIONS -->
                        <div class="col-md-12 mt-2">
                            <div class="table-responsive">
                                <table class="table table-bordered text-center align-middle">

                                    <thead class="table-light">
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
                                                <td class="text-start">{{ $module->name }}</td>

                                                <td>
                                                    <input type="checkbox" class="permission-checkbox"
                                                        data-permission="{{ $module->slug }}.view"
                                                        value="{{ $module->slug }}.view">
                                                </td>
                                                <td>
                                                    <input type="checkbox" class="permission-checkbox"
                                                        data-permission="{{ $module->slug }}.add"
                                                        value="{{ $module->slug }}.add">
                                                </td>
                                                <td>
                                                    <input type="checkbox" class="permission-checkbox"
                                                        data-permission="{{ $module->slug }}.edit"
                                                        value="{{ $module->slug }}.edit">
                                                </td>
                                                <td>
                                                    <input type="checkbox" class="permission-checkbox"
                                                        data-permission="{{ $module->slug }}.delete"
                                                        value="{{ $module->slug }}.delete">
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>

                                </table>
                            </div>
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
</div>

@include('footer')


<script>

$(document).ready(function () {
    $('.datatable').DataTable();
});


/* SHOW MESSAGE */
function showMessage(message, type)
{
    $('#responseMessage')
        .removeClass('d-none alert-success alert-danger')
        .addClass('alert-' + type)
        .html(message);

    setTimeout(() => {
        $('#responseMessage').addClass('d-none');
    }, 4000);
}


/* LOAD USER */
$(document).on('click', '.editUserBtn', function () {

    let id = $(this).data('id');

    $('.permission-checkbox')
        .prop('checked', false)
        .removeClass('bg-success bg-danger');

    $.get("{{ route('users.edit', ':id') }}".replace(':id', id), function (res) {

        $('#edit_user_id').val(res.data.id);
        $('#edit_name').val(res.data.username);
        $('#edit_email').val(res.data.email);
        $('#edit_mobileno').val(res.data.phone);
        $('#edit_role').val(res.data.user_role);

        // ROLE
        res.role_permissions.forEach(function (p) {
            $('[data-permission="' + p + '"]').prop('checked', true);
        });

        // REMOVE (red)
        res.user_remove_permissions.forEach(function (p) {
            $('[data-permission="' + p + '"]')
                .prop('checked', false)
                .addClass('bg-danger');
        });

        // ADD (green)
        res.user_add_permissions.forEach(function (p) {
            $('[data-permission="' + p + '"]')
                .prop('checked', true)
                .addClass('bg-success');
        });

    });

});


/* ROLE CHANGE */
$('#edit_role').change(function () {

    let role = $(this).val();

    $('.permission-checkbox')
        .prop('checked', false)
        .removeClass('bg-success bg-danger');

    if (role) {
        $.get("/get-role-permissions/" + role, function (permissions) {

            permissions.forEach(function (p) {
                $('[data-permission="' + p + '"]').prop('checked', true);
            });

        });
    }

});


/* UPDATE USER */
$('#editUserForm').submit(function (e) {

    e.preventDefault();

    let id = $('#edit_user_id').val();
    let permissions = [];

    $('.permission-checkbox:checked').each(function () {
        permissions.push($(this).val());
    });

    $.ajax({

        url: "{{ route('users.update', ':id') }}".replace(':id', id),
        type: "POST",

        data: {
            _token: "{{ csrf_token() }}",
            name: $('#edit_name').val(),
            email: $('#edit_email').val(),
            mobileno: $('#edit_mobileno').val(),
            role: $('#edit_role').val(),
            permissions: permissions
        },

        success: function (res) {

            $('#edit_user').modal('hide');

            showMessage(res.message, 'success');

            setTimeout(() => {
                location.reload();
            }, 1500);
        },

        error: function (xhr) {

            let errorMsg = "Something went wrong";

            if (xhr.responseJSON && xhr.responseJSON.errors) {

                errorMsg = '';

                $.each(xhr.responseJSON.errors, function (key, value) {
                    errorMsg += value[0] + '<br>';
                });
            }

            showMessage(errorMsg, 'danger');
        }

    });

});

</script>