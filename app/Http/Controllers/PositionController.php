<?php

namespace App\Http\Controllers;

use App\Models\Log;
use App\Models\Position;
use Illuminate\Http\Request;

/** Team positions (owner accounts only, see App\Models\Admin). */
class PositionController extends Controller
{
    public function index()
    {
        $ready = Position::ready();
        $positions = $ready ? Position::withCount('members')->latest()->get() : collect();

        return view('admin.position.index', compact('positions', 'ready'));
    }

    public function store(Request $request)
    {
        $position = Position::create($this->data($request));
        $this->log('اضافة الوظيفة ' . $position->name_ar);

        return back()->with('message', trans('main.inserted_successfully'));
    }

    public function edit($id)
    {
        $position = Position::findOrFail($id);

        return view('admin.position.edit', compact('position'));
    }

    public function update(Request $request, $id)
    {
        $position = Position::findOrFail($id);
        $position->update($this->data($request));
        $this->log('تعديل الوظيفة ' . $position->name_ar);

        return redirect()->route('admin.position.index')->with('message', trans('main.updated_successfully'));
    }

    public function destroy($id)
    {
        $position = Position::withCount('members')->findOrFail($id);

        if ($position->members_count) {
            return back()->with('error', trans('main.cannot_delete_used'));
        }

        $position->delete();
        $this->log('حذف الوظيفة ' . $position->name_ar);

        return back()->with('message', trans('main.deleted_successfully'));
    }

    private function data(Request $request)
    {
        return $request->validate([
            'name_ar' => 'required|string|max:100',
            'name_en' => 'required|string|max:100',
        ]);
    }

    private function log($details)
    {
        $log = new Log();
        $log->username = auth()->guard('admin')->user()->name;
        $log->details = $details;
        $log->save();
    }
}
