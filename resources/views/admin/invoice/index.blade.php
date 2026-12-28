@extends('admin.layout')

@section('content')
    <div class="vv-head">
        <div>
            <h1>{{ trans('main.supplier_invoices') }}</h1>
            <p>{{ trans('main.supplier_invoices_desc') }}</p>
        </div>
        @if($ready)
            <div class="vv-actions">
                @allowed('admin.invoice.create')
                    <a href="{{ route('admin.invoice.create') }}" class="btn btn-primary"><i class="fa fa-plus"></i> {{ trans('main.new_invoice') }}</a>
                @endallowed
            </div>
        @endif
    </div>

    @if(!$ready)
        @include('admin.partials.team-update-needed', ['text' => 'accounts_update_needed'])
    @else
        @include('admin.partials.money-cards')

        <form action="{{ route('admin.invoice.index') }}" method="GET" class="vv-card vv-filter">
            <div class="vv-filter__dates">
                <label>{{ trans('main.supplier') }}
                    <select name="supplier" class="form-select">
                        <option value="">{{ trans('main.all') }}</option>
                        @foreach($suppliers as $supplier)
                            <option value="{{ $supplier->id }}" {{ request('supplier') == $supplier->id ? 'selected' : '' }}>{{ $supplier->name }}</option>
                        @endforeach
                    </select>
                </label>
                <label>{{ trans('main.status') }}
                    <select name="status" class="form-select">
                        <option value="">{{ trans('main.all') }}</option>
                        @foreach(array_keys(App\Models\SupplierInvoice::STATUSES) as $option)
                            <option value="{{ $option }}" {{ $status === $option ? 'selected' : '' }}>{{ trans('main.invoice_' . $option) }}</option>
                        @endforeach
                        <option value="overdue" {{ $status === 'overdue' ? 'selected' : '' }}>{{ trans('main.overdue') }}</option>
                    </select>
                </label>
                <button type="submit" class="btn btn-primary"><i class="fa fa-filter"></i> {{ trans('main.filter') }}</button>
            </div>
        </form>

        <div class="vv-card">
            <div class="table-responsive">
                <table id="file-datatable" class="table text-nowrap w-100">
                    <thead>
                        <tr>
                            <th>{{ trans('main.invoice') }}</th>
                            <th>{{ trans('main.supplier') }}</th>
                            <th>{{ trans('main.status') }}</th>
                            <th>{{ trans('main.total') }}</th>
                            <th>{{ trans('main.paid_amount') }}</th>
                            <th>{{ trans('main.remaining_amount') }}</th>
                            <th>{{ trans('main.created_date') }}</th>
                            <th>{{ trans('main.due_date') }}</th>
                            <th>{{ trans('main.action') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($invoices as $invoice)
                            <tr class="vv-invoice vv-invoice--{{ $invoice->isOverdue() ? 'overdue' : $invoice->status() }}">
                                <td><a href="{{ route('admin.invoice.show', $invoice->id) }}" class="fw-bold" dir="ltr">{{ $invoice->number() }}</a></td>
                                <td>{{ $invoice->supplier->name ?? '-' }}</td>
                                <td>@include('admin.partials.invoice-status')</td>
                                <td>{{ number_format((float) $invoice->total, 2) }}</td>
                                <td class="vv-money--paid">{{ number_format($invoice->paidAmount(), 2) }}</td>
                                <td class="{{ $invoice->remaining() > 0 ? 'vv-money--due' : '' }}">{{ number_format($invoice->remaining(), 2) }}</td>
                                <td>{{ $invoice->created_at->format('Y-m-d') }}</td>
                                <td class="{{ $invoice->isOverdue() ? 'vv-money--late' : '' }}">{{ $invoice->due_date->format('Y-m-d') }}</td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <a href="{{ route('admin.invoice.show', $invoice->id) }}" class="vv-icon-btn" title="{{ trans('main.view_details') }}" aria-label="{{ trans('main.view_details') }}"><i class="fa fa-eye"></i></a>
                                        <a href="{{ route('admin.invoice.print', $invoice->id) }}" target="_blank" class="vv-icon-btn" title="{{ trans('main.print_pdf') }}" aria-label="{{ trans('main.print_pdf') }}"><i class="fa fa-print"></i></a>
                                        @php($open = !$invoice->cancelled_at && $invoice->payments->isEmpty())
                                        @include('admin.partials.row-actions', ['resource' => 'invoice', 'editRoute' => 'admin.invoice.edit', 'edit' => $open ? route('admin.invoice.edit', $invoice->id) : null, 'delete' => $invoice->payments->isEmpty() ? route('admin.invoice.destroy', $invoice->id) : null, 'name' => $invoice->number()])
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
