@extends('layouts.app')
@section('title', 'Edit Service')
@section('content')
<div class="card" style="max-width:600px">
    <div class="card-header">
        <span class="card-title">Edit Service</span>
        <a href="{{ route('services.index') }}" class="btn btn-secondary btn-sm">← Back</a>
    </div>
    <form method="POST" action="{{ route('services.update', $service) }}">
        @csrf @method('PUT')
        <div class="form-group">
            <label>Service Name *</label>
            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $service->name) }}">
            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Price (₱) *</label>
                <input type="number" name="price" step="0.01" class="form-control @error('price') is-invalid @enderror" value="{{ old('price', $service->price) }}">
                @error('price')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label>Duration *</label>
                <input type="text" name="duration" class="form-control @error('duration') is-invalid @enderror" value="{{ old('duration', $service->duration) }}">
                @error('duration')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>
        <div class="form-group">
            <label>Description</label>
            <textarea name="description" class="form-control" rows="3">{{ old('description', $service->description) }}</textarea>
        </div>
        <button type="submit" class="btn btn-primary">Update Service</button>
    </form>
</div>
@endsection