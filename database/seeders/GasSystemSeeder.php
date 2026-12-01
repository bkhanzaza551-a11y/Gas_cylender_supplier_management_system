<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Company;
use App\Models\User;
use App\Models\Dealer;
use App\Models\Customer;
use App\Models\GasType;
use App\Models\CylinderSize;
use App\Models\Inventory;
use App\Models\Supply;
use App\Models\SupplyItem;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\FillingOrder;
use App\Models\FillingOrderItem;
use App\Models\CompanyLedger;
use App\Models\CustomerLedger;
use App\Models\Payment;
use App\Models\CustomerCylinderBalance;
use App\Services\InventoryService;
use App\Services\LedgerService;
use App\Services\CylinderTrackingService;

class GasSystemSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Company
        $company = Company::create([
            'name' => 'Qadri Gas & Industrial Solutions',
            'business_type' => 'hybrid',
            'email' => 'info@qadrigas.com',
            'phone' => '+92 300 1234567',
            'address' => 'Plot 42, Industrial Gas Estate, Sector 7',
            'ntn_tax_no' => 'NTN-7849201-9',
            'is_active' => true,
        ]);

        // 2. Users
        $admin = User::create([
            'company_id' => $company->id,
            'name' => 'System Administrator',
            'email' => 'admin@gas.com',
            'password' => Hash::make('password'),
            'role' => 'super_admin',
            'phone' => '+92 300 0000000',
            'is_active' => true,
        ]);

        $companyAdmin = User::create([
            'company_id' => $company->id,
            'name' => 'Qadri Operations Manager',
            'email' => 'qadri@gas.com',
            'password' => Hash::make('password'),
            'role' => 'company_admin',
            'phone' => '+92 300 1111111',
            'is_active' => true,
        ]);

        // 3. Dynamic Gas Types
        $oxygen = GasType::create([
            'company_id' => $company->id,
            'name' => 'Oxygen',
            'code' => 'O2',
            'measurement_type' => 'cylinder',
            'default_rate_per_cylinder' => 895.00,
            'default_rate_per_kg' => 0.00,
            'description' => 'Medical and Industrial Oxygen',
            'is_active' => true,
        ]);

        $nitrogen = GasType::create([
            'company_id' => $company->id,
            'name' => 'Nitrogen',
            'code' => 'N2',
            'measurement_type' => 'cylinder',
            'default_rate_per_cylinder' => 950.00,
            'default_rate_per_kg' => 0.00,
            'description' => 'Industrial Nitrogen Gas',
            'is_active' => true,
        ]);

        $co2 = GasType::create([
            'company_id' => $company->id,
            'name' => 'CO₂ (Carbon Dioxide)',
            'code' => 'CO2',
            'measurement_type' => 'both',
            'default_rate_per_cylinder' => 1200.00,
            'default_rate_per_kg' => 45.00,
            'description' => 'Beverage & Welding CO2',
            'is_active' => true,
        ]);

        $lpg = GasType::create([
            'company_id' => $company->id,
            'name' => 'LPG (Liquefied Petroleum Gas)',
            'code' => 'LPG',
            'measurement_type' => 'kg',
            'default_rate_per_cylinder' => 2950.00,
            'default_rate_per_kg' => 250.00,
            'description' => 'Commercial & Domestic LPG gas',
            'is_active' => true,
        ]);

        // 4. Dynamic Cylinder Sizes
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

        $sizeMap = [];
        foreach ($sizesConfig as $item) {
            $sz = CylinderSize::create([
                'company_id' => $company->id,
                'size_label' => $item['size'],
                'volume_cum' => $item['cum'],
                'gas_capacity_kg' => $item['kg'],
                'sort_order' => $item['sort'],
                'is_active' => true,
            ]);
            $sizeMap[$item['size']] = $sz;
        }

        // 5. Dealers
        $dealer1 = Dealer::create([
            'company_id' => $company->id,
            'name' => 'Al-Madina Gas Agency',
            'shop_name' => 'Al-Madina Gas Distribution Hub',
            'code' => 'DLR-001',
            'phone' => '+92 321 4455667',
            'email' => 'dealer@gas.com',
            'address' => 'Shop #4, Main Road, Light Engineering Area',
            'credit_limit' => 500000,
            'opening_balance' => 0,
            'current_balance' => 14388.00,
            'is_active' => true,
        ]);

        $dealer2 = Dealer::create([
            'company_id' => $company->id,
            'name' => 'Lahore Gas Traders',
            'shop_name' => 'Lahore Cylinder Point',
            'code' => 'DLR-002',
            'phone' => '+92 333 9988776',
            'email' => 'lahoregas@gas.com',
            'address' => 'Shop #12, Commercial Market, Gas Point',
            'credit_limit' => 300000,
            'opening_balance' => 0,
            'current_balance' => 0,
            'is_active' => true,
        ]);

        // Dealer user login
        User::create([
            'company_id' => $company->id,
            'dealer_id' => $dealer1->id,
            'name' => 'Tariq Qadri (Dealer)',
            'email' => 'dealer@gas.com',
            'password' => Hash::make('password'),
            'role' => 'dealer_owner',
            'phone' => '+92 321 4455667',
            'is_active' => true,
        ]);

        // 6. Customers
        $customerAhmed = Customer::create([
            'company_id' => $company->id,
            'dealer_id' => $dealer1->id,
            'name' => 'Ahmed Engineering Works',
            'contact_person' => 'Ahmed Ali',
            'phone' => '+92 301 7766554',
            'email' => 'ahmed@fabrication.com',
            'address' => 'Workshop 18, Steel Industrial Estate',
            'credit_limit' => 100000,
            'opening_balance' => 0,
            'current_balance' => 2000.00,
            'is_active' => true,
        ]);

        $customerHospital = Customer::create([
            'company_id' => $company->id,
            'dealer_id' => $dealer1->id,
            'name' => 'City Care Hospital',
            'contact_person' => 'Dr. Farooq (Medical Store)',
            'phone' => '+92 312 3344556',
            'email' => 'procurement@citycare.com',
            'address' => 'Main Hospital Complex, Emergency Wing',
            'credit_limit' => 250000,
            'opening_balance' => 0,
            'current_balance' => 4500.00,
            'is_active' => true,
        ]);

        $inventoryService = new InventoryService();
        $ledgerService = new LedgerService();
        $cylinderService = new CylinderTrackingService();

        // 7. Initial Inventories setup
        // Oxygen 350 for dealer1: Total owned 50, Filled 25, Empty 10, At Company 5, With Customers 10
        $inventoryService->recordMovement(
            $company->id,
            $dealer1->id,
            $oxygen->id,
            $sizeMap['350']->id,
            'INITIAL_STOCK',
            [
                'filled_change' => 25,
                'empty_change' => 10,
                'at_company_change' => 5,
                'with_customers_change' => 10,
                'total_owned_change' => 50,
            ],
            'InitialSetup',
            null,
            'Opening Stock setup',
            $companyAdmin->id
        );

        // Oxygen 240 for dealer1
        $inventoryService->recordMovement(
            $company->id,
            $dealer1->id,
            $oxygen->id,
            $sizeMap['240']->id,
            'INITIAL_STOCK',
            [
                'filled_change' => 30,
                'empty_change' => 15,
                'at_company_change' => 0,
                'with_customers_change' => 5,
                'total_owned_change' => 50,
            ],
            'InitialSetup',
            null,
            'Opening Stock setup',
            $companyAdmin->id
        );

        // Oxygen 200 for dealer1
        $inventoryService->recordMovement(
            $company->id,
            $dealer1->id,
            $oxygen->id,
            $sizeMap['200']->id,
            'INITIAL_STOCK',
            [
                'filled_change' => 20,
                'empty_change' => 5,
                'at_company_change' => 0,
                'with_customers_change' => 0,
                'total_owned_change' => 25,
            ],
            'InitialSetup',
            null,
            'Opening Stock setup',
            $companyAdmin->id
        );

        // LPG 11.8 KG for dealer1
        $inventoryService->recordMovement(
            $company->id,
            $dealer1->id,
            $lpg->id,
            $sizeMap['11.8 KG']->id,
            'INITIAL_STOCK',
            [
                'filled_change' => 40,
                'empty_change' => 10,
                'at_company_change' => 0,
                'with_customers_change' => 10,
                'total_owned_change' => 60,
            ],
            'InitialSetup',
            null,
            'Opening Stock setup',
            $companyAdmin->id
        );

        // 8. B2B Supply Record (Matching prompt example: DC #3320 on 01-08-2026, Amount = 15,228)
        $supply1 = Supply::create([
            'company_id' => $company->id,
            'dealer_id' => $dealer1->id,
            'dc_number' => '3320',
            'date' => '2026-08-01',
            'total_cylinders' => 17,
            'total_volume_cum' => 125.4,
            'total_weight_kg' => 0,
            'subtotal' => 15228.00,
            'discount' => 0,
            'net_amount' => 15228.00,
            'paid_amount' => 0,
            'payment_method' => 'credit',
            'notes' => 'Delivered via Truck #LES-891',
            'created_by' => $companyAdmin->id,
        ]);

        SupplyItem::create([
            'supply_id' => $supply1->id,
            'gas_type_id' => $oxygen->id,
            'cylinder_size_id' => $sizeMap['350']->id,
            'filled_qty_supplied' => 4,
            'empty_qty_returned' => 0,
            'unit_rate' => 950.00,
            'volume_cum' => 9.8,
            'weight_kg' => 0,
            'total_amount' => 3800.00,
        ]);

        SupplyItem::create([
            'supply_id' => $supply1->id,
            'gas_type_id' => $oxygen->id,
            'cylinder_size_id' => $sizeMap['240']->id,
            'filled_qty_supplied' => 12,
            'empty_qty_returned' => 0,
            'unit_rate' => 880.00,
            'volume_cum' => 6.7,
            'weight_kg' => 0,
            'total_amount' => 10560.00,
        ]);

        SupplyItem::create([
            'supply_id' => $supply1->id,
            'gas_type_id' => $oxygen->id,
            'cylinder_size_id' => $sizeMap['200']->id,
            'filled_qty_supplied' => 1,
            'empty_qty_returned' => 0,
            'unit_rate' => 868.00,
            'volume_cum' => 5.5,
            'weight_kg' => 0,
            'total_amount' => 868.00,
        ]);

        // Ledger Entry 1: 01 Aug Supply 15,228 -> Balance 15,228
        $ledgerService->postCompanyLedger(
            $company->id,
            $dealer1->id,
            '2026-08-01',
            'SUPPLY_INVOICE',
            '3320',
            $supply1->id,
            'Supply Delivery Challan DC #3320 (17 Cylinders)',
            15228.00,
            0,
            'Truck delivery to shop',
            $companyAdmin->id
        );

        // Payment 1: 02 Aug Payment 16,000 -> Balance -772
        $ledgerService->postCompanyLedger(
            $company->id,
            $dealer1->id,
            '2026-08-02',
            'PAYMENT',
            'CHQ-89012',
            null,
            'Cheque Payment (Meezan Bank Chq #89012)',
            0,
            16000.00,
            'Received at company office',
            $companyAdmin->id
        );

        Payment::create([
            'company_id' => $company->id,
            'dealer_id' => $dealer1->id,
            'payer_type' => 'dealer',
            'direction' => 'received',
            'payment_date' => '2026-08-02',
            'receipt_number' => 'REC-4401',
            'amount' => 16000.00,
            'payment_method' => 'cheque',
            'cheque_number' => '89012',
            'cheque_date' => '2026-08-02',
            'bank_name' => 'Meezan Bank Ltd',
            'cheque_status' => 'cleared',
            'reference_no' => '3320',
            'notes' => 'Payment for DC 3320',
            'created_by' => $companyAdmin->id,
        ]);

        // Supply 2: 03 Aug Supply 15,160 -> Balance 14,388
        $supply2 = Supply::create([
            'company_id' => $company->id,
            'dealer_id' => $dealer1->id,
            'dc_number' => '3328',
            'date' => '2026-08-03',
            'total_cylinders' => 16,
            'total_volume_cum' => 110.0,
            'total_weight_kg' => 0,
            'subtotal' => 15160.00,
            'discount' => 0,
            'net_amount' => 15160.00,
            'paid_amount' => 0,
            'payment_method' => 'credit',
            'notes' => 'Regular delivery',
            'created_by' => $companyAdmin->id,
        ]);

        SupplyItem::create([
            'supply_id' => $supply2->id,
            'gas_type_id' => $oxygen->id,
            'cylinder_size_id' => $sizeMap['350']->id,
            'filled_qty_supplied' => 6,
            'empty_qty_returned' => 0,
            'unit_rate' => 950.00,
            'volume_cum' => 9.8,
            'weight_kg' => 0,
            'total_amount' => 5700.00,
        ]);

        SupplyItem::create([
            'supply_id' => $supply2->id,
            'gas_type_id' => $oxygen->id,
            'cylinder_size_id' => $sizeMap['240']->id,
            'filled_qty_supplied' => 10,
            'empty_qty_returned' => 0,
            'unit_rate' => 946.00,
            'volume_cum' => 6.7,
            'weight_kg' => 0,
            'total_amount' => 9460.00,
        ]);

        $ledgerService->postCompanyLedger(
            $company->id,
            $dealer1->id,
            '2026-08-03',
            'SUPPLY_INVOICE',
            '3328',
            $supply2->id,
            'Supply Delivery Challan DC #3328 (16 Cylinders)',
            15160.00,
            0,
            'Supply added',
            $companyAdmin->id
        );

        // 9. Customer Sale (Customer Ahmed: Sale 5000, Paid 3000, Balance 2000; Issued 2, Returned 1)
        $sale1 = Sale::create([
            'company_id' => $company->id,
            'dealer_id' => $dealer1->id,
            'customer_id' => $customerAhmed->id,
            'invoice_number' => 'INV-5001',
            'date' => '2026-08-01',
            'total_cylinders_issued' => 2,
            'total_cylinders_returned' => 1,
            'total_weight_kg' => 0,
            'subtotal' => 5000.00,
            'discount' => 0,
            'net_amount' => 5000.00,
            'paid_amount' => 3000.00,
            'payment_method' => 'cash',
            'payment_status' => 'partial',
            'notes' => 'Delivered to Ahmed workshop',
            'created_by' => $companyAdmin->id,
        ]);

        SaleItem::create([
            'sale_id' => $sale1->id,
            'gas_type_id' => $oxygen->id,
            'cylinder_size_id' => $sizeMap['350']->id,
            'quantity_issued' => 2,
            'empty_returned_qty' => 1,
            'unit_rate' => 2500.00,
            'weight_kg' => 0,
            'total_amount' => 5000.00,
        ]);

        // Customer ledger
        $ledgerService->postCustomerLedger(
            $company->id,
            $dealer1->id,
            $customerAhmed->id,
            '2026-08-01',
            'SALE_INVOICE',
            'INV-5001',
            $sale1->id,
            'Cylinder Sale (Oxygen 350 - 2 Cylinders)',
            5000.00,
            3000.00,
            'Cash paid Rs 3000, balance Rs 2000',
            $companyAdmin->id
        );

        // Customer cylinder balance
        $cylinderService->updateCustomerBalance(
            $company->id,
            $dealer1->id,
            $customerAhmed->id,
            $oxygen->id,
            $sizeMap['350']->id,
            2,
            1
        );

        // 10. Filling Order
        $filOrder = FillingOrder::create([
            'company_id' => $company->id,
            'dealer_id' => $dealer1->id,
            'ref_number' => 'FIL-101',
            'order_date' => '2026-08-04',
            'status' => 'completed',
            'total_sent_empty' => 20,
            'total_received_filled' => 20,
            'filling_charge_total' => 3000.00,
            'received_date' => '2026-08-06',
            'notes' => 'Sent empty cylinders to filling plant',
            'created_by' => $companyAdmin->id,
        ]);

        FillingOrderItem::create([
            'filling_order_id' => $filOrder->id,
            'gas_type_id' => $oxygen->id,
            'cylinder_size_id' => $sizeMap['350']->id,
            'sent_empty_qty' => 20,
            'received_filled_qty' => 20,
            'unit_filling_charge' => 150.00,
            'total_charge' => 3000.00,
        ]);
    }
}
