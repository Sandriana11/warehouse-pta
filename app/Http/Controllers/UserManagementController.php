<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Division;
use App\Models\JobTitle;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserManagementController extends Controller
{
    public function index()
    {
        $users = User::with([
            'department',
            'division',
            'jobTitle',
        ])->latest()->get();

        return view('users.index', compact('users'));
    }

    public function create()
    {
        $departments = Department::where('is_active', true)
            ->orderBy('name')
            ->get();

        $divisions = Division::where('is_active', true)
            ->orderBy('name')
            ->get();

        $jobTitles = JobTitle::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('users.create', compact(
            'departments',
            'divisions',
            'jobTitles'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nip' => 'nullable|string|max:255|unique:users,nip',
            'name' => 'required|string|max:255',
            'username' => 'nullable|string|max:255|unique:users,username',
            'email' => 'required|email|max:255|unique:users,email',
            'role' => 'required|in:super_admin,admin,it_support,user',

            'department_id' => 'nullable|exists:departments,id',
            'division_id' => 'nullable|exists:divisions,id',
            'job_title_id' => 'nullable|exists:job_titles,id',

            'password' => 'required|min:8|confirmed',
        ]);

        User::create([
            'nip' => $request->nip,
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'role' => $request->role,

            'department_id' => $request->department_id,
            'division_id' => $request->division_id,
            'job_title_id' => $request->job_title_id,

            'password' => Hash::make($request->password),
        ]);

        return redirect()
            ->route('users.index')
            ->with('success', 'User created successfully.');
    }

    public function edit(User $user)
    {
        $departments = Department::where('is_active', true)
            ->orderBy('name')
            ->get();

        $divisions = Division::where('is_active', true)
            ->orderBy('name')
            ->get();

        $jobTitles = JobTitle::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('users.edit', compact(
            'user',
            'departments',
            'divisions',
            'jobTitles'
        ));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'nip' => 'nullable|string|max:255|unique:users,nip,' . $user->id,
            'name' => 'required|string|max:255',
            'username' => 'nullable|string|max:255|unique:users,username,' . $user->id,
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'role' => 'required|in:super_admin,admin,it_support,user',

            'department_id' => 'nullable|exists:departments,id',
            'division_id' => 'nullable|exists:divisions,id',
            'job_title_id' => 'nullable|exists:job_titles,id',

            'password' => 'nullable|min:8|confirmed',
        ]);

        $data = [
            'nip' => $request->nip,
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'role' => $request->role,

            'department_id' => $request->department_id,
            'division_id' => $request->division_id,
            'job_title_id' => $request->job_title_id,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()
            ->route('users.index')
            ->with('success', 'User updated successfully.');
    }

    public function destroy(User $user)
    {
        if (auth()->id() === $user->id) {
            return redirect()
                ->route('users.index')
                ->with('success', 'You cannot delete your own account.');
        }

        $user->delete();

        return redirect()
            ->route('users.index')
            ->with('success', 'User deleted successfully.');
    }
}