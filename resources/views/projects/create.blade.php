@include('header')

<div class="page-wrapper">
    <div class="content">

        <!-- Breadcrumb -->
        <div class="d-md-flex d-block align-items-center justify-content-between page-breadcrumb mb-3">
            <div class="my-auto mb-2">
                <h2 class="mb-1">Create Project</h2>
            </div>
            <div class="d-flex my-xl-auto right-content align-items-center flex-wrap">
                <a href="{{ route('projects.index') }}" class="btn btn-light">
                    <i class="ti ti-arrow-left me-1"></i> Back
                </a>
            </div>
        </div>
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif


        <!-- Project Form -->
        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('projects.store') }}">
                    @csrf

                    <!-- Project Details -->
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Project Code <span class="text-danger">*</span></label>
                            <input type="text" name="project_code" class="form-control" required>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label">Project Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" required>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label">Description</label>
                            <input type="text" name="description" class="form-control">
                        </div>
                    </div>

                    <hr>

                    <!-- Sub Projects -->
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="mb-0">Sub Projects</h5>
                        <button type="button" class="btn btn-primary btn-sm" id="addRow">
                            <i class="ti ti-plus"></i> Add Sub Project
                        </button>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered" id="subProjectTable">
                            <thead>
                                <tr>
                                    <th width="30%">Sub Project Code</th>
                                    <th width="40%">Sub Project Name</th>
                                    <th width="20%">Description</th>
                                    <th width="10%">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>
                                        <input type="text" name="sub_projects[0][sub_project_code]" class="form-control" required>
                                    </td>
                                    <td>
                                        <input type="text" name="sub_projects[0][name]" class="form-control" required>
                                    </td>
                                    <td>
                                        <input type="text" name="sub_projects[0][description]" class="form-control">
                                    </td>
                                    <td class="text-center">
                                        <button type="button" class="btn btn-danger btn-sm removeRow">
                                            <i class="ti ti-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- Submit -->
                    <div class="text-end mt-4">
                        <button type="submit" class="btn btn-success">
                            <i class="ti ti-device-floppy me-1"></i> Save Project
                        </button>
                    </div>

                </form>
            </div>
        </div>

    </div>
</div>

@include('footer')

<script>
let rowIndex = 1;

$('#addRow').click(function () {
    let row = `
        <tr>
            <td>
                <input type="text" name="sub_projects[${rowIndex}][sub_project_code]" class="form-control" required>
            </td>
            <td>
                <input type="text" name="sub_projects[${rowIndex}][name]" class="form-control" required>
            </td>
            <td>
                <input type="text" name="sub_projects[${rowIndex}][description]" class="form-control">
            </td>
            <td class="text-center">
                <button type="button" class="btn btn-danger btn-sm removeRow">
                    <i class="ti ti-trash"></i>
                </button>
            </td>
        </tr>
    `;
    $('#subProjectTable tbody').append(row);
    rowIndex++;
});

$(document).on('click', '.removeRow', function () {
    $(this).closest('tr').remove();
});
</script>
<script>
$('#subProjectTable').closest('form').submit(function(e) {
    let projectCode = $('input[name="project_code"]').val().trim();
    let subCodes = [];
    let duplicateFound = false;

    // check for duplicate sub_project_code in the table
    $('#subProjectTable tbody tr').each(function() {
        let code = $(this).find('input[name*="[sub_project_code]"]').val().trim();
        if(subCodes.includes(code)) {
            duplicateFound = true;
            return false; // break
        }
        subCodes.push(code);
    });

    if(duplicateFound){
        alert("Duplicate Sub Project Code found! Please correct it.");
        e.preventDefault();
        return false;
    }

    if(projectCode === '') {
        alert("Project Code is required!");
        e.preventDefault();
        return false;
    }
});
$('#editProjectForm').submit(function(e){
    let projectCode = $('input[name="project_code"]').val().trim();
    let subCodes = [];
    let duplicateFound = false;

    $('#subProjectTable tbody tr').each(function(){
        let code = $(this).find('input[name*="[sub_project_code]"]').val().trim();
        if(subCodes.includes(code)){
            duplicateFound = true;
            return false; // stop loop
        }
        subCodes.push(code);
    });

    if(duplicateFound){
        alert("Duplicate Sub Project Code found in the form. Please correct it.");
        e.preventDefault();
        return false;
    }

    if(projectCode === ''){
        alert("Project Code is required!");
        e.preventDefault();
        return false;
    }
});

</script>

