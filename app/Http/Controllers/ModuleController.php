<?php

namespace App\Http\Controllers;

use App\Models\Module;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class ModuleController extends Controller
{
    public function index()
    {
        $modules = Module::with('parent')
            ->whereNotNull('route')
            ->orderBy('parent_id')
            ->orderBy('sort_order')
            ->get();

        return view('modules.index', compact('modules'));
    }

    public function store(Request $request)
    {
        try {

            $request->validate([
                'name' => 'required|string|max:255',
                'slug' => 'required|string|max:255|unique:modules,slug',
                'route' => 'nullable|string|max:255',
                'icon' => 'nullable|string|max:255',
                'parent_id' => 'nullable|exists:modules,id'
            ]);

            Module::create([
                'name' => $request->name,
                'slug' => $request->slug,
                'route' => $request->route,
                'icon' => $request->icon,
                'parent_id' => $request->parent_id
            ]);

            return response()->json([
                'status' => true,
                'message' => 'Module created successfully'
            ]);

        } catch (ValidationException $e) {

            return response()->json([
                'status' => false,
                'errors' => $e->errors()
            ], 422);
        }
    }

    public function edit($id)
    {
        $module = Module::findOrFail($id);

        return response()->json([
            'status' => true,
            'data' => $module
        ]);
    }

    public function update(Request $request, $id)
    {
        try {

            $request->validate([
                'name' => 'required|string|max:255',
                'slug' => 'required|string|max:255',
                'route' => 'nullable|string|max:255',
                'icon' => 'nullable|string|max:255'
            ]);

            $module = Module::findOrFail($id);

            $module->update([
                'name' => $request->name,
                'slug' => $request->slug,
                'route' => $request->route,
                'icon' => $request->icon
            ]);

            return response()->json([
                'status' => true,
                'message' => 'Module updated successfully'
            ]);

        } catch (ValidationException $e) {

            return response()->json([
                'status' => false,
                'errors' => $e->errors()
            ], 422);
        }
    }
}