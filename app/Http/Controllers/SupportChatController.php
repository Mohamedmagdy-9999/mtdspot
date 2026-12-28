<?php

namespace App\Http\Controllers;

use App\Models\Log;
use App\Models\SupportChat;
use App\Models\SupportMessage;
use Illuminate\Http\Request;

/** Admin side of the visitors' messages ("Users ask"). */
class SupportChatController extends Controller
{
    public function index()
    {
        $ready = SupportChat::ready();
        $chats = $ready
            ? SupportChat::with('user', 'messages')->orderByDesc('updated_at')->get()
            : collect();

        return view('admin.support.index', compact('chats', 'ready'));
    }

    public function show($id)
    {
        $chat = SupportChat::with('user', 'messages')->findOrFail($id);

        if ($chat->admin_unread) {
            // Reading must not move the conversation up the list
            $chat->timestamps = false;
            $chat->update(['admin_unread' => 0]);
        }

        return view('admin.support.show', compact('chat'));
    }

    public function reply(Request $request, $id)
    {
        $chat = SupportChat::findOrFail($id);
        $request->validate([
            'body'  => 'required_without:image|nullable|string|max:2000',
            'image' => SupportMessage::IMAGE_RULES,
        ]);

        $chat->messages()->create([
            'from_admin' => true,
            'admin_name' => auth()->guard('admin')->user()->name,
            'body'       => $request->input('body'),
            'image'      => $request->file('image') ? SupportMessage::storeImage($request->file('image')) : null,
        ]);
        $chat->user_unread++;
        $chat->admin_unread = 0;
        $chat->save();
        $this->log('رد على رسالة رقم ' . $chat->id);

        return back();
    }

    public function destroy($id)
    {
        $chat = SupportChat::with('messages')->findOrFail($id);

        foreach ($chat->messages->pluck('image')->filter() as $image) {
            $path = public_path('chat/' . basename($image));
            if (is_file($path)) {
                unlink($path);
            }
        }

        $chat->messages()->delete();
        $chat->delete();
        $this->log('حذف محادثة رقم ' . $chat->id);

        return redirect()->route('admin.support.index')->with('message', trans('main.deleted_successfully'));
    }

    private function log($details)
    {
        $log = new Log();
        $log->username = auth()->guard('admin')->user()->name;
        $log->details = $details;
        $log->save();
    }
}
