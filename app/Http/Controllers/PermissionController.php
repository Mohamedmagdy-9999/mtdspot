<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\Log;
use App\Models\Position;
use Illuminate\Http\Request;

/** Which admin pages each position can open (owner accounts only). */
class PermissionController extends Controller
{
    public function index()
    {
        $ready = Position::ready();
        $positions = $ready ? Position::withCount('members')->orderBy('id')->get() : collect();
        $pages = array_keys(Admin::PERMISSIONS);

        return view('admin.permission.index', compact('positions', 'pages', 'ready'));
    }

    public function update(Request $request, $id)
    {
        $position = Position::findOrFail($id);
        $request->validate([
            'permissions'   => 'nullable|array',
            'permissions.*' => 'in:' . implode(',', array_keys(Admin::PERMISSIONS)),
        ]);

        $position->update(['permissions' => array_values($request->input('permissions', []))]);

        $log = new Log();
        $log->username = auth()->guard('admin')->user()->name;
        $log->details = 'تعديل صلاحيات الوظيفة ' . $position->name_ar;
        $log->save();

        return back()->with('message', trans('main.updated_successfully'));
    }
}
