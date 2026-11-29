@php
    $icons = ['pending' => 'bi-hourglass-split', 'processing' => 'bi-fire', 'completed' => 'bi-check2-all', 'cancelled' => 'bi-x-lg'];
@endphp
<span class="status status-{{ $status }}"><i class="bi {{ $icons[$status] ?? 'bi-dot' }}" aria-hidden="true"></i>{{ App\Models\Order::STATUS_LABELS[$status] ?? $status }}</span>
