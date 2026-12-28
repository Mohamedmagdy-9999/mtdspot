<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Log;
use App\Models\Product;
use Illuminate\Http\Request;

/**
 * Chooses which customer reviews appear on the home page, and adds reviews received outside the site.
 * Reviews written by users can be removed but never rewritten.
 */
class ReviewController extends Controller
{
    public function index()
    {
        $comments = Comment::with('user', 'product')->whereNotNull('comment')->latest()->get();

        $products = Product::latest()->get();

        return view('admin.review.index', compact('comments', 'products'));
    }

    public function edit($id)
    {
        $comment = Comment::whereNull('user_id')->findOrFail($id);
        $products = Product::latest()->get();

        return view('admin.review.edit', compact('comment', 'products'));
    }

    public function update(Request $request, $id)
    {
        $comment = Comment::whereNull('user_id')->findOrFail($id);
        $comment->update($this->validated($request) + ['show_on_home' => $request->boolean('show_on_home')]);
        $this->log('تعديل تقييم عميل رقم ' . $comment->id);

        return redirect()->route('admin.review.index')->with('message', trans('main.updated_successfully'));
    }

    private function validated(Request $request)
    {
        return $request->validate([
            'reviewer_name' => 'required|string|max:100',
            'product_id'    => 'required|integer|exists:products,id',
            'rate'          => 'required|integer|min:1|max:5',
            'comment'       => 'required|string|max:1000',
        ]);
    }

    public function store(Request $request)
    {
        abort_unless(Comment::canAddManually(), 404);
        $data = $this->validated($request);

        Comment::create($data + ['show_on_home' => $request->boolean('show_on_home')]);
        $this->log('اضافة تقييم عميل باسم ' . $data['reviewer_name']);

        return back()->with('message', trans('main.inserted_successfully'));
    }

    public function destroy($id)
    {
        $comment = Comment::findOrFail($id);
        $comment->delete();
        $this->log('حذف تقييم عميل رقم ' . $comment->id);

        return back()->with('message', trans('main.deleted_successfully'));
    }

    public function toggle($id)
    {
        $comment = Comment::findOrFail($id);
        $comment->show_on_home = !$comment->show_on_home;
        $comment->save();

        $this->log('تعديل ظهور تقييم عميل رقم ' . $comment->id);

        return back()->with('message', trans('main.updated_successfully'));
    }

    private function log($details)
    {
        $log = new Log();
        $log->username = auth()->guard('admin')->user()->name;
        $log->details = $details;
        $log->save();
    }
}
