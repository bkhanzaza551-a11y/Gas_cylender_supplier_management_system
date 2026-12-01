<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\User;
use App\Mail\UserCreatedNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;

class QuickOnboardingController extends Controller
{
    public function index()
    {
        return view('admin.quick_onboarding');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            // Company Fields
            'company_name' => 'required|string|max:255',
            'business_type' => 'required|in:hybrid,industrial,lpg',
            'company_phone' => 'nullable|string|max:50',
            'company_email' => 'nullable|email|max:255',
            'company_address' => 'nullable|string|max:500',
            'ntn_tax_no' => 'nullable|string|max:100',
            'seed_defaults' => 'nullable|boolean',

            // Admin User Fields
            'admin_name' => 'required|string|max:255',
            'admin_email' => 'required|email|max:255|unique:users,email',
            'admin_phone' => 'nullable|string|max:50',
            'admin_password' => 'nullable|string|min:6',
            'auto_password' => 'nullable|boolean',
            'send_email' => 'nullable|boolean',
        ]);

        $plainPassword = $request->admin_password;
        if (empty($plainPassword) || !empty($request->auto_password)) {
            $plainPassword = Str::password(10, true, true, false, false);
        }

        DB::beginTransaction();
        try {
            // 1. Create Company
            $company = Company::create([
                'name' => $validated['company_name'],
                'business_type' => $validated['business_type'],
                'phone' => $validated['company_phone'] ?? null,
                'email' => $validated['company_email'] ?? null,
                'address' => $validated['company_address'] ?? null,
                'ntn_tax_no' => $validated['ntn_tax_no'] ?? null,
                'is_active' => true,
            ]);

            // 2. Seed Default Gas Types & Sizes if requested
            if (!empty($request->seed_defaults)) {
                CompanyController::seedDefaultsForCompany($company);
            }

            // 3. Create Company Admin User
            $user = User::create([
                'company_id' => $company->id,
                'name' => $validated['admin_name'],
                'email' => $validated['admin_email'],
                'phone' => $validated['admin_phone'] ?? ($validated['company_phone'] ?? null),
                'role' => 'company_admin',
                'password' => Hash::make($plainPassword),
                'is_active' => true,
            ]);

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error("Quick Onboarding Failed: " . $e->getMessage());
            return back()->withInput()->with('error', "Could not create company and admin: " . $e->getMessage());
        }

        // 4. Send Email if requested
        $emailSent = false;
        $emailError = null;
        if (!empty($request->send_email)) {
            try {
                Mail::to($user->email)->send(new UserCreatedNotification($user, $plainPassword, $company->name, 'Company Administrator'));
                $emailSent = true;
            } catch (\Throwable $e) {
                Log::error("Failed to send onboarding email: " . $e->getMessage());
                $emailError = $e->getMessage();
            }
        }

        // 5. Flash Credentials for Instant Sharing
        session()->flash('new_credentials', [
            'user_name' => $user->name,
            'email' => $user->email,
            'password' => $plainPassword,
            'company_name' => $company->name,
            'role' => 'Company Admin',
            'phone' => $user->phone,
            'login_url' => url('/login'),
            'email_sent' => $emailSent,
            'email_error' => $emailError,
            'is_new_company' => true,
        ]);

        return redirect()->route('admin.users.index')->with('success', "Company '{$company->name}' and Admin User '{$user->name}' created successfully! Credentials ready to share.");
    }
}
