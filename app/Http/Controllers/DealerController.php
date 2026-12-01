<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Dealer;
use App\Models\User;
use App\Models\Company;
use App\Mail\UserCreatedNotification;
use App\Services\LedgerService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class DealerController extends Controller
{
    public function index()
    {
        if (!empty(Auth::user()->dealer_id)) {
            abort(403, 'Unauthorized. The dealers directory is reserved for Company / Plant Administrators.');
        }

        $companyId = Auth::user()->company_id ?? 1;
        $dealers = Dealer::where('company_id', $companyId)->with('users')->latest()->get();
        return view('gas.dealers.index', compact('dealers'));
    }

    public function create()
    {
        return redirect()->route('dealers.index');
    }

    public function store(Request $request, LedgerService $ledgerService)
    {
        $companyId = Auth::user()->company_id ?? 1;

        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'shop_name' => 'nullable|string|max:150',
            'code' => 'nullable|string|max:50',
            'phone' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:100',
            'address' => 'nullable|string',
            'credit_limit' => 'nullable|numeric|min:0',
            'opening_balance' => 'nullable|numeric',
            'notes' => 'nullable|string',
            'create_login' => 'nullable|boolean',
            'login_email' => 'nullable|required_if:create_login,1|email|unique:users,email',
            'login_password' => 'nullable|string|min:6',
            'send_email' => 'nullable|boolean',
        ]);

        $dealerData = [
            'company_id' => $companyId,
            'name' => $validated['name'],
            'shop_name' => $validated['shop_name'] ?? null,
            'code' => $validated['code'] ?? null,
            'phone' => $validated['phone'] ?? null,
            'email' => $validated['email'] ?? null,
            'address' => $validated['address'] ?? null,
            'credit_limit' => $validated['credit_limit'] ?? 0,
            'opening_balance' => $validated['opening_balance'] ?? 0,
            'current_balance' => $validated['opening_balance'] ?? 0,
            'notes' => $validated['notes'] ?? null,
            'is_active' => true,
        ];

        $dealer = Dealer::create($dealerData);

        if ($dealer->opening_balance != 0) {
            $ledgerService->postCompanyLedger(
                $companyId,
                $dealer->id,
                now()->toDateString(),
                'OPENING_BALANCE',
                'OB-'.$dealer->id,
                $dealer->id,
                'Opening Balance',
                $dealer->opening_balance > 0 ? $dealer->opening_balance : 0,
                $dealer->opening_balance < 0 ? abs($dealer->opening_balance) : 0,
                'Initial account balance setup',
                Auth::id()
            );
        }

        // Create Portal Access if checked
        if (!empty($request->create_login)) {
            $plainPassword = $request->login_password ?: Str::password(10, true, true, false, false);
            $loginEmail = $request->login_email ?: $dealer->email;

            $user = User::create([
                'company_id' => $companyId,
                'dealer_id' => $dealer->id,
                'name' => $dealer->name . ($dealer->shop_name ? " ({$dealer->shop_name})" : ''),
                'email' => $loginEmail,
                'phone' => $dealer->phone,
                'role' => 'dealer_owner',
                'password' => Hash::make($plainPassword),
                'is_active' => true,
            ]);

            $companyName = Auth::user()->company->name ?? 'Company';
            $emailSent = false;
            if (!empty($request->send_email)) {
                try {
                    Mail::to($user->email)->send(new UserCreatedNotification($user, $plainPassword, $companyName, 'Dealer Agency Portal'));
                    $emailSent = true;
                } catch (\Throwable $e) {
                    Log::error("Failed to send dealer email: " . $e->getMessage());
                }
            }

            session()->flash('new_credentials', [
                'user_name' => $dealer->name,
                'email' => $user->email,
                'password' => $plainPassword,
                'company_name' => $companyName . " -> " . ($dealer->shop_name ?: $dealer->name),
                'role' => 'Dealer Portal Access',
                'phone' => $dealer->phone,
                'login_url' => url('/login'),
                'email_sent' => $emailSent,
            ]);

            return redirect()->route('dealers.index')->with('success', "Dealer '{$dealer->name}' registered and Portal Login created! Credentials are ready to share.");
        }

        return redirect()->route('dealers.index')->with('success', 'Dealer registered successfully!');
    }

    public function update(Request $request, Dealer $dealer)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'shop_name' => 'nullable|string|max:150',
            'code' => 'nullable|string|max:50',
            'phone' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:100',
            'address' => 'nullable|string',
            'credit_limit' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');
        $dealer->update($validated);

        return redirect()->route('dealers.index')->with('success', 'Dealer updated successfully!');
    }

    public function createOrResetPortalAccess(Request $request, Dealer $dealer)
    {
        $companyId = Auth::user()->company_id ?? 1;
        $user = $dealer->users()->first();

        $plainPassword = $request->password ?: Str::password(10, true, true, false, false);
        $companyName = Auth::user()->company->name ?? 'Company';

        if ($user) {
            // Reset existing user's password
            $user->password = Hash::make($plainPassword);
            $user->is_active = true;
            $user->save();
            $msg = "Password for Dealer '{$dealer->name}' reset successfully! Credentials ready to share.";
        } else {
            // Create new portal user for this dealer
            $request->validate([
                'email' => 'required|email|unique:users,email',
            ]);

            $user = User::create([
                'company_id' => $companyId,
                'dealer_id' => $dealer->id,
                'name' => $dealer->name . ($dealer->shop_name ? " ({$dealer->shop_name})" : ''),
                'email' => $request->email,
                'phone' => $dealer->phone,
                'role' => 'dealer_owner',
                'password' => Hash::make($plainPassword),
                'is_active' => true,
            ]);
            $msg = "Portal Login for Dealer '{$dealer->name}' generated successfully! Credentials ready to share.";
        }

        $emailSent = false;
        if ($request->boolean('send_email', false)) {
            try {
                Mail::to($user->email)->send(new UserCreatedNotification($user, $plainPassword, $companyName, 'Dealer Agency Portal'));
                $emailSent = true;
            } catch (\Throwable $e) {
                Log::error("Failed to send dealer email: " . $e->getMessage());
            }
        }

        session()->flash('new_credentials', [
            'user_name' => $dealer->name,
            'email' => $user->email,
            'password' => $plainPassword,
            'company_name' => $companyName . " -> " . ($dealer->shop_name ?: $dealer->name),
            'role' => 'Dealer Agency Access',
            'phone' => $dealer->phone,
            'login_url' => url('/login'),
            'email_sent' => $emailSent,
        ]);

        return redirect()->route('dealers.index')->with('success', $msg);
    }

    public function destroy(Dealer $dealer)
    {
        $dealer->delete();
        return redirect()->route('dealers.index')->with('success', 'Dealer deleted successfully!');
    }
}
