<?php

    Route::group(['middleware' => 'admin'], function () {
      // team.log records every change for the "Team logs" page
      Route::group(['middleware' => ['locale', 'team.log']], function () {

            Route::get('switch_language/{locale}', function ($locale) {
                session()->put('locale', $locale);
                \App::setLocale(session()->get('locale'));
                return redirect()->back();
            })->name('switch_language');
           Route::get('dashboard', 'ReportController@dashboard')->name('dashboard');
           Route::get('reports/{type?}', 'ReportController@index')->name('report.index');
          Route::post('logout', 'HomeController@logout_admin')->name('logout_admin');
          Route::post('update_database', 'SliderController@updateDatabase')->name('update_database');
          Route::put('slider/{id}/toggle', 'SliderController@toggle')->name('slider.toggle');
          Route::resource('slider', 'SliderController')->except(['create', 'show']);
         
          Route::get('settings', 'SettingController@index')->name('setting');
          Route::put('settings/update/{id}', 'SettingController@update')->name('update_setting');
         Route::resource('supplier', 'SupplierController');
          Route::resource('category', 'CategoryController');
          Route::resource('color', 'ColorController');
          Route::get('product-import-template', 'ProductController@importTemplate')->name('product_import_template');
          Route::resource('product', 'ProductController');
          Route::resource('expert-review', 'ExpertReviewController')->except(['create', 'show']);
          Route::get('reviews', 'ReviewController@index')->name('review.index');
          Route::post('reviews', 'ReviewController@store')->name('review.store');
          Route::get('reviews/{id}/edit', 'ReviewController@edit')->name('review.edit');
          Route::put('reviews/{id}', 'ReviewController@update')->name('review.update');
          Route::delete('reviews/{id}', 'ReviewController@destroy')->name('review.destroy');
          Route::delete('order/{id}/item/{item}', 'UserPurchaseController@removeItem')->name('order.removeItem');
          // Owner accounts only: these are not in Admin::PERMISSIONS
          Route::resource('position', 'PositionController')->except(['create', 'show']);
          Route::resource('team', 'TeamController')->except(['create', 'show']);
          Route::get('permissions', 'PermissionController@index')->name('permission.index');
          Route::put('permissions/{id}', 'PermissionController@update')->whereNumber('id')->name('permission.update');
          // Accounts
          Route::get('accounts', 'AccountController@index')->name('accounts.index');
          Route::get('accounts/{id}/statement', 'AccountController@statement')->whereNumber('id')->name('accounts.statement');
          Route::resource('supplier-invoices', 'SupplierInvoiceController')->names('invoice')->parameters(['supplier-invoices' => 'id']);
          Route::get('supplier-invoices/{id}/print', 'SupplierInvoiceController@printInvoice')->name('invoice.print');
          Route::put('supplier-invoices/{id}/cancel', 'SupplierInvoiceController@cancel')->name('invoice.cancel');
          Route::post('supplier-invoices/{id}/payments', 'SupplierInvoiceController@pay')->name('invoice.pay');
          Route::delete('supplier-invoices/{id}/payments/{payment}', 'SupplierInvoiceController@destroyPayment')->name('invoice.payment_destroy');
          Route::get('team-logs', 'TeamLogController@index')->name('team_log.index');
          Route::view('no-access', 'admin.no-access')->name('no_access');

          Route::get('support', 'SupportChatController@index')->name('support.index');
          Route::get('support/{id}', 'SupportChatController@show')->whereNumber('id')->name('support.show');
          Route::post('support/{id}/reply', 'SupportChatController@reply')->whereNumber('id')->name('support.reply');
          Route::delete('support/{id}', 'SupportChatController@destroy')->whereNumber('id')->name('support.destroy');
          Route::put('activate/{id}', 'UserController@activate')->name('activate_user');
          Route::put('reviews/{id}/toggle', 'ReviewController@toggle')->name('review.toggle');
          Route::resource('order', 'UserPurchaseController');
          Route::put('orders/{id}/update-quantity', 'UserPurchaseController@updateQuantity')
         ->name('order.updateQuantity');
          Route::resource('coupon', 'CouponController');
          Route::resource('governorate', 'GovernorateController');
          Route::resource('city', 'CityController');
          Route::resource('about', 'AboutController');
          Route::resource('terms', 'TermController');
           Route::resource('notifications', 'NotificationController');

           Route::get('upload_supplier',function(){
            return view('admin.upload_supplier');
           })->name('upload_supplier');

           Route::post('supplier_import_excel' , 'HomeController@supplierImportExcel')->name('supplier_import_excel');
           Route::post('product_import_excel' , 'HomeController@productImportExcel')->name('product_import_excel');
           Route::resource('user', 'UserController');
           Route::put('suspend/{id}', 'UserController@suspend')->name('suspend_user');
          Route::post('start_order/{id}' , 'UserPurchaseController@start_order')->name('start_order');


            Route::get('/abandoned-carts', 'AbandonedCartController@index')
                ->name('abandoned-carts.index');

            Route::get('/abandoned-carts/{id}', 'AbandonedCartController@show')
                ->name('abandoned-carts.show');
            Route::put('/abandoned-carts/{id}', 'AbandonedCartController@update')->name('abandoned-carts.update');
            Route::delete('/abandoned-carts/{id}', 'AbandonedCartController@destroy')->name('abandoned-carts.destroy');
            Route::delete('/abandoned-carts/{id}/item/{item}', 'AbandonedCartController@removeItem')
                ->name('abandoned-carts.removeItem');
      });
      
      
      

    });