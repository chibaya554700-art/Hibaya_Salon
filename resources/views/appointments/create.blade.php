@extends('layouts.app')
@section('title', 'New Appointment')
@section('content')
<div class="card" style="max-width:640px">
    <div class="card-header">
        <span class="card-title">Book an Appointment</span>
        <a href="{{ route('appointments.index') }}" class="btn btn-secondary btn-sm">← Back</a>
    </div>
    <form method="POST" action="{{ route('appointments.store') }}">
        @csrf
        <div class="form-row">
            <div class="form-group">
                <label>Customer Name *</label>
                <input type="text" name="customer_name" class="form-control @error('customer_name') is-invalid @enderror" value="{{ old('customer_name') }}" placeholder="Full name">
                @error('customer_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label>Contact Number *</label>
                <input type="text" name="customer_contact" class="form-control @error('customer_contact') is-invalid @enderror" value="{{ old('customer_contact') }}" placeholder="09XX-XXX-XXXX">
                @error('customer_contact')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>
        <div class="form-group">
            <label>Select Service *</label>
            <select name="service_id" class="form-control @error('service_id') is-invalid @enderror" onchange="updatePrice(this)">
                <option value="">— Choose a service —</option>
                @foreach($services as $s)
                <option value="{{ $s->id }}" data-price="{{ $s->price }}" data-duration="{{ $s->duration }}" {{ old('service_id') == $s->id ? 'selected' : '' }}>
                    {{ $s->name }} — ₱{{ number_format($s->price, 2) }} ({{ $s->duration }})
                </option>
                @endforeach
            </select>
            @error('service_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div id="service-info" style="display:none;background:#fce4f3;border-radius:8px;padding:12px;margin-bottom:16px;font-size:.88rem">
            <strong>Price:</strong> ₱<span id="price-display">0.00</span> &nbsp;|&nbsp;
            <strong>Duration:</strong> <span id="duration-display">—</span>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Appointment Date *</label>
                <input type="date" name="appointment_date" class="form-control @error('appointment_date') is-invalid @enderror" value="{{ old('appointment_date') }}" min="{{ date('Y-m-d') }}">
                @error('appointment_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label>Time *</label>
                <input type="time" name="appointment_time" class="form-control @error('appointment_time') is-invalid @enderror" value="{{ old('appointment_time') }}">
                @error('appointment_time')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>
        <button type="submit" class="btn btn-primary">Book Appointment</button>
    </form>
</div>
<script>
function updatePrice(select) {
    const opt = select.options[select.selectedIndex];
    const info = document.getElementById('service-info');
    if (opt.value) {
        document.getElementById('price-display').textContent = parseFloat(opt.dataset.price).toFixed(2);
        document.getElementById('duration-display').textContent = opt.dataset.duration;
        info.style.display = 'block';
    } else {
        info.style.display = 'none';
    }
}
</script>
@endsection