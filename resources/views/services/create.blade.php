@extends('layouts.app')
@section('title', 'Add Service')
@section('content')
<div class="card" style="max-width:600px">
    <div class="card-header">
        <span class="card-title">Add New Service</span>
        <a href="{{ route('services.index') }}" class="btn btn-secondary btn-sm">← Back</a>
    </div>
    <form method="POST" action="{{ route('services.store') }}">
        @csrf
        <div class="form-group">
            <label>Service Name *</label>
            <select name="name" class="form-control @error('name') is-invalid @enderror">
                <option value="">— Select a service —</option>
                <option value="Manicure"           {{ old('name') == 'Manicure'           ? 'selected' : '' }}>Manicure</option>
                <option value="Pedicure"           {{ old('name') == 'Pedicure'           ? 'selected' : '' }}>Pedicure</option>
                <option value="Gel Polish"         {{ old('name') == 'Gel Polish'         ? 'selected' : '' }}>Gel Polish</option>
                <option value="Nail Extension"     {{ old('name') == 'Nail Extension'     ? 'selected' : '' }}>Nail Extension</option>
                <option value="Nail Art"           {{ old('name') == 'Nail Art'           ? 'selected' : '' }}>Nail Art</option>
                <option value="Mani + Pedi Combo"  {{ old('name') == 'Mani + Pedi Combo'  ? 'selected' : '' }}>Mani + Pedi Combo</option>
                <option value="Acrylic Nails"      {{ old('name') == 'Acrylic Nails'      ? 'selected' : '' }}>Acrylic Nails</option>
                <option value="Nail Repair"        {{ old('name') == 'Nail Repair'        ? 'selected' : '' }}>Nail Repair</option>
                <option value="French Tips"        {{ old('name') == 'French Tips'        ? 'selected' : '' }}>French Tips</option>
                <option value="Paraffin Wax"       {{ old('name') == 'Paraffin Wax'       ? 'selected' : '' }}>Paraffin Wax</option>
                <option value="Hand Spa"           {{ old('name') == 'Hand Spa'           ? 'selected' : '' }}>Hand Spa</option>
                <option value="Foot Spa"           {{ old('name') == 'Foot Spa'           ? 'selected' : '' }}>Foot Spa</option>
            </select>
            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Price (₱) *</label>
                <input type="number" name="price" step="0.01" class="form-control @error('price') is-invalid @enderror" value="{{ old('price') }}" placeholder="0.00">
                @error('price')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label>Duration *</label>
                <select name="duration" class="form-control @error('duration') is-invalid @enderror">
                    <option value="">— Select duration —</option>
                    <option value="15 mins"   {{ old('duration') == '15 mins'   ? 'selected' : '' }}>15 mins</option>
                    <option value="30 mins"   {{ old('duration') == '30 mins'   ? 'selected' : '' }}>30 mins</option>
                    <option value="45 mins"   {{ old('duration') == '45 mins'   ? 'selected' : '' }}>45 mins</option>
                    <option value="1 hour"    {{ old('duration') == '1 hour'    ? 'selected' : '' }}>1 hour</option>
                    <option value="1.5 hours" {{ old('duration') == '1.5 hours' ? 'selected' : '' }}>1.5 hours</option>
                    <option value="2 hours"   {{ old('duration') == '2 hours'   ? 'selected' : '' }}>2 hours</option>
                    <option value="2.5 hours" {{ old('duration') == '2.5 hours' ? 'selected' : '' }}>2.5 hours</option>
                    <option value="3 hours"   {{ old('duration') == '3 hours'   ? 'selected' : '' }}>3 hours</option>
                </select>
                @error('duration')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>
        <div class="form-group">
            <label>Description</label>
            <textarea name="description" class="form-control" rows="3" placeholder="Optional...">{{ old('description') }}</textarea>
        </div>
        <button type="submit" class="btn btn-primary">Save Service</button>
    </form>
</div>
@endsection