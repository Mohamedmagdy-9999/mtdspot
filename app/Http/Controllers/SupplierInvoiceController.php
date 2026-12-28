<?php

namespace App\Http\Controllers;

use App\Models\Log;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\SupplierInvoice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

/** Supplier invoices and the payments made against them. Totals are always calculated here. */
class SupplierInvoiceController extends Controller
{
    public function index(Request $request)
    {
        $ready = SupplierInvoice::ready();
        $all = $ready
            ? SupplierInvoice::with('supplier:id,name', 'payments')
                ->when($request->filled('supplier'), function ($q) use ($request) { $q->where('supplier_id', (int) $request->supplier); })
                ->latest('id')->get()
            : collect();

        $status = $request->input('status');
        $invoices = $all->filter(function ($invoice) use ($status) {
            if (!$status) {
                return true;
            }

            return $status === 'overdue' ? $invoice->isOverdue() : $invoice->status() === $status;
        });

        $active = $all->whereNull('cancelled_at');
        $totals = [
            'total_invoiced' => $active->sum('total'),
            'paid_amount' => $active->sum(function ($i) { return $i->paidAmount(); }),
            'remaining_amount' => $active->sum(function ($i) { return $i->remaining(); }),
            'overdue_amount' => $active->filter->isOverdue()->sum(function ($i) { return $i->remaining(); }),
        ];
        $suppliers = Supplier::orderBy('name')->get(['id', 'name']);

        return view('admin.invoice.index', compact('invoices', 'totals', 'suppliers', 'status', 'ready'));
    }

    public function create()
    {
        abort_unless(SupplierInvoice::ready(), 404);

        return view('admin.invoice.form', $this->formData() + ['invoice' => null]);
    }

    public function store(Request $request)
    {
        abort_unless(SupplierInvoice::ready(), 404);
        $data = $this->data($request);

        $invoice = DB::transaction(function () use ($data, $request) {
            $invoice = SupplierInvoice::create($data['invoice'] + ['created_by' => $this->adminName()]);
            $invoice->items()->createMany($data['items']);

            if ($data['paid_now'] > 0) {
                $invoice->payments()->create(['amount' => $data['paid_now'], 'paid_at' => now()->toDateString(), 'recorded_by' => $this->adminName()]);
            }

            return $invoice;
        });

        $this->log('اضافة فاتورة مورد ' . $invoice->number() . ' بقيمة ' . $invoice->total);

        return redirect()->route('admin.invoice.show', $invoice->id)->with('message', trans('main.inserted_successfully'));
    }

    public function show($id)
    {
        return view('admin.invoice.show', ['invoice' => $this->find($id)]);
    }

    public function printInvoice($id)
    {
        return view('admin.invoice.print', ['invoices' => collect([$this->find($id)]), 'title' => null]);
    }

    public function edit($id)
    {
        $invoice = $this->find($id);

        if (!$this->editable($invoice)) {
            return redirect()->route('admin.invoice.show', $invoice->id)->with('error', trans('main.invoice_locked'));
        }

        return view('admin.invoice.form', $this->formData() + compact('invoice'));
    }

    public function update(Request $request, $id)
    {
        $invoice = $this->find($id);

        if (!$this->editable($invoice)) {
            return redirect()->route('admin.invoice.show', $invoice->id)->with('error', trans('main.invoice_locked'));
        }

        $data = $this->data($request);

        DB::transaction(function () use ($invoice, $data) {
            $invoice->update($data['invoice']);
            $invoice->items()->delete();
            $invoice->items()->createMany($data['items']);
        });

        $this->log('تعديل فاتورة مورد ' . $invoice->number());

        return redirect()->route('admin.invoice.show', $invoice->id)->with('message', trans('main.updated_successfully'));
    }

    public function destroy($id)
    {
        $invoice = $this->find($id);

        // Money already paid must stay on record
        if ($invoice->payments->isNotEmpty()) {
            return back()->with('error', trans('main.invoice_locked'));
        }

        $invoice->items()->delete();
        $invoice->delete();
        $this->log('حذف فاتورة مورد ' . $invoice->number());

        return redirect()->route('admin.invoice.index')->with('message', trans('main.deleted_successfully'));
    }

    public function cancel($id)
    {
        $invoice = $this->find($id);

        if (!$this->editable($invoice)) {
            return back()->with('error', trans('main.invoice_locked'));
        }

        $invoice->update(['cancelled_at' => now()]);
        $this->log('الغاء فاتورة مورد ' . $invoice->number());

        return back()->with('message', trans('main.updated_successfully'));
    }

    public function pay(Request $request, $id)
    {
        abort_unless(SupplierInvoice::ready(), 404);
        $request->validate([
            'amount' => 'required|numeric|min:0.01',
            'paid_at' => 'required|date|before_or_equal:today',
            'note' => 'nullable|string|max:255',
        ]);

        $invoice = DB::transaction(function () use ($request, $id) {
            // Locked so two payments at once cannot pay more than is owed
            $invoice = SupplierInvoice::lockForUpdate()->findOrFail($id);
            $amount = round((float) $request->amount, 2);

            if ($invoice->cancelled_at || $amount > $invoice->remaining()) {
                throw ValidationException::withMessages(['amount' => trans('main.payment_too_high')]);
            }

            $invoice->payments()->create([
                'amount' => $amount,
                'paid_at' => $request->paid_at,
                'note' => $request->note,
                'recorded_by' => $this->adminName(),
            ]);

            return $invoice;
        });

        $this->log('دفعة ' . round((float) $request->amount, 2) . ' لفاتورة مورد ' . $invoice->number());

        return back()->with('message', trans('main.inserted_successfully'));
    }

    public function destroyPayment($id, $payment)
    {
        $invoice = $this->find($id);
        $record = $invoice->payments()->findOrFail($payment);
        $record->delete();
        $this->log('حذف دفعة ' . $record->amount . ' من فاتورة مورد ' . $invoice->number());

        return back()->with('message', trans('main.deleted_successfully'));
    }

    private function find($id)
    {
        abort_unless(SupplierInvoice::ready(), 404);

        return SupplierInvoice::with('supplier', 'items', 'payments')->findOrFail($id);
    }

    // Only an invoice with no money against it can still change
    private function editable(SupplierInvoice $invoice)
    {
        return !$invoice->cancelled_at && $invoice->payments->isEmpty();
    }

    private function formData()
    {
        $products = Product::get(['id', 'supplier_id', 'name_ar', 'name_en', 'supplier_price'])
            ->groupBy('supplier_id')
            ->map(function ($set) {
                return $set->map(function ($p) {
                    return ['id' => $p->id, 'name' => $this->productName($p), 'price' => (float) $p->supplier_price];
                })->values();
            });

        return ['suppliers' => Supplier::orderBy('name')->get(['id', 'name']), 'products' => $products];
    }

    private function productName($product)
    {
        return app()->isLocale('ar') ? ($product->name_ar ?: $product->name_en) : ($product->name_en ?: $product->name_ar);
    }

    private function data(Request $request)
    {
        $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'payment_method' => ['required', Rule::in(SupplierInvoice::METHODS)],
            'due_date' => 'required|date',
            'notes' => 'nullable|string|max:2000',
            'paid_now' => 'nullable|numeric|min:0',
            'items' => 'required|array|min:1|max:200',
            // Only this supplier's own products
            'items.*.product_id' => ['required', Rule::exists('products', 'id')->where('supplier_id', $request->supplier_id)],
            'items.*.price' => 'required|numeric|min:0|max:9999999',
            'items.*.quantity' => 'required|integer|min:1|max:1000000',
        ]);

        $names = Product::whereIn('id', collect($request->items)->pluck('product_id'))->get(['id', 'name_ar', 'name_en'])->keyBy('id');

        $items = collect($request->items)->values()->map(function ($item) use ($names) {
            $price = round((float) $item['price'], 2);

            return [
                'product_id' => (int) $item['product_id'],
                'product_name' => \Illuminate\Support\Str::limit($this->productName($names[$item['product_id']]), 490),
                'price' => $price,
                'quantity' => (int) $item['quantity'],
                'line_total' => round($price * (int) $item['quantity'], 2),
            ];
        })->all();

        $total = round(array_sum(array_column($items, 'line_total')), 2);
        $paidNow = round((float) $request->paid_now, 2);

        if ($total <= 0 || $paidNow > $total) {
            throw ValidationException::withMessages(['items' => trans($total <= 0 ? 'main.invoice_zero' : 'main.payment_too_high')]);
        }

        return [
            'invoice' => [
                'supplier_id' => (int) $request->supplier_id,
                'payment_method' => $request->payment_method,
                'due_date' => $request->due_date,
                'notes' => $request->notes,
                'total' => $total,
            ],
            'items' => $items,
            'paid_now' => $paidNow,
        ];
    }

    private function adminName()
    {
        return auth()->guard('admin')->user()->name;
    }

    private function log($details)
    {
        $log = new Log();
        $log->username = $this->adminName();
        $log->details = $details;
        $log->save();
    }
}
