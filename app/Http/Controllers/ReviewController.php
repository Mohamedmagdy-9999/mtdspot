<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Log;

/** Chooses which customer reviews appear on the home page. Review text is never edited. */
class ReviewController extends Controller
{
    public function index()
    {
        $comments = Comment::with('user', 'product')->whereNotNull('comment')->latest()->get();

        return view('admin.review.index', compact('comments'));
    }

    public function toggle($id)
    {
        $comment = Comment::findOrFail($id);
        $comment->show_on_home = !$comment->show_on_home;
        $comment->save();

        $log = new Log();
        $log->username = auth()->guard('admin')->user()->name;
        $log->details = 'تعديل ظهور تقييم عميل رقم ' . $comment->id;
        $log->save();

        return back()->with('message', trans('main.updated_successfully'));
    }
}
