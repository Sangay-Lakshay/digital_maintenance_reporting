<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\Property;
use App\Models\Unit;
use Illuminate\Http\Request;

class AssetController extends Controller
{
    public function index()
    {
        $assets = Asset::with(['property', 'unit', 'maintenanceRequests'])->get();
        
        // Manually add counts to each asset
        $assets->each(function ($asset) {
            $asset->maintenance_requests_count = $asset->maintenanceRequests->count();
        });

        return view('assets.index', compact('assets'));
    }

    public function create()
    {
        $properties = Property::all();
        $units = Unit::all();
        
        return view('assets.create', compact('properties', 'units'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'property_id' => 'required|exists:properties,_id',
            'unit_id' => 'nullable|exists:units,_id',
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'serial_no' => 'required|string|max:100|unique:assets,serial_no',
            'status' => 'required|in:ACTIVE,RETIRED'
        ]);

        // Verify that the unit belongs to the selected property
        if ($request->unit_id) {
            $unit = Unit::find($request->unit_id);
            if ($unit && $unit->property_id != $request->property_id) {
                return redirect()->back()->withInput()->with('error', 'The selected unit does not belong to the chosen property.');
            }
        }

        // Check if serial number already exists
        $existingAsset = Asset::where('serial_no', $request->serial_no)->first();
        if ($existingAsset) {
            return redirect()->back()->withInput()->with('error', 'An asset with this serial number already exists.');
        }

        Asset::create([
            'property_id' => $request->property_id,
            'unit_id' => $request->unit_id,
            'name' => $request->name,
            'category' => $request->category,
            'serial_no' => $request->serial_no,
            'status' => $request->status,
        ]);

        return redirect()->route('assets.index')->with('success', 'Asset created successfully.');
    }

    public function edit(Asset $asset)
    {
        $properties = Property::all();
        $units = Unit::all();
        
        // Load counts for the specific asset
        $asset->load('maintenanceRequests');
        $asset->maintenance_requests_count = $asset->maintenanceRequests->count();

        return view('assets.edit', compact('asset', 'properties', 'units'));
    }

    public function update(Request $request, Asset $asset)
    {
        $request->validate([
            'property_id' => 'required|exists:properties,_id',
            'unit_id' => 'nullable|exists:units,_id',
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'serial_no' => 'required|string|max:100|unique:assets,serial_no,' . $asset->id,
            'status' => 'required|in:ACTIVE,RETIRED'
        ]);

        // Verify that the unit belongs to the selected property
        if ($request->unit_id) {
            $unit = Unit::find($request->unit_id);
            if ($unit && $unit->property_id != $request->property_id) {
                return redirect()->back()->withInput()->with('error', 'The selected unit does not belong to the chosen property.');
            }
        }

        // Check if serial number already exists (excluding current asset)
        $existingAsset = Asset::where('serial_no', $request->serial_no)
                            ->where('_id', '!=', $asset->id)
                            ->first();
        if ($existingAsset) {
            return redirect()->back()->withInput()->with('error', 'An asset with this serial number already exists.');
        }

        $asset->update([
            'property_id' => $request->property_id,
            'unit_id' => $request->unit_id,
            'name' => $request->name,
            'category' => $request->category,
            'serial_no' => $request->serial_no,
            'status' => $request->status,
        ]);

        return redirect()->route('assets.index')->with('success', 'Asset updated successfully.');
    }

    public function destroy(Asset $asset)
    {
        // Check if asset has related records
        $asset->load('maintenanceRequests');
        
        if ($asset->maintenanceRequests->count() > 0) {
            return redirect()->route('assets.index')->with('error', 'Cannot delete asset. It has maintenance requests associated with it.');
        }

        $asset->delete();

        return redirect()->route('assets.index')->with('success', 'Asset deleted successfully.');
    }

    public function getUnitsByProperty($propertyId)
    {
        try {
            console.log('Fetching units for property ID:', $propertyId);
            $units = Unit::where('property_id', $propertyId)->get();            
            return response()->json($units);
        } catch (\Exception $e) {
            \Log::error('Error loading units: ' . $e->getMessage());
            return response()->json([], 500);
        }
    }
}