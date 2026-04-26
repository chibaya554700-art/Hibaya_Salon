use Carbon\Carbon;
@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon">💅</div>
        <div>
            <div class="stat-label">Total Services</div>
            <div class="stat-value">{{ $stats['total_services'] }}</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">📅</div>
        <div>
            <div class="stat-label">Total Bookings</div>
            <div class="stat-value">{{ $stats['total_appointments'] }}</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">🕐</div>
        <div>
            <div class="stat-label">Today's Bookings</div>
            <div class="stat-value">{{ $stats['today_appointments'] }}</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">💰</div>
        <div>
            <div class="stat-label">Total Revenue</div>
            <div class="stat-value">₱{{ number_format($stats['total_revenue'], 2) }}</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">💳</div>
        <div>
            <div class="stat-label">Pending Payments</div>
            <div class="stat-value">{{ $stats['pending_payments'] }}</div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <span class="card-title">Recent Appointments</span>
        <a href="{{ route('appointments.create') }}" class="btn btn-primary btn-sm">+ New Booking</a>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Customer</th>
                    <th>Service</th>
                    <th>Date & Time</th>
                    <th>Price</th>
                    <th>Payment</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($recent_appointments as $appt)
                <tr>
                    <td><strong>{{ $appt->customer_name }}</strong><br><small style="color:#999">{{ $appt->customer_contact }}</small></td>
                    <td>{{ $appt->service->name }}</td>
                    <td>{{ $appt->appointment_date->format('M d, Y') }}<br><small style="color:#999">{{ \Carbon\Carbon::parse($appt->appointment_time)->format('h:i A') }}</small></td>
                    <td>₱{{ number_format($appt->price, 2) }}</td>
                    <td>
                        @if($appt->payment)
                            <span class="badge badge-{{ $appt->payment->status }}">{{ ucfirst($appt->payment->status) }}</span>
                        @endif
                    </td>
                    <td><a href="{{ route('appointments.show', $appt) }}" class="btn btn-secondary btn-sm">View</a></td>
                </tr>
                @empty
                <tr><td colspan="6" style="text-align:center;color:#999;padding:32px">No appointments yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection