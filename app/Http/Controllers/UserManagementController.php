<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Division;
use App\Models\JobTitle;
use App\Models\User;
use App\Models\Location;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserManagementController extends Controller
{
    public function index()
    {
        $users = User::with([
            'department',
            'division',
            'jobTitle', 'locations',
        ])->latest()->get();

        return view('users.index', compact('users'));
    }

    public function create()
    {
        $departments = Department::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        $divisions = Division::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        $jobTitles = JobTitle::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();
        $locations = Location::where('is_active', true)->orderBy('name')->get();

        return view('users.create', compact(
            'departments',
            'divisions',
            'jobTitles', 'locations'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate(
            $this->validationRules(),
            $this->validationMessages()
        );

        $firstName = trim($validated['first_name']);
        $lastName = trim($validated['last_name']);

        DB::transaction(function () use ($validated, $firstName, $lastName) {
        $user = User::create([
            'first_name' => $firstName,
            'last_name' => $lastName,

            // Tetap disimpan untuk kompatibilitas dengan sistem lama
            'name' => trim($firstName . ' ' . $lastName),

            'username' => strtolower(trim($validated['username'])),
            'email' => strtolower(trim($validated['email'])),
            'role' => $validated['role'],

            'department_id' => $validated['department_id'] ?? null,
            'division_id' => $validated['division_id'] ?? null,
            'job_title_id' => $validated['job_title_id'] ?? null,

            'password' => Hash::make($validated['password']),
        ]);
        $this->syncLocations($user, $validated);
        });

        return redirect()
            ->route('users.index')
            ->with('success', 'User created successfully.');
    }

    public function edit(User $user)
    {
        $user->load('locations');
        $departments = Department::query()
            ->where(function ($query) use ($user) {
                $query->where('is_active', true);

                if ($user->department_id) {
                    $query->orWhere('id', $user->department_id);
                }
            })
            ->orderBy('name')
            ->get();

        $divisions = Division::query()
            ->where(function ($query) use ($user) {
                $query->where('is_active', true);

                if ($user->division_id) {
                    $query->orWhere('id', $user->division_id);
                }
            })
            ->orderBy('name')
            ->get();

        $jobTitles = JobTitle::query()
            ->where(function ($query) use ($user) {
                $query->where('is_active', true);

                if ($user->job_title_id) {
                    $query->orWhere('id', $user->job_title_id);
                }
            })
            ->orderBy('name')
            ->get();
        $locations = Location::query()->where(fn ($q) => $q->where('is_active', true)
            ->orWhereIn('id', $user->locations->pluck('id')))->orderBy('name')->get();

        return view('users.edit', compact(
            'user',
            'departments',
            'divisions',
            'jobTitles', 'locations'
        ));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate(
            $this->validationRules($user),
            $this->validationMessages()
        );

        $firstName = trim($validated['first_name']);
        $lastName = trim($validated['last_name']);

        $data = [
            'first_name' => $firstName,
            'last_name' => $lastName,

            // Tetap diperbarui sebagai nama lengkap
            'name' => trim($firstName . ' ' . $lastName),

            'username' => strtolower(trim($validated['username'])),
            'email' => strtolower(trim($validated['email'])),
            'role' => $validated['role'],

            'department_id' => $validated['department_id'] ?? null,
            'division_id' => $validated['division_id'] ?? null,
            'job_title_id' => $validated['job_title_id'] ?? null,
        ];

        if (!empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        DB::transaction(function () use ($user, $data, $validated) {
            $user->update($data);
            $this->syncLocations($user, $validated);
        });

        return redirect()
            ->route('users.index')
            ->with('success', 'User updated successfully.');
    }

    public function destroy(User $user)
    {
        if (auth()->id() === $user->id) {
            return redirect()
                ->route('users.index')
                ->with('error', 'You cannot delete your own account.');
        }

        $user->delete();

        return redirect()
            ->route('users.index')
            ->with('success', 'User deleted successfully.');
    }

    private function validationRules(?User $user = null): array
    {
        return [
            'first_name' => [
                'required',
                'string',
                'max:100',
            ],

            'last_name' => [
                'required',
                'string',
                'max:100',
            ],

            'username' => [
                'required',
                'string',
                'max:100',
                'alpha_dash',
                Rule::unique('users', 'username')
                    ->ignore($user?->id),
            ],

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')
                    ->ignore($user?->id),
            ],

            'role' => [
    'required',
    Rule::in([
        'super_admin',
        'admin',
        'user',
    ]),
],

            'location_ids' => [Rule::requiredIf(fn () => request('role') === 'user'), 'array', 'min:1'],
            'location_ids.*' => ['integer', 'distinct', 'exists:locations,id'],
            'primary_location_id' => [
                Rule::requiredIf(fn () => request('role') === 'user'),
                'nullable',
                'integer',
                'exists:locations,id',
                Rule::in(request('location_ids', [])),
            ],

            'department_id' => [
                'nullable',
                'integer',
                'exists:departments,id',
            ],

            'division_id' => [
                'nullable',
                'integer',
                'exists:divisions,id',
            ],

            'job_title_id' => [
                'nullable',
                'integer',
                'exists:job_titles,id',
            ],

            'password' => [
                $user ? 'nullable' : 'required',
                'string',
                'min:8',
                'confirmed',
            ],
        ];
    }

    private function validationMessages(): array
    {
        return [
            'first_name.required' =>
                'First Name wajib diisi.',

            'last_name.required' =>
                'Last Name wajib diisi.',

            'username.required' =>
                'Username wajib diisi.',

            'username.alpha_dash' =>
                'Username hanya boleh berisi huruf, angka, tanda minus, dan underscore.',

            'username.unique' =>
                'Username sudah digunakan.',

            'email.required' =>
                'Email wajib diisi.',

            'email.email' =>
                'Format email tidak valid.',

            'email.unique' =>
                'Email sudah digunakan.',

            'role.required' =>
                'Role wajib dipilih.',

            'password.required' =>
                'Password wajib diisi.',

            'password.min' =>
                'Password minimal 8 karakter.',

            'password.confirmed' =>
                'Konfirmasi password tidak sesuai.',
        ];
    }

    private function syncLocations(User $user, array $validated): void
    {
        $primaryId = (int) ($validated['primary_location_id'] ?? 0);
        $sync = collect($validated['location_ids'] ?? [])->mapWithKeys(
            fn ($id) => [(int) $id => ['is_primary' => (int) $id === $primaryId]]
        );
        $user->locations()->sync($sync->all());
    }
}
