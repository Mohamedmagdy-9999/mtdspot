@extends('admin.layout')

@section('content')
    <div class="vv-head">
        <div>
            <h1>{{ trans('main.accounts') }}</h1>
            <p>{{ trans('main.accounts_desc') }}</p>
        </div>
    </div>

    @if(!$ready)
        @include('admin.partials.team-update-needed', ['text' => 'accounts_update_needed'])
    @else
        @include('admin.partials.money-cards')

        <div class="vv-card">
            <div class="table-responsive">
                <table id="file-datatable" class="table text-nowrap w-100">
                    <thead>
                        <tr>
                            <th>{{ trans('main.supplier') }}</th>
                            <th>{{ trans('main.invoices') }}</th>
                            <th>{{ trans('main.total') }}</th>
                            <th>{{ trans('main.paid_amount') }}</th>
                            <th>{{ trans('main.remaining_amount') }}</th>
                            <th>{{ trans('main.overdue_amount') }}</th>
                            <th>{{ trans('main.last_payment') }}</th>
                            <th>{{ trans('main.action') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($accounts as $account)
                            <tr>
                                <td><b>{{ $account->supplier->name }}</b><br><small class="text-muted" dir="ltr">{{ $account->supplier->phone }}</small></td>
                                <td>{{ $account->count }}</td>
                                <td>{{ number_format($account->total, 2) }}</td>
                                <td class="vv-money--paid">{{ number_format($account->paid, 2) }}</td>
                                <td class="{{ $account->remaining > 0 ? 'vv-money--due' : '' }}">{{ number_format($account->remaining, 2) }}</td>
                                <td class="{{ $account->overdue > 0 ? 'vv-money--late' : '' }}">{{ number_format($account->overdue, 2) }}</td>
                                <td>{{ $account->last_payment ? $account->last_payment->format('Y-m-d') : '-' }}</td>
                                <td>
                                    <div class="d-flex gap-2">
                                        @allowed('admin.invoice.index')
                                            <a href="{{ route('admin.invoice.index', ['supplier' => $account->supplier->id]) }}" class="btn btn-sm btn-primary">{{ trans('main.invoices') }}</a>
                                        @endallowed
                                        <a href="{{ route('admin.accounts.statement', $account->supplier->id) }}" target="_blank" class="btn btn-sm btn-light"><i class="fa fa-print"></i> {{ trans('main.statement') }}</a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
@endsection
