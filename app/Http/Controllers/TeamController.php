<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\Log;
use App\Models\Position;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/** "My team": admin accounts limited to their position's pages. */
class TeamController extends Controller
{
    public function index()
    {
        $ready = Position::ready();
        $members = $ready ? Admin::where('is_team', true)->with('position')->latest()->get() : collect();
        $positions = $ready ? $this->assignable() : collect();

        return view('admin.team.index', compact('members', 'positions', 'ready'));
    }

    public function store(Request $request)
    {
        // Without the new columns the account would be created with full access
        abort_unless(Position::ready(), 404);

        $member = new Admin();
        $member->is_team = true;
        $this->save($request, $member);
        $this->log('اضافة عضو الفريق ' . $member->name);

        return back()->with('message', trans('main.inserted_successfully'));
    }

    public function edit($id)
    {
        $member = $this->member($id);
        $positions = $this->assignable();

        return view('admin.team.edit', compact('member', 'positions'));
    }

    public function update(Request $request, $id)
    {
        $member = $this->member($id);
        $this->save($request, $member);
        $this->log('تعديل عضو الفريق ' . $member->name);

        return redirect()->route('admin.team.index')->with('message', trans('main.updated_successfully'));
    }

    public function destroy($id)
    {
        $member = $this->member($id);
        $this->removeImage($member->image);
        $member->delete();
        $this->log('حذف عضو الفريق ' . $member->name);

        return back()->with('message', trans('main.deleted_successfully'));
    }

    // Owner accounts cannot be reached from here
    private function member($id)
    {
        abort_unless(Position::ready(), 404);

        $member = Admin::where('is_team', true)->findOrFail($id);
        abort_unless($this->me()->canManageMember($member), 403);

        return $member;
    }

    // Positions the signed-in admin may give to someone
    private function assignable()
    {
        return Position::orderBy('id')->get()->filter(function ($position) {
            return $this->me()->covers((array) $position->permissions);
        })->values();
    }

    private function me()
    {
        return auth()->guard('admin')->user();
    }

    private function save(Request $request, Admin $member)
    {
        $data = $request->validate([
            'name'        => 'required|string|max:100',
            // The sign-in page is shared with suppliers, so their emails are taken too
            'email'       => ['required', 'email', 'max:150', Rule::unique('admins', 'email')->ignore($member->id), Rule::unique('suppliers', 'email')],
            'phone'       => 'required|string|max:30',
            'position_id' => ['required', Rule::in($this->assignable()->pluck('id')->all())],
            'gender'      => 'required|in:male,female',
            'salary'      => 'required|numeric|min:0|max:9999999999',
            'password'    => ($member->exists ? 'nullable' : 'required') . '|string|min:8|max:100',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        unset($data['password'], $data['image']);
        $member->fill($data);

        if ($request->filled('password')) {
            $member->password = Hash::make($request->password);
        }

        if ($file = $request->file('image')) {
            $name = Str::random(40) . '.' . $file->extension();
            $file->move(public_path('team_photos'), $name);
            $this->removeImage($member->image);
            $member->image = $name;
        }

        $member->save();
    }

    private function removeImage($image)
    {
        if ($image && is_file($path = public_path('team_photos/' . basename($image)))) {
            unlink($path);
        }
    }

    private function log($details)
    {
        $log = new Log();
        $log->username = auth()->guard('admin')->user()->name;
        $log->details = $details;
        $log->save();
    }
}
