@props(['status'])
@php
    $map = [
        'pending' => 'bg-warning text-dark',
        'completed' => 'bg-success',
        'failed' => 'bg-danger',
        'refunded' => 'bg-secondary',
    ];
@endphp
<span class="badge {{ $map[$status] ?? 'bg-secondary' }}">{{ ucfirst($status) }}</span>
