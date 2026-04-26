@extends('layouts.app')
@section('title', 'Payments')
@section('content')
<div class="card">
    <div class="card-header">
        <span class="card-title">Payment History</span>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>#</th><th>Customer</th><th>Service</th><th>Amount</th><th>Method</th><th>Status</th><th>Paid At</th><th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($payments as $payment)
                <tr>
                    <td style="color:#bbb">{{ $payment->id }}</td>
                    <td><strong>{{ $payment->appointment->customer_name }}</strong></td>
                    <td>{{ $payment->appointment->service->name }}</td>
                    <td>₱{{ number_format($payment->amount, 2) }}</td>
                    <td style="color:#777">{{ $payment->payment_method ?? '—' }}</td>
                    <td><span class="badge badge-{{ $payment->status }}">{{ ucfirst($payment->status) }}</span></td>
                    <td style="color:#777">{{ $payment->paid_at ? $payment->paid_at->format('M d, Y') : '—' }}</td>
                    <td>
                        @if($payment->status === 'unpaid')
                        <a href="{{ route('payments.process', $payment->appointment) }}" class="btn btn-success btn-sm">Process</a>
                        @else
                        <span style="color:#28a745;font-size:.85rem">✓ Paid</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" style="text-align:center;color:#999;padding:32px">No payment records yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div style="margin-top:16px">{{ $payments->links() }}</div>
</div>
@endsection