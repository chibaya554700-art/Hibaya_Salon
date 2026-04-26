use Carbon\Carbon;
@extends('layouts.app')
@section('title', 'Process Payment')
@section('content')
<div class="card" style="max-width:520px">
    <div class="card-header">
        <span class="card-title">Process Payment</span>
        <a href="{{ route('payments.index') }}" class="btn btn-secondary btn-sm">← Back</a>
    </div>
    <div style="background:#f8f5ff;border-radius:10px;padding:16px;margin-bottom:24px">
        <div style="font-size:.8rem;color:#999;margin-bottom:8px;text-transform:uppercase;letter-spacing:.05em">Booking Summary</div>
        <strong>{{ $appointment->customer_name }}</strong> · {{ $appointment->customer_contact }}<br>
        <span style="color:#777">{{ $appointment->service->name }}</span> — {{ $appointment->appointment_date->format('M d, Y') }}
        {{ \Carbon\Carbon::parse($appointment->appointment_time)->format('h:i A') }}<br>
        <span style="font-size:1.2rem;font-weight:700;color:#E91E8C;margin-top:4px;display:block">
            ₱{{ number_format($payment->amount, 2) }}
        </span>
    </div>
    <form method="POST" action="{{ route('payments.update', $payment) }}">
        @csrf @method('PATCH')
        <div class="form-group">
            <label>Payment Status *</label>
            <select name="status" class="form-control" id="pay-status" onchange="toggleMethod(this.value)">
                <option value="unpaid" {{ $payment->status === 'unpaid' ? 'selected' : '' }}>Unpaid</option>
                <option value="paid"   {{ $payment->status === 'paid'   ? 'selected' : '' }}>Paid</option>
            </select>
        </div>
        <div class="form-group" id="method-group">
            <label>Payment Method</label>
            <select name="payment_method" class="form-control">
                <option value="">— Select method —</option>
                <option value="Cash"  {{ $payment->payment_method === 'Cash'  ? 'selected' : '' }}>Cash</option>
                <option value="GCash" {{ $payment->payment_method === 'GCash' ? 'selected' : '' }}>GCash</option>
                <option value="Card"  {{ $payment->payment_method === 'Card'  ? 'selected' : '' }}>Credit/Debit Card</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Save Payment</button>
    </form>
</div>
<script>
function toggleMethod(v) {
    document.getElementById('method-group').style.display = v === 'paid' ? 'block' : 'none';
}
toggleMethod(document.getElementById('pay-status').value);
</script>
@endsection