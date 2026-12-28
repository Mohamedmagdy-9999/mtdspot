<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;

use App\Models\User;
class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $users = User::latest()->get();
        return view('admin.user.index',compact('users'));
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
        
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Slider  $slider
     * @return \Illuminate\Http\Response
     */
    public function show(Slider $slider)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Slider  $slider
     * @return \Illuminate\Http\Response
     */
   

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Slider  $slider
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $user = User::findOrFail($id);

        return view('admin.user.edit', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);
        $data = $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'required|string|max:30|unique:users,phone,' . $user->id,
        ]);
        $user->update($data);
        $this->log('تعديل مستخدم ' . $user->name);

        return redirect()->route('admin.user.index')->with('message', trans('main.updated_successfully'));
    }

    public function activate($id)
    {
        User::findOrFail($id)->update(['status' => 0]);

        return back()->with('message', trans('main.updated_successfully'));
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);

        // Deleting an account would also delete its orders
        if (\App\Models\UserPurchase::where('user_id', $user->id)->exists()) {
            return back()->with('error', trans('main.cannot_delete_used'));
        }

        $user->delete();
        $this->log('حذف مستخدم ' . $user->name);

        return back()->with('message', trans('main.deleted_successfully'));
    }

    private function log($details)
    {
        $log = new \App\Models\Log();
        $log->username = auth()->guard('admin')->user()->name;
        $log->details = $details;
        $log->save();
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Slider  $slider
     * @return \Illuminate\Http\Response
     */
    public function suspend(Request $request,$id)
    {
        
       
       $user = User::findOrFail($id);
       $user->update([
        'status' =>1,
       ]);
        
       
        return back()->with('message', trans('main.inserted_successfully'));
    }
}
