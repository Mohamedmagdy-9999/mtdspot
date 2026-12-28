{{-- $totals: translation key => amount --}}
<div class="vv-stats">
    @foreach($totals as $label => $amount)
        <div class="vv-card {{ $label === 'overdue_amount' && $amount > 0 ? 'vv-card--danger' : '' }}">
            <span>{{ trans('main.' . $label) }}</span>
            <strong><bdi>{{ number_format($amount, 2) }}</bdi> <small>{{ trans('main.le') }}</small></strong>
        </div>
    @endforeach
</div>
