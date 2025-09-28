<?php

namespace App\Http\Controllers;

use App\Models\Property;
use Illuminate\Http\Request;

class PropertyController extends Controller
{
    public function index()
    {
        // $properties = Property::all();
        $properties = Property::with(['units', 'assets', 'maintenanceRequests'])->get();
        
        // Manually add counts to each property
        $properties->each(function ($property) {
            $property->units_count = $property->units->count();
            $property->assets_count = $property->assets->count();
            $property->maintenance_requests_count = $property->maintenanceRequests->count();
        });
        return view('properties.index', compact('properties'));
    }

    public function create()
    {
        return view('properties.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string|max:500'
        ]);

        Property::create([
            'name' => $request->name,
            'address' => $request->address,
        ]);

        return redirect()->route('properties.index')->with('success', 'Property created successfully.');
    }

    public function edit(Property $property)
    {
        $property->load(['units', 'assets', 'maintenanceRequests']);
        $property->units_count = $property->units->count();
        $property->assets_count = $property->assets->count();
        $property->maintenance_requests_count = $property->maintenanceRequests->count();

        return view('properties.edit', compact('property'));
    }

    public function update(Request $request, Property $property)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string|max:500'
        ]);

        $property->update([
            'name' => $request->name,
            'address' => $request->address,
        ]);

        return redirect()->route('properties.index')->with('success', 'Property updated successfully.');
    }

    public function destroy(Property $property)
    {
        $property->load(['units', 'assets', 'maintenanceRequests']);
        
        // Check if property has related records
        if ($property->units()->count() > 0) {
            return redirect()->route('properties.index')->with('error', 'Cannot delete property. It has units associated with it.');
        }

        if ($property->assets()->count() > 0) {
            return redirect()->route('properties.index')->with('error', 'Cannot delete property. It has assets associated with it.');
        }

        if ($property->maintenanceRequests()->count() > 0) {
            return redirect()->route('properties.index')->with('error', 'Cannot delete property. It has maintenance requests associated with it.');
        }

        $property->delete();

        return redirect()->route('properties.index')->with('success', 'Property deleted successfully.');
    }
}