@extends('admin.layout')

@section('content')
@php
    $remaining = $invoice->remaining();
    $open = !$invoice->cancelled_at && $invoice->payments->isEmpty();
@endphp
<div class="vv-head">
    <div>
        <a href="{{ route('admin.invoice.index') }}" class="vv-back"><i class="fa fa-arrow-left"></i> {{ trans('main.supplier_invoices') }}</a>
        <h1><bdi>{{ $invoice->number() }}</bdi> · {{ $invoice->supplier->name ?? '-' }}</h1>
        <p>@include('admin.partials.invoice-status')</p>
    </div>
    <div class="vv-actions">
        <a href="{{ route('admin.invoice.print', $invoice->id) }}" target="_blank" class="btn btn-light"><i class="fa fa-print"></i> {{ trans('main.print_pdf') }}</a>
        @if($open)
            @allowed('admin.invoice.edit')
                <a href="{{ route('admin.invoice.edit', $invoice->id) }}" class="btn btn-light"><i class="fa fa-pencil"></i> {{ trans('main.edit') }}</a>
            @endallowed
            @allowed('admin.invoice.cancel')
                <form action="{{ route('admin.invoice.cancel', $invoice->id) }}" method="POST" data-confirm="{{ trans('main.cancel_invoice') }} {{ $invoice->number() }}">
                    @csrf
                    @method('PUT')
                    <button type="submit" class="btn btn-outline-danger"><i class="fa fa-ban"></i> {{ trans('main.cancel_invoice') }}</button>
                </form>
            @endallowed
        @endif
    </div>
</div>

@include('admin.partials.money-cards', ['totals' => ['total' => (float) $invoice->total, 'paid_amount' => $invoice->paidAmount(), 'remaining_amount' => $remaining]])

<div class="vv-card">
    <dl class="vv-facts">
        <div><dt>{{ trans('main.supplier') }}</dt><dd>{{ $invoice->supplier->name ?? '-' }}<br><small dir="ltr">{{ $invoice->supplier->phone ?? '' }}</small></dd></div>
        <div><dt>{{ trans('main.payment_method') }}</dt><dd>{{ trans('main.method_' . $invoice->payment_method) }}</dd></div>
        <div><dt>{{ trans('main.created_date') }}</dt><dd>{{ $invoice->created_at->format('Y-m-d') }}</dd></div>
        <div><dt>{{ trans('main.due_date') }}</dt><dd class="{{ $invoice->isOverdue() ? 'vv-money--late' : '' }}">{{ $invoice->due_date->format('Y-m-d') }}</dd></div>
        <div><dt>{{ trans('main.created_by') }}</dt><dd>{{ $invoice->created_by }}</dd></div>
    </dl>
    @if($invoice->notes)
        <p class="vv-note" dir="auto">{{ $invoice->notes }}</p>
    @endif
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr><th>{{ trans('main.product') }}</th><th>{{ trans('main.unit_price') }}</th><th>{{ trans('main.quantity') }}</th><th>{{ trans('main.line_total') }}</th></tr>
            </thead>
            <tbody>
                @foreach($invoice->items as $item)
                    <tr>
                        <td style="width:auto">{{ $item->product_name }}</td>
                        <td>{{ number_format((float) $item->price, 2) }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td class="fw-bold">{{ number_format((float) $item->line_total, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@if($remaining > 0)
    @allowed('admin.invoice.pay')
        <form action="{{ route('admin.invoice.pay', $invoice->id) }}" method="POST" class="vv-card">
            @csrf
            <h2>{{ trans('main.record_payment') }}</h2>
            <div class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label class="form-label" for="amount">{{ trans('main.amount') }}</label>
                    <input type="number" id="amount" name="amount" class="form-control" value="{{ old('amount', $invoice->payment_method === 'cash' ? number_format($remaining, 2, '.', '') : '') }}" min="0.01" max="{{ number_format($remaining, 2, '.', '') }}" step="0.01" dir="ltr" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label" for="paid_at">{{ trans('main.payment_date') }}</label>
                    <input type="date" id="paid_at" name="paid_at" class="form-control" value="{{ old('paid_at', now()->format('Y-m-d')) }}" max="{{ now()->format('Y-m-d') }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label" for="note">{{ trans('main.notes') }}</label>
                    <input type="text" id="note" name="note" class="form-control" value="{{ old('note') }}" maxlength="255" dir="auto">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">{{ trans('main.save') }}</button>
                </div>
            </div>
        </form>
    @endallowed
@endif

<div class="vv-card">
    <h2>{{ trans('main.payment_history') }}</h2>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr><th>{{ trans('main.payment_date') }}</th><th>{{ trans('main.amount') }}</th><th>{{ trans('main.notes') }}</th><th>{{ trans('main.recorded_by') }}</th><th></th></tr>
            </thead>
            <tbody>
                @forelse($invoice->payments as $payment)
                    <tr>
                        <td>{{ $payment->paid_at->format('Y-m-d') }}</td>
                        <td class="vv-money--paid">{{ number_format((float) $payment->amount, 2) }}</td>
                        <td dir="auto">{{ $payment->note ?: '-' }}</td>
                        <td>{{ $payment->recorded_by }}</td>
                        <td class="text-end">
                            @allowed('admin.invoice.payment_destroy')
                                <form action="{{ route('admin.invoice.payment_destroy', [$invoice->id, $payment->id]) }}" method="POST" data-confirm="{{ trans('main.confirm_delete') }} {{ number_format((float) $payment->amount, 2) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="vv-icon-btn vv-icon-btn--danger" title="{{ trans('main.delete') }}" aria-label="{{ trans('main.delete') }}"><i class="fa fa-trash"></i></button>
                                </form>
                            @endallowed
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="vv-empty">{{ trans('main.no_payments') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
