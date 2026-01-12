@include('header')

<div class="page-wrapper">
    <div class="content">

        <!-- Breadcrumb -->
        <div class="d-md-flex d-block align-items-center justify-content-between page-breadcrumb mb-3">
            <div class="my-auto mb-2">
                <h2 class="mb-1">Edit Project</h2>
            </div>
            <div>
                <a href="{{ route('projects.index') }}" class="btn btn-light">
                    <i class="ti ti-arrow-left"></i> Back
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


        <form method="POST" action="{{ route('projects.update', $project->id) }}">
            @csrf
            @method('PUT')

            <!-- Project Details -->
            <div class="card mb-3">
                <div class="card-header">
                    <h5>Project Information</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Project Code</label>
                            <input type="text" name="project_code"
                                   value="{{ $project->project_code }}"
                                   class="form-control" required>
                        </div>

                        <div class="col-md-8 mb-3">
                            <label class="form-label">Project Name</label>
                            <input type="text" name="name"
                                   value="{{ $project->name }}"
                                   class="form-control" required>
                        </div>

                        <div class="col-md-12 mb-3">
                            <label class="form-label">Description</label>
                            <textarea name="description" class="form-control"
                                      rows="3">{{ $project->description }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sub Projects -->
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <h5>Sub Projects</h5>
                    <button type="button" class="btn btn-sm btn-primary" id="addSub">
                        <i class="ti ti-plus"></i> Add Sub Project
                    </button>
                </div>

                <div class="card-body">
                    <div id="subWrapper">
                        @foreach($project->subProjects as $i => $sub)
                            <div class="row sub-row mb-2">
                                <div class="col-md-3">
                                    <input type="text"
                                           name="sub_projects[{{ $i }}][sub_project_code]"
                                           value="{{ $sub->sub_project_code }}"
                                           class="form-control" required>
                                </div>

                                <div class="col-md-4">
                                    <input type="text"
                                           name="sub_projects[{{ $i }}][name]"
                                           value="{{ $sub->name }}"
                                           class="form-control" required>
                                </div>

                                <div class="col-md-4">
                                    <input type="text"
                                           name="sub_projects[{{ $i }}][description]"
                                           value="{{ $sub->description }}"
                                           class="form-control">
                                </div>

                                <div class="col-md-1">
                                    <button type="button" class="btn btn-danger removeSub">
                                        <i class="ti ti-trash"></i>
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Submit -->
            <div class="text-end mt-3">
                <button type="submit" class="btn btn-primary">
                    Update Project
                </button>
            </div>

        </form>

    </div>
</div>

@include('footer')
<script>
$(document).ready(function () {
    let index = {{ $project->subProjects->count() }};

    $('#addSub').click(function () {
        $('#subWrapper').append(`
            <div class="row sub-row mb-2">
                <div class="col-md-3">
                    <input type="text" name="sub_projects[${index}][sub_project_code]"
                           class="form-control" placeholder="Code" required>
                </div>
                <div class="col-md-4">
                    <input type="text" name="sub_projects[${index}][name]"
                           class="form-control" placeholder="Name" required>
                </div>
                <div class="col-md-4">
                    <input type="text" name="sub_projects[${index}][description]"
                           class="form-control" placeholder="Description">
                </div>
                <div class="col-md-1">
                    <button type="button" class="btn btn-danger removeSub">
                        <i class="ti ti-trash"></i>
                    </button>
                </div>
            </div>
        `);
        index++;
    });

    $(document).on('click', '.removeSub', function () {
        $(this).closest('.sub-row').remove();
    });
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
