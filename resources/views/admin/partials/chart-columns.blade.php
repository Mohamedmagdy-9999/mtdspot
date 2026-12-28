{{-- One measure over time. $points: [label, value, display] --}}
@php
    $max = max(array_merge([0], array_column($points, 'value')));
@endphp
<div class="vv-card">
    <h2>{{ $title }}</h2>
    @if($max > 0)
        <div class="vv-columns" dir="ltr">
            <span class="vv-columns__max">{{ number_format($max, 2) }} {{ trans('main.le') }}</span>
            <div class="vv-columns__plot">
                @foreach($points as $point)
                    <span class="vv-columns__item" tabindex="0" data-tip="{{ $point['label'] }} · {{ $point['display'] }}" aria-label="{{ $point['label'] }}: {{ $point['display'] }}">
                        <i style="height: {{ round($point['value'] / $max * 100, 2) }}%"></i>
                    </span>
                @endforeach
            </div>
            <div class="vv-columns__axis">
                <span>{{ $points[0]['label'] }}</span>
                <span>{{ $points[intdiv(count($points), 2)]['label'] }}</span>
                <span>{{ $points[count($points) - 1]['label'] }}</span>
            </div>
        </div>
        <details class="vv-chart-data">
            <summary>{{ trans('main.rp_show_numbers') }}</summary>
            <table class="table table-sm">
                <tbody>
                    @foreach($points as $point)
                        <tr><td dir="ltr">{{ $point['label'] }}</td><td dir="ltr">{{ $point['display'] }}</td></tr>
                    @endforeach
                </tbody>
            </table>
        </details>
    @else
        <p class="vv-empty">{{ trans('main.rp_no_data') }}</p>
    @endif
</div>
