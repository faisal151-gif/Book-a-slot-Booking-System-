@extends('layouts.admin')
@section('title', 'Services')

@section('content')
<div class="page-head">
    <div><h1>Services</h1><p class="muted">What customers can book.</p></div>
    <a href="{{ route('admin.services.create') }}" class="btn btn-primary">+ Add service</a>
</div>
<div class="card">
    <div class="table-wrap">
    <table class="table">
        <thead><tr><th>Name</th><th>Duration</th><th>Price</th><th>Slots</th><th>Status</th><th></th></tr></thead>
        <tbody>
        @forelse ($services as $s)
            <tr>
                <td><strong>{{ $s->name }}</strong><div class="small muted">{{ \Illuminate\Support\Str::limit($s->description, 60) }}</div></td>
                <td>{{ $s->duration_minutes }} min</td>
                <td>BDT {{ number_format($s->price, 2) }}</td>
                <td>{{ $s->time_slots_count }}</td>
                <td>@if ($s->is_active)<span class="badge badge-ok">Active</span>@else<span class="badge badge-gray">Hidden</span>@endif</td>
                <td><div class="actions"><a href="{{ route('admin.services.edit', $s) }}" class="btn btn-outline btn-sm">Edit</a></div></td>
            </tr>
        @empty
            <tr><td colspan="6" class="empty">No services yet.</td></tr>
        @endforelse
        </tbody>
    </table>
    </div>
</div>
@endsection
