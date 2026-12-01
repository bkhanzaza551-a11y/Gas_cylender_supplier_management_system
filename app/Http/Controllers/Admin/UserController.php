<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Company;
use App\Models\Dealer;
use App\Mail\UserCreatedNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $companyId = $request->get('company_id');
        $role = $request->get('role');

        $query = User::with(['company', 'dealer']);

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        if ($companyId) {
            $query->where('company_id', $companyId);
        }

        if ($role) {
            $query->where('role', $role);
        }

        $users = $query->latest()->paginate(15)->withQueryString();
        $companies = Company::orderBy('name')->get();

        return view('admin.users.index', compact('users', 'companies', 'search', 'companyId', 'role'));
    }

    public function create()
    {
        $companies = Company::where('is_active', true)->orderBy('name')->get();
        $dealers = Dealer::where('is_active', true)->orderBy('name')->get();

        return view('admin.users.create', compact('companies', 'dealers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'phone' => 'nullable|string|max:30',
            'role' => 'required|in:super_admin,company_admin,company_staff,dealer_owner,dealer_staff',
            'company_id' => 'nullable|exists:companies,id',
            'dealer_id' => 'nullable|exists:dealers,id',
            'password' => 'nullable|string|min:6',
            'auto_password' => 'nullable|boolean',
            'send_email' => 'nullable|boolean',
        ]);

        // Auto-generate password if blank or auto requested
        $plainPassword = $request->password;
        if (empty($plainPassword) || !empty($request->auto_password)) {
            $plainPassword = Str::password(10, true, true, false, false);
        }

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'role' => $validated['role'],
            'company_id' => $validated['company_id'] ?? null,
            'dealer_id' => $validated['dealer_id'] ?? null,
            'password' => Hash::make($plainPassword),
            'is_active' => true,
        ]);

        $company = $user->company_id ? Company::find($user->company_id) : null;
        $companyName = $company ? $company->name : 'Gas & Cylinder ERP';
        $roleName = ucwords(str_replace('_', ' ', $user->role));

        // Dispatch Email if requested
        $emailSent = false;
        $emailError = null;
        if (!empty($request->send_email)) {
            try {
                Mail::to($user->email)->send(new UserCreatedNotification($user, $plainPassword, $companyName, $roleName));
                $emailSent = true;
            } catch (\Throwable $e) {
                Log::error("Failed to send user creation credentials email: " . $e->getMessage());
                $emailError = $e->getMessage();
            }
        }

        // Flash credentials for immediate modal / copy / WhatsApp sharing
        session()->flash('new_credentials', [
            'user_name' => $user->name,
            'email' => $user->email,
            'password' => $plainPassword,
            'company_name' => $companyName,
            'role' => $roleName,
            'phone' => $user->phone,
            'login_url' => url('/login'),
            'email_sent' => $emailSent,
            'email_error' => $emailError,
        ]);

        return redirect()->route('admin.users.index')->with('success', "User '{$user->name}' created successfully! Credentials are ready to share.");
    }

    public function edit(User $user)
    {
        $companies = Company::orderBy('name')->get();
        $dealers = Dealer::where('company_id', $user->company_id)->get();

        return view('admin.users.edit', compact('user', 'companies', 'dealers'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:30',
            'role' => 'required|in:super_admin,company_admin,company_staff,dealer_owner,dealer_staff',
            'company_id' => 'nullable|exists:companies,id',
            'dealer_id' => 'nullable|exists:dealers,id',
            'is_active' => 'required|boolean',
            'password' => 'nullable|string|min:6',
        ]);

        $updateData = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'role' => $validated['role'],
            'company_id' => $validated['company_id'] ?? null,
            'dealer_id' => $validated['dealer_id'] ?? null,
            'is_active' => $validated['is_active'],
        ];

        if (!empty($validated['password'])) {
            $updateData['password'] = Hash::make($validated['password']);
        }

        $user->update($updateData);

        return redirect()->route('admin.users.index')->with('success', "User '{$user->name}' updated successfully.");
    }

    public function resetPassword(Request $request, User $user)
    {
        $plainPassword = $request->input('password') ?: Str::password(10, true, true, false, false);
        $user->password = Hash::make($plainPassword);
        $user->save();

        $company = $user->company;
        $companyName = $company ? $company->name : 'Gas & Cylinder ERP';
        $roleName = ucwords(str_replace('_', ' ', $user->role));

        $emailSent = false;
        $emailError = null;
        if ($request->boolean('send_email', true)) {
            try {
                Mail::to($user->email)->send(new UserCreatedNotification($user, $plainPassword, $companyName, $roleName));
                $emailSent = true;
            } catch (\Throwable $e) {
                Log::error("Failed to send reset credentials email: " . $e->getMessage());
                $emailError = $e->getMessage();
            }
        }

        session()->flash('new_credentials', [
            'user_name' => $user->name,
            'email' => $user->email,
            'password' => $plainPassword,
            'company_name' => $companyName,
            'role' => $roleName,
            'phone' => $user->phone,
            'login_url' => url('/login'),
            'email_sent' => $emailSent,
            'email_error' => $emailError,
            'is_reset' => true,
        ]);

        return back()->with('success', "Password for '{$user->name}' has been reset! New credentials are ready to share.");
    }

    public function toggleStatus(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'You cannot deactivate your own account.');
        }

        $user->is_active = !$user->is_active;
        $user->save();

        $status = $user->is_active ? 'activated' : 'deactivated';
        return back()->with('success', "User '{$user->name}' has been {$status}.");
    }
}
