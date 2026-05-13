<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Department;
use App\Models\Location;
use App\Models\User;
use Illuminate\Http\Request;

class AssetController extends Controller
{
    public function index()
    {
        $assets = Asset::with([
            'category',
            'brand',
            'department',
            'location',
            'assignedUser'
        ])->latest()->get();

        return view('assets.index', compact('assets'));
    }

    public function create()
    {
        $categories = Category::where('is_active', true)->get();
        $brands = Brand::where('is_active', true)->get();
        $departments = Department::where('is_active', true)->get();
        $locations = Location::where('is_active', true)->get();
        $users = User::all();

        return view('assets.create', compact(
            'categories',
            'brands',
            'departments',
            'locations',
            'users'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'asset_code' => 'required|string|max:255|unique:assets,asset_code',
            'asset_name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'serial_number' => 'nullable|string|max:255|unique:assets,serial_number',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->except('_token', 'photo');

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('assets', 'public');
        }

        Asset::create($data);

        return redirect()
            ->route('assets.index')
            ->with('success', 'Asset created successfully.');
    }

    public function show(Asset $asset)
    {
        $asset->load([
            'category',
            'brand',
            'department',
            'location',
            'assignedUser'
        ]);

        return view('assets.show', compact('asset'));
    }

    public function edit(Asset $asset)
    {
        $categories = Category::where('is_active', true)->get();
        $brands = Brand::where('is_active', true)->get();
        $departments = Department::where('is_active', true)->get();
        $locations = Location::where('is_active', true)->get();
        $users = User::all();

        return view('assets.edit', compact(
            'asset',
            'categories',
            'brands',
            'departments',
            'locations',
            'users'
        ));
    }

    public function update(Request $request, Asset $asset)
    {
        $request->validate([
            'asset_code' => 'required|string|max:255|unique:assets,asset_code,' . $asset->id,
            'asset_name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'serial_number' => 'nullable|string|max:255|unique:assets,serial_number,' . $asset->id,
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->except('_token', '_method', 'photo');

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('assets', 'public');
        }

        $asset->update($data);

        return redirect()
            ->route('assets.index')
            ->with('success', 'Asset updated successfully.');
    }

    public function label(Asset $asset)
    {
        $asset->load([
            'category',
            'brand',
            'department',
            'location',
            'assignedUser'
        ]);

        return view('assets.label', compact('asset'));
    }

    public function destroy(Asset $asset)
    {
        $asset->delete();

        return redirect()
            ->route('assets.index')
            ->with('success', 'Asset deleted successfully.');
    }
}