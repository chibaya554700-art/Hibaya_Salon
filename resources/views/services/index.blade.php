use Illuminate\Support\Str;
@extends('layouts.app')
@section('title', 'Services')
@section('content')
<div class="card">
    <div class="card-header">
        <span class="card-title">Salon Services</span>
        <a href="{{ route('services.create') }}" class="btn btn-primary">+ Add Service</a>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>#</th><th>Service Name</th><th>Price</th><th>Duration</th><th>Description</th><th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($services as $service)
                <tr>
                    <td style="color:#bbb">{{ $service->id }}</td>
                    <td><strong>{{ $service->name }}</strong></td>
                    <td>₱{{ number_format($service->price, 2) }}</td>
                    <td>{{ $service->duration }}</td>
                    <td style="color:#777">{{ Str::limit($service->description, 50) }}</td>
                    <td style="white-space:nowrap">
                        <a href="{{ route('services.edit', $service) }}" class="btn btn-secondary btn-sm">Edit</a>
                        <form method="POST" action="{{ route('services.destroy', $service) }}" style="display:inline" onsubmit="return confirm('Delete this service?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm">Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" style="text-align:center;color:#999;padding:32px">No services yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div style="margin-top:16px">{{ $services->links() }}</div>
</div>
@endsection