<span class="status-badge {{ App\Models\SupplierInvoice::STATUSES[$invoice->status()] }}">{{ trans('main.invoice_' . $invoice->status()) }}</span>
@if($invoice->isOverdue())
    <span class="status-badge inactive-status">{{ trans('main.overdue') }}</span>
@endif
