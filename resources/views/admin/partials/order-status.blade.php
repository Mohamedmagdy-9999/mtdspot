@php
    $value = strtolower($status ?? '');
    $tones = ['pending' => 'warning-status', 'processing' => 'info-status', 'created' => 'info-status', 'completed' => 'active-status', 'cancelled' => 'inactive-status'];
@endphp
<span class="status-badge {{ $tones[$value] ?? 'neutral-status' }}">{{ Lang::has('main.status_' . $value) ? trans('main.status_' . $value) : ($status ?: '-') }}</span>
