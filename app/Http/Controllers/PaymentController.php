<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Appointment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index()
    {
        $payments = Payment::with('appointment.service')
                           ->latest()
                           ->paginate(10);
        return view('payments.index', compact('payments'));
    }

    public function process(Appointment $appointment)
    {
        $payment = $appointment->payment;
        return view('payments.process', compact('appointment', 'payment'));
    }

    public function update(Request $request, Payment $payment)
    {
        $request->validate([
            'status'         => 'required|in:paid,unpaid',
            'payment_method' => 'required_if:status,paid|nullable|string',
        ]);

        $payment->update([
            'status'         => $request->status,
            'payment_method' => $request->payment_method,
            'paid_at'        => $request->status === 'paid' ? now() : null,
        ]);

        if ($request->status === 'paid') {
            $payment->appointment->update(['status' => 'completed']);
        }

        return redirect()->route('payments.index')
                         ->with('success', 'Payment status updated.');
    }
}