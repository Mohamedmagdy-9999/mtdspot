@extends('admin.layout')

@section('content')
@php
    $tones = ['add' => 'active-status', 'edit' => 'info-status', 'delete' => 'inactive-status', 'failed_login' => 'inactive-status', 'status' => 'warning-status'];
@endphp
<div class="vv-head">
    <div>
        <h1>{{ trans('main.team_logs') }}</h1>
        <p>{{ trans('main.team_logs_desc') }}</p>
    </div>
</div>

@if(!$ready)
    @include('admin.partials.team-update-needed')
@else
    <form action="{{ route('admin.team_log.index') }}" method="GET" class="vv-card">
        <div class="row g-3">
            <div class="col-md-3">
                <label class="form-label" for="member">{{ trans('main.team_member') }}</label>
                <select id="member" name="member" class="form-select">
                    <option value="">{{ trans('main.all') }}</option>
                    @foreach($members as $member)
                        <option value="{{ $member->admin_id }}" {{ request('member') == $member->admin_id ? 'selected' : '' }}>{{ $member->admin_name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label" for="account">{{ trans('main.account_type') }}</label>
                <select id="account" name="account" class="form-select">
                    <option value="">{{ trans('main.all') }}</option>
                    <option value="team" {{ request('account') === 'team' ? 'selected' : '' }}>{{ trans('main.team_member') }}</option>
                    <option value="owner" {{ request('account') === 'owner' ? 'selected' : '' }}>{{ trans('main.owner') }}</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label" for="action">{{ trans('main.action_type') }}</label>
                <select id="action" name="action" class="form-select">
                    <option value="">{{ trans('main.all') }}</option>
                    @foreach(App\Models\TeamLog::ACTIONS as $action)
                        <option value="{{ $action }}" {{ request('action') === $action ? 'selected' : '' }}>{{ trans('main.log_' . $action) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label" for="section">{{ trans('main.page_name') }}</label>
                <select id="section" name="section" class="form-select">
                    <option value="">{{ trans('main.all') }}</option>
                    @foreach(App\Models\TeamLog::sections() as $section)
                        <option value="{{ $section }}" {{ request('section') === $section ? 'selected' : '' }}>{{ trans('main.' . $section) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label" for="from">{{ trans('main.rp_from') }}</label>
                <input type="date" id="from" name="from" class="form-control" value="{{ request('from') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label" for="to">{{ trans('main.rp_to') }}</label>
                <input type="date" id="to" name="to" class="form-control" value="{{ request('to') }}">
            </div>
            <div class="col-md-6">
                <label class="form-label" for="search">{{ trans('main.search_details') }}</label>
                <input type="search" id="search" name="search" class="form-control" value="{{ request('search') }}" maxlength="100" dir="auto">
            </div>
        </div>
        <div class="vv-actions justify-content-end mt-3">
            <a href="{{ route('admin.team_log.index') }}" class="btn btn-light">{{ trans('main.clear_filters') }}</a>
            <button type="submit" class="btn btn-primary px-4"><i class="fa fa-filter"></i> {{ trans('main.filter') }}</button>
        </div>
    </form>

    <div class="vv-card">
        <p class="text-muted">{{ trans('main.results_count', ['count' => number_format($logs->total())]) }}</p>
        <div class="table-responsive">
            <table class="table w-100">
                <thead>
                    <tr>
                        <th>{{ trans('main.date') }}</th>
                        <th>{{ trans('main.time') }}</th>
                        <th>{{ trans('main.team_member') }}</th>
                        <th>{{ trans('main.action_type') }}</th>
                        <th>{{ trans('main.page_name') }}</th>
                        <th>{{ trans('main.log_details') }}</th>
                        <th>IP</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                        <tr>
                            <td class="text-nowrap" dir="ltr">{{ $log->created_at->format('Y-m-d') }}</td>
                            <td class="text-nowrap" dir="ltr">{{ $log->created_at->format('h:i:s A') }}</td>
                            <td class="text-nowrap">{{ $log->admin_name }} @unless($log->is_team)<small class="text-muted">({{ trans('main.owner') }})</small>@endunless</td>
                            <td><span class="status-badge {{ $tones[$log->action] ?? 'neutral-status' }}">{{ trans('main.log_' . $log->action) }}</span></td>
                            <td class="text-nowrap">{{ $log->section ? trans('main.' . $log->section) : '-' }}</td>
                            <td class="vv-clamp" dir="auto">{{ $log->details ?: '-' }}</td>
                            <td class="text-nowrap text-muted" dir="ltr">{{ $log->ip }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="vv-empty">{{ trans('main.no_logs') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $logs->links('pagination::bootstrap-4') }}</div>
    </div>
@endif
@endsection
