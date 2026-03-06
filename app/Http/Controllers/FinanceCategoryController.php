<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\FinanceCategory;
use App\Models\FinanceGroup;

class FinanceCategoryController extends Controller
{
    public function index()
    {
        $categories = FinanceCategory::with('group')->get();
        $groups = FinanceGroup::where('status',1)->get();

        return view('finance.category.index', compact('categories','groups'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:255',
            'type' => 'required|in:Fixed,Variable',
            'finance_group_id' => 'required|exists:finance_groups,id',
            'status' => 'nullable|boolean'
        ]);

        FinanceCategory::create([
            'name' => $request->name,
            'type' => $request->type,
            'finance_group_id' => $request->finance_group_id,
            'status' => $request->status ?? 0
        ]);

        return back()->with('success','Category Created Successfully');
    }

    public function edit(FinanceCategory $category)
    {
        return response()->json($category);
    }

    public function update(Request $request, FinanceCategory $category)
    {
        $request->validate([
            'name' => 'required|max:255',
            'type' => 'required|in:Fixed,Variable',
            'finance_group_id' => 'required|exists:finance_groups,id',
            'status' => 'nullable|boolean'
        ]);

        $category->update([
            'name' => $request->name,
            'type' => $request->type,
            'finance_group_id' => $request->finance_group_id,
            'status' => $request->status ?? 0
        ]);

        return back()->with('success','Category Updated Successfully');
    }

    public function destroy(FinanceCategory $category)
    {
        $category->delete();
        return back()->with('success','Category Deleted Successfully');
    }
}
