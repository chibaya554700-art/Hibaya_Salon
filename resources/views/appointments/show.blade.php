use Carbon\Carbon;
@extends('layouts.app')
@section('title', 'Appointment Details')
@section('content')
<div class="card" style="max-width:560px">
    <div class="card-header">
        <span class="card-title">Booking #{{ $appointment->id }}</span>
        <a href="{{ route('appointments.index') }}" class="btn btn-secondary btn-sm">← Back</a>
    </div>
    <table style="width:100%;font-size:.9rem">
        <tr><td style="padding:10px 0;color:#888;width:160px">Customer Name</td><td><strong>{{ $appointment->customer_name }}</strong></td></tr>
        <tr><td style="padding:10px 0;color:#888">Contact</td><td>{{ $appointment->customer_contact }}</td></tr>
        <tr><td style="padding:10px 0;color:#888">Service</td><td>{{ $appointment->service->name }}</td></tr>
        <tr><td style="padding:10px 0;color:#888">Duration</td><td>{{ $appointment->service->duration }}</td></tr>
        <tr><td style="padding:10px 0;color:#888">Date</td><td>{{ $appointment->appointment_date->format('F d, Y') }}</td></tr>
        <tr><td style="padding:10px 0;color:#888">Time</td><td>{{ \Carbon\Carbon::parse($appointment->appointment_time)->format('h:i A') }}</td></tr>
        <tr><td style="padding:10px 0;color:#888">Price</td><td><strong>₱{{ number_format($appointment->price, 2) }}</strong></td></tr>
        <tr><td style="padding:10px 0;color:#888">Status</td><td><span class="badge badge-{{ $appointment->status }}">{{ ucfirst($appointment->status) }}</span></td></tr>
        @if($appointment->payment)
        <tr><td style="padding:10px 0;color:#888">Payment</td><td><span class="badge badge-{{ $appointment->payment->status }}">{{ ucfirst($appointment->payment->status) }}</span></td></tr>
        @endif
    </table>
    @if($appointment->payment && $appointment->payment->status === 'unpaid')
    <div style="margin-top:20px;padding-top:16px;border-top:1px solid #f0eaf4">
        <a href="{{ route('payments.process', $appointment) }}" class="btn btn-success">Process Payment</a>
    </div>
    @endif
</div>
@endsection