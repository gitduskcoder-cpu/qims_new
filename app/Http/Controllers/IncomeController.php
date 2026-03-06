<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Income;
use App\Models\FinanceGroup;
use App\Models\FinanceCategory;
use App\Models\MCompany;
use App\Models\BankAccount;

class IncomeController extends Controller
{
    /** Display all incomes */
    public function index()
{
    $incomes = Income::latest()->get();
    $groups = FinanceGroup::all();
    $categories = FinanceCategory::all(); // optional, we dynamically load categories via JS
    $companies = MCompany::all();         // your companies table
    $banks = BankAccount::all();

    return view('income.index', compact('incomes', 'groups', 'categories', 'companies', 'banks'));
}

    /** Show the form to create a new income */
    public function create()
    {
        $groups = FinanceGroup::where('status', 1)->get();
        $categories = FinanceCategory::where('status', 1)->get();
        $companies = Mcompany::all();
        $banks = BankAccount::where('status', 1)->get();

        return view('income.create', compact('groups', 'categories', 'companies', 'banks'));
    }

    /** Store a new income */
    public function store(Request $request)
    {
        $request->validate([
            'finance_group_id' => 'required|exists:finance_groups,id',
            'finance_category_id' => 'required|exists:finance_categories,id',
            'mcompany_id' => 'required|exists:mcompanies,id',
            'representative_id' => 'nullable|exists:employees,id',
            'worker_id' => 'nullable|exists:employees,id',
            'bank_account_id' => 'nullable|exists:bank_accounts,id',
            'income_name' => 'required|string|max:255',
            'income_date' => 'required|date',
            'for_month' => 'required|date',
            'qty' => 'nullable|numeric',
            'price' => 'nullable|numeric',
            'amount' => 'nullable|numeric',
            'discount' => 'nullable|numeric',
            'gst_type' => 'required|in:GST,NGST',
            'gst_amount' => 'nullable|numeric',
            'total_amount' => 'required|numeric',
            'bankin_date' => 'nullable|date',
            'bankin_month' => 'nullable|date',
            'ageing_days' => 'nullable|integer',
            'remarks' => 'nullable|string',
        ]);

        Income::create($request->all());

        return redirect()->route('income.index')->with('success', 'Income entry created successfully');
    }

    /** Show the form to edit an existing income */
    public function edit(Income $income)
    {
        $groups = FinanceGroup::where('status', 1)->get();
        $categories = FinanceCategory::where('status', 1)->get();
        $companies = Mcompany::all();
        $banks = BankAccount::where('status', 1)->get();

        return view('income.edit', compact('income', 'groups', 'categories', 'companies', 'banks'));
    }

    /** Update an existing income */
    public function update(Request $request, Income $income)
    {
        $request->validate([
            'finance_group_id' => 'required|exists:finance_groups,id',
            'finance_category_id' => 'required|exists:finance_categories,id',
            'mcompany_id' => 'required|exists:mcompanies,id',
            'representative_id' => 'nullable|exists:employees,id',
            'worker_id' => 'nullable|exists:employees,id',
            'bank_account_id' => 'nullable|exists:bank_accounts,id',
            'income_name' => 'required|string|max:255',
            'income_date' => 'required|date',
            'for_month' => 'required|date',
            'qty' => 'nullable|numeric',
            'price' => 'nullable|numeric',
            'amount' => 'nullable|numeric',
            'discount' => 'nullable|numeric',
            'gst_type' => 'required|in:GST,NGST',
            'gst_amount' => 'nullable|numeric',
            'total_amount' => 'required|numeric',
            'bankin_date' => 'nullable|date',
            'bankin_month' => 'nullable|date',
            'ageing_days' => 'nullable|integer',
            'remarks' => 'nullable|string',
        ]);

        $income->update($request->all());

        return redirect()->route('income.index')->with('success', 'Income entry updated successfully');
    }

    /** Delete an income entry */
    public function destroy(Income $income)
    {
        $income->delete();

        return redirect()->route('income.index')->with('success', 'Income entry deleted successfully');
    }

    /** AJAX helper: get categories based on selected group */
    public function getCategories($groupId)
    {
        $categories = FinanceCategory::where('finance_group_id', $groupId)
                                     ->where('status', 1)
                                     ->get();
        return response()->json($categories);
    }
}
