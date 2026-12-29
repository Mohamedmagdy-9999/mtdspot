<?php

namespace App\Http\Controllers;

use App\Models\UserPurchase;
use Illuminate\Http\Request;
use App\Models\UserPurchaseDetail;
use App\Models\Log;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
class UserPurchaseController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $orders = UserPurchase::latest()->get();
        return view('admin.order.index',compact('orders'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\UserPurchase  $userPurchase
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $order = UserPurchase::with('user', 'coupon', 'address.city', 'address.governorate', 'details.product', 'details.category', 'details.supplier', 'details.slider')->findOrFail($id);
        $canReturn = UserPurchaseDetail::canReturn();
        $customerItems = $order->user ? $this->customerItems($order->user_id, $canReturn) : null;

        return view('admin.order.show', compact('order', 'canReturn', 'customerItems'));
    }

    // Pieces ordered, received and sent back by one customer, over all orders that were not cancelled
    private function customerItems($userId, $canReturn)
    {
        $orders = UserPurchase::where('user_id', $userId)
            ->where(function ($query) {
                $query->whereNull('order_status')->orWhere('order_status', '!=', 'cancelled');
            })
            ->pluck('id');
        $lines = UserPurchaseDetail::whereIn('user_purchase_id', $orders);

        return [
            'orders' => $orders->count(),
            'ordered' => (int) (clone $lines)->sum('quantity'),
            'received' => (int) (clone $lines)->where('transefer', 'delivered')->sum('quantity'),
            'returned' => $canReturn ? (int) (clone $lines)->sum('returned_quantity') : 0,
        ];
    }

    // Save how many pieces of each delivered line came back. Order totals and stock are not changed.
    public function updateReturns(Request $request, $id)
    {
        if (!UserPurchaseDetail::canReturn()) {
            return back()->with('error', trans('main.returns_update_needed'));
        }

        $request->validate([
            'returns' => 'required|array',
            'returns.*' => 'required|integer|min:0',
        ]);

        $order = UserPurchase::findOrFail($id);

        DB::transaction(function () use ($request, $order) {
            foreach ($order->details()->where('transefer', 'delivered')->get() as $detail) {
                if (isset($request->returns[$detail->id])) {
                    // Never more than was bought
                    $detail->update(['returned_quantity' => min((int) $request->returns[$detail->id], (int) $detail->quantity)]);
                }
            }
            $this->log('تسجيل مرتجعات الطلب ' . $order->id);
        });

        return back()->with('message', trans('main.updated_successfully'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\UserPurchase  $userPurchase
     * @return \Illuminate\Http\Response
     */
    public function edit(UserPurchase $userPurchase)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\UserPurchase  $userPurchase
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, UserPurchase $userPurchase)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\UserPurchase  $userPurchase
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $order = UserPurchase::findOrFail($id);

        // Started orders are kept as a record
        if ($order->order_status !== 'pending') {
            return back()->with('error', trans('main.only_pending_editable'));
        }

        DB::transaction(function () use ($order) {
            if ($order->stock_taken) {
                foreach ($order->details as $detail) {
                    Product::returnStock($detail->product_id, $detail->quantity);
                }
            }
            $order->details()->delete();
            $order->delete();
            $this->log('حذف الطلب ' . $order->id);
        });

        return redirect()->route('admin.order.index')->with('message', trans('main.deleted_successfully'));
    }

    // Remove one line from a pending order. The last line stays: delete the whole order instead.
    public function removeItem($id, $item)
    {
        $order = UserPurchase::findOrFail($id);

        if ($order->order_status !== 'pending' || $order->details()->count() < 2) {
            return back()->with('error', trans('main.only_pending_editable'));
        }

        DB::transaction(function () use ($order, $item) {
            $detail = $order->details()->findOrFail($item);
            if ($order->stock_taken) {
                Product::returnStock($detail->product_id, $detail->quantity);
            }
            $detail->delete();
            $this->updateTotals($order);
            $this->log('حذف منتج من الطلب ' . $order->id);
        });

        return back()->with('message', trans('main.deleted_successfully'));
    }

    private function updateTotals(UserPurchase $order)
    {
        $total = $order->details()->get()->sum(function ($detail) {
            return (float) $detail->quantity * (float) $detail->price;
        });

        // Keep the same coupon discount rate on the new total
        if ($order->total_after_coupon !== null && (float) $order->total > 0) {
            $order->total_after_coupon = round($total * (float) $order->total_after_coupon / (float) $order->total, 2);
        }

        $order->total = $total;
        $order->save();
    }

    private function log($details)
    {
        $log = new Log();
        $log->username = auth()->guard('admin')->user()->name;
        $log->details = $details;
        $log->save();
    }

    public function start_order(Request $request, $id)
    {
        $order = UserPurchase::findOrFail($id);

        $order->update([
            'order_status' => 'processing',
        ]);

        foreach ($order->details as $detail) {
            $detail->update([
                'transefer' => 'created'
            ]);
        }

        return back()->with('message', 'تم البدأ بنجاح');
    }
  

    public function updateQuantity(Request $request, $id)
    {
        $request->validate([
            'quantities' => 'required|array',
            'quantities.*' => 'required|integer|min:1',
        ]);

        DB::beginTransaction();

        try {

            $order = UserPurchase::with('details')->lockForUpdate()->findOrFail($id);

            // Only pending orders can be edited
            if ($order->order_status !== 'pending') {
                DB::rollBack();

                return redirect()
                    ->back()
                    ->with('error', trans('main.only_pending_editable'));
            }

            $total = 0;

            foreach ($order->details as $detail) {

                if (!isset($request->quantities[$detail->id])) {
                    continue;
                }

                $quantity = (int) $request->quantities[$detail->id];

                // An edited order takes the extra pieces from stock, or gives the spare ones back
                $change = $quantity - (int) $detail->quantity;
                if ($order->stock_taken && $change > 0 && Product::takeStock([$detail->product_id => $change])) {
                    DB::rollBack();

                    return redirect()->back()->with('error', trans('main.not_enough_stock'));
                }
                if ($order->stock_taken && $change < 0) {
                    Product::returnStock($detail->product_id, -$change);
                }

                $detail->quantity = $quantity;
                $detail->save();

                $total += $quantity * (float) $detail->price;
            }

            // Keep the same coupon discount rate on the new total
            if ($order->total_after_coupon !== null && (float) $order->total > 0) {
                $order->total_after_coupon = round($total * (float) $order->total_after_coupon / (float) $order->total, 2);
            }

            // Update order total
            $order->total = $total;
            $order->save();

            $log = new Log();
            $log->username = auth()->guard('admin')->user()->name;
            $log->details = 'تعديل كميات الطلب ' . $order->id;
            $log->save();

            DB::commit();

            return redirect()
                ->back()
                ->with('message', trans('main.updated_successfully'));

        } catch (\Throwable $e) {

            DB::rollBack();

            report($e);

            return redirect()
                ->back()
                ->with('error', trans('main.something_wrong'));
        }
    }

}
