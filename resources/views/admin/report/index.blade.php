@extends('admin.layout')

@section('content')
<div class="vv-head">
    <div>
        <h1>{{ trans('main.reports') }} · {{ trans('main.rp_type_' . $type) }}</h1>
        <p>
            @if($dated)
                <bdi>{{ $from ? $from->format('d M Y') : trans('main.rp_all_time') }}@if($from) – {{ $to->format('d M Y') }}@endif</bdi>
            @else
                {{ trans('main.rp_current_state') }}
            @endif
        </p>
    </div>
    <div class="vv-actions">
        <button type="button" class="btn btn-light" onclick="window.print()"><i class="fa fa-print"></i> {{ trans('main.rp_print') }}</button>
    </div>
</div>

<nav class="vv-tabs" aria-label="{{ trans('main.reports') }}">
    @foreach($types as $key => $icon)
        <a href="{{ route('admin.report.index', array_merge([$key], request()->only('preset', 'from', 'to'))) }}" class="{{ $key === $type ? 'active' : '' }}">
            <i class="fa {{ $icon }}"></i> {{ trans('main.rp_type_' . $key) }}
        </a>
    @endforeach
</nav>

@if($dated)
    <div class="vv-card vv-filter">
        <div class="vv-filter__presets">
            @foreach($presets as $option)
                <a href="{{ route('admin.report.index', [$type, 'preset' => $option]) }}" class="btn btn-sm {{ $option === $preset ? 'btn-primary' : 'btn-light' }}">{{ trans('main.rp_' . $option) }}</a>
            @endforeach
        </div>
        <form action="{{ route('admin.report.index', $type) }}" method="GET" class="vv-filter__dates">
            <label>{{ trans('main.rp_from') }}
                <input type="date" name="from" class="form-control" value="{{ $preset ? '' : optional($from)->format('Y-m-d') }}">
            </label>
            <label>{{ trans('main.rp_to') }}
                <input type="date" name="to" class="form-control" value="{{ $preset ? '' : $to->format('Y-m-d') }}">
            </label>
            <button type="submit" class="btn btn-primary">{{ trans('main.rp_apply') }}</button>
        </form>
    </div>
@endif

<div class="vv-stats">
    @foreach($cards as $label => $value)
        <div class="vv-card"><span>{{ trans('main.' . $label) }}</span><strong>{{ $value }}</strong></div>
    @endforeach
</div>

@if($trend)
    @include('admin.partials.chart-columns', ['title' => trans('main.rp_sales_over_time'), 'points' => $trend])
@endif

@if(count($charts))
    <div class="vv-grid">
        @foreach($charts as $title => $items)
            @include('admin.partials.chart-bars', ['title' => trans('main.' . $title), 'items' => $items])
        @endforeach
    </div>
@endif

<div class="vv-card">
    <h2>{{ trans('main.rp_details') }}</h2>
    <div class="table-responsive">
        <table id="file-datatable" class="table" data-plain>
            <thead>
                <tr>
                    @foreach($columns as $column)
                        <th>{{ trans('main.' . $column) }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @foreach($rows as $row)
                    <tr>
                        @foreach($row as $cell)
                            <td dir="auto" class="{{ mb_strlen((string) $cell) > 40 ? 'vv-clamp' : 'text-nowrap' }}">{{ $cell }}</td>
                        @endforeach
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @if($note)
        <p class="vv-note"><i class="fa fa-info-circle"></i> {{ trans('main.' . $note) }}</p>
    @endif
</div>
@endsection
