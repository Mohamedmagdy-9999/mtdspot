<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;
use App\Models\Log;
use Kreait\Firebase\Factory;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification as FcmNotification;
use Kreait\Firebase\Exception\Messaging\NotFound;
use Kreait\Firebase\Exception\Messaging\InvalidArgument;
class NotificationController extends Controller
{
    
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $items = Notification::forEveryone()->latest()->get();
        return view('admin.notification.index',compact('items'));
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
        $request->validate([
            'name' => 'required',
            'desc' => 'required',
           
        ]);

       $item = new Notification();
       $item->name = $request->name;
       $item->desc = $request->desc;
       $item->save();

        $log = new Log();
        $log->username = auth()->guard('admin')->user()->name;
        $log->details = "اضافة الاشعار" . ' '. $item->name;
        $log->save();
        return back()->with('message', trans('main.inserted_successfully'));
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Notification  $notification
     * @return \Illuminate\Http\Response
     */
    public function show(Notification $notification)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Notification  $notification
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $item = Notification::forEveryone()->findOrFail($id);

        return view('admin.notification.edit', compact('item'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Notification  $notification
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $data = $request->validate(['name' => 'required|string', 'desc' => 'required|string']);
        $item = Notification::forEveryone()->findOrFail($id);
        $item->name = $data['name'];
        $item->desc = $data['desc'];
        $item->save();

        $log = new Log();
        $log->username = auth()->guard('admin')->user()->name;
        $log->details = "تعديل الاشعار" . ' ' . $item->name;
        $log->save();

        return redirect()->route('admin.notifications.index')->with('message', trans('main.updated_successfully'));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Notification  $notification
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $item =  Notification::forEveryone()->findOrFail($id);
    
        $log = new Log();
        $log->username = auth()->guard('admin')->user()->name;
        $log->details = "حذف الاشعار" . ' '. $item->name;
        $log->save();
        $item->delete();
        return back()->with('message', trans('main.deleted_successfully'));
    }
}
