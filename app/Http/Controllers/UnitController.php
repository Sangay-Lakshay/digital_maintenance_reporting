<?php

namespace App\Http\Controllers;

use App\Models\Unit;
use App\Models\Property;
use Illuminate\Http\Request;
use MongoDB\Laravel\Eloquent\Builder;

class UnitController extends Controller
{
    public function index()
    {
        // For MongoDB, we need to manually count related documents
        $units = Unit::with(['property', 'assets', 'maintenanceRequests'])->get();
        
        // Manually add counts to each unit
        $units->each(function ($unit) {
            $unit->assets_count = $unit->assets->count();
            $unit->maintenance_requests_count = $unit->maintenanceRequests->count();
        });

        return view('units.index', compact('units'));
    }

    public function create()
    {
        $properties = Property::all();
        return view('units.create', compact('properties'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'property_id' => 'required|exists:properties,_id',
            'unit_code' => 'required|string|max:50',
            'level' => 'required|string|max:50'
        ]);

        // Check if unit code already exists for this property
        $existingUnit = Unit::where('property_id', $request->property_id)
                           ->where('unit_code', $request->unit_code)
                           ->first();

        if ($existingUnit) {
            return redirect()->back()->withInput()->with('error', 'A unit with this code already exists in the selected property.');
        }

        Unit::create([
            'property_id' => $request->property_id,
            'unit_code' => $request->unit_code,
            'level' => $request->level,
        ]);

        return redirect()->route('units.index')->with('success', 'Unit created successfully.');
    }

    public function edit(Unit $unit)
    {
        $properties = Property::all();
        
        // Load counts for the specific unit
        $unit->load(['assets', 'maintenanceRequests']);
        $unit->assets_count = $unit->assets->count();
        $unit->maintenance_requests_count = $unit->maintenanceRequests->count();

        return view('units.edit', compact('unit', 'properties'));
    }

    public function update(Request $request, Unit $unit)
    {
        $request->validate([
            'property_id' => 'required|exists:properties,_id',
            'unit_code' => 'required|string|max:50',
            'level' => 'required|string|max:50'
        ]);

        // Check if unit code already exists for this property (excluding current unit)
        $existingUnit = Unit::where('property_id', $request->property_id)
                           ->where('unit_code', $request->unit_code)
                           ->where('_id', '!=', $unit->id)
                           ->first();

        if ($existingUnit) {
            return redirect()->back()->withInput()->with('error', 'A unit with this code already exists in the selected property.');
        }

        $unit->update([
            'property_id' => $request->property_id,
            'unit_code' => $request->unit_code,
            'level' => $request->level,
        ]);

        return redirect()->route('units.index')->with('success', 'Unit updated successfully.');
    }

    public function destroy(Unit $unit)
    {
        // Check if unit has related records
        $unit->load(['assets', 'maintenanceRequests']);
        
        if ($unit->assets->count() > 0) {
            return redirect()->route('units.index')->with('error', 'Cannot delete unit. It has assets associated with it.');
        }

        if ($unit->maintenanceRequests->count() > 0) {
            return redirect()->route('units.index')->with('error', 'Cannot delete unit. It has maintenance requests associated with it.');
        }

        $unit->delete();

        return redirect()->route('units.index')->with('success', 'Unit deleted successfully.');
    }
}