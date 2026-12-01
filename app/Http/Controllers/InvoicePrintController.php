<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Supply;
use App\Models\Sale;
use Barryvdh\DomPDF\Facade\Pdf;

class InvoicePrintController extends Controller
{
    public function printSupply(Supply $supply)
    {
        $user = auth()->user();
        if (!empty($user->dealer_id) && $supply->dealer_id !== $user->dealer_id) {
            abort(403, 'Unauthorized access to supply challan.');
        }

        $supply->load(['dealer', 'items.gasType', 'items.cylinderSize', 'company']);
        return view('gas.invoices.print_supply', compact('supply'));
    }

    public function downloadSupplyPdf(Supply $supply)
    {
        $user = auth()->user();
        if (!empty($user->dealer_id) && $supply->dealer_id !== $user->dealer_id) {
            abort(403, 'Unauthorized access to supply challan.');
        }

        $supply->load(['dealer', 'items.gasType', 'items.cylinderSize', 'company']);
        $pdf = Pdf::loadView('gas.invoices.pdf_supply', compact('supply'));
        return $pdf->download("Supply_{$supply->dc_number}.pdf");
    }

    public function printSale(Sale $sale)
    {
        $user = auth()->user();
        if (!empty($user->dealer_id) && $sale->dealer_id !== $user->dealer_id) {
            abort(403, 'Unauthorized access to customer sale invoice.');
        }

        $sale->load(['customer', 'dealer', 'items.gasType', 'items.cylinderSize', 'company']);
        return view('gas.invoices.print_sale', compact('sale'));
    }

    public function downloadSalePdf(Sale $sale)
    {
        $user = auth()->user();
        if (!empty($user->dealer_id) && $sale->dealer_id !== $user->dealer_id) {
            abort(403, 'Unauthorized access to customer sale invoice.');
        }

        $sale->load(['customer', 'dealer', 'items.gasType', 'items.cylinderSize', 'company']);
        $pdf = Pdf::loadView('gas.invoices.pdf_sale', compact('sale'));
        return $pdf->download("Invoice_{$sale->invoice_number}.pdf");
    }
}
