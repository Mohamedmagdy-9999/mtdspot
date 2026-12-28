<?php

namespace App\Http\Controllers;

use App\Models\Slider;
use App\Models\Product;
use App\Models\Category;
use App\Models\Log;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SliderController extends Controller
{
    public function index()
    {
        $sliders = Slider::withCount('products')->latest()->get();
        $products = Product::latest()->get();
        $categories = Category::latest()->get();

        return view('admin.slider.index', compact('sliders', 'products', 'categories'));
    }

    public function store(Request $request)
    {
        $this->save($request, new Slider());
        $this->log('اضافة عرض');

        return back()->with('message', trans('main.inserted_successfully'));
    }

    public function edit($id)
    {
        $slider = Slider::with('products')->findOrFail($id);
        $products = Product::latest()->get();
        $categories = Category::latest()->get();

        return view('admin.slider.edit', compact('slider', 'products', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $this->save($request, Slider::findOrFail($id));
        $this->log('تعديل عرض');

        return redirect()->route('admin.slider.index')->with('message', trans('main.updated_successfully'));
    }

    // Stop or resume an offer
    public function toggle($id)
    {
        $slider = Slider::findOrFail($id);
        $slider->is_active = !$slider->is_active;
        $slider->save();
        $this->log($slider->is_active ? 'تشغيل عرض' : 'ايقاف عرض');

        return back()->with('message', trans('main.updated_successfully'));
    }

    public function destroy($id)
    {
        $slider = Slider::findOrFail($id);
        $slider->products()->detach();
        $slider->delete();
        $this->log('حذف عرض');

        return back()->with('message', trans('main.deleted_successfully'));
    }

    private function save(Request $request, Slider $slider)
    {
        $data = $request->validate([
            'image'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'name_ar'      => 'nullable|string|max:255',
            'name_en'      => 'nullable|string|max:255',
            'desc_ar'      => 'nullable|string|max:2000',
            'desc_en'      => 'nullable|string|max:2000',
            'price'        => 'nullable|numeric|min:0',
            'discount'     => 'nullable|numeric|min:0',
            // A new offer cannot already be over
            'expire_date'  => 'nullable|date' . ($slider->exists ? '' : '|after:now'),
            'product_id'   => 'nullable|array',
            'product_id.*' => 'integer|exists:products,id',
        ]);

        unset($data['image'], $data['product_id']);
        $slider->fill($data);

        if ($file = $request->file('image')) {
            $name = time() . '_' . Str::random(12) . '.' . $file->extension();
            $file->move(public_path('sliders'), $name);
            $slider->image = $name;
        }

        // The image column does not accept NULL, so a slide without a picture stores an empty name
        $slider->image = $slider->image ?? '';

        $slider->save();
        $slider->products()->sync($request->input('product_id', []));
    }

    private function log($details)
    {
        $log = new Log();
        $log->username = auth()->guard('admin')->user()->name;
        $log->details = $details;
        $log->save();
    }
}
