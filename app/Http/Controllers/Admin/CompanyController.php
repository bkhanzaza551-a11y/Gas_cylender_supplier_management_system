<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\GasType;
use App\Models\CylinderSize;
use Illuminate\Http\Request;

class CompanyController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $query = Company::withCount(['users', 'dealers', 'customers']);

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $companies = $query->latest()->paginate(15)->withQueryString();

        return view('admin.companies.index', compact('companies', 'search'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'business_type' => 'required|in:hybrid,industrial,lpg',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:50',
            'address' => 'nullable|string|max:500',
            'ntn_tax_no' => 'nullable|string|max:100',
            'seed_defaults' => 'nullable|boolean',
        ]);

        $company = Company::create([
            'name' => $validated['name'],
            'business_type' => $validated['business_type'],
            'email' => $validated['email'] ?? null,
            'phone' => $validated['phone'] ?? null,
            'address' => $validated['address'] ?? null,
            'ntn_tax_no' => $validated['ntn_tax_no'] ?? null,
            'is_active' => true,
        ]);

        if (!empty($request->seed_defaults)) {
            $this->seedDefaultsForCompany($company);
        }

        return redirect()->route('admin.companies.index')->with('success', "Company '{$company->name}' created successfully!");
    }

    public function update(Request $request, Company $company)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'business_type' => 'required|in:hybrid,industrial,lpg',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:50',
            'address' => 'nullable|string|max:500',
            'ntn_tax_no' => 'nullable|string|max:100',
            'is_active' => 'required|boolean',
        ]);

        $company->update($validated);

        return redirect()->route('admin.companies.index')->with('success', "Company '{$company->name}' updated successfully!");
    }

    public function toggleStatus(Company $company)
    {
        $company->is_active = !$company->is_active;
        $company->save();

        $status = $company->is_active ? 'activated' : 'deactivated';
        return back()->with('success', "Company '{$company->name}' has been {$status}.");
    }

    public static function seedDefaultsForCompany(Company $company)
    {
        // 1. Gas Types
        $defaultGases = [
            [
                'name' => 'Oxygen',
                'code' => 'O2',
                'measurement_type' => 'cylinder',
                'default_rate_per_cylinder' => 895.00,
                'default_rate_per_kg' => 0.00,
                'description' => 'Medical and Industrial Oxygen',
            ],
            [
                'name' => 'Nitrogen',
                'code' => 'N2',
                'measurement_type' => 'cylinder',
                'default_rate_per_cylinder' => 950.00,
                'default_rate_per_kg' => 0.00,
                'description' => 'Industrial Nitrogen Gas',
            ],
            [
                'name' => 'CO₂ (Carbon Dioxide)',
                'code' => 'CO2',
                'measurement_type' => 'both',
                'default_rate_per_cylinder' => 1200.00,
                'default_rate_per_kg' => 45.00,
                'description' => 'Beverage & Welding CO2',
            ],
            [
                'name' => 'LPG (Liquefied Petroleum Gas)',
                'code' => 'LPG',
                'measurement_type' => 'kg',
                'default_rate_per_cylinder' => 2950.00,
                'default_rate_per_kg' => 250.00,
                'description' => 'Commercial & Domestic LPG gas',
            ],
        ];

        foreach ($defaultGases as $g) {
            GasType::firstOrCreate(
                ['company_id' => $company->id, 'code' => $g['code']],
                array_merge($g, ['company_id' => $company->id, 'is_active' => true])
            );
        }

        // 2. Cylinder Sizes
        $sizesConfig = [
            ['size' => '350', 'sort' => 1, 'cum' => 9.8, 'kg' => null],
            ['size' => '300', 'sort' => 2, 'cum' => 8.4, 'kg' => null],
            ['size' => '280', 'sort' => 3, 'cum' => 7.8, 'kg' => null],
            ['size' => '260', 'sort' => 4, 'cum' => 7.2, 'kg' => null],
            ['size' => '240', 'sort' => 5, 'cum' => 6.7, 'kg' => null],
            ['size' => '220', 'sort' => 6, 'cum' => 6.1, 'kg' => null],
            ['size' => '200', 'sort' => 7, 'cum' => 5.5, 'kg' => null],
            ['size' => '140', 'sort' => 8, 'cum' => 3.9, 'kg' => null],
            ['size' => '120', 'sort' => 9, 'cum' => 3.3, 'kg' => null],
            ['size' => '100', 'sort' => 10, 'cum' => 2.8, 'kg' => null],
            ['size' => '50',  'sort' => 11, 'cum' => 1.4, 'kg' => null],
            ['size' => '25',  'sort' => 12, 'cum' => 0.7, 'kg' => null],
            ['size' => '11.8 KG', 'sort' => 13, 'cum' => null, 'kg' => 11.8],
            ['size' => '45.4 KG', 'sort' => 14, 'cum' => null, 'kg' => 45.4],
        ];

        foreach ($sizesConfig as $item) {
            CylinderSize::firstOrCreate(
                ['company_id' => $company->id, 'size_label' => $item['size']],
                [
                    'company_id' => $company->id,
                    'size_label' => $item['size'],
                    'volume_cum' => $item['cum'],
                    'gas_capacity_kg' => $item['kg'],
                    'sort_order' => $item['sort'],
                    'is_active' => true,
                ]
            );
        }
    }
}
