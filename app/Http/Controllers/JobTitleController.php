<?php

namespace App\Http\Controllers;

use App\Models\Division;
use App\Models\JobTitle;
use Illuminate\Http\Request;

class JobTitleController extends Controller
{
    public function index()
    {
        $jobTitles = JobTitle::with([
            'division.department'
        ])->latest()->get();

        return view('job_titles.index', compact('jobTitles'));
    }

    public function create()
    {
        $divisions = Division::with('department')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('job_titles.create', compact('divisions'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'division_id' => 'required|exists:divisions,id',
            'name' => 'required|string|max:255',
            'is_active' => 'nullable|boolean',
        ]);

        JobTitle::create([
            'division_id' => $request->division_id,
            'name' => $request->name,
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()
            ->route('job-titles.index')
            ->with('success', 'Job Title created successfully.');
    }

    public function show(JobTitle $jobTitle)
    {
        $jobTitle->load([
            'division.department'
        ]);

        return view('job_titles.show', compact('jobTitle'));
    }

    public function edit(JobTitle $jobTitle)
    {
        $divisions = Division::with('department')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('job_titles.edit', compact(
            'jobTitle',
            'divisions'
        ));
    }

    public function update(Request $request, JobTitle $jobTitle)
    {
        $request->validate([
            'division_id' => 'required|exists:divisions,id',
            'name' => 'required|string|max:255',
            'is_active' => 'nullable|boolean',
        ]);

        $jobTitle->update([
            'division_id' => $request->division_id,
            'name' => $request->name,
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()
            ->route('job-titles.index')
            ->with('success', 'Job Title updated successfully.');
    }

    public function destroy(JobTitle $jobTitle)
    {
        $jobTitle->delete();

        return redirect()
            ->route('job-titles.index')
            ->with('success', 'Job Title deleted successfully.');
    }
}