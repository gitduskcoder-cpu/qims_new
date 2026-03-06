@include('header')

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

<div class="page-wrapper">
    <div class="content">

        <!-- Breadcrumb -->
        <div class="d-md-flex d-block align-items-center justify-content-between page-breadcrumb mb-3">
            <div class="my-auto mb-2">
                <h2 class="mb-1">Bank Accounts</h2>
            </div>
            <div class="d-flex my-xl-auto right-content align-items-center flex-wrap">
                <a href="#" data-bs-toggle="modal" data-bs-target="#addBankModal" class="btn btn-primary d-flex align-items-center">
                    <i class="ti ti-circle-plus me-2"></i>Add Bank
                </a>
            </div>
        </div>

        <!-- Bank Accounts Table -->
        <div class="card">
            <div class="card-header">
                <h5>All Bank Accounts</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table datatable" data-page-length="25">
                        <thead class="thead-light">
                        <tr>
                            <th>#</th>
                            <th>Bank Name</th>
                            <th>Account Name</th>
                            <th>Account Number</th>
                            <th>Type</th>
                            <th>Bank Balance</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($banks as $bank)
                            <tr>
                                <td>{{ $bank->id }}</td>
                                <td>{{ $bank->bank_name }}</td>
                                <td>{{ $bank->account_name }}</td>
                                <td>{{ $bank->account_number }}</td>
                                <td>{{ $bank->account_type }}</td>
                                <td>{{ number_format($bank->opening_balance,2) }}</td>
                                <td>
                                    @if($bank->status)
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-danger">Inactive</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="action-icon d-inline-flex">

                                        <!-- Edit -->
                                        <a href="#" data-bs-toggle="modal" data-bs-target="#editBankModal"
                                           data-id="{{ $bank->id }}"
                                           data-bank="{{ $bank->bank_name }}"
                                           data-accountname="{{ $bank->account_name }}"
                                           data-number="{{ $bank->account_number }}"
                                           data-type="{{ $bank->account_type }}"
                                           data-branch="{{ $bank->branch }}"
                                           data-ifsc="{{ $bank->ifsc_code }}"
                                           data-balance="{{ $bank->opening_balance }}"
                                           data-status="{{ $bank->status }}">
                                            <i class="ti ti-edit"></i>
                                        </a>

                                        <!-- Delete -->
                                        <form action="{{ route('finance.bank.destroy', $bank->id) }}" method="POST" class="ms-2" onsubmit="return confirm('Are you sure?')">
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

<!-- Add Bank Modal -->
<div class="modal fade" id="addBankModal">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <form method="POST" action="{{ route('finance.bank.store') }}">
                @csrf
                <div class="modal-header">
                    <h4>Add Bank Account</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-2">
                        <div class="col-md-6"><input class="form-control mb-2" name="bank_name" placeholder="Bank Name" required></div>
                        <div class="col-md-6"><input class="form-control mb-2" name="account_name" placeholder="Account Name" required></div>
                        <div class="col-md-6"><input class="form-control mb-2" name="account_number" placeholder="Account Number" required></div>
                        <div class="col-md-6">
                            <select class="form-control mb-2" name="account_type" required>
                                <option value="">Select Type</option>
                                <option value="Saving">Saving</option>
                                <option value="Current">Current</option>
                                <option value="Loan">Loan</option>
                                <option value="Overdraft">Overdraft</option>
                            </select>
                        </div>
                        <div class="col-md-6"><input class="form-control mb-2" name="branch" placeholder="Branch"></div>
                        <div class="col-md-6"><input class="form-control mb-2" name="ifsc_code" placeholder="IFSC Code"></div>
                        <div class="col-md-6"><input class="form-control mb-2" name="opening_balance" placeholder="Opening Balance" type="number" step="0.01"></div>
                        <div class="col-md-6 d-flex align-items-center">
                            <div class="form-check form-switch mt-2">
                                <input class="form-check-input" type="checkbox" name="status" value="1" checked>
                                <label class="form-check-label">Active Status</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer"><button class="btn btn-primary">Save</button></div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Bank Modal -->
<div class="modal fade" id="editBankModal">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <form method="POST" id="editBankForm">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h4>Edit Bank</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-2">
                        <div class="col-md-6">
                            <input class="form-control mb-2" id="edit_bank_name" name="bank_name" placeholder="Bank Name" required>
                        </div>
                        <div class="col-md-6">
                            <input class="form-control mb-2" id="edit_account_name" name="account_name" placeholder="Account Name" required>
                        </div>
                        <div class="col-md-6">
                            <input class="form-control mb-2" id="edit_account_number" name="account_number" placeholder="Account Number" required>
                        </div>
                        <div class="col-md-6">
                            <select class="form-control mb-2" id="edit_account_type" name="account_type" required>
                                <option value="">Select Type</option>
                                <option value="Saving">Saving</option>
                                <option value="Current">Current</option>
                                <option value="Loan">Loan</option>
                                <option value="Overdraft">Overdraft</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <input class="form-control mb-2" id="edit_branch" name="branch" placeholder="Branch">
                        </div>
                        <div class="col-md-6">
                            <input class="form-control mb-2" id="edit_ifsc_code" name="ifsc_code" placeholder="IFSC Code">
                        </div>
                        <div class="col-md-6">
                            <input class="form-control mb-2" id="edit_opening_balance" name="opening_balance" placeholder="Opening Balance" type="number" step="0.01">
                        </div>
                        <div class="col-md-6 d-flex align-items-center">
                            <div class="form-check form-switch mt-2">
                                <input class="form-check-input" type="checkbox" id="edit_status" name="status" value="1">
                                <label class="form-check-label">Active Status</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-primary">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

@include('footer')

<script>
document.addEventListener('DOMContentLoaded', function () {
    var editModal = document.getElementById('editBankModal');

    editModal.addEventListener('show.bs.modal', function (event) {
        var button = event.relatedTarget; // Button that triggered the modal

        // Get all data attributes from the clicked button
        var id = button.dataset.id;
        var bank = button.dataset.bank;
        var accountname = button.dataset.accountname;
        var number = button.dataset.number;
        var type = button.dataset.type;
        var branch = button.dataset.branch;
        var ifsc = button.dataset.ifsc;
        var balance = button.dataset.balance;
        var status = button.dataset.status;

        // Get form
        var form = document.getElementById('editBankForm');

        // Set form action dynamically using Laravel route helper
        form.action = "{{ url('finance/bank') }}/" + id;

        // Fill form fields
        document.getElementById('edit_bank_name').value = bank;
        document.getElementById('edit_account_name').value = accountname;
        document.getElementById('edit_account_number').value = number;
        document.getElementById('edit_account_type').value = type;
        document.getElementById('edit_branch').value = branch;
        document.getElementById('edit_ifsc_code').value = ifsc;
        document.getElementById('edit_opening_balance').value = balance;
        document.getElementById('edit_status').checked = status == 1 ? true : false;
    });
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
