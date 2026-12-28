{{-- Ranked values, each written beside its bar. $items: [label, value, display] --}}
@php
    $max = max(array_merge([0], array_column($items, 'value')));
@endphp
<div class="vv-card">
    <h2>{{ $title }}</h2>
    @forelse($max > 0 ? $items : [] as $item)
        <div class="vv-bar">
            <div class="vv-bar__text"><span dir="auto" title="{{ $item['label'] }}">{{ $item['label'] }}</span><b dir="ltr">{{ $item['display'] }}</b></div>
            <div class="vv-bar__track"><i style="width: {{ round(max(0, $item['value']) / $max * 100, 2) }}%"></i></div>
        </div>
    @empty
        <p class="vv-empty">{{ trans('main.rp_no_data') }}</p>
    @endforelse
</div>
