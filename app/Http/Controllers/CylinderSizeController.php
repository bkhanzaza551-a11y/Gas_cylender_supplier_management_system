<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CylinderSize;
use Illuminate\Support\Facades\Auth;

class CylinderSizeController extends Controller
{
    public function index()
    {
        if (!empty(Auth::user()->dealer_id)) {
            abort(403, 'Unauthorized. Cylinder size settings are reserved for Company / Plant Administrators.');
        }

        $companyId = Auth::user()->company_id ?? 1;
        $cylinderSizes = CylinderSize::where('company_id', $companyId)->orderBy('sort_order')->get();
        return view('gas.cylinder_sizes.index', compact('cylinderSizes'));
    }

    public function create()
    {
        return redirect()->route('cylinder-sizes.index');
    }

    public function store(Request $request)
    {
        $companyId = Auth::user()->company_id ?? 1;

        $validated = $request->validate([
            'size_label' => 'required|string|max:50',
            'water_capacity_liters' => 'nullable|numeric|min:0',
            'volume_cum' => 'nullable|numeric|min:0',
            'gas_capacity_kg' => 'nullable|numeric|min:0',
            'sort_order' => 'nullable|integer',
        ]);

        $validated['company_id'] = $companyId;
        $validated['is_active'] = true;
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        CylinderSize::create($validated);

        return redirect()->route('cylinder-sizes.index')->with('success', 'Cylinder size created successfully!');
    }

    public function update(Request $request, CylinderSize $cylinderSize)
    {
        $validated = $request->validate([
            'size_label' => 'required|string|max:50',
            'water_capacity_liters' => 'nullable|numeric|min:0',
            'volume_cum' => 'nullable|numeric|min:0',
            'gas_capacity_kg' => 'nullable|numeric|min:0',
            'sort_order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');
        $cylinderSize->update($validated);

        return redirect()->route('cylinder-sizes.index')->with('success', 'Cylinder size updated successfully!');
    }

    public function destroy(CylinderSize $cylinderSize)
    {
        $cylinderSize->delete();
        return redirect()->route('cylinder-sizes.index')->with('success', 'Cylinder size deleted successfully!');
    }
}
