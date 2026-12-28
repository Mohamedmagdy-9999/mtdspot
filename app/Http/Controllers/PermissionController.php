<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\Log;
use App\Models\Position;
use Illuminate\Http\Request;

/** Which admin pages each position can open. */
class PermissionController extends Controller
{
    public function index()
    {
        $ready = Position::ready();
        $positions = $ready ? Position::withCount('members')->orderBy('id')->get() : collect();
        $pages = Admin::PERMISSIONS;
        $actions = Admin::ACTIONS;

        return view('admin.permission.index', compact('positions', 'pages', 'actions', 'ready'));
    }

    public function update(Request $request, $id)
    {
        $position = Position::findOrFail($id);
        $allowed = [];
        foreach (Admin::PERMISSIONS as $page => $actions) {
            foreach (array_keys($actions) as $action) {
                $allowed[] = $page . '.' . $action;
            }
        }

        $request->validate([
            'permissions'   => 'nullable|array',
            'permissions.*' => 'in:' . implode(',', $allowed),
        ]);

        $me = auth()->guard('admin')->user();
        abort_unless($me->canChangePosition($position) && $me->covers($request->input('permissions', [])), 403);

        $position->update(['permissions' => Admin::normalizePermissions($request->input('permissions', []))]);

        $log = new Log();
        $log->username = auth()->guard('admin')->user()->name;
        $log->details = 'تعديل صلاحيات الوظيفة ' . $position->name_ar;
        $log->save();

        return back()->with('message', trans('main.updated_successfully'));
    }
}
