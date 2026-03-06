<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BankAccount;

class BankAccountController extends Controller
{
    public function index()
    {
        $banks = BankAccount::latest()->get();
        return view('finance.bank.index', compact('banks'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'bank_name' => 'required|max:255',
            'account_name' => 'required|max:255',
            'account_number' => 'required|max:255',
            'account_type' => 'required|in:Saving,Current,Loan,Overdraft',
            'opening_balance' => 'nullable|numeric'
        ]);

        BankAccount::create([
            'bank_name' => $request->bank_name,
            'account_name' => $request->account_name,
            'account_number' => $request->account_number,
            'account_type' => $request->account_type,
            'branch' => $request->branch,
            'ifsc_code' => $request->ifsc_code,
            'opening_balance' => $request->opening_balance ?? 0,
            'status' => $request->status ?? 0
        ]);

        return back()->with('success', 'Bank Account Created Successfully');
    }

    public function update(Request $request, BankAccount $bank)
    {
        $request->validate([
            'bank_name' => 'required|max:255',
            'account_name' => 'required|max:255',
            'account_number' => 'required|max:255',
            'account_type' => 'required|in:Saving,Current,Loan,Overdraft',
            'opening_balance' => 'nullable|numeric'
        ]);

        $bank->update([
            'bank_name' => $request->bank_name,
            'account_name' => $request->account_name,
            'account_number' => $request->account_number,
            'account_type' => $request->account_type,
            'branch' => $request->branch,
            'ifsc_code' => $request->ifsc_code,
            'opening_balance' => $request->opening_balance ?? 0,
            'status' => $request->status ?? 0
        ]);

        return back()->with('success', 'Bank Account Updated Successfully');
    }

    public function destroy(BankAccount $bank)
    {
        $bank->delete();
        return back()->with('success', 'Bank Account Deleted Successfully');
    }
}
