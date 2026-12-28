@extends('admin.layout')

@section('content')
@php
    $rows = old('items', $invoice ? $invoice->items->map(function ($i) {
        return ['product_id' => $i->product_id, 'price' => $i->price, 'quantity' => $i->quantity];
    })->all() : []);
@endphp
<div class="vv-head">
    <div>
        <a href="{{ route('admin.invoice.index') }}" class="vv-back"><i class="fa fa-arrow-left"></i> {{ trans('main.supplier_invoices') }}</a>
        <h1>{{ $invoice ? $invoice->number() : trans('main.new_invoice') }}</h1>
    </div>
</div>

<form action="{{ $invoice ? route('admin.invoice.update', $invoice->id) : route('admin.invoice.store') }}" method="POST" id="invoice-form">
    @csrf
    @if($invoice)
        @method('PUT')
    @endif

    <div class="vv-card">
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label" for="supplier_id">{{ trans('main.supplier') }}</label>
                <select id="supplier_id" name="supplier_id" class="form-select" required>
                    <option value="">—</option>
                    @foreach($suppliers as $supplier)
                        <option value="{{ $supplier->id }}" {{ old('supplier_id', $invoice->supplier_id ?? '') == $supplier->id ? 'selected' : '' }}>{{ $supplier->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label" for="payment_method">{{ trans('main.payment_method') }}</label>
                <select id="payment_method" name="payment_method" class="form-select" required>
                    @foreach(App\Models\SupplierInvoice::METHODS as $method)
                        <option value="{{ $method }}" {{ old('payment_method', $invoice->payment_method ?? '') === $method ? 'selected' : '' }}>{{ trans('main.method_' . $method) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label" for="due_date">{{ trans('main.due_date') }}</label>
                <input type="date" id="due_date" name="due_date" class="form-control" value="{{ old('due_date', $invoice ? $invoice->due_date->format('Y-m-d') : '') }}" required>
            </div>
        </div>
    </div>

    <div class="vv-card">
        <h2>{{ trans('main.products') }}</h2>
        <p class="text-muted" id="no-products"></p>
        <div class="table-responsive">
            <table class="table vv-lines">
                <thead>
                    <tr>
                        <th>{{ trans('main.product') }}</th>
                        <th>{{ trans('main.unit_price') }}</th>
                        <th>{{ trans('main.quantity') }}</th>
                        <th>{{ trans('main.line_total') }}</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody id="lines"></tbody>
                <tfoot>
                    <tr><th colspan="3" class="text-end">{{ trans('main.total') }}</th><th><span id="total" dir="ltr">0.00</span> {{ trans('main.le') }}</th><th></th></tr>
                </tfoot>
            </table>
        </div>
        <button type="button" class="btn btn-light" id="add-line" disabled><i class="fa fa-plus"></i> {{ trans('main.add_product_line') }}</button>
    </div>

    <div class="vv-card">
        <div class="row g-3">
            @unless($invoice)
                <div class="col-md-4">
                    <label class="form-label" for="paid_now">{{ trans('main.paid_now') }}</label>
                    <input type="number" id="paid_now" name="paid_now" class="form-control" value="{{ old('paid_now') }}" min="0" step="0.01" dir="ltr">
                    <small class="text-muted">{{ trans('main.paid_now_hint') }}</small>
                </div>
            @endunless
            <div class="{{ $invoice ? 'col-12' : 'col-md-8' }}">
                <label class="form-label" for="notes">{{ trans('main.notes') }}</label>
                <textarea id="notes" name="notes" class="form-control" rows="2" maxlength="2000" dir="auto">{{ old('notes', $invoice->notes ?? '') }}</textarea>
            </div>
        </div>
        <div class="vv-actions justify-content-end mt-3">
            <button type="submit" class="btn btn-primary px-5">{{ trans('main.save') }}</button>
        </div>
    </div>
</form>

<template id="line-template">
    <tr>
        <td><select class="form-select" data-field="product_id" required></select></td>
        <td><input type="number" class="form-control" data-field="price" min="0" step="0.01" dir="ltr" required></td>
        <td><input type="number" class="form-control" data-field="quantity" min="1" step="1" value="1" dir="ltr" required></td>
        <td dir="ltr" data-line-total>0.00</td>
        <td><button type="button" class="vv-icon-btn vv-icon-btn--danger" data-remove aria-label="{{ trans('main.delete') }}"><i class="fa fa-trash"></i></button></td>
    </tr>
</template>
@endsection

@push('scripts')
<script>
(function () {
    // Each supplier's own products; the server checks them again and works out the totals
    var products = @json($products);
    var saved = @json(array_values($rows));
    var noProducts = @json(trans('main.supplier_has_no_products'));
    var supplier = document.getElementById('supplier_id');
    var lines = document.getElementById('lines');
    var add = document.getElementById('add-line');
    var index = 0;

    function money(value) {
        return value.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }

    function calculate() {
        var total = 0;
        lines.querySelectorAll('tr').forEach(function (row) {
            var line = Math.round(row.querySelector('[data-field="price"]').value * row.querySelector('[data-field="quantity"]').value * 100) / 100;
            row.querySelector('[data-line-total]').textContent = money(line);
            total += line;
        });
        document.getElementById('total').textContent = money(total);
    }

    function addLine(values) {
        var list = products[supplier.value] || [];
        if (!list.length) return;

        var row = document.getElementById('line-template').content.firstElementChild.cloneNode(true);
        row.querySelectorAll('[data-field]').forEach(function (field) {
            field.name = 'items[' + index + '][' + field.dataset.field + ']';
        });
        index++;

        var select = row.querySelector('select');
        select.add(new Option('—', ''));
        list.forEach(function (product) {
            select.add(new Option(product.name, product.id));
        });
        select.addEventListener('change', function () {
            var product = list.find(function (item) { return String(item.id) === select.value; });
            if (product) row.querySelector('[data-field="price"]').value = product.price;
            calculate();
        });

        if (values) {
            select.value = values.product_id;
            row.querySelector('[data-field="price"]').value = values.price;
            row.querySelector('[data-field="quantity"]').value = values.quantity;
        }
        lines.appendChild(row);
        calculate();
    }

    function reset(values) {
        lines.textContent = '';
        var has = !!(products[supplier.value] || []).length;
        add.disabled = !has;
        document.getElementById('no-products').textContent = supplier.value && !has ? noProducts : '';
        if (has) (values && values.length ? values : [null]).forEach(addLine);
        calculate();
    }

    supplier.addEventListener('change', function () { reset(); });
    add.addEventListener('click', function () { addLine(); });
    lines.addEventListener('input', calculate);
    lines.addEventListener('click', function (event) {
        var button = event.target.closest('[data-remove]');
        if (button && lines.children.length > 1) {
            button.closest('tr').remove();
            calculate();
        }
    });
    reset(saved);
})();
</script>
@endpush
