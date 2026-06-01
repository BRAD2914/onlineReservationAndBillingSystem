<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PaymentSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PaymentSettingController extends Controller
{
    public function index()
    {
        $paymentSettings = PaymentSetting::orderBy('display_order')->get();
        return view('admin.payment-settings.index', compact('paymentSettings'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'payment_method' => 'required|in:bank_transfer,gcash,paymaya',
            'account_name' => 'required|string|max:255',
            'account_number' => 'nullable|string|max:255',
            'bank_name' => 'nullable|string|max:255',
            'mobile_number' => 'nullable|string|max:255',
            'qr_code' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_active' => 'boolean',
        ]);

        if ($request->hasFile('qr_code')) {
            $validated['qr_code'] = $request->file('qr_code')->store('qr_codes', 'public');
        }

        $validated['display_order'] = PaymentSetting::max('display_order') + 1;

        PaymentSetting::create($validated);

        return redirect()->route('admin.payment-settings.index')
            ->with('success', 'Payment method added successfully!');
    }

    public function update(Request $request, PaymentSetting $paymentSetting)
    {
        $validated = $request->validate([
            'account_name' => 'required|string|max:255',
            'account_number' => 'nullable|string|max:255',
            'bank_name' => 'nullable|string|max:255',
            'mobile_number' => 'nullable|string|max:255',
            'qr_code' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_active' => 'boolean',
        ]);

        if ($request->hasFile('qr_code')) {
            // Delete old QR code
            if ($paymentSetting->qr_code) {
                Storage::disk('public')->delete($paymentSetting->qr_code);
            }
            $validated['qr_code'] = $request->file('qr_code')->store('qr_codes', 'public');
        }

        $paymentSetting->update($validated);

        return redirect()->route('admin.payment-settings.index')
            ->with('success', 'Payment method updated successfully!');
    }

    public function destroy(PaymentSetting $paymentSetting)
    {
        if ($paymentSetting->qr_code) {
            Storage::disk('public')->delete($paymentSetting->qr_code);
        }

        $paymentSetting->delete();

        return redirect()->route('admin.payment-settings.index')
            ->with('success', 'Payment method deleted successfully!');
    }

    public function updateOrder(Request $request)
    {
        $order = $request->input('order', []);
        
        foreach ($order as $index => $id) {
            PaymentSetting::where('id', $id)->update(['display_order' => $index]);
        }

        return response()->json(['success' => true]);
    }
}
