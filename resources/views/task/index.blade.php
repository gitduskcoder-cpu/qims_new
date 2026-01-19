@include('header')

<div class="page-wrapper">
<div class="content">

{{-- PAGE HEADER --}}
<div class="d-md-flex justify-content-between mb-3">
    <h2>Employee Task Module</h2>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addTaskModal">
        <i class="ti ti-circle-plus me-1"></i>Add Task
    </button>
</div>

<div class="card">
<div class="card-header">
    <h5>Task List</h5>
</div>

<div class="card-body p-0">
<table class="table datatable">
<thead>
<tr>
    <th>TASK CATEGORY</th>
    <th>RELATED TO</th>
    <th>TASK ASSIGN DATE</th>
    <th>DUE DATE</th>
    <th>EMPLOYEE</th>
    <th>PRIORITY</th>
    <th>STATUS</th>
    <th>ACTION</th>
</tr>
</thead>

<tbody>
@foreach($tasks as $task)
<tr>
<td>
@php
$cat = [
 'Task'=>['badge-info-transparent','ti ti-subtask'],
 'Meeting'=>['badge-pink-transparent','ti ti-device-computer-camera'],
 'Calls'=>['badge-purple-transparent','ti ti-phone'],
 'Email'=>['badge-warning-transparent','ti ti-mail'],
][$task->category] ?? null;
@endphp

@if($cat)
<span class="badge {{ $cat[0] }}">
<i class="{{ $cat[1] }} me-1"></i>{{ $task->category }}
</span>
@endif
</td>

<td>{{ $task->title }}</td>
<td>{{ \Carbon\Carbon::parse($task->start_date)->format('d-m-Y') }}</td>
<td>{{ \Carbon\Carbon::parse($task->due_date)->format('d-m-Y') }}</td>
<td>{{ $task->employee->username ?? '-' }}</td>

<td>
<span class="badge {{ $task->priority=='High'?'badge-danger':($task->priority=='Medium'?'badge-warning':'badge-success') }}">
{{ $task->priority }}
</span>
</td>
@php
$statusColors = [
    'Completed' => 'badge-success',
    'Inprogress' => 'badge-info',
    'Pending' => 'badge-warning',
    'Open' => 'badge-dark',
    'Onhold' => 'badge-secondary',
];
@endphp

<td>
<span class="badge {{ $statusColors[$task->status] ?? 'badge-light' }} d-inline-flex align-items-center">
    <i class="ti ti-point-filled me-1"></i>{{ $task->status }}
</span>
</td>

<td>
<div>
    <!-- View Icon -->
    <a href="javascript:void(0)"
       data-bs-toggle="modal"
       data-bs-target="#viewTaskModal"
       data-task='@json($task)'>
       <i class="ti ti-eye me-2"></i>
    </a>

    <!-- Edit Icon -->
   <a href="#"
   data-bs-toggle="modal"
   data-bs-target="#editTaskModal"

   data-id="{{ $task->id }}"
   data-title="{{ $task->title }}"
   data-category="{{ $task->category }}"
   data-start_date="{{ $task->start_date }}"
   data-due_date="{{ $task->due_date }}"
   data-priority="{{ $task->priority }}"
   data-status="{{ $task->status }}"
   data-description="{{ $task->description }}"
   data-employee_id="{{ $task->employee_id }}">
    <i class="ti ti-edit"></i>
</a>

<!-- Delete Icon -->&nbsp&nbsp
                    <a href="javascript:void(0);"
                       class="delete-task"
                       data-id="{{ $task->id }}"
                       title="Delete">
                        <i class="ti ti-trash text-danger"></i>
                    </a>

                    <!-- Hidden Delete Form -->
                    <form id="delete-task-{{ $task->id }}"
                          action="{{ route('task.destroy', $task->id) }}"
                          method="POST"
                          style="display:none;">
                        @csrf
                        @method('DELETE')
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

<!-- VIEW MODAL -->
<div class="modal fade" id="viewTaskModal">
<div class="modal-dialog modal-lg modal-dialog-centered">
<div class="modal-content">

<div class="modal-header">
    <h5>View Task</h5>
    <button class="btn-close" data-bs-dismiss="modal"></button>
</div>

<div class="modal-body row">
    <div class="col-md-6 mb-3">
        <label>Task Name</label>
        <input class="form-control" id="view_title" readonly>
    </div>

    <div class="col-md-6 mb-3">
        <label>Category</label>
        <input class="form-control" id="view_category" readonly>
    </div>

    <div class="col-md-6 mb-3">
        <label>Employee</label>
        <input class="form-control" id="view_employee" readonly>
    </div>

    <div class="col-md-6 mb-3">
        <label>Priority</label>
        <input class="form-control" id="view_priority" readonly>
    </div>

    <div class="col-md-6 mb-3">
        <label>Status</label>
        <input class="form-control" id="view_status" readonly>
    </div>

    <div class="col-md-6 mb-3">
        <label>Start Date</label>
        <input class="form-control" id="view_start_date" readonly>
    </div>

    <div class="col-md-6 mb-3">
        <label>Due Date</label>
        <input class="form-control" id="view_due_date" readonly>
    </div>

    <div class="col-12">
        <label>Description</label>
        <textarea class="form-control" id="view_description" readonly></textarea>
    </div>
</div>

</div>
</div>
</div>


<!-- EDIT MODAL -->
<div class="modal fade" id="editTaskModal">
<div class="modal-dialog modal-lg modal-dialog-centered">
<div class="modal-content">

<form method="POST" id="editTaskForm">
@csrf
@method('PUT')

<div class="modal-header">
    <h5>Edit Task</h5>
    <button class="btn-close" data-bs-dismiss="modal"></button>
</div>

<div class="modal-body row">
    <input type="hidden" name="id" id="edit_id">

    <div class="col-md-6 mb-3">
        <label>Task Name</label>
        <input name="title" id="edit_title" class="form-control">
    </div>
    
    <div class="col-md-6 mb-3">
    <label>Employee <span class="text-danger">*</span></label>
    <!-- <select name="employee_id" class="form-control" required> -->
        <select name="employee_id" id="edit_employee" class="form-control" required>
        <option value="">Select Employee</option>
        @foreach($employees as $employee)
            <option value="{{ $employee->id }}">
                {{ $employee->username }}
            </option>
        @endforeach
        </select>
    <!-- </select> -->
    </div>

    <div class="col-md-6 mb-3">
        <label>Category</label>
        <select name="category" id="edit_category" class="form-control">
            <option>Task</option>
            <option>Meeting</option>
            <option>Calls</option>
            <option>Email</option>
        </select>
    </div>

    <div class="col-md-6 mb-3">
        <label>Start Date</label>
        <input type="date" name="start_date" id="edit_start_date" class="form-control">
    </div>

    <div class="col-md-6 mb-3">
        <label>Due Date</label>
        <input type="date" name="due_date" id="edit_due_date" class="form-control">
    </div>

    <div class="col-md-6 mb-3">
        <label>Priority</label>
        <select name="priority" id="edit_priority" class="form-control">
            <option>Low</option>
            <option>Medium</option>
            <option>High</option>
        </select>
    </div>

    <div class="col-md-6 mb-3">
        <label>Status</label>
        <select name="status" id="edit_status" class="form-control">
            <option>Open</option>
            <option>Inprogress</option>
            <option>Completed</option>
            <option>Pending</option>
            <option>Onhold</option>
        </select>
    </div>

    <div class="col-12">
        <label>Description</label>
        <textarea name="description" id="edit_description" class="form-control"></textarea>
    </div>
</div>

<div class="modal-footer">
    <button class="btn btn-primary">Update</button>
</div>

</form>

</div>
</div>
</div>

<!-- ADD MODAL -->
<div class="modal fade" id="addTaskModal">
<div class="modal-dialog modal-lg modal-dialog-centered">
<div class="modal-content">

<form method="POST" action="{{ route('task.store') }}">
@csrf

<div class="modal-header">
    <h5>Add Task</h5>
    <button class="btn-close" data-bs-dismiss="modal"></button>
</div>


<div class="modal-body row">
    <div class="col-md-6 mb-3">
        <label>Task Name</label>
        <input name="title" class="form-control" required>
    </div>

    <div class="col-md-6 mb-3">
    <label>Employee <span class="text-danger">*</span></label>
    <select name="employee_id" class="form-control" required>
        <option value="">Select Employee</option>
        @foreach($employees as $employee)
            <option value="{{ $employee->id }}">
                {{ $employee->username }}
            </option>
        @endforeach
    </select>
    </div>

    <div class="col-md-6 mb-3">
        <label>Category</label>
        <select name="category" class="form-control">
            <option>Task</option>
            <option>Meeting</option>
            <option>Calls</option>
            <option>Email</option>
        </select>
    </div>

    <div class="col-md-6 mb-3">
        <label>Start Date</label>
        <input type="date" name="start_date" class="form-control" required>
    </div>

    <div class="col-md-6 mb-3">
        <label>Due Date</label>
        <input type="date" name="due_date" class="form-control" required>
    </div>

    <div class="col-md-6 mb-3">
        <label>Priority</label>
        <select name="priority" class="form-control">
            <option>Low</option>
            <option>Medium</option>
            <option>High</option>
        </select>
    </div>

    <div class="col-md-6 mb-3">
        <label>Status</label>
        <select name="status" class="form-control">
            <option>Open</option>
            <option>Inprogress</option>
            <option>Completed</option>
            <option>Pending</option>
            <option>Onhold</option>
        </select>
    </div>

    <div class="col-12">
        <label>Description</label>
        <textarea name="description" class="form-control"></textarea>
    </div>
</div>

<div class="modal-footer">
    <button class="btn btn-primary">Save</button>
</div>

</form>

</div>
</div>
</div>

@include('footer')

<script>
document.addEventListener('show.bs.modal', function (e) {
    if (!e.relatedTarget) return;

    const task = JSON.parse(e.relatedTarget.dataset.task || '{}');

    /* VIEW */
    if (e.target.id === 'viewTaskModal') {
        view_title.value = task.title;
        view_category.value = task.category;
        view_employee.value = task.employee?.username ?? '-';
        view_priority.value = task.priority;
        view_status.value = task.status;
        view_start_date.value = task.start_date;
        view_due_date.value = task.due_date;
        view_description.value = task.description;
    }
});
</script>

<script>
document.getElementById('editTaskModal')
    .addEventListener('show.bs.modal', function (event) {

        const btn = event.relatedTarget;

        edit_title.value = btn.dataset.title;
        edit_category.value = btn.dataset.category;
        edit_start_date.value = btn.dataset.start_date;
        edit_due_date.value = btn.dataset.due_date;
        edit_priority.value = btn.dataset.priority;
        edit_status.value = btn.dataset.status;
        edit_description.value = btn.dataset.description;
        edit_employee.value = btn.dataset.employee_id;

        editTaskForm.action = "{{ url('task') }}/" + btn.dataset.id;
    });
</script>
<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.querySelectorAll('.delete-task').forEach(function(el) {
    el.addEventListener('click', function(e) {
        e.preventDefault();
        const taskId = this.dataset.id;

        Swal.fire({
            title: 'Are you sure?',
            text: "This task will be permanently deleted!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('delete-task-' + taskId).submit();
            }
        });
    });
});
</script>