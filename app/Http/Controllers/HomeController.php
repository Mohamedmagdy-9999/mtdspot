<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Setting;
use App\Models\Slider;
use App\Models\CheckPoint;
use App\Models\About;
use App\Models\Category;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\BookCategory;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Models\Product;
use Illuminate\Support\Str;
use MTGofa\Paytabs\Facades\Paytabs;
use Illuminate\Support\Facades\DB;
use App\Imports\SupplierImport;
use App\Imports\ProductImport;
use App\Models\UserAddress;
use App\Models\UserPurchase;
use App\Models\UserPurchaseDetail;
use App\Models\City;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Coupon;
use App\Models\UserCoupon;
use App\Models\CartOffer;
use App\Models\FavoriteOffer;
use App\Models\SupportChat;
use App\Models\TeamLog;
use App\Models\Admin;
use App\Models\SupportMessage;
use Illuminate\Support\Facades\Cookie;
use Stevebauman\Location\Facades\Location;
class HomeController extends Controller
{
    use Concerns\OfferOrderLines;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    // public function __construct()
    // {
    //     $this->middleware('auth');
    // }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $sliders = Slider::live()->get();
        $cats = Category::latest()->get();
        // Fetch products for the 'best selling' section
        $best_products = Product::latest()->take(8)->get();
        
        return view('website.index', compact('sliders', 'cats', 'best_products'));
    }

    public function offer($id)
    {
        $slider = Slider::with('products')->findOrFail($id);
        $live = $slider->is_active && !$slider->isExpired();
        $canShop = $live && $slider->products->isNotEmpty() && Slider::hasShopTables();

        return view('website.offer', compact('slider', 'live', 'canShop'));
    }

    // A whole offer goes in the bag as one item
    public function addOfferToCart($id)
    {
        abort_unless(Slider::hasShopTables(), 404);
        $slider = Slider::with('products')->findOrFail($id);

        if (!$slider->isAvailable()) {
            return response()->json(['status' => 400, 'message' => 'This offer has ended']);
        }

        $item = CartOffer::firstOrNew(['user_id' => auth()->id(), 'slider_id' => $slider->id]);
        $item->quantity = min(99, $item->exists ? $item->quantity + 1 : 1);
        $item->save();

        return response()->json(['status' => 200, 'message' => 'success']);
    }

    public function updateCartOffer(Request $request, $id)
    {
        $data = $request->validate(['quantity' => 'required|integer|min:1|max:99']);

        $item = CartOffer::where('user_id', auth()->id())->findOrFail($id);
        $item->quantity = $data['quantity'];
        $item->save();

        return response()->json(['status' => 200, 'message' => 'success']);
    }

    public function removeCartOffer($id)
    {
        CartOffer::where('user_id', auth()->id())->findOrFail($id)->delete();

        return response()->json(['status' => 200, 'message' => 'success']);
    }

    public function toggleFavoriteOffer($id)
    {
        abort_unless(Slider::hasShopTables(), 404);
        $slider = Slider::findOrFail($id);
        $favorite = FavoriteOffer::where('user_id', auth()->id())->where('slider_id', $slider->id)->first();
        $favorite ? $favorite->delete() : FavoriteOffer::create(['user_id' => auth()->id(), 'slider_id' => $slider->id]);

        return response()->json(['status' => 200, 'message' => 'success', 'data' => !$favorite]);
    }

    // The signed-in user's bagged or saved offers. Expired, stopped and deleted offers are left out.
    private function userOffers($model)
    {
        if (!Slider::hasShopTables()) {
            return collect();
        }

        return $model::with('slider.products')
            ->whereHas('slider', function ($query) {
                $query->live();
            })
            ->where('user_id', auth()->id())->latest()->get();
    }

    private function offerData(Slider $slider)
    {
        return [
            'slider_id' => $slider->id,
            'name' => $slider->name_en ?? 'Special offer',
            'image' => $slider->image_url ?: asset('website/assets/logo-mark.png'),
            'price' => $slider->bagPrice(),
            'available' => $slider->isAvailable(),
        ];
    }

    public function single_category($id)
    {
        $category = Category::with('products')->findOrFail($id);

        return view('website.products', compact('category'));
        }
    public function single_product($id)
    {
        $product = Product::with('category')->findOrFail($id);

        // المنتجات المشابهة
        $similarProducts = Product::where('category_id', $product->category_id)
                          ->where('id', '!=', $product->id)
                          ->inRandomOrder()   // اختيار عشوائي
                          ->take(4)           // عدد المنتجات اللي عايزها
                          ->get();

        return view('website.product_details', compact('product', 'similarProducts'));
    }


    public function about()
    {
        $about = About::first();
        return view('website.about', compact('about'));
    }

 


    public function create_account(Request $request)
    {
        $request->validate(
            [
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email',
                'phone' => 'required|unique:users,phone',
                'password' => 'required|min:8|confirmed',
                'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
                'terms' => 'required',
            ],
            [
                'name.required' => 'Full name is required',
                'email.required' => 'Email is required',
                'email.unique' => 'Email already exists',
                'phone.required' => 'Phone number is required',
                'phone.unique' => 'Phone already exists',
                'password.required' => 'Password is required',
                'password.min' => 'Password must be at least 8 characters',
                'password.confirmed' => 'Passwords do not match',
                'terms.required' => 'You must agree to the terms',
            ]
        );

        $imageName = null;
        if ($request->hasFile('image')) {
            $imageName = time() . '_' . $request->image->getClientOriginalName();
            $request->image->move(public_path('admin/users'), $imageName);
        }

        User::create([
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'test' => $request->password,
            'api_token' => \Str::random(60),
            'image' => $imageName,
           // 'device_id' => $request->device_id,
            'status' => 0,
        ]);

        return redirect()->route('login')->with('message', 'Account created successfully');
    }


    public function postLogin(Request $request)
    {
        $previous_url = $request->session()->pull('previous_url');

        $request->validate([
            'email' => 'required',
            'password' => 'required',
        ]);
   
        $credentials = $request->only('email', 'password');
        if (Auth::attempt($credentials)) 
        {
            $user = auth()->user();
            if($user->status == 0)
            {
                return redirect()->intended($previous_url);
            }else{
                Auth::logout();
                return back()->with('message','Your Account Has Been Disabled.');
            }
            
                        
        }
  
        return back()->with('message','Oppes! You have entered invalid credentials');
    }



    public function user_logout(Request $request) 
    {
        Auth::logout();
        return redirect()->route('login');
    }

    public function contact_us()
    {
        $setting = Setting::latest()->first();
        return view('website.contact', compact('setting'));
    }

    /** The visitor's own conversation. It is never chosen by an ID sent from the browser. */
    private function currentChat()
    {
        $token = request()->cookie('vv_chat');
        $guestChat = function () use ($token) {
            return $token ? SupportChat::where('token', $token)->whereNull('user_id')->first() : null;
        };

        if (!auth()->check()) {
            return $guestChat();
        }

        $chat = SupportChat::where('user_id', auth()->id())->first();

        // Messages sent before signing in move to the account
        if (!$chat && ($chat = $guestChat())) {
            $chat->update(['user_id' => auth()->id(), 'token' => null]);
            Cookie::queue(Cookie::forget('vv_chat'));
        }

        return $chat;
    }

    public function chat_messages(Request $request)
    {
        abort_unless(SupportChat::ready(), 404);

        $chat = $this->currentChat();
        $messages = $chat
            ? $chat->messages()->latest('id')->take(100)->get()->reverse()->values()
            : collect();

        // "peek" only counts new replies; opening the panel marks them as read
        if ($chat && $chat->user_unread && !$request->boolean('peek')) {
            $chat->timestamps = false;
            $chat->update(['user_unread' => 0]);
        }

        return response()->json(['message' => 'success', 'status' => 200, 'data' => [
            'unread'   => $chat ? (int) $chat->user_unread : 0,
            'messages' => $messages->map(function ($message) {
                return [
                    'id'         => $message->id,
                    'from_admin' => (bool) $message->from_admin,
                    'body'       => $message->body,
                    'image'      => $message->image_url,
                    'time'       => optional($message->created_at)->format('d M, h:i A'),
                ];
            }),
        ]]);
    }

    public function send_chat_message(Request $request)
    {
        abort_unless(SupportChat::ready(), 404);

        $request->validate([
            'body'    => 'required_without:image|nullable|string|max:2000',
            'image'   => SupportMessage::IMAGE_RULES,
            'name'    => 'nullable|string|max:100',
            'contact' => 'nullable|string|max:150',
        ], [
            'body.required_without' => 'Write a message or choose a picture.',
            'image.max'             => 'The picture must be smaller than 1 MB.',
        ]);

        $chat = $this->currentChat();
        if (!$chat) {
            $token = auth()->check() ? null : Str::random(64);
            $chat = SupportChat::create(['user_id' => auth()->id(), 'token' => $token]);
            if ($token) {
                Cookie::queue('vv_chat', $token, 60 * 24 * 180);
            }
        }

        $chat->messages()->create([
            'body'  => $request->input('body'),
            'image' => $request->file('image') ? SupportMessage::storeImage($request->file('image')) : null,
        ]);

        $chat->fill(array_filter($request->only('name', 'contact')));
        $chat->admin_unread++;
        $chat->save();

        return response()->json(['message' => 'success', 'status' => 200, 'data' => null]);
    }

    public function profile()
    {
         $user = auth()->user();

        $addresses = UserAddress::where('user_id', $user->id)->latest()->get();
         $orders = UserPurchase::where('user_id', $user->id)->orderBy('created_at', 'desc')
                ->get();
              
                

        return view('website.profile', compact('user', 'addresses', 'orders'));
    }

     public function update_profile(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'required|unique:users,phone,' . $user->id,
            'password' => 'nullable|min:8|confirmed',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $user->name  = $request->name;
        $user->email = $request->email;
        $user->phone = $request->phone;

        if ($request->filled('password')) {
            $user->password = bcrypt($request->password);
            $user->test = $request->password;
        }

        if ($request->hasFile('image')) {
            $img = time().'_'.$request->image->getClientOriginalName();
            $request->image->move(public_path('admin/users'), $img);
            $user->image = $img;
        }

        $user->save();

        return back()->with('message', 'Profile updated successfully');
    }

    public function getCities($gov_id)
    {
        $cities = City::where('governorate_id', $gov_id)->get();
        return response()->json($cities);
    }

    public function addAddress(Request $request)
    {
        $validated = $request->validate([
            'governorate_id' => 'required',
            'city_id'        => 'required',
            'address'        => 'required|string|max:255',
            'building_no'    => 'required|string|max:50',
            'floor_no'       => 'required|string|max:50',
            'flat_no'        => 'required|string|max:50',
            'phone'          => 'nullable|string|max:20',
        ]);

        UserAddress::create([
            'user_id'        => auth()->id(),
            'governorate_id' => $validated['governorate_id'],
            'city_id'        => $validated['city_id'],
            'address'        => $validated['address'],
            'building_no'    => $validated['building_no'],
            'floor_no'       => $validated['floor_no'],
            'flat_no'        => $validated['flat_no'],
            'phone'          => $request->phone,
        ]);

        return back()->with('message', 'Address added successfully');
    }


    public function deleteAddress($id)
    {
        UserAddress::where('id', $id)
            ->where('user_id', auth()->id())
            ->delete();

        return back()->with('message', 'Address deleted');
    }
  

    


    public function log(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:3|max:255',
            // 'captcha' => 'required|captcha',
        ]);
        $data = $request->only(['email', 'password']);

        
        if ($token = auth()->guard('admin')->attempt($data)) {
            TeamLog::record(auth()->guard('admin')->user(), 'login', 'account');

            return redirect()->route('admin.dashboard');
        }

        if ($token = auth()->guard('supplier')->attempt($data)) {

            return redirect()->route('supplier.dashboard');
        }

        // A wrong password for an existing admin account is worth seeing
        TeamLog::record(Admin::where('email', $data['email'])->first(), 'failed_login', 'account');

        return back()->with('error_message', 'Invalid password');
    }

    public function logout_admin()
    {
        Auth::guard('admin')->logout();

        return redirect()->route('signin');

    }

    public function logout_supplier()
    {
        Auth::guard('supplier')->logout();

        return redirect()->route('signin');

    }



    public function payment(Request $request)
    {
        $user = auth()->user();
        $cart = Cart::where('user_id', auth()->user()->id)->first();
        $coupon = UserCoupon::where('user_id', auth()->user()->id)->where('status', 1)->where('type', 0)->first();
        $total = CartItem::where('cart_id', $cart->id)->where('type', 0)->sum('price');
        if($coupon)
        {
            $result = Paytabs::pay($total - $coupon->price, $user->id, $user->name .' ' . $user->last_name, $user->email, $user->phone, [
                'customer_details' => [
                    'country' => 'EG',
                    'state' => 'C'
                ]
            ]);
        }else{
            $result = Paytabs::pay($total, $user->id, $user->name .' ' . $user->last_name, $user->email, $user->phone, [
                'customer_details' => [
                    'country' => 'EG',
                    'state' => 'C'
                ]
            ]);
        }
        

         DB::beginTransaction();

            try {
                
                $order = new Order();
                $order->tran_ref = $result['tran_ref'];
                $order->redirect_url = $result['redirect_url'];
                $order->unique_id = $result['cart_id'];
                $order->user_id = auth()->user()->id;
                $order->save();

            
                DB::commit();

            

                return redirect()->to($result['redirect_url']); 
            } catch (\Exception $e) {
            
                DB::rollBack();

                
                return back();
            }
        


        
      
    //    $session =  session(['key' => $result['tran_ref']]);
        //return $result;
    }

   

    
   
    public function supplier_dashbaord()
    {
        
       
        return view('supplier.index');
    }

   
    public function supplierImportExcel(Request $request)
    {
        $request->validate(['data' => 'required|file|mimes:xlsx,xls,csv,txt|max:10240']);

        try {
            Excel::import(new SupplierImport(), $request->file('data'));
        } catch (\Throwable $e) {
            report($e);

            return back()->with('error', trans('main.import_failed'));
        }

        return back()->with('message', trans('main.inserted_successfully'));
    }
   
    public function productImportExcel(Request $request)
    {
        $request->validate(['data' => 'required|file|mimes:xlsx,xls,csv,txt|max:10240']);

        $import = new ProductImport();

        try {
            // Import the uploaded file directly so the reader keeps the real extension (CSV included)
            Excel::import($import, $request->file('data'));
        } catch (\Throwable $e) {
            report($e);

            return back()->with('error', trans('main.import_failed'));
        }

        return back()
            ->with($import->created ? 'message' : 'error', $import->summary())
            ->with('import_errors', $import->errors);
    }

    public function create_order(Request $request)
    {
        try {
                $validated = $request->validate([
                    'total' => 'required',
                  
                    'items' => 'required_without:offers|array',
                    'offers' => 'array',
                    'offers.*' => 'integer',
                    'items.*.product_id' => 'required|integer|exists:products,id',
                    'items.*.price' => 'required|numeric',
                    'items.*.quantity' => 'required|integer|min:1',
                ]);
        

                $user = auth()->user();
                $coupon = Coupon::where('code', $request->code)->first();

                // Offers are priced here, never from the request. The request only says which bag rows to order.
                $cartOffers = $this->userOffers(CartOffer::class)->whereIn('id', $request->input('offers', []));

                if ($cartOffers->count() !== count($request->input('offers', []))
                    || $cartOffers->contains(function ($item) { return !$item->slider->isAvailable(); })) {
                    return response()->json([
                        'status' => 400,
                        'message' => 'An offer in your bag is no longer available',
                        'data' => [],
                    ]);
                }

                $offersTotal = $cartOffers->sum(function ($item) {
                    return $item->slider->bagPrice() * $item->quantity;
                });
                $couponApplies = $coupon && $coupon->end_date >= now()
                    && !UserCoupon::where('user_id', $user->id)->where('coupon_id', $coupon->id)->exists();

                // Delivery is priced here from the city of the customer's own address
                $address = UserAddress::with('city')->where('user_id', $user->id)->find($request->user_address_id);
                if (!$address) {
                    return response()->json([
                        'status' => 400,
                        'message' => 'Please choose a delivery address',
                        'data' => [],
                    ]);
                }

                // Before the transaction: changing a table would end it
                $tracksStock = UserPurchase::ensureStockTaken();

                DB::beginTransaction();

                $needed = [];
                foreach ($request->input('items', []) as $line) {
                    $needed[$line['product_id']] = ($needed[$line['product_id']] ?? 0) + $line['quantity'];
                }
                foreach ($this->offerOrderLines($cartOffers) as $line) {
                    $needed[$line['product']->id] = ($needed[$line['product']->id] ?? 0) + $line['quantity'];
                }

                if ($short = Product::takeStock($needed)) {
                    DB::rollBack();
                    [$product, $left] = $short;

                    return response()->json([
                        'status' => 400,
                        'message' => $left ? 'Only ' . $left . ' left of ' . $product->name_en : $product->name_en . ' is sold out',
                        'data' => [],
                    ]);
                }


                $order = new UserPurchase();
                $order->user_id = $user->id;
                $order->total = (float) $request->total + $offersTotal;
                // The same flat 10% coupon discount the checkout shows
                $order->total_after_coupon = $request->total_after_coupon === null ? null
                    : (float) $request->total_after_coupon + round($offersTotal * ($couponApplies ? 0.9 : 1), 2);
                $order->service = $request->service;
                $order->coupon_id = $coupon->id ?? null;
                $order->user_address_id = $address->id;
                if (UserPurchase::hasShipping()) {
                    $order->shipping_price = (float) optional($address->city)->shipping_price;
                }
                $order->status = $request->status;
                if ($tracksStock) {
                    $order->stock_taken = 1;
                }
               
                $order->payment_referrence = $request->payment_referrence;
                $order->save();

                $order->order_code = "#0" . date('y') . date('m') . $order->id;
                $order->save();

                    if ($order->status == 0) {
                        $orderStatus = 'pending';
                    } else {
                        $orderStatus = 'processing';
                    }

                    $order->update([
                        'order_status' => $orderStatus,
                    ]);
                                    

                

                foreach ($request->input('items', []) as $item) {
                    $details = new UserPurchaseDetail();
                    $details->product_id = $item['product_id'];
                    $details->user_purchase_id = $order->id;
                    $details->quantity = $item['quantity'];
                    $details->price = $item['price'];
                    $details->color_id = $item['color_id'];
                    if($order->status == 0)
                    {
                    
                            $details->transefer = 'pending';
                        

                    }else{
                        
                    
                             $details->transefer = 'created';
                        
                    }
                    $details->save();

                    // تحديث معلومات المنتج الإضافية
                    $details->update([
                        'category_id' => $details->product->category_id,
                        'supplier_id' => $details->product->supplier_id,
                    ]);

                    // تحديث حالة المنتج في السلة
                    CartItem::where('product_id', $item['product_id'])
                        ->whereHas('cart', function ($q) use ($user) {
                            $q->where('user_id', $user->id);
                        })
                        ->where('type', 0)
                        ->update(['type' => 2]); // 2 = تم طلبها
                }

                foreach ($this->offerOrderLines($cartOffers) as $line) {
                    UserPurchaseDetail::create([
                        'user_purchase_id' => $order->id,
                        'slider_id' => $line['slider_id'],
                        'product_id' => $line['product']->id,
                        'category_id' => $line['product']->category_id,
                        'supplier_id' => $line['product']->supplier_id,
                        'quantity' => $line['quantity'],
                        'price' => $line['price'],
                        'transefer' => $order->status == 0 ? 'pending' : 'created',
                    ]);
                }
                CartOffer::whereIn('id', $cartOffers->pluck('id'))->delete();

                // حفظ الكوبون للمستخدم (لو موجود)
                if ($coupon) {
                    UserCoupon::create([
                        'user_id' => $user->id,
                        'coupon_id' => $coupon->id,
                    ]);
                }

                DB::commit();

                return response()->json([
                    'status' => 200,
                    'message' => 'تم اضافة الطلب بنجاح',
                    'data' => [],
                ]);
        } catch (ValidationException $e) {
            // جمع أول رسالة من كل خطأ
            $errors = collect($e->errors())->map(function($messages){
                return $messages[0];
            })->values();

            return response()->json([
                'status' => 201,
                'message' => $errors,
                'data' => [],
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            report($e);

            return response()->json([
                'status' => 500,
                'message' => 'حدث خطأ أثناء إضافة الطلب',
                'data' => [],
            ]);
        }
    }

     public function coupons()
    {
       $coupons = Coupon::where('end_date', '>=', Carbon::today())->latest()->get();
        return response()->json([
                'status' => 200,
                'message' => 'coupons' ,
                'data' => $coupons,
        ]);
    }

    public function verify_coupon(Request $request)
    {
        
        $coupon = Coupon::where('code', $request->code)->first();

        if (!$coupon) {
            return response()->json([
                    'status' => 400,
                    'message' => 'الكود غير موجود' ,
                    'data' => [],
            ]);
        }

        // تحقق من صلاحية التاريخ
        if ($coupon->end_date < now()) 
        {
                return response()->json([
                        'status' => 400,
                        'message' => 'هذا الكود غير صالح للاستخدام' ,
                        'data' => [],
                ]);
        }
        
        
        
        $usercoupon = UserCoupon::where('user_id', auth()->user()->id)
            ->where('coupon_id', $coupon->id)
            ->first();

        if ($usercoupon) 
        {
            return response()->json([
                    'status' => 400,
                    'message' => 'لقد قمت باستخدام هذا الكود من قبل' ,
                    'data' => [],
            ]);
        }

         return response()->json([
                    'status' => 200,
                    'message' => 'تمام' ,
                    'data' => [],
         ]);
    }

    // إضافة للسلة
    public function addtocart(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $user = auth()->user(); // أو guard('api') حسب setup
        $cart = Cart::firstOrCreate(['user_id' => $user->id]);

        $item = CartItem::where('cart_id', $cart->id)
                        ->where('product_id', $request->product_id)
                        ->where('type',0)
                        ->first();

        if ($item) {
            $item->quantity += $request->quantity; // ممكن تستخدم $request->quantity فقط لو تريد استبدال الكمية
            $item->save();
            $message = 'تم تحديث الكمية بنجاح';
        } else {
            $item = new CartItem();
            $item->cart_id = $cart->id;
            $item->product_id = $request->product_id;
            $item->quantity = $request->quantity;
            $item->save();
            $message = 'تمت إضافة المنتج إلى السلة';
        }

        return response()->json(['status' => 200, 'message' => $message]);
    }

    // جلب عناصر السلة
    public function getCartItems()
    {
        $user = auth()->user();
        $cart = Cart::with('items.product')->where('user_id', $user->id)->first();

        $offers = $this->userOffers(CartOffer::class)->map(function ($item) {
            return ['id' => $item->id, 'quantity' => $item->quantity] + $this->offerData($item->slider);
        })->values();

        if(!$cart){
            return response()->json(['items' => [], 'offers' => $offers]);
        }

        $items = $cart->items->map(function($item){
            return [
                'id' => $item->id,
                'product_id' => $item->product_id,
                'product_name' => $item->product->name_en,
                'product_image' => $item->product->clean_image_link_1,
                'quantity' => $item->quantity,
                'price' => $item->product->price,
            ];
        });

        return response()->json(['items' => $items, 'offers' => $offers]);
    }

    // إزالة عنصر من السلة
    public function removeCartItem($id)
    {
        // Only an open item in the signed-in user's own cart
        $item = CartItem::where('id', $id)
            ->where('type', 0)
            ->whereHas('cart', function ($query) {
                $query->where('user_id', auth()->id());
            })
            ->first();
        if($item){
            $item->delete();
            return response()->json(['status'=>200,'message'=>'تم حذف المنتج']);
        }
        return response()->json(['status'=>404,'message'=>'المنتج غير موجود']);
    }

    public function updateCartItem(Request $request, $id)
    {
        $data = $request->validate(['quantity' => 'required|integer|min:1|max:99']);

        // Only an open item in the signed-in user's own cart
        $item = CartItem::where('id', $id)
            ->where('type', 0)
            ->whereHas('cart', function ($query) {
                $query->where('user_id', auth()->id());
            })
            ->firstOrFail();

        $item->quantity = $data['quantity'];
        $item->save();

        return response()->json(['status' => 200, 'message' => 'success']);
    }

    public function user_address()
    {
        $addresses = UserAddress::with('city')->where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'status' => 200,
            'data' => $addresses
        ]);
    }


    public function add_address(Request $request)
    {
            $validated = $request->validate([
                'governorate_id' => 'required',
                'city_id'        => 'required',
                'address'        => 'required|string',
                'building_no'    => 'nullable|string',
                'floor_no'       => 'nullable|string',
                'flat_no'        => 'nullable|string',
                'phone'          => 'required|string',
            ]);

            $address = UserAddress::create([
                'user_id'        => auth()->id(),
                'governorate_id' => $validated['governorate_id'],
                'city_id'        => $validated['city_id'],
                'address'        => $validated['address'],
                'building_no'    => $validated['building_no'],
                'floor_no'       => $validated['floor_no'],
                'flat_no'        => $validated['flat_no'],
                'phone'          => $validated['phone'],
            ]);

            return response()->json([
                'status' => 200,
                'message' => 'Address added successfully',
                'data' => $address
            ]);
    }
    
   public function toggleFavorite(Request $request)
    {
        $user = auth()->user();

        if (!$user) {
            return response()->json([
                'message' => 'Unauthorized',
                'status' => 401,
                'data' => [],
            ], 401);
        }

        $product = Product::findOrFail($request->product_id);

        if ($user->favorites()->where('product_id', $product->id)->exists()) {
            $user->favorites()->detach($product->id);
            $status = false;
            $msg = 'Removed from favorites';
        } else {
            $user->favorites()->attach($product->id);
            $status = true;
            $msg = 'Added to favorites';
        }

        return response()->json([
            'message' => $msg,
            'status' => 200,
            'data' => $status,
        ]);
    }

    public function myFavorites()
    {
        $user = auth()->user();

        if (!$user) {
            return response()->json([
                'message' => 'Unauthorized',
                'status' => 401,
                'data' => [],
            ], 401);
        }

        $favorites = $user->favorites()->latest()->get();

        return response()->json([
            'message' => 'success',
            'status'  => 200,
            'data'    => $favorites,
            'offers'  => $this->userOffers(FavoriteOffer::class)->map(function ($item) {
                return $this->offerData($item->slider);
            })->values(),
        ]);
    }

}
