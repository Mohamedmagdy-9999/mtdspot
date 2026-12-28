{{-- Printable invoices with their payment records. $title is set for a supplier statement. --}}
@php
    $rtl = app()->isLocale('ar');
    $heading = $title ?: trans('main.invoice') . ' ' . $invoices->first()->number();
    $money = function ($value) { return number_format((float) $value, 2); };
@endphp
<!doctype html>
<html lang="{{ app()->getLocale() }}" dir="{{ $rtl ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $heading }}</title>
    <style>
        body { margin: 0; padding: 20px; background: #f3f0f1; color: #222; font: 13px/1.6 Tahoma, Arial, sans-serif; }
        .bar { display: flex; justify-content: center; gap: 10px; margin-bottom: 16px; }
        .bar button { padding: 9px 20px; border: 0; border-radius: 8px; background: #e1095c; color: #fff; font: inherit; font-weight: bold; cursor: pointer; }
        .sheet { max-width: 760px; margin: 0 auto; padding: 32px; background: #fff; }
        header { display: flex; justify-content: space-between; gap: 16px; padding-bottom: 14px; border-bottom: 3px solid #3b0d24; }
        header b { font-size: 20px; color: #3b0d24; }
        h2 { margin: 24px 0 8px; font-size: 16px; color: #3b0d24; }
        h3 { margin: 16px 0 6px; font-size: 13px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 6px 8px; border: 1px solid #ddd; text-align: start; }
        th { background: #fff3f6; }
        tr, h2, h3 { break-inside: avoid; page-break-inside: avoid; }
        h2, h3 { break-after: avoid; }
        .facts { display: flex; flex-wrap: wrap; gap: 6px 24px; margin-bottom: 8px; }
        .totals { margin-top: 8px; margin-inline-start: auto; width: 280px; }
        @media print {
            body { padding: 0; background: #fff; }
            .bar { display: none; }
            .sheet { max-width: none; padding: 0; }
            th { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        }
    </style>
</head>
<body>
    <div class="bar">
        <button type="button" onclick="window.print()">{{ trans('main.print') }}</button>
        <button type="button" id="pdf">{{ trans('main.export_pdf') }}</button>
    </div>
    <div class="sheet" id="sheet">
        <header>
            <div><b>Vibe Vamp</b><br>{{ $heading }}</div>
            <div>{{ now()->format('Y-m-d') }}</div>
        </header>

        @forelse($invoices as $invoice)
            <h2><bdi>{{ $invoice->number() }}</bdi> · {{ $invoice->supplier->name ?? '-' }}</h2>
            <div class="facts">
                <span>{{ trans('main.status') }}: <b>{{ trans('main.invoice_' . $invoice->status()) }}</b></span>
                <span>{{ trans('main.payment_method') }}: {{ trans('main.method_' . $invoice->payment_method) }}</span>
                <span>{{ trans('main.created_date') }}: {{ $invoice->created_at->format('Y-m-d') }}</span>
                <span>{{ trans('main.due_date') }}: {{ $invoice->due_date->format('Y-m-d') }}</span>
            </div>
            <table>
                <tr><th>{{ trans('main.product') }}</th><th>{{ trans('main.unit_price') }}</th><th>{{ trans('main.quantity') }}</th><th>{{ trans('main.line_total') }}</th></tr>
                @foreach($invoice->items as $item)
                    <tr><td dir="auto">{{ $item->product_name }}</td><td>{{ $money($item->price) }}</td><td>{{ $item->quantity }}</td><td>{{ $money($item->line_total) }}</td></tr>
                @endforeach
            </table>
            <table class="totals">
                <tr><th>{{ trans('main.total') }}</th><td>{{ $money($invoice->total) }} {{ trans('main.le') }}</td></tr>
                <tr><th>{{ trans('main.paid_amount') }}</th><td>{{ $money($invoice->paidAmount()) }} {{ trans('main.le') }}</td></tr>
                <tr><th>{{ trans('main.remaining_amount') }}</th><td><b>{{ $money($invoice->remaining()) }} {{ trans('main.le') }}</b></td></tr>
            </table>
            @if($invoice->notes)
                <p dir="auto">{{ trans('main.notes') }}: {{ $invoice->notes }}</p>
            @endif
            <h3>{{ trans('main.payment_history') }}</h3>
            @if($invoice->payments->count())
                <table>
                    <tr><th>{{ trans('main.payment_date') }}</th><th>{{ trans('main.amount') }}</th><th>{{ trans('main.notes') }}</th><th>{{ trans('main.recorded_by') }}</th></tr>
                    @foreach($invoice->payments as $payment)
                        <tr><td>{{ $payment->paid_at->format('Y-m-d') }}</td><td>{{ $money($payment->amount) }}</td><td dir="auto">{{ $payment->note ?: '-' }}</td><td>{{ $payment->recorded_by }}</td></tr>
                    @endforeach
                </table>
            @else
                <p>{{ trans('main.no_payments') }}</p>
            @endif
        @empty
            <p>{{ trans('main.no_invoices') }}</p>
        @endforelse

        @if($title && $invoices->count())
            <h2>{{ trans('main.statement') }}</h2>
            <table class="totals">
                <tr><th>{{ trans('main.total_invoiced') }}</th><td>{{ $money($invoices->whereNull('cancelled_at')->sum('total')) }}</td></tr>
                <tr><th>{{ trans('main.paid_amount') }}</th><td>{{ $money($invoices->sum(function ($i) { return $i->paidAmount(); })) }}</td></tr>
                <tr><th>{{ trans('main.remaining_amount') }}</th><td><b>{{ $money($invoices->sum(function ($i) { return $i->remaining(); })) }}</b></td></tr>
            </table>
        @endif
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    <script>
        document.getElementById('pdf').addEventListener('click', function () {
            // Without the library (offline) the print window can still save a PDF
            if (!window.html2pdf) return window.print();
            html2pdf().set({
                filename: @json(\Illuminate\Support\Str::slug($title ? 'statement-' . now()->format('Y-m-d') : $invoices->first()->number()) . '.pdf'),
                margin: 8,
                image: { type: 'jpeg', quality: 0.95 },
                html2canvas: { scale: 2 },
                jsPDF: { unit: 'mm', format: 'a4' },
                pagebreak: { mode: ['css', 'legacy'] }
            }).from(document.getElementById('sheet')).save();
        });
    </script>
</body>
</html>
