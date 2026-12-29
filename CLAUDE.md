# CLAUDE.md

E-commerce store branded **Vibe Vamp** (repo folder: `mtdspot`). One Laravel app serves a customer website, an admin panel, a supplier panel and a JSON API for mobile apps.

## Stack

- Laravel 8 (`^8.54`), PHP `^7.3|^8.0`, Blade views, Eloquent, MySQL
- Packages: `maatwebsite/excel`, `laravel-firebase`, PayTabs / `nafezly/payments`, `stevebauman/location`, Livewire 2
- Front end: plain CSS and JS served from `public/`. Laravel Mix is configured, but the website and panels do not use its output.
- Deploy files live at the root (`.htaccess`, `server.php`)

## Architecture

| Area | Routes | Controllers | Views | Auth |
|---|---|---|---|---|
| Website | `routes/web.php` | `HomeController` | `resources/views/website/` | `web` guard (session) |
| Admin panel | `routes/admin.php` (prefix `/admin`, names `admin.*`) | one resource controller per entity | `resources/views/admin/<entity>/` | `admin` guard, `admin` + `locale` middleware |
| Supplier panel | `routes/supplier.php` (prefix `/supplier`, names `supplier.*`) | `SupplierController`, `HomeController` | `resources/views/supplier/` | `supplier` guard |
| Customer API | `routes/api.php` | `ApiController` | JSON | `api` token guard, checked inside methods with `auth('api')` |
| Admin API | `routes/api.php` under `v-admin` | `AdminApiController` | JSON | `api_admins` token guard + `api_admins` middleware |

- Route files are registered in `app/Providers/RouteServiceProvider.php`. Controllers are referenced as strings (`'HomeController@index'`).
- Models are in `app/Models`, Excel imports in `app/Imports`, mail in `app/Mail`.
- There is no service or repository layer: controllers use Eloquent directly. Keep it that way unless asked to refactor.
- A feature often exists three times (website, API, admin API). When changing business logic such as orders, cart, coupons or favorites, check all of them.

## Conventions

### Naming
- Models singular StudlyCase, tables plural snake_case, controllers `<Model>Controller`.
- Bilingual database fields use `_ar` / `_en` suffixes (`name_ar`, `desc_en`).
- Website and API methods are snake_case (`single_product`, `create_order`). Follow the style of the file you are in.

### Admin CRUD (follow `CategoryController` + `views/admin/category/`)
1. Migration and model (`protected $guarded = [];`).
2. `Route::resource('<entity>', '<Model>Controller');` inside the group in `routes/admin.php`.
3. Views `admin/<entity>/index.blade.php` (create form on top, DataTable `#file-datatable` below) and `edit.blade.php`, both extending `admin.layout`.
4. Validate with `$request->validate()`.
5. After create, update or delete, write a `Log` row: `username` = admin name, `details` = Arabic description.
6. Redirect with `->with('message', trans('main.inserted_successfully'))` (or `updated_` / `deleted_`).
7. UI text goes through `trans('main.key')`; add the key to both `resources/lang/en/main.php` and `resources/lang/ar/main.php`.
8. Add the menu link in `resources/views/admin/layout.blade.php`.

### Uploads
- Files are moved into a folder under `public/` (`products/`, `categories/`, `sliders/`, `about/`, `admin/users/`, `admin/setting/`), and the database stores only the file name.
- Expose the full URL with a model accessor such as `getImageUrlAttribute()`.

### API responses
```php
return response()->json(['message' => 'success', 'status' => 200, 'data' => $data]);
```
Mobile apps depend on current response shapes and status values. Do not change them on existing endpoints without asking.

### Website views
- Extend `website.layout`; content in `@section('content')`, page scripts in `@push('scripts')`.
- CSS lives in `public/website/css/{base,layout,components,utilities}/`, imported by `main.css`. BEM class names (`header__logo`, `section__title`), CSS variables from `base/variables.css`.
- Shared JS is `public/website/js/main.js`; URLs and the CSRF token come from `window.VV` in the layout. Use `VV.request`, `VV.toast`, `VV.money` and `VV.escape` (always escape data put into `innerHTML`). No `alert()`.
- Product cards use `website/partials/product-card.blade.php`. Buttons with `data-add-to-cart` or `data-favorite` work automatically.
- Brand: beauty store. Pink `#e1095c`, wine `#3b0d24`, blush `#fff3f6`; Cormorant Garamond headings, Montserrat text. Light theme, mobile first. No invented claims or fake ratings.
- After changing CSS or JS, bump the `?v=` number in `layout.blade.php` and `main.css`.
- The website is currently English only; the admin panel supports Arabic (RTL) and English.
- The admin theme uses `--vv-*` CSS variables with light and dark modes, defined in `admin/layout.blade.php`.

## Features

- Products: `ProductController`, shared form `admin/product/_form.blade.php`, Excel import `app/Imports/ProductImport.php` (its `COLUMNS` is the file template).
- Admin theme is `public/admin/vv/admin.css` (bump `?v=` in the layout after changes). New pages use `.vv-head` for the title and `.vv-card` for sections; follow `admin/category/`.
- The admin layout shows `message`, `error` and validation errors and asks before DELETE forms. Do not repeat that in pages. Menu items are the `$menu` array in the layout.
- Website header lists every category directly in the menu (scrolls sideways when long). Home has a full-width hero slider and a one-row, scrollable "Shop by category".
- Bag and checkout are one JS side panel for signed-in customers (`partials/bag-drawer.blade.php`, `js/bag.js`, `components/bag.css`); `/user_cart` and `/checkout` redirect to home and open it. Wishlist is a JS-rendered page styled by `components/shop.css`. Bag quantity changes go to `POST cart_item/update/{id}` (`HomeController@updateCartItem`).
- Offers are the `Slider` model (name, description, image, price, `discount` = price before discount, `expire_date`, `is_active`, products). Customers only see `Slider::live()` (website and `api/sliders`); a slide opens `offer/{id}` with a countdown. On the website a whole offer is one bag / wishlist item (`cart_offers`, `favorite_offers`), priced on the server by `Slider::bagPrice()`; an order splits it into one detail row per product (`user_purchase_details.slider_id`). The API has `offer/{id}` (with `seconds_left`), add/remove/list for the bag and favorites, but API `create_order` cannot order offers yet.
- Website chat button and the Contact us form write to `SupportChat` / `SupportMessage` (text and one small picture, saved in `public/chat/`). Admin answers under "Users ask" (`SupportChatController`). Guests are identified only by the encrypted `vv_chat` cookie.
- Admin dashboard and reports are computed in `ReportController` (`admin/report/index.blade.php` renders every report from `cards`, `charts`, `columns`, `rows`). Net sales = `total_after_coupon`, else `total`. A table with `data-plain` has no action column.
- Admin roles: accounts added under "My team" (`admins.is_team`) open only the pages in their `Position` permissions. `Admin::PERMISSIONS` maps page => action => route names (stored as `page.action`) and the `admin` middleware enforces it: add every new admin route there (and new pages to `homeRoute()`), otherwise only owner accounts can use it. Team members cannot manage themselves, anyone with more access, or grant what they lack (`Admin::covers`, `canChangePosition`, `canManageMember`). Hide buttons with `@allowed('admin.x.store') ... @endallowed`; `row-actions` needs `resource`. Team accounts cannot use the `v-admin` API.
- "Team logs" (`team_logs`): the `team.log` middleware records every non-GET admin request, reusing the text controllers write to `Log`; sign-ins are recorded in `HomeController@log`.
- Accounts: supplier invoices (`SupplierInvoice`, items, `SupplierPayment`). Paid and remaining are calculated from the payments, never stored. An invoice with payments cannot be edited, cancelled or deleted. Printing and PDF use `admin/invoice/print.blade.php`.
- Notifications live in table `notificatins`; `user_id` set means private. Always read them through `visibleTo()` / `forEveryone()`. The admin cart page is view-only and can send one to its owner.
- Home reviews are loaded by the website from the API: `GET api/reviews` (customer comments with `show_on_home`) and `GET api/expert_reviews`. Managed in the admin panel and the `v-admin` API.
- The production schema has columns that older migrations lack. Run new migrations one at a time with `php artisan migrate --path=...`.

## Rules for new code

These are deliberately stricter than parts of the existing code.

- Never store or log plain-text passwords. Do **not** write to the `test` column.
- Every endpoint that reads or changes user data must require auth and check ownership (`where('user_id', ...)`).
- Do not trust prices or totals sent by the client; calculate them on the server.
- Every schema change gets a migration.
- Do not return raw exception messages to the client.
- Validate uploads (type and size) and do not use the original file name as the only stored name.
- Keep changes small and in the existing style; do not refactor unrelated code.

## Known issues (not fixed; ask before changing)

- Plain-text passwords are saved in `test` (website, API, password reset, supplier).
- `create_order` (website and API) takes total, item prices and order status from the request.
- `HomeController@coupons` uses `Carbon` without importing it; `payment()` uses `Order` without importing it.
- Some schema used by the code (for example extra `products` columns) has no migration in the repo.
- Checkout "Visa / Mastercard" creates the order without charging the card.
- The website applies a flat 10% for any valid coupon, whatever the coupon says.
- City `shipping_price` is added by the website checkout only (stored in `user_purchases.shipping_price`, not part of `total`). The mobile API does not add it.
- Livewire components (books, courses, packages) look like leftovers from another project.

## Running and checking

```bash
composer install && cp .env.example .env && php artisan key:generate
php artisan serve
```
Tests are only the Laravel examples, so verify changes by hand. Never commit `.env`.
