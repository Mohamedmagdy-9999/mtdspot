<?php

namespace App\Http\Controllers;

use App\Models\ExpertReview;
use App\Models\Log;
use Illuminate\Http\Request;

class ExpertReviewController extends Controller
{
    public function index()
    {
        $reviews = ExpertReview::latest()->get();

        return view('admin.expert-review.index', compact('reviews'));
    }

    public function store(Request $request)
    {
        $request->validate(ExpertReview::rules(true));
        $review = (new ExpertReview())->fillFromRequest($request);
        $this->logAction('اضافة رأي خبير ' . $review->title_ar);

        return back()->with('message', trans('main.inserted_successfully'));
    }

    public function edit($id)
    {
        $review = ExpertReview::findOrFail($id);

        return view('admin.expert-review.edit', compact('review'));
    }

    public function update(Request $request, $id)
    {
        $review = ExpertReview::findOrFail($id);
        $request->validate(ExpertReview::rules(false));
        $review->fillFromRequest($request);
        $this->logAction('تعديل رأي خبير ' . $review->title_ar);

        return redirect()->route('admin.expert-review.index')->with('message', trans('main.updated_successfully'));
    }

    public function destroy($id)
    {
        $review = ExpertReview::findOrFail($id);
        $this->logAction('حذف رأي خبير ' . $review->title_ar);
        $review->delete();

        return back()->with('message', trans('main.deleted_successfully'));
    }

    private function logAction($details)
    {
        $log = new Log();
        $log->username = auth()->guard('admin')->user()->name;
        $log->details = $details;
        $log->save();
    }
}
