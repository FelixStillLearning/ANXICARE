<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Konsultasi;
use App\Http\Requests\PaymentRequest;
use Illuminate\Http\Request;

class AdminPaymentController extends Controller
{
    public function index()
    {
        $payments = Payment::with('konsultasi')->get();
        return view('admin.payments.index', compact('payments'));
    }

    public function create()
    {
        $konsultasis = Konsultasi::all();
        return view('admin.payments.create', compact('konsultasis'));
    }

    public function store(PaymentRequest $request)
    {
        $validated = $request->validated();
        Payment::create($validated);

        return redirect()->route('admin.payments.index')
            ->with('success', 'Payment created successfully.');
    }

    public function edit(Payment $payment)
    {
        $konsultasis = Konsultasi::all();
        return view('admin.payments.edit', compact('payment', 'konsultasis'));
    }

    public function update(PaymentRequest $request, Payment $payment)
    {
        $validated = $request->validated();
        $payment->update($validated);

        return redirect()->route('admin.payments.index')
            ->with('success', 'Payment updated successfully.');
    }

    public function destroy(Payment $payment)
    {
        $payment->delete();

        return redirect()->route('admin.payments.index')
            ->with('success', 'Payment deleted successfully.');
    }
}
