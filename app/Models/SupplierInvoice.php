<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

/** What the store owes a supplier. Paid and remaining are always worked out from the payments. */
class SupplierInvoice extends Model
{
    protected $guarded = [];
    protected $casts = ['due_date' => 'date', 'cancelled_at' => 'datetime'];

    const METHODS = ['cash', 'credit', 'installment'];

    // status => badge colour
    const STATUSES = [
        'paid' => 'active-status',
        'partial' => 'warning-status',
        'unpaid' => 'info-status',
        'cancelled' => 'neutral-status',
    ];

    public static function ready()
    {
        return Schema::hasTable('supplier_invoices') && Schema::hasTable('supplier_invoice_items')
            && Schema::hasTable('supplier_payments');
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function items()
    {
        return $this->hasMany(SupplierInvoiceItem::class);
    }

    public function payments()
    {
        return $this->hasMany(SupplierPayment::class)->orderBy('paid_at')->orderBy('id');
    }

    public function number()
    {
        return 'INV-' . str_pad($this->id, 5, '0', STR_PAD_LEFT);
    }

    public function paidAmount()
    {
        return round((float) $this->payments->sum('amount'), 2);
    }

    public function remaining()
    {
        return $this->cancelled_at ? 0.0 : max(0, round((float) $this->total - $this->paidAmount(), 2));
    }

    public function status()
    {
        if ($this->cancelled_at) {
            return 'cancelled';
        }
        if ($this->remaining() <= 0) {
            return 'paid';
        }

        return $this->paidAmount() > 0 ? 'partial' : 'unpaid';
    }

    public function isOverdue()
    {
        return $this->remaining() > 0 && $this->due_date->lt(now()->startOfDay());
    }
}
