@include('header')

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

<div class="page-wrapper">
    <div class="content">

        <!-- Breadcrumb -->
        <div class="d-md-flex d-block align-items-center justify-content-between page-breadcrumb mb-3">
            <div class="my-auto mb-2">
                <h2 class="mb-1">Income Entries</h2>
            </div>
            <div class="d-flex my-xl-auto right-content align-items-center flex-wrap">
                <a href="#" data-bs-toggle="modal" data-bs-target="#addIncomeModal" class="btn btn-primary d-flex align-items-center">
                    <i class="ti ti-circle-plus me-2"></i>Add Income
                </a>
            </div>
        </div>

        <!-- Income Table -->
        <div class="card">
            <div class="card-header">
                <h5>All Incomes</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table datatable" data-page-length="25">
                        <thead class="thead-light">
                        <tr>
                            <th>#</th>
                            <th>Group</th>
                            <th>Category</th>
                            <th>Company</th>
                            <th>Income Name</th>
                            <th>For Month</th>
                            <th>Amount</th>
                            <th>Bank</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($incomes as $income)
                            <tr>
                                <td>{{ $income->id }}</td>
                                <td>{{ $income->group->name ?? '-' }}</td>
                                <td>{{ $income->category->name ?? '-' }}</td>
                                <td>{{ $income->company->name ?? '-' }}</td>
                                <td>{{ $income->income_name }}</td>
                                <td>{{ \Carbon\Carbon::parse($income->for_month)->format('M Y') }}</td>
                                <td>{{ $income->total_amount }}</td>
                                <td>{{ $income->bank->bank_name ?? '-' }}</td>
                                <td>
                                    @if($income->bank_account_id)
                                        <span class="badge badge-success">Banked</span>
                                    @else
                                        <span class="badge badge-warning">Pending</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="action-icon d-inline-flex">
                                        <!-- Edit -->
                                                     <a href="#"
                                                         data-bs-toggle="modal"
                                                         data-bs-target="#editIncomeModal"
                                                         data-id="{{ $income->id }}"
                                                         data-group="{{ $income->finance_group_id }}"
                                                         data-category="{{ $income->finance_category_id }}"
                                                         data-company="{{ $income->mcompany_id }}"
                                                         data-bank="{{ $income->bank_account_id }}"
                                                         data-income="{{ $income->income_name }}"
                                                         data-for_month="{{ $income->for_month ? \Carbon\Carbon::parse($income->for_month)->format('Y-m') : '' }}"
                                                         data-income_date="{{ $income->income_date ? \Carbon\Carbon::parse($income->income_date)->format('Y-m-d') : '' }}"
                                                         data-qty="{{ $income->qty }}"
                                                         data-price="{{ $income->price }}"
                                                         data-amount="{{ $income->amount }}"
                                                         data-discount="{{ $income->discount }}"
                                                         data-gst_type="{{ $income->gst_type }}"
                                                         data-gst_amount="{{ $income->gst_amount }}"
                                                         data-total_amount="{{ $income->total_amount }}"
                                                         data-bankin_date="{{ $income->bankin_date ? \Carbon\Carbon::parse($income->bankin_date)->format('Y-m-d') : '' }}"
                                                         data-bankin_month="{{ $income->bankin_month ? \Carbon\Carbon::parse($income->bankin_month)->format('Y-m') : '' }}"
                                                         data-ageing_days="{{ $income->ageing_days }}"
                                                         data-remarks="{{ $income->remarks }}"
                                                         data-representative_id="{{ $income->representative_id }}"
                                                         data-worker_id="{{ $income->worker_id }}">
                                            <i class="ti ti-edit"></i>
                                        </a>
                                        <!-- Delete -->
                                        <form action="{{ route('income.destroy', $income->id) }}" method="POST" class="ms-2" onsubmit="return confirm('Are you sure?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="border-0 bg-transparent">
                                                <i class="ti ti-trash"></i>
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

<!-- Add Income Modal -->
<div class="modal fade" id="addIncomeModal">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <form method="POST" action="{{ route('income.store') }}">
                @csrf
                <div class="modal-header">
                    <h4>Add Income</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-2">

                        <!-- Group -->
                        <div class="col-md-6">
                            <label>Finance Group</label>
                            <select class="form-control mb-2" name="finance_group_id" id="add_group" required>
                                <option value="">Select Group</option>
                                @foreach($groups as $group)
                                    <option value="{{ $group->id }}">{{ $group->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Category -->
                        <div class="col-md-6">
                            <label>Finance Category</label>
                            <select class="form-control mb-2" name="finance_category_id" id="add_category" required>
                                <option value="">Select Category</option>
                            </select>
                        </div>

                        <!-- Company -->
                        <div class="col-md-6">
                            <label>Company</label>
                            <select class="form-control mb-2" name="mcompany_id" id="add_company" required>
                                <option value="">Select Company</option>
                                @foreach($companies as $company)
                                    <option value="{{ $company->id }}">{{ $company->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <!-- Representative (Manager) -->
                        <div class="col-md-6">
                            <label>Representative (Manager)</label>
                            <select class="form-control mb-2" name="representative_id" id="add_representative" required>
                                <option value="">Select Representative</option>
                            </select>
                        </div>
                        <!-- Worker (Employee) -->
                        <div class="col-md-6">
                            <label>Worker (Employee)</label>
                            <select class="form-control mb-2" name="worker_id" id="add_worker" required>
                                <option value="">Select Worker</option>
                            </select>
                        </div>

                        <!-- Bank -->
                        <div class="col-md-6">
                            <label>Bank Account (optional)</label>
                            <select class="form-control mb-2" name="bank_account_id">
                                <option value="">Select Bank</option>
                                @foreach($banks as $bank)
                                    <option value="{{ $bank->id }}">{{ $bank->bank_name }} - {{ $bank->account_number }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Income Details -->
                        <div class="col-md-6">
                            <label>Income Name</label>
                            <input class="form-control mb-2" name="income_name" required>
                        </div>
                        <div class="col-md-6">
                            <label>Income Date</label>
                            <input type="date" class="form-control mb-2" name="income_date" id="add_income_date" required>
                        </div>
                        <div class="col-md-6">
                            <label>For Month</label>
                            <input type="month" class="form-control mb-2" name="for_month" required>
                        </div>

                        <!-- Amount Fields -->
                        <div class="col-md-3">
                            <label>Quantity</label>
                            <input type="number" step="0.01" class="form-control mb-2" name="qty" id="add_qty">
                        </div>
                        <div class="col-md-3">
                            <label>Price</label>
                            <input type="number" step="0.01" class="form-control mb-2" name="price" id="add_price">
                        </div>
                        <div class="col-md-3">
                            <label>Amount</label>
                            <input type="number" step="0.01" class="form-control mb-2" name="amount" id="add_amount">
                        </div>
                        <div class="col-md-3">
                            <label>Discount</label>
                            <input type="number" step="0.01" class="form-control mb-2" name="discount" id="add_discount">
                        </div>

                        <!-- GST -->
                        <div class="col-md-4">
                            <label>GST Type</label>
                            <select class="form-control mb-2" name="gst_type" id="add_gst_type">
                                <option value="NGST">NGST</option>
                                <option value="GST">GST</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label>GST Amount</label>
                            <input type="number" step="0.01" class="form-control mb-2" name="gst_amount" id="add_gst_amount" value="0">
                        </div>
                        <div class="col-md-4">
                            <label>Total Amount</label>
                            <input type="number" step="0.01" class="form-control mb-2" name="total_amount" id="add_total_amount" required>
                        </div>

                        <!-- Bankin -->
                        <div class="col-md-6">
                            <label>Bankin Date</label>
                            <input type="date" class="form-control mb-2" name="bankin_date" id="add_bankin_date">
                        </div>
                        <div class="col-md-6">
                            <label>Bankin Month</label>
                            <input type="month" class="form-control mb-2" name="bankin_month" id="add_bankin_month">
                        </div>
                        <div class="col-md-6">
                            <label>Ageing Days</label>
                            <input type="number" class="form-control mb-2" name="ageing_days" id="add_ageing_days" value="0">
                        </div>

                        <!-- Remarks -->
                        <div class="col-md-12">
                            <label>Remarks</label>
                            <textarea class="form-control" name="remarks" id="add_remarks"></textarea>
                        </div>

                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Income Modal -->
<div class="modal fade" id="editIncomeModal">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <form method="POST" id="editIncomeForm">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h4>Edit Income</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-2">

                        <!-- Group -->
                        <div class="col-md-6">
                            <label>Finance Group</label>
                            <select class="form-control mb-2" name="finance_group_id" id="edit_group" required>
                                <option value="">Select Group</option>
                                @foreach($groups as $group)
                                    <option value="{{ $group->id }}">{{ $group->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Category -->
                        <div class="col-md-6">
                            <label>Finance Category</label>
                            <select class="form-control mb-2" name="finance_category_id" id="edit_category" required>
                                <option value="">Select Category</option>
                            </select>
                        </div>

                        <!-- Company -->
                        <div class="col-md-6">
                            <label>Company</label>
                            <select class="form-control mb-2" name="mcompany_id" id="edit_company" required>
                                <option value="">Select Company</option>
                                @foreach($companies as $company)
                                    <option value="{{ $company->id }}">{{ $company->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <!-- Representative (Manager) -->
                        <div class="col-md-6">
                            <label>Representative (Manager)</label>
                            <select class="form-control mb-2" name="representative_id" id="edit_representative" required>
                                <option value="">Select Representative</option>
                            </select>
                        </div>
                        <!-- Worker (Employee) -->
                        <div class="col-md-6">
                            <label>Worker (Employee)</label>
                            <select class="form-control mb-2" name="worker_id" id="edit_worker" required>
                                <option value="">Select Worker</option>
                            </select>
                        </div>

                        <!-- Bank -->
                        <div class="col-md-6">
                            <label>Bank Account (optional)</label>
                            <select class="form-control mb-2" name="bank_account_id" id="edit_bank">
                                <option value="">Select Bank</option>
                                @foreach($banks as $bank)
                                    <option value="{{ $bank->id }}">{{ $bank->bank_name }} - {{ $bank->account_number }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Income Details -->
                        <div class="col-md-6">
                            <label>Income Name</label>
                            <input class="form-control mb-2" name="income_name" id="edit_income_name" required>
                        </div>
                        <div class="col-md-6">
                            <label>Income Date</label>
                            <input type="date" class="form-control mb-2" name="income_date" id="edit_income_date" required>
                        </div>
                        <div class="col-md-6">
                            <label>For Month</label>
                            <input type="month" class="form-control mb-2" name="for_month" id="edit_for_month" required>
                        </div>

                        <!-- Amount Fields -->
                        <div class="col-md-3">
                            <label>Quantity</label>
                            <input type="number" step="0.01" class="form-control mb-2" name="qty" id="edit_qty">
                        </div>
                        <div class="col-md-3">
                            <label>Price</label>
                            <input type="number" step="0.01" class="form-control mb-2" name="price" id="edit_price">
                        </div>
                        <div class="col-md-3">
                            <label>Amount</label>
                            <input type="number" step="0.01" class="form-control mb-2" name="amount" id="edit_amount">
                        </div>
                        <div class="col-md-3">
                            <label>Discount</label>
                            <input type="number" step="0.01" class="form-control mb-2" name="discount" id="edit_discount">
                        </div>

                        <!-- GST -->
                        <div class="col-md-4">
                            <label>GST Type</label>
                            <select class="form-control mb-2" name="gst_type" id="edit_gst_type">
                                <option value="NGST">NGST</option>
                                <option value="GST">GST</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label>GST Amount</label>
                            <input type="number" step="0.01" class="form-control mb-2" name="gst_amount" id="edit_gst_amount">
                        </div>
                        <div class="col-md-4">
                            <label>Total Amount</label>
                            <input type="number" step="0.01" class="form-control mb-2" name="total_amount" id="edit_total_amount" required>
                        </div>

                        <!-- Bankin -->
                        <div class="col-md-6">
                            <label>Bankin Date</label>
                            <input type="date" class="form-control mb-2" name="bankin_date" id="edit_bankin_date">
                        </div>
                        <div class="col-md-6">
                            <label>Bankin Month</label>
                            <input type="month" class="form-control mb-2" name="bankin_month" id="edit_bankin_month">
                        </div>
                        <div class="col-md-6">
                            <label>Ageing Days</label>
                            <input type="number" class="form-control mb-2" name="ageing_days" id="edit_ageing_days">
                        </div>

                        <div class="col-md-12">
                            <label>Remarks</label>
                            <textarea class="form-control" name="remarks" id="edit_remarks"></textarea>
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

const urlCategories = "{{ route('income.categories', ':group') }}";
    /* =====================================================
       GST CALCULATION
    ===================================================== */
    function calculateGST(baseAmount, gstTypeField, gstAmountField) {

        if (!gstTypeField || !gstAmountField) return 0;

        let gst = 0;

        if (gstTypeField.value === 'GST') {
            gst = baseAmount * 0.09; // 9% GST
        }

        gstAmountField.value = gst.toFixed(2);
        return gst;
    }

    /* =====================================================
       TOTAL CALCULATION
    ===================================================== */
    function calculateTotal(prefix, autoAmount = true) {

        const qty = document.getElementById(prefix + 'qty');
        const price = document.getElementById(prefix + 'price');
        const amount = document.getElementById(prefix + 'amount');
        const discount = document.getElementById(prefix + 'discount');
        const gstType = document.getElementById(prefix + 'gst_type');
        const gstAmount = document.getElementById(prefix + 'gst_amount');
        const totalAmount = document.getElementById(prefix + 'total_amount');

        if (!qty || !price || !amount || !totalAmount) return;

        let baseAmount = 0;

        // AUTO CALC (Qty × Price)
        if (autoAmount) {

            baseAmount =
                (parseFloat(qty.value) || 0) *
                (parseFloat(price.value) || 0);

            amount.value = baseAmount.toFixed(2);

            qty.readOnly = false;
            price.readOnly = false;

        } else {

            baseAmount = parseFloat(amount.value) || 0;

            if (amount.value !== "") {
                qty.readOnly = true;
                price.readOnly = true;
            } else {
                qty.readOnly = false;
                price.readOnly = false;
            }
        }

        const gst = calculateGST(baseAmount, gstType, gstAmount);

        const total =
            (baseAmount - (parseFloat(discount?.value) || 0)) + gst;

        totalAmount.value = total.toFixed(2);
    }

    /* =====================================================
       AGEING CALCULATION
       (Banking Date − Income Date)
       Timezone Safe
    ===================================================== */
    function calculateAgeing(prefix) {

        const incomeField = document.getElementById(prefix + 'income_date');
        const bankField = document.getElementById(prefix + 'bankin_date');
        const ageingField = document.getElementById(prefix + 'ageing_days');

        if (!incomeField || !bankField || !ageingField) return;

        if (!incomeField.value || !bankField.value) {
            ageingField.value = 0;
            return;
        }

        // Safe Date Parsing (NO timezone issue)
        const i = incomeField.value.split('-');
        const b = bankField.value.split('-');

        const incomeDate = new Date(i[0], i[1] - 1, i[2]);
        const bankDate = new Date(b[0], b[1] - 1, b[2]);

        // Banking Date - Income Date
        let diff = bankDate.getTime() - incomeDate.getTime();
        let days = Math.floor(diff / (1000 * 60 * 60 * 24));

        // Prevent negative ageing
        if (days < 0) days = 0;

        ageingField.value = days;
    }

    /* =====================================================
       BIND EVENTS
    ===================================================== */
    function bindCalculations(prefix) {

        const qty = document.getElementById(prefix + 'qty');
        const price = document.getElementById(prefix + 'price');
        const amount = document.getElementById(prefix + 'amount');
        const discount = document.getElementById(prefix + 'discount');
        const gstType = document.getElementById(prefix + 'gst_type');
        const incomeDate = document.getElementById(prefix + 'income_date');
        const bankinDate = document.getElementById(prefix + 'bankin_date');

        if (!qty) return;

        // Qty / Price change
        [qty, price].forEach(el => {
            el?.addEventListener('input', function () {
                calculateTotal(prefix, true);
            });
        });

        // Manual amount
        amount?.addEventListener('input', function () {
            calculateTotal(prefix, false);
        });

        // Discount / GST change
        [discount, gstType].forEach(el => {
            el?.addEventListener('input', function () {
                calculateTotal(prefix, false);
            });
        });

        // Ageing change
        incomeDate?.addEventListener('change', function () {
            calculateAgeing(prefix);
        });

        bankinDate?.addEventListener('change', function () {
            calculateAgeing(prefix);
        });
    }

    bindCalculations('add_');
    bindCalculations('edit_');

    /* =====================================================
       LOAD CATEGORIES
    ===================================================== */
    function loadCategories(groupId, selectId, selected = null) {

        const select = document.getElementById(selectId);

        if (!select) return;

        if (!groupId) {
            select.innerHTML = '<option value="">Select Category</option>';
            return;
        }

        select.innerHTML = '<option value="">Loading...</option>';

        fetch(urlCategories.replace(':group', groupId))
            .then(res => res.json())
            .then(data => {

                select.innerHTML = '<option value="">Select Category</option>';

                data.forEach(cat => {
                    const option = document.createElement('option');
                    option.value = cat.id;
                    option.text = cat.name;

                    if (selected && selected == cat.id) {
                        option.selected = true;
                    }

                    select.appendChild(option);
                });
            })
            .catch(() => {
                select.innerHTML =
                    '<option value="">Error loading categories</option>';
            });
    }

    document.getElementById('add_group')?.addEventListener('change', function () {
        loadCategories(this.value, 'add_category');
    });

    document.getElementById('edit_group')?.addEventListener('change', function () {
        loadCategories(this.value, 'edit_category');
    });

    /* =====================================================
       EDIT MODAL POPULATION
    ===================================================== */
    const editModal = document.getElementById('editIncomeModal');

    if (editModal) {
        editModal.addEventListener('show.bs.modal', function (event) {
            const btn = event.relatedTarget;
            const form = document.getElementById('editIncomeForm');

            form.action = `/income/${btn.dataset.id}`;

            document.getElementById('edit_group').value = btn.dataset.group;
            loadCategories(btn.dataset.group, 'edit_category', btn.dataset.category);

            document.getElementById('edit_company').value = btn.dataset.company;
            document.getElementById('edit_bank').value = btn.dataset.bank;
            document.getElementById('edit_income_name').value = btn.dataset.income;
            document.getElementById('edit_income_date').value = btn.dataset.income_date;
            document.getElementById('edit_for_month').value = btn.dataset.for_month;
            document.getElementById('edit_qty').value = btn.dataset.qty;
            document.getElementById('edit_price').value = btn.dataset.price;
            document.getElementById('edit_amount').value = btn.dataset.amount;
            document.getElementById('edit_discount').value = btn.dataset.discount;
            document.getElementById('edit_gst_type').value = btn.dataset.gst_type;
            document.getElementById('edit_gst_amount').value = btn.dataset.gst_amount;
            document.getElementById('edit_total_amount').value = btn.dataset.total_amount;
            document.getElementById('edit_bankin_date').value = btn.dataset.bankin_date;
            document.getElementById('edit_bankin_month').value = btn.dataset.bankin_month;
            document.getElementById('edit_ageing_days').value = btn.dataset.ageing_days;
            document.getElementById('edit_remarks').value = btn.dataset.remarks;

            // Fetch and select representative and worker
            loadUsersByCompany(
                btn.dataset.company,
                'edit_representative',
                'edit_worker',
                btn.dataset.representative_id,
                btn.dataset.worker_id
            );

            calculateTotal('edit_', false);
            calculateAgeing('edit_');
        });
    }


    // Helper to load users by company for Representative and Worker fields
    function loadUsersByCompany(companyId, repSelectId, workerSelectId, selectedRep = null, selectedWorker = null) {
        if (!companyId) {
            document.getElementById(repSelectId).innerHTML = '<option value="">Select Representative</option>';
            document.getElementById(workerSelectId).innerHTML = '<option value="">Select Worker</option>';
            return;
        }
fetch(`{{ url('company') }}/${companyId}/users-by-role`)            
.then(res => res.json())
            .then(data => {
                // Populate Representative (Managers)
                let repOptions = '<option value="">Select Representative</option>';
                data.managers.forEach(function(user) {
                    repOptions += `<option value="${user.id}"${selectedRep == user.id ? ' selected' : ''}>${user.first_name} ${user.last_name ?? ''}</option>`;
                });
                document.getElementById(repSelectId).innerHTML = repOptions;

                // Populate Worker (Employees)
                let workerOptions = '<option value="">Select Worker</option>';
                data.employees.forEach(function(user) {
                    workerOptions += `<option value="${user.id}"${selectedWorker == user.id ? ' selected' : ''}>${user.first_name} ${user.last_name ?? ''}</option>`;
                });
                document.getElementById(workerSelectId).innerHTML = workerOptions;
            })
            .catch(() => {
                document.getElementById(repSelectId).innerHTML = '<option value="">Error loading representatives</option>';
                document.getElementById(workerSelectId).innerHTML = '<option value="">Error loading workers</option>';
            });
    }

    // Add Modal: update on company change
    document.getElementById('add_company')?.addEventListener('change', function () {
        loadUsersByCompany(this.value, 'add_representative', 'add_worker');
    });

    // Edit Modal: update on company change
    document.getElementById('edit_company')?.addEventListener('change', function () {
        loadUsersByCompany(this.value, 'edit_representative', 'edit_worker');
    });

    // Edit Modal: populate Representative and Worker on show
    if (editModal) {
        editModal.addEventListener('show.bs.modal', function (event) {
            const btn = event.relatedTarget;
            // ...existing code...
            document.getElementById('edit_company').value = btn.dataset.company;
            // Load users for selected company and set selected values if present
            loadUsersByCompany(
                btn.dataset.company,
                'edit_representative',
                'edit_worker',
                btn.dataset.representative_id,
                btn.dataset.worker_id
            );
            // ...existing code...
        });
    }

});
</script>
