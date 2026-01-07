 @include('header')
 <!-- Page Wrapper -->
 <div class="page-wrapper">
     <div class="content">

         <!-- Breadcrumb -->
         <div class="d-md-flex d-block align-items-center justify-content-between page-breadcrumb mb-3">
             <div class="my-auto mb-2">
                 <h2 class="mb-1">Activity</h2>
                 <!-- <nav>
                     <ol class="breadcrumb mb-0">
                        
                         <li class="breadcrumb-item">
                             companies
                         </li>
                         <li class="breadcrumb-item active" aria-current="page">companies List</li>
                     </ol>
                 </nav> -->
             </div>
             <div class="d-flex my-xl-auto right-content align-items-center flex-wrap ">
                 <!-- <div class="me-2 mb-2">
                     <div class="d-flex align-items-center border bg-white rounded p-1 me-2 icon-list">
                         <a href="https://preadmin.dreamstechnologies.com/html/hrms/template-1/companiess.html"
                             class="btn btn-icon btn-sm active bg-primary text-white me-1"><i
                                 class="ti ti-list-tree"></i></a>
                         <a href="https://preadmin.dreamstechnologies.com/html/hrms/template-1/companiess-grid.html"
                             class="btn btn-icon btn-sm"><i class="ti ti-layout-grid"></i></a>
                     </div>
                 </div> -->
                 <div class="me-2 mb-2">
                     <div class="dropdown">
                         <a href="javascript:void(0);"
                             class="dropdown-toggle btn btn-white d-inline-flex align-items-center"
                             data-bs-toggle="dropdown">
                             <i class="ti ti-file-export me-1"></i>Export
                         </a>
                         <ul class="dropdown-menu  dropdown-menu-end p-3">
                             <!-- <li>
                                 <a href="javascript:void(0);" class="dropdown-item rounded-1"><i
                                         class="ti ti-file-type-pdf me-1"></i>Export as PDF</a>
                             </li> -->
                             <li>
                                 <a href="{{ route('activities.export.excel') }}" class="dropdown-item rounded-1">
                                     <i class="ti ti-file-type-xls me-1"></i> Export as Excel
                                 </a>
                             </li>

                         </ul>
                     </div>
                 </div>
                 <!--<div class="mb-2">-->
                 <!--    <a href="#" data-bs-toggle="modal" data-bs-target="#add_companies"-->
                 <!--        class="btn btn-primary d-flex align-items-center"><i class="ti ti-circle-plus me-2"></i>Add-->
                 <!--        Activity</a>-->
                 <!--</div>-->
                 <!-- <div class="head-icons ms-2">
                     <a href="javascript:void(0);" class="" data-bs-toggle="tooltip" data-bs-placement="top"
                         data-bs-original-title="Collapse" id="collapse-header">
                         <i class="ti ti-chevrons-up"></i>
                     </a>
                 </div> -->
             </div>
         </div>
         <!-- /Breadcrumb -->

         <div class="row">

             <!-- Total Plans -->
             <!-- <div class="col-lg-3 col-md-6 d-flex">
                 <div class="card flex-fill">
                     <div class="card-body d-flex align-items-center justify-content-between">
                         <div class="d-flex align-items-center overflow-hidden">
                             <div>
                                 <span class="avatar avatar-lg bg-dark rounded-circle"><i
                                         class="ti ti-users"></i></span>
                             </div>
                             <div class="ms-2 overflow-hidden">
                                 <p class="fs-12 fw-medium mb-1 text-truncate">Total companies</p>
                                 <h4>1007</h4>
                             </div>
                         </div>
                         <div>
                             <span class="badge badge-soft-purple badge-sm fw-normal">
                                 <i class="ti ti-arrow-wave-right-down"></i>
                                 +19.01%
                             </span>
                         </div>
                     </div>
                 </div>
             </div> -->
             <!-- /Total Plans -->

             <!-- Total Plans -->
             <!-- <div class="col-lg-3 col-md-6 d-flex">
                 <div class="card flex-fill">
                     <div class="card-body d-flex align-items-center justify-content-between">
                         <div class="d-flex align-items-center overflow-hidden">
                             <div>
                                 <span class="avatar avatar-lg bg-success rounded-circle"><i
                                         class="ti ti-user-share"></i></span>
                             </div>
                             <div class="ms-2 overflow-hidden">
                                 <p class="fs-12 fw-medium mb-1 text-truncate">Active</p>
                                 <h4>1007</h4>
                             </div>
                         </div>
                         <div>
                             <span class="badge badge-soft-primary badge-sm fw-normal">
                                 <i class="ti ti-arrow-wave-right-down"></i>
                                 +19.01%
                             </span>
                         </div>
                     </div>
                 </div>
             </div> -->
             <!-- /Total Plans -->

             <!-- Inactive Plans -->
             <!-- <div class="col-lg-3 col-md-6 d-flex">
                 <div class="card flex-fill">
                     <div class="card-body d-flex align-items-center justify-content-between">
                         <div class="d-flex align-items-center overflow-hidden">
                             <div>
                                 <span class="avatar avatar-lg bg-danger rounded-circle"><i
                                         class="ti ti-user-pause"></i></span>
                             </div>
                             <div class="ms-2 overflow-hidden">
                                 <p class="fs-12 fw-medium mb-1 text-truncate">InActive</p>
                                 <h4>1007</h4>
                             </div>
                         </div>
                         <div>
                             <span class="badge badge-soft-dark badge-sm fw-normal">
                                 <i class="ti ti-arrow-wave-right-down"></i>
                                 +19.01%
                             </span>
                         </div>
                     </div>
                 </div>
             </div> -->
             <!-- /Inactive Companies -->

             <!-- No of Plans  -->
             <!-- <div class="col-lg-3 col-md-6 d-flex">
                 <div class="card flex-fill">
                     <div class="card-body d-flex align-items-center justify-content-between">
                         <div class="d-flex align-items-center overflow-hidden">
                             <div>
                                 <span class="avatar avatar-lg bg-info rounded-circle"><i
                                         class="ti ti-user-plus"></i></span>
                             </div>
                             <div class="ms-2 overflow-hidden">
                                 <p class="fs-12 fw-medium mb-1 text-truncate">New Joiners</p>
                                 <h4>67</h4>
                             </div>
                         </div>
                         <div>
                             <span class="badge badge-soft-secondary badge-sm fw-normal">
                                 <i class="ti ti-arrow-wave-right-down"></i>
                                 +19.01%
                             </span>
                         </div>
                     </div>
                 </div>
             </div> -->
             <!-- /No of Plans -->

         </div>

         <div class="card">
             <div class="card-header d-flex align-items-center justify-content-between flex-wrap row-gap-3">
                 <h5>Activity List</h5>
                 <!-- <div class="d-flex my-xl-auto right-content align-items-center flex-wrap row-gap-3">
                     <div class="me-3">
                         <div class="input-icon-end position-relative">
                             <input type="text" class="form-control date-range bookingrange"
                                 placeholder="dd/mm/yyyy - dd/mm/yyyy">
                             <span class="input-icon-addon">
                                 <i class="ti ti-chevron-down"></i>
                             </span>
                         </div>
                     </div>
                     <div class="dropdown me-3">
                         <a href="javascript:void(0);"
                             class="dropdown-toggle btn btn-white d-inline-flex align-items-center"
                             data-bs-toggle="dropdown">
                             Designation
                         </a>
                         <ul class="dropdown-menu  dropdown-menu-end p-3">
                             <li>
                                 <a href="javascript:void(0);" class="dropdown-item rounded-1">Finance</a>
                             </li>
                             <li>
                                 <a href="javascript:void(0);" class="dropdown-item rounded-1">Developer</a>
                             </li>
                             <li>
                                 <a href="javascript:void(0);" class="dropdown-item rounded-1">Executive</a>
                             </li>
                         </ul>
                     </div>
                     <div class="dropdown me-3">
                         <a href="javascript:void(0);"
                             class="dropdown-toggle btn btn-white d-inline-flex align-items-center"
                             data-bs-toggle="dropdown">
                             Select Status
                         </a>
                         <ul class="dropdown-menu  dropdown-menu-end p-3">
                             <li>
                                 <a href="javascript:void(0);" class="dropdown-item rounded-1">Active</a>
                             </li>
                             <li>
                                 <a href="javascript:void(0);" class="dropdown-item rounded-1">Inactive</a>
                             </li>
                         </ul>
                     </div>
                     <div class="dropdown">
                         <a href="javascript:void(0);"
                             class="dropdown-toggle btn btn-white d-inline-flex align-items-center"
                             data-bs-toggle="dropdown">
                             Sort By : Last 7 Days
                         </a>
                         <ul class="dropdown-menu  dropdown-menu-end p-3">
                             <li>
                                 <a href="javascript:void(0);" class="dropdown-item rounded-1">Ascending</a>
                             </li>
                         </ul>
                     </div>
                 </div> -->
             </div>
             <div class="card-body p-0">
                 <div class="custom-datatable-filter table-responsive">
                     <table class="table datatable table-bordered" cellpadding="5" cellspacing="0">
                         <thead>
                             <tr>
                                 <th>RELATED TO</th>
                                 <th>DESCRIPTION</th>
                                 @foreach($dates as $date)
                                 <th>{{ $date->format('D, d-M') }}</th>
                                 @endforeach
                             </tr>
                         </thead>

                         <tbody>
                             @foreach($tasks as $task)
                             <tr>
                                 <td>{{ $task->related_to }}</td>
                                 <td>{{ $task->description }}</td>

                                 @foreach($dates as $date)
                                 @php
                                 $dateKey = $task->id . '_' . $date->format('Y-m-d');
                                 $savedStatus = $activities[$dateKey]->status ?? '';
                                 @endphp

                                 <td>
                                     {{-- 🔹 DROPDOWN --}}
                                     @if($task->input_field === 'dropdown')
                                     <select class="form-control task-status" data-taskid="{{ $task->id }}"
                                         data-date="{{ $date->format('Y-m-d') }}" data-userid="{{ auth()->id() }}">

                                         <option value="">Select</option>
                                         @foreach(['Yes','No','Completed','In Progress','Pending','Hold','Yet to
                                         Start','Not Applicable Today'] as $opt)
                                         <option value="{{ $opt }}" {{ $savedStatus == $opt ? 'selected' : '' }}>
                                             {{ $opt }}
                                         </option>
                                         @endforeach
                                     </select>

                                     {{-- 🔹 TEXT INPUT --}}
                                     @else
                                     <input type="text" class="form-control task-input" value="{{ $savedStatus }}"
                                         placeholder="Enter value" data-taskid="{{ $task->id }}"
                                         data-date="{{ $date->format('Y-m-d') }}" data-userid="{{ auth()->id() }}">
                                     @endif
                                 </td>
                                 @endforeach
                             </tr>
                             @endforeach
                         </tbody>

                     </table>



                 </div>
             </div>
         </div>

     </div>




     @include('footer')
     <script>
     $(document).ready(function() {

         // Dropdown change
         $(document).on('change', '.task-status', function() {
             saveActivity($(this).val(), $(this));
         });

         // Text input change
         $(document).on('change', '.task-input', function() {
             saveActivity($(this).val(), $(this));
         });

         function saveActivity(value, element) {
             let taskId = element.data('taskid');
             let date = element.data('date');
             let userId = element.data('userid');

             $.ajax({
                 url: "{{ route('manager.activity.store') }}",
                 type: "POST",
                 data: {
                     _token: "{{ csrf_token() }}",
                     task_id: taskId,
                     user_id: userId,
                     activity_date: date,
                     status: value
                 },
                 success: function(res) {
                     Swal.fire({
                         icon: 'success',
                         title: 'Saved!',
                         text: 'Activity updated successfully',
                         timer: 1500,
                         showConfirmButton: false
                     }).then(() => {
                         location.reload();
                     });
                 },
                 error: function(xhr) {
                     Swal.fire({
                         icon: 'error',
                         title: 'Error',
                         text: 'Something went wrong. Please try again.'
                     });
                     console.error(xhr.responseText);
                 }
             });

         }

     });
     </script>