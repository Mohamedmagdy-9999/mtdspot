<?php

namespace App\Http\Controllers;

use App\Imports\ProductImport;
use App\Models\Category;
use App\Models\Log;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\UserPurchaseDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category', 'supplier')->latest()->get();

        return view('admin.product.index', compact('products'));
    }

    public function create()
    {
        return view('admin.product.create', $this->formData(new Product()));
    }

    public function store(Request $request)
    {
        $request->validate($this->rules() + ['images' => 'required_without:image_link_1|array']);

        $product = $this->save(new Product(), $request);
        $this->logAction('اضافة منتج ' . $product->name_ar);

        return redirect()->route('admin.product.index')->with('message', trans('main.inserted_successfully'));
    }

    public function edit($id)
    {
        return view('admin.product.edit', $this->formData(Product::findOrFail($id)));
    }

    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $request->validate($this->rules());

        $this->save($product, $request);
        $this->logAction('تحديث منتج ' . $product->name_ar);

        return back()->with('message', trans('main.updated_successfully'));
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        // Deleting a product also deletes its order lines in the database, so keep ordered products
        if (UserPurchaseDetail::where('product_id', $product->id)->exists()) {
            return back()->with('error', trans('main.product_has_orders'));
        }

        $this->logAction('حذف منتج ' . $product->name_ar);
        $product->delete();

        return back()->with('message', trans('main.deleted_successfully'));
    }

    /** Empty CSV with the column names the Excel import expects. */
    public function importTemplate()
    {
        return response()->streamDownload(function () {
            echo "\xEF\xBB\xBF" . implode(',', ProductImport::COLUMNS) . "\n";
        }, 'products-template.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function formData(Product $product)
    {
        return [
            'product' => $product,
            'categories' => Category::latest()->get(),
            'suppliers' => Supplier::latest()->get(),
        ];
    }

    private function rules()
    {
        return [
            'name_ar' => 'required|string',
            'name_en' => 'required|string',
            'desc_ar' => 'required|string',
            'desc_en' => 'required|string',
            'price' => 'required|numeric|min:0',
            'supplier_price' => 'required|numeric|min:0',
            'discount' => 'nullable|numeric|min:0',
            'stock' => 'nullable|integer|min:0',
            'expire_date' => 'nullable|date',
            'category_id' => 'required|exists:categories,id',
            'supplier_id' => 'required|exists:suppliers,id',
            'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:4096',
            'image_link_1' => 'nullable|string',
            'image_link_2' => 'nullable|string',
            'image_link_3' => 'nullable|string',
            'image_link_4' => 'nullable|string',
        ];
    }

    private function save(Product $product, Request $request)
    {
        $data = $request->only([
            'name_ar', 'name_en', 'desc_ar', 'desc_en', 'price', 'supplier_price', 'discount', 'stock',
            'expire_date', 'category_id', 'supplier_id',
            'image_link_1', 'image_link_2', 'image_link_3', 'image_link_4',
        ]);

        // New uploads replace the current images; otherwise they are kept
        if ($request->hasFile('images')) {
            $names = [];
            foreach ($request->file('images') as $image) {
                $name = time() . '_' . uniqid() . '.' . $image->extension();
                $image->move(public_path('products'), $name);
                $names[] = $name;
            }
            $data['images'] = implode(',', $names);
        } elseif (!$product->exists) {
            $data['images'] = '';
        }

        // Only write columns that this database really has
        $product->forceFill(array_intersect_key($data, array_flip(Schema::getColumnListing('products'))));
        $product->save();

        return $product;
    }

    private function logAction($details)
    {
        $log = new Log();
        $log->username = auth()->guard('admin')->user()->name;
        $log->details = $details;
        $log->save();
    }
}
