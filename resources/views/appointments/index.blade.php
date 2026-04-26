use Carbon\Carbon;
@extends('layouts.app')
@section('title', 'Appointments')
@section('content')
<div class="card">
    <div class="card-header">
        <span class="card-title">All Appointments</span>
        <a href="{{ route('appointments.create') }}" class="btn btn-primary">+ New Booking</a>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Customer</th><th>Service</th><th>Date</th><th>Time</th><th>Price</th><th>Status</th><th>Payment</th><th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($appointments as $appt)
                <tr>
                    <td><strong>{{ $appt->customer_name }}</strong><br><small style="color:#999">{{ $appt->customer_contact }}</small></td>
                    <td>{{ $appt->service->name }}</td>
                    <td>{{ $appt->appointment_date->format('M d, Y') }}</td>
                    <td>{{ \Carbon\Carbon::parse($appt->appointment_time)->format('h:i A') }}</td>
                    <td>₱{{ number_format($appt->price, 2) }}</td>
                    <td><span class="badge badge-{{ $appt->status }}">{{ ucfirst($appt->status) }}</span></td>
                    <td>
                        @if($appt->payment)
                            <span class="badge badge-{{ $appt->payment->status }}">{{ ucfirst($appt->payment->status) }}</span>
                        @endif
                    </td>
                    <td style="white-space:nowrap">
                        <a href="{{ route('appointments.show', $appt) }}" class="btn btn-secondary btn-sm">View</a>
                        @if($appt->payment && $appt->payment->status === 'unpaid')
                        <a href="{{ route('payments.process', $appt) }}" class="btn btn-success btn-sm">Pay</a>
                        @endif
                        <form method="POST" action="{{ route('appointments.destroy', $appt) }}" style="display:inline" onsubmit="return confirm('Delete?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm">×</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" style="text-align:center;color:#999;padding:32px">No appointments yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div style="margin-top:16px">{{ $appointments->links() }}</div>
</div>
@endsection