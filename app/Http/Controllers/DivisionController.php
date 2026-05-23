<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Division;
use Illuminate\Http\Request;

class DivisionController extends Controller
{
    public function index()
    {
        $divisions = Division::with('department')
            ->latest()
            ->get();

        return view('divisions.index', compact('divisions'));
    }

    public function create()
    {
        $departments = Department::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('divisions.create', compact('departments'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'department_id' => 'required|exists:departments,id',
            'name' => 'required|string|max:255',
            'is_active' => 'nullable|boolean',
        ]);

        Division::create([
            'department_id' => $request->department_id,
            'name' => $request->name,
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()
            ->route('divisions.index')
            ->with('success', 'Division created successfully.');
    }

    public function show(Division $division)
    {
        $division->load('department', 'jobTitles');

        return view('divisions.show', compact('division'));
    }

    public function edit(Division $division)
    {
        $departments = Department::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('divisions.edit', compact('division', 'departments'));
    }

    public function update(Request $request, Division $division)
    {
        $request->validate([
            'department_id' => 'required|exists:departments,id',
            'name' => 'required|string|max:255',
            'is_active' => 'nullable|boolean',
        ]);

        $division->update([
            'department_id' => $request->department_id,
            'name' => $request->name,
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()
            ->route('divisions.index')
            ->with('success', 'Division updated successfully.');
    }

    public function destroy(Division $division)
    {
        $division->delete();

        return redirect()
            ->route('divisions.index')
            ->with('success', 'Division deleted successfully.');
    }
}