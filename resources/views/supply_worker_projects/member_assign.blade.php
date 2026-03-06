@include('header')

<div class="page-wrapper">
<div class="content">

<div class="d-flex justify-content-between page-breadcrumb mb-3">
<h2>Project Employee Assignment</h2>

<a href="{{ route('supply.projects.index') }}" class="btn btn-secondary">
Back
</a>
</div>

@if(session('success'))
<div class="alert alert-success">
{{ session('success') }}
</div>
@endif

<div class="row">

<!-- =============================
     ASSIGN EMPLOYEE PANEL
============================= -->

<div class="col-md-3">

<div class="card">
<div class="card-header">
<h5>Assign Employee</h5>
</div>

<div class="card-body">

<form action="{{ route('supply.project.assign') }}" method="POST">
@csrf

<input type="hidden" name="project_id" value="{{ $project->id }}">

<div class="mb-3">
<label>Employee</label>

<select name="employee_id" class="form-control" required>
<option value="" selected disabled>Select Employee</option>

@foreach($employees as $emp)
<option value="{{ $emp->id }}">
{{ $emp->full_name}}
</option>
@endforeach

</select>
</div>

<div class="mb-3">
    <label>Role</label>

    <select name="role" class="form-control" required>
        <option value="" selected disabled>Select Role</option>
        <option value="General Worker">General Worker</option>
        <option value="Electrician">Electrician</option>
        <option value="Plumber">Plumber</option>
        <option value="Welder">Welder</option>
    </select>
</div>
<div class="row">

<div class="col-md-6 mb-3">
<label>Normal Cost (Per Hour)</label>
<input type="number" step="0.01" name="normal_hour_cost" class="form-control">
</div>

<div class="col-md-6 mb-3">
<label>OT Cost (Per Hour)</label>
<input type="number" step="0.01" name="ot_hour_cost" class="form-control">
</div>

</div>

<div class="mb-3">
<label>Start Date</label>
<input type="date" name="start_date" class="form-control">
</div>

<div class="mb-3">
<label>End Date</label>
<input type="date" name="end_date" class="form-control">
</div>

<button class="btn btn-primary">
Assign Employee
</button>

</form>

</div>
</div>

</div>

<!-- =============================
     ASSIGNED EMPLOYEE LIST
============================= -->

<div class="col-md-9">

<div class="card">
<div class="card-header">
<h5>Assigned Employees</h5>
</div>

<div class="card-body table-responsive">

<table class="table table-bordered">
<thead class="table-light">
<tr>
<th>Name</th>
<th>Role</th>
<th>Normal Hour Cost</th>
<th>OT Hour Cost</th>
<th>Start</th>
<th>End</th>
<th>Action</th>
</tr>
</thead>

<tbody>

@foreach($project->members as $member)

<tr>
    <td>{{ $member->full_name ?? '-' }}</td>

    <td>{{ $member->pivot->role ?? '-' }}</td>
     
    <td>{{ $member->pivot->normal_hour_cost ?? '-' }}</td>
     
    <td>{{ $member->pivot->ot_hour_cost ?? '-' }}</td>

    <td>
        {{ $member->pivot->start_date 
            ? \Carbon\Carbon::parse($member->pivot->start_date)->format('d-m-Y') 
            : '-' }}
    </td>

    <td>
        {{ $member->pivot->end_date 
            ? \Carbon\Carbon::parse($member->pivot->end_date)->format('d-m-Y') 
            : '-' }}
    </td>

   <td>

               <a href="javascript:void(0);" 
          class="text-primary edit-member"
          data-project="{{ $project->id }}"
          data-employee="{{ $member->id }}"
          data-role="{{ $member->pivot->role }}"
          data-start="{{ $member->pivot->start_date }}"
          data-end="{{ $member->pivot->end_date }}"
          data-normal="{{ $member->pivot->normal_hour_cost }}"
          data-ot="{{ $member->pivot->ot_hour_cost }}"
          title="Edit">
          <i class="ti ti-edit"></i>
          </a>

    <form action="{{ route('supply.project.remove') }}" 
          method="POST" 
          class="remove-member-form d-inline">

        @csrf

        <input type="hidden" name="project_id" value="{{ $project->id }}">
        <input type="hidden" name="employee_id" value="{{ $member->id }}">

        <a href="javascript:void(0);" class="text-danger remove-member" title="Remove Employee">
            <i class="ti ti-trash"></i>
        </a>

    </form>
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
</div>

<!-- Member Edit Modal -->
<div class="modal fade" id="memberEditModal">
<div class="modal-dialog">
<div class="modal-content">

<div class="modal-header">
<h5>Edit Member Assignment</h5>
<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
</div>

<div class="modal-body">

<form action="{{ route('supply.project.assign') }}" method="POST">
@csrf

<input type="hidden" name="project_id" id="edit_project_id">
<input type="hidden" name="employee_id" id="edit_employee_id">

<div class="mb-2">
<label>Role</label>
<select name="role" id="edit_role" class="form-control">
<option value="General Worker">General Worker</option>
<option value="Electrician">Electrician</option>
<option value="Plumber">Plumber</option>
<option value="Welder">Welder</option>
</select>
</div>

<div class="mb-2">
<label>Start Date</label>
<input type="date" name="start_date" id="edit_start" class="form-control">
</div>

<div class="mb-2">
<label>End Date</label>
<input type="date" name="end_date" id="edit_end" class="form-control">
</div>

<div class="mb-2">
<label>Normal Hour Cost</label>
<input type="number" step="0.01" name="normal_hour_cost" id="edit_normal" class="form-control">
</div>

<div class="mb-2">
<label>OT Hour Cost</label>
<input type="number" step="0.01" name="ot_hour_cost" id="edit_ot" class="form-control">
</div>

<button class="btn btn-primary w-100 mt-3">
Save Changes
</button>

</form>

</div>
</div>
</div>
</div>

@include('footer')

<script>

$(document).on('click','.edit-member',function(){

    $('#edit_project_id').val($(this).data('project'));
    $('#edit_employee_id').val($(this).data('employee'));

    $('#edit_role').val($(this).data('role'));
    $('#edit_start').val($(this).data('start'));
    $('#edit_end').val($(this).data('end'));
    $('#edit_normal').val($(this).data('normal'));
    $('#edit_ot').val($(this).data('ot'));

    $('#memberEditModal').modal('show');
});

$(document).on('click','.remove-member',function(){

    let form = $(this).closest('form');

    Swal.fire({
        title: "Remove Employee?",
        text: "This employee will be removed from project",
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Yes, Remove",
        cancelButtonText: "Cancel"
    }).then((result) => {
        if(result.isConfirmed){
            form.submit();
        }
    });

});
</script>