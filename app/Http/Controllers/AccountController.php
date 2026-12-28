<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use App\Models\SupplierInvoice;
use App\Models\UserPurchase;

/** All accounts: what each supplier is owed, beside what the store has sold. Read only. */
class AccountController extends Controller
{
    public function index()
    {
        $ready = SupplierInvoice::ready();
        $invoices = $ready
            ? SupplierInvoice::with('payments')->whereNull('cancelled_at')->get()->groupBy('supplier_id')
            : collect();

        $accounts = Supplier::orderBy('name')->get(['id', 'name', 'phone'])->map(function ($supplier) use ($invoices) {
            $set = $invoices->get($supplier->id, collect());

            return (object) [
                'supplier' => $supplier,
                'count' => $set->count(),
                'total' => $set->sum('total'),
                'paid' => $set->sum(function ($i) { return $i->paidAmount(); }),
                'remaining' => $set->sum(function ($i) { return $i->remaining(); }),
                'overdue' => $set->filter->isOverdue()->sum(function ($i) { return $i->remaining(); }),
                'last_payment' => $set->flatMap->payments->max('paid_at'),
            ];
        })->sortByDesc('remaining')->values();

        // Sales as saved on the orders, after coupons
        $sales = UserPurchase::get(['total', 'total_after_coupon'])->sum(function ($o) {
            return (float) $o->total_after_coupon > 0 ? (float) $o->total_after_coupon : (float) $o->total;
        });

        $totals = [
            'rp_total_sales' => $sales,
            'total_invoiced' => $accounts->sum('total'),
            'paid_amount' => $accounts->sum('paid'),
            'remaining_amount' => $accounts->sum('remaining'),
            'overdue_amount' => $accounts->sum('overdue'),
        ];

        return view('admin.accounts.index', compact('accounts', 'totals', 'ready'));
    }

    // Every invoice and payment of one supplier, ready to print
    public function statement($id)
    {
        abort_unless(SupplierInvoice::ready(), 404);
        $supplier = Supplier::findOrFail($id);
        $invoices = SupplierInvoice::with('supplier', 'items', 'payments')->where('supplier_id', $supplier->id)->orderBy('id')->get();

        return view('admin.invoice.print', ['invoices' => $invoices, 'title' => trans('main.statement') . ' - ' . $supplier->name]);
    }
}
