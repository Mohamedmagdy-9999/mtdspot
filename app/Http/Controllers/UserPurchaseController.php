<?php

namespace App\Http\Controllers;

use App\Models\UserPurchase;
use Illuminate\Http\Request;
use App\Models\UserPurchaseDetail;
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
        $order = UserPurchase::findOrFail($id);
        return view('admin.order.show',compact('order'));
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
    public function destroy(UserPurchase $userPurchase)
    {
        //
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
    use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

    public function updateQuantity(Request $request, $id)
    {
        $request->validate([
            'quantities' => 'required|array',
            'quantities.*' => 'required|integer|min:1',
        ]);

        DB::beginTransaction();

        try {

            $order = Order::with('details')->lockForUpdate()->findOrFail($id);

            // Only pending orders can be edited
            if ($order->order_status !== 'pending') {
                return redirect()
                    ->back()
                    ->with('error', 'You can only edit quantities for pending orders.');
            }

            $total = 0;

            foreach ($order->details as $detail) {

                if (!isset($request->quantities[$detail->id])) {
                    continue;
                }

                $quantity = (int) $request->quantities[$detail->id];

                $detail->quantity = $quantity;
                $detail->save();

                $total += $quantity * (float) $detail->price;
            }

            // Update order total
            $order->total = $total;
            $order->save();

            DB::commit();

            return redirect()
                ->back()
                ->with('message', 'Order quantities updated successfully.');

        } catch (\Throwable $e) {

            DB::rollBack();

            return redirect()
                ->back()
                ->with('error', 'Something went wrong: ' . $e->getMessage());
        }
    }

}
