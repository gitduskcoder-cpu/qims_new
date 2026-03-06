<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\FinanceGroup;

class FinanceGroupController extends Controller
{
    /** Display all groups */
    public function index()
    {
        $groups = FinanceGroup::all();
        return view('finance.group.index', compact('groups'));
    }

    /** Store new group */
    public function store(Request $request)
    {
        $request->validate([
            'name'      => 'required|string|max:255',
            'type'      => 'nullable|string|max:255',
            'status'    => 'nullable|boolean'
        ]);

        FinanceGroup::create([
            'name' => $request->name,
            'type' => $request->type,
            'status' => $request->status ?? 0
        ]);

        return redirect()->back()->with('success', 'Group created successfully');
    }

    /** Return group data for edit (AJAX) */
    public function edit(FinanceGroup $group)
    {
        return response()->json($group);
    }

    /** Update existing group */
    public function update(Request $request, FinanceGroup $group)
    {
        $request->validate([
            'name'      => 'required|string|max:255',
            'type'      => 'nullable|string|max:255',
            'status'    => 'nullable|boolean'
        ]);

        $group->update([
            'name' => $request->name,   
            'type' => $request->type,
            'status' => $request->status ?? 0
        ]);

        return redirect()->back()->with('success', 'Group updated successfully');
    }

    /** Delete group */
    public function destroy(FinanceGroup $group)
    {
        $group->delete();
        return redirect()->back()->with('success', 'Group deleted successfully');
    }
}
