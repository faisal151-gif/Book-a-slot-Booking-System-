@php
    $kind = [
        'confirmed' => 'ok', 'open' => 'ok', 'completed' => 'info', 'pending_payment' => 'warn',
        'closed' => 'gray', 'cancelled' => 'bad',
    ][$status] ?? 'gray';
@endphp
<span class="badge badge-{{ $kind }}">{{ str_replace('_', ' ', $status) }}</span>
