<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\GasType;
use Illuminate\Support\Facades\Auth;

class GasTypeController extends Controller
{
    public function index()
    {
        if (!empty(Auth::user()->dealer_id)) {
            abort(403, 'Unauthorized. Gas master settings are reserved for Company / Plant Administrators.');
        }

        $companyId = Auth::user()->company_id ?? 1;
        $gasTypes = GasType::where('company_id', $companyId)->latest()->get();
        return view('gas.gas_types.index', compact('gasTypes'));
    }

    public function create()
    {
        return redirect()->route('gas-types.index');
    }

    public function store(Request $request)
    {
        $companyId = Auth::user()->company_id ?? 1;

        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'code' => 'nullable|string|max:20',
            'measurement_type' => 'required|in:cylinder,kg,both',
            'default_rate_per_cylinder' => 'nullable|numeric|min:0',
            'default_rate_per_kg' => 'nullable|numeric|min:0',
            'description' => 'nullable|string',
        ]);

        $validated['company_id'] = $companyId;
        $validated['is_active'] = true;

        GasType::create($validated);

        return redirect()->route('gas-types.index')->with('success', 'Gas type created successfully!');
    }

    public function update(Request $request, GasType $gasType)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'code' => 'nullable|string|max:20',
            'measurement_type' => 'required|in:cylinder,kg,both',
            'default_rate_per_cylinder' => 'nullable|numeric|min:0',
            'default_rate_per_kg' => 'nullable|numeric|min:0',
            'description' => 'nullable|string',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');
        $gasType->update($validated);

        return redirect()->route('gas-types.index')->with('success', 'Gas type updated successfully!');
    }

    public function destroy(GasType $gasType)
    {
        $gasType->delete();
        return redirect()->route('gas-types.index')->with('success', 'Gas type deleted successfully!');
    }
}
