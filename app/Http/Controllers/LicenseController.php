<?php

namespace App\Http\Controllers;

use App\Models\LicenseRequest;
use Illuminate\Http\Request;

class LicenseController
{
    private array $planMap = [
        'MONTHLY'  => 'شهري (30 يوم)',
        'YEARLY'   => 'سنوي (365 يوم)',
        'LIFETIME' => 'دائم (مدى الحياة)',
    ];

    public function showPublicForm()
    {
        return view('licensing.public');
    }

    public function submitPublicRequest(Request $request)
    {
        $data = $request->validate([
            'store_name'      => 'required|string|max:150',
            'customer_name'   => 'required|string|max:150',
            'customer_phone'  => 'required|string|max:40',
            'machine_id'      => 'required|string|max:32',
            'transfer_number' => 'required|string|max:64',
            'plan_type'       => 'required|in:MONTHLY,YEARLY,LIFETIME',
        ]);

        $record = LicenseRequest::create([
            'store_name'      => trim($data['store_name']),
            'customer_name'   => trim($data['customer_name']),
            'customer_phone'  => trim($data['customer_phone']),
            'machine_id'      => strtoupper(trim($data['machine_id'])),
            'transfer_number' => trim($data['transfer_number']),
            'plan_type'       => $data['plan_type'],
            'plan_label'      => $this->planMap[$data['plan_type']],
            'status'          => 'PENDING',
        ]);

        return redirect()->route('public.form')->with('submitted', $record);
    }

    public function adminDashboard(Request $request)
    {
        if (!session('tds_admin_authenticated')) {
            return view('licensing.admin_login');
        }

        $query = LicenseRequest::query()->latest();
        if ($search = trim((string) $request->query('q'))) {
            $query->where(function ($q) use ($search) {
                $q->where('store_name', 'like', "%{$search}%")
                  ->orWhere('customer_name', 'like', "%{$search}%")
                  ->orWhere('machine_id', 'like', "%{$search}%")
                  ->orWhere('transfer_number', 'like', "%{$search}%");
            });
        }

        $records = $query->get();
        $pendingCount = LicenseRequest::where('status', 'PENDING')->count();
        $activeCount = LicenseRequest::where('status', 'APPROVED')
            ->where(function ($q) {
                $q->where('expiry_date', 'LIFETIME')
                  ->orWhere('expiry_date', '>=', now()->toDateString());
            })->count();

        return view('licensing.admin_dashboard', compact('records', 'pendingCount', 'activeCount'));
    }

    public function adminLogin(Request $request)
    {
        $request->validate(['password' => 'required|string']);
        if ($request->input('password') === config('licensing.admin_password')) {
            session(['tds_admin_authenticated' => true]);
            return redirect()->route('admin.dashboard');
        }
        return back()->withErrors(['password' => 'كلمة مرور الإدارة غير صحيحة!']);
    }

    public function adminLogout()
    {
        session()->forget('tds_admin_authenticated');
        return redirect()->route('admin.dashboard');
    }

    public function approveRequest(LicenseRequest $license)
    {
        abort_unless(session('tds_admin_authenticated'), 403);

        $regDate = now()->toDateString();
        $expDate = match ($license->plan_type) {
            'LIFETIME' => 'LIFETIME',
            'MONTHLY'  => now()->addDays(30)->toDateString(),
            default    => now()->addDays(365)->toDateString(),
        };

        $license->update([
            'status'         => 'APPROVED',
            'reg_date'       => $regDate,
            'expiry_date'    => $expDate,
            'activation_key' => LicenseRequest::generateActivationKey($license->machine_id, $expDate),
        ]);

        return back()->with('success', 'تم تفعيل الاشتراك وإصدار المفتاح بنجاح!');
    }

    public function directCreate(Request $request)
    {
        abort_unless(session('tds_admin_authenticated'), 403);

        $data = $request->validate([
            'store_name'      => 'required|string|max:150',
            'customer_name'   => 'required|string|max:150',
            'customer_phone'  => 'required|string|max:40',
            'machine_id'      => 'required|string|max:32',
            'transfer_number' => 'required|string|max:64',
            'plan_type'       => 'required|in:MONTHLY,YEARLY,LIFETIME',
        ]);

        $regDate = now()->toDateString();
        $expDate = match ($data['plan_type']) {
            'LIFETIME' => 'LIFETIME',
            'MONTHLY'  => now()->addDays(30)->toDateString(),
            default    => now()->addDays(365)->toDateString(),
        };

        $machineId = strtoupper(trim($data['machine_id']));

        LicenseRequest::create([
            'store_name'      => trim($data['store_name']),
            'customer_name'   => trim($data['customer_name']),
            'customer_phone'  => trim($data['customer_phone']),
            'machine_id'      => $machineId,
            'transfer_number' => trim($data['transfer_number']),
            'plan_type'       => $data['plan_type'],
            'plan_label'      => $this->planMap[$data['plan_type']],
            'status'          => 'APPROVED',
            'reg_date'        => $regDate,
            'expiry_date'     => $expDate,
            'activation_key'  => LicenseRequest::generateActivationKey($machineId, $expDate),
        ]);

        return back()->with('success', 'تم إصدار المفتاح وحفظ بيانات المشترك!');
    }

    public function destroy(LicenseRequest $license)
    {
        abort_unless(session('tds_admin_authenticated'), 403);
        $license->delete();
        return back()->with('success', 'تم حذف السجل.');
    }
}
