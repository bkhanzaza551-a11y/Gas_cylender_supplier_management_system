<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Company;
use App\Models\Dealer;
use App\Models\Customer;
use App\Models\GasType;
use App\Models\CylinderSize;
use App\Models\Supply;
use App\Models\Sale;
use App\Models\FillingOrder;
use App\Models\CustomerReturn;
use App\Models\Payment;
use Illuminate\Foundation\Testing\DatabaseTransactions;

class GasSystemFeatureTest extends TestCase
{
    use DatabaseTransactions;

    protected User $user;
    protected Company $company;
    protected Dealer $dealer;
    protected Customer $customer;
    protected GasType $gasType;
    protected CylinderSize $cylinderSize;

    protected function setUp(): void
    {
        parent::setUp();

        if (!User::where('email', 'admin@gas.com')->exists()) {
            $this->seed(\Database\Seeders\GasSystemSeeder::class);
        }

        $this->user = User::where('email', 'admin@gas.com')->first();
        $this->company = Company::find($this->user->company_id) ?? Company::first();
        $this->dealer = Dealer::where('company_id', $this->company->id)->first() ?? Dealer::first();
        $this->customer = Customer::where('company_id', $this->company->id)->first() ?? Customer::first();
        $this->gasType = GasType::where('company_id', $this->company->id)->first() ?? GasType::first();
        $this->cylinderSize = CylinderSize::where('company_id', $this->company->id)->first() ?? CylinderSize::first();
    }

    /**
     * Test that every single view/page in the application renders HTTP 200.
     */
    public function test_all_pages_render_successfully_for_authenticated_user(): void
    {
        $routes = [
            '/dashboard' => 200,
            '/dynamic-register' => 200,
            '/gas-types' => 200,
            '/gas-types/create' => 302,
            '/cylinder-sizes' => 200,
            '/cylinder-sizes/create' => 302,
            '/dealers' => 200,
            '/dealers/create' => 302,
            '/customers' => 200,
            '/customers/create' => 302,
            '/inventory' => 200,
            '/inventory/movements' => 200,
            '/supplies' => 200,
            '/supplies/create' => 200,
            '/filling-orders' => 200,
            '/filling-orders/create' => 200,
            '/sales' => 200,
            '/sales/create' => 200,
            '/customer-returns' => 200,
            '/customer-returns/create' => 200,
            '/ledgers/company' => 200,
            '/ledgers/customer' => 200,
            '/payments' => 200,
            '/payments/create' => 200,
            '/reports/inventory' => 200,
            '/reports/movements' => 200,
            '/reports/sales' => 200,
            '/reports/outstanding' => 200,
        ];

        foreach ($routes as $route => $expectedCode) {
            $response = $this->actingAs($this->user)->get($route);
            $response->assertStatus($expectedCode);
        }
    }

    /**
     * Test Master Data Form Submissions.
     */
    public function test_master_data_creation(): void
    {
        // 1. Gas Type
        $gtRes = $this->actingAs($this->user)->post('/gas-types', [
            'name' => 'Argon Special',
            'code' => 'ARG-SPEC',
            'measurement_type' => 'cylinder',
            'default_rate_per_cylinder' => 2500,
            'is_active' => 1
        ]);
        $gtRes->assertRedirect(route('gas-types.index'));
        $this->assertDatabaseHas('gas_types', ['code' => 'ARG-SPEC']);

        // 2. Cylinder Size
        $szRes = $this->actingAs($this->user)->post('/cylinder-sizes', [
            'size_label' => '500 Jumbo',
            'volume_cum' => 50.0,
            'gas_capacity_kg' => 0,
            'water_capacity_liters' => 60,
            'sort_order' => 20,
            'is_active' => 1
        ]);
        $szRes->assertRedirect(route('cylinder-sizes.index'));
        $this->assertDatabaseHas('cylinder_sizes', ['size_label' => '500 Jumbo']);

        // 3. Dealer
        $dlrRes = $this->actingAs($this->user)->post('/dealers', [
            'name' => 'Karachi Gas Agency',
            'code' => 'KHI-GAS-01',
            'phone' => '03009988776',
            'address' => 'SITE Area Karachi',
            'credit_limit' => 300000,
            'is_active' => 1
        ]);
        $dlrRes->assertRedirect(route('dealers.index'));
        $this->assertDatabaseHas('dealers', ['code' => 'KHI-GAS-01']);

        // 4. Customer
        $custRes = $this->actingAs($this->user)->post('/customers', [
            'name' => 'United Engineering Works',
            'contact_person' => 'Bilal Ahmed',
            'phone' => '03211122334',
            'address' => 'North Karachi Industrial Area',
            'credit_limit' => 150000,
            'opening_balance' => 0,
        ]);
        $custRes->assertRedirect(route('customers.index'));
        $this->assertDatabaseHas('customers', [
            'name' => 'United Engineering Works',
            'contact_person' => 'Bilal Ahmed'
        ]);
    }

    /**
     * Test B2B Supply (Delivery Challan) workflow, ledger posting, and print/PDF output.
     */
    public function test_b2b_supply_workflow_and_ledger(): void
    {
        $dcNumber = 'DC-TEST-FEAT-' . time();
        $response = $this->actingAs($this->user)->post('/supplies', [
            'dealer_id' => $this->dealer->id,
            'dc_number' => $dcNumber,
            'date' => now()->toDateString(),
            'payment_method' => 'credit',
            'paid_amount' => 0,
            'notes' => 'Feature test supply delivery',
            'items' => [
                [
                    'gas_type_id' => $this->gasType->id,
                    'cylinder_size_id' => $this->cylinderSize->id,
                    'filled_qty_supplied' => 10,
                    'empty_qty_returned' => 4,
                    'unit_rate' => 1750,
                    'volume_cum' => 35.0,
                    'weight_kg' => 0,
                ]
            ]
        ]);

        $supply = Supply::where('dc_number', $dcNumber)->first();
        $this->assertNotNull($supply);
        $response->assertRedirect(route('supplies.show', $supply->id));

        // Verify supply items
        $this->assertDatabaseHas('supply_items', [
            'supply_id' => $supply->id,
            'filled_qty_supplied' => 10,
            'empty_qty_returned' => 4,
            'total_amount' => 17500,
        ]);

        // Verify Company Ledger entry created
        $this->assertDatabaseHas('company_ledgers', [
            'company_id' => $this->company->id,
            'dealer_id' => $this->dealer->id,
            'reference_id' => $supply->id,
            'debit' => 17500,
        ]);

        // Test Show, Print, and PDF views
        $showRes = $this->actingAs($this->user)->get("/supplies/{$supply->id}");
        $showRes->assertStatus(200);

        $printRes = $this->actingAs($this->user)->get("/invoices/supply/{$supply->id}/print");
        $printRes->assertStatus(200);

        $pdfRes = $this->actingAs($this->user)->get("/invoices/supply/{$supply->id}/pdf");
        $pdfRes->assertStatus(200);
    }

    /**
     * Test Filling Order refilling workflow: dispatch empty cylinders and receive filled back.
     */
    public function test_filling_order_lifecycle(): void
    {
        $refNumber = 'FIL-FEAT-' . time();
        $response = $this->actingAs($this->user)->post('/filling-orders', [
            'dealer_id' => $this->dealer->id,
            'ref_number' => $refNumber,
            'order_date' => now()->toDateString(),
            'notes' => 'Sent empty cylinders for refill',
            'items' => [
                [
                    'gas_type_id' => $this->gasType->id,
                    'cylinder_size_id' => $this->cylinderSize->id,
                    'sent_empty_qty' => 6,
                    'unit_filling_charge' => 400
                ]
            ]
        ]);

        $response->assertRedirect(route('filling-orders.index'));

        $order = FillingOrder::where('ref_number', $refNumber)->first();
        $this->assertNotNull($order);
        $this->assertEquals('sent', $order->status);
        $this->assertEquals(6, $order->total_sent_empty);

        $item = $order->items->first();

        // Receive the filled cylinders back
        $receiveRes = $this->actingAs($this->user)->post("/filling-orders/{$order->id}/receive", [
            'received_date' => now()->toDateString(),
            'items' => [
                [
                    'item_id' => $item->id,
                    'received_qty' => 6,
                    'unit_filling_charge' => 400,
                ]
            ]
        ]);

        $receiveRes->assertRedirect(route('filling-orders.index'));

        $order->refresh();
        $this->assertEquals('completed', $order->status);
        $this->assertEquals(6, $order->total_received_filled);
    }

    /**
     * Test Customer Sale (B2C), holding tracking, and customer ledger.
     */
    public function test_customer_sale_and_holding_tracking(): void
    {
        $invNumber = 'INV-FEAT-' . time();
        $response = $this->actingAs($this->user)->post('/sales', [
            'dealer_id' => $this->dealer->id,
            'customer_id' => $this->customer->id,
            'invoice_number' => $invNumber,
            'date' => now()->toDateString(),
            'payment_method' => 'cash',
            'paid_amount' => 3000,
            'notes' => 'Feature test customer sale',
            'items' => [
                [
                    'gas_type_id' => $this->gasType->id,
                    'cylinder_size_id' => $this->cylinderSize->id,
                    'quantity_issued' => 3,
                    'empty_returned_qty' => 1,
                    'unit_rate' => 2000,
                    'weight_kg' => 0,
                ]
            ]
        ]);

        $sale = Sale::where('invoice_number', $invNumber)->first();
        $this->assertNotNull($sale);
        $response->assertRedirect(route('sales.show', $sale->id));

        $this->assertEquals(6000, $sale->net_amount);
        $this->assertEquals(3000, $sale->paid_amount);

        // Verify Customer Ledger
        $this->assertDatabaseHas('customer_ledgers', [
            'company_id' => $this->company->id,
            'customer_id' => $this->customer->id,
            'reference_id' => $sale->id,
            'debit' => 6000,
        ]);

        // Test Show, Print, and PDF views
        $showRes = $this->actingAs($this->user)->get("/sales/{$sale->id}");
        $showRes->assertStatus(200);

        $printRes = $this->actingAs($this->user)->get("/invoices/sale/{$sale->id}/print");
        $printRes->assertStatus(200);

        $pdfRes = $this->actingAs($this->user)->get("/invoices/sale/{$sale->id}/pdf");
        $pdfRes->assertStatus(200);
    }

    /**
     * Test Standalone Customer Cylinder Return.
     */
    public function test_customer_return(): void
    {
        $retNumber = 'RET-FEAT-' . time();
        $response = $this->actingAs($this->user)->post('/customer-returns', [
            'dealer_id' => $this->dealer->id,
            'customer_id' => $this->customer->id,
            'return_number' => $retNumber,
            'date' => now()->toDateString(),
            'notes' => 'Customer returned empty cylinders',
            'items' => [
                [
                    'gas_type_id' => $this->gasType->id,
                    'cylinder_size_id' => $this->cylinderSize->id,
                    'empty_qty_returned' => 2,
                ]
            ]
        ]);

        $response->assertRedirect(route('customer-returns.index'));
        $this->assertDatabaseHas('customer_returns', ['return_number' => $retNumber]);
    }

    /**
     * Test Payment recording and Cheque clearance lifecycle.
     */
    public function test_payment_and_cheque_clearance(): void
    {
        $recNumber = 'REC-FEAT-' . time();
        $response = $this->actingAs($this->user)->post('/payments', [
            'payer_type' => 'customer',
            'customer_id' => $this->customer->id,
            'dealer_id' => $this->dealer->id,
            'payment_date' => now()->toDateString(),
            'receipt_number' => $recNumber,
            'amount' => 5000,
            'payment_method' => 'cheque',
            'cheque_number' => 'CHQ-FEAT-1122',
            'cheque_date' => now()->addDays(5)->toDateString(),
            'bank_name' => 'Al-Falah Bank',
            'cheque_status' => 'pending',
            'notes' => 'Customer cheque payment'
        ]);

        $response->assertRedirect(route('payments.index'));

        $payment = Payment::where('receipt_number', $recNumber)->first();
        $this->assertNotNull($payment);
        $this->assertEquals('pending', $payment->cheque_status);

        // Update cheque status to cleared
        $patchRes = $this->actingAs($this->user)->patch("/payments/{$payment->id}/cheque-status", [
            'cheque_status' => 'cleared'
        ]);

        $patchRes->assertRedirect(route('payments.index'));
        $payment->refresh();
        $this->assertEquals('cleared', $payment->cheque_status);
    }

    /**
     * Test Dynamic Register query parameters and data grid rendering.
     */
    public function test_dynamic_register_matrix(): void
    {
        $response = $this->actingAs($this->user)->get('/dynamic-register', [
            'dealer_id' => $this->dealer->id,
            'start_date' => now()->subDays(60)->toDateString(),
            'end_date' => now()->toDateString(),
        ]);

        $response->assertStatus(200);
        $response->assertViewHas('sizes');
        $response->assertViewHas('matrixRows');
        $response->assertViewHas('dealers');
    }

    /**
     * Test Dealer and Admin Login.
     */
    public function test_dealer_and_admin_login(): void
    {
        $dealerRes = $this->post('/login', [
            'email' => 'dealer@gas.com',
            'password' => 'password',
        ]);
        $dealerRes->assertRedirect(route('dashboard'));

        $adminRes = $this->post('/login', [
            'email' => 'admin@gas.com',
            'password' => 'password',
        ]);
        $adminRes->assertRedirect(route('dashboard'));
    }

    /**
     * Test strict dealer multi-tenant scoping and company access denial.
     */
    public function test_dealer_multi_tenant_data_scoping(): void
    {
        $dealerUser = User::where('email', 'dealer@gas.com')->first();
        $this->assertNotNull($dealerUser);
        $this->assertNotNull($dealerUser->dealer_id);

        // 1. Company admin areas must be blocked (403)
        $this->actingAs($dealerUser)->get('/dealers')->assertStatus(403);
        $this->actingAs($dealerUser)->get('/gas-types')->assertStatus(403);
        $this->actingAs($dealerUser)->get('/cylinder-sizes')->assertStatus(403);
        $this->actingAs($dealerUser)->get('/supplies/create')->assertStatus(403);

        // 2. Inventory is scoped
        $invRes = $this->actingAs($dealerUser)->get('/inventory');
        $invRes->assertStatus(200);
        $invRes->assertViewHas('isDealer', true);
        $invList = $invRes->viewData('inventories');
        foreach ($invList as $item) {
            $this->assertEquals($dealerUser->dealer_id, $item->dealer_id);
        }

        // 3. Customers are scoped to this dealer
        $custRes = $this->actingAs($dealerUser)->get('/customers');
        $custRes->assertStatus(200);
        $custRes->assertViewHas('isDealer', true);
        $custList = $custRes->viewData('customers');
        foreach ($custList as $c) {
            $this->assertEquals($dealerUser->dealer_id, $c->dealer_id);
        }

        // 4. Company Ledger is locked to this dealer's account
        $ledgRes = $this->actingAs($dealerUser)->get('/ledgers/company');
        $ledgRes->assertStatus(200);
        $this->assertEquals($dealerUser->dealer_id, $ledgRes->viewData('selectedDealerId'));
    }
}
