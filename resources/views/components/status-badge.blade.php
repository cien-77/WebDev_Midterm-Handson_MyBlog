@props(['status' => null])

@php
    $label = $status?->name ?? 'No status';
    $isActive = strtolower($label) === 'active';
@endphp

<span class="badge {{ $isActive ? 'badge-active' : 'badge-inactive' }}">
    {{ $label }}
</span>
