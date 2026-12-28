<?php

namespace App\Http\Middleware;

use App\Models\Log;
use App\Models\TeamLog;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

/** Records every change an admin makes. Looking at a page is not recorded. */
class RecordTeamAction
{
    public function handle(Request $request, Closure $next)
    {
        $route = (string) optional($request->route())->getName();

        if ($request->isMethodSafe()) {
            return $next($request);
        }

        // Read before the request runs: signing out forgets the admin
        $admin = auth()->guard('admin')->user();
        $id = collect(optional($request->route())->parameters())->first();

        // Most controllers describe what they did in the old log; reuse that text
        $notes = [];
        Log::created(function ($log) use (&$notes) {
            $notes[] = $log->details;
        });

        $response = $next($request);

        if ($this->failed($request, $response)) {
            return $response;
        }

        if ($route === 'admin.logout_admin') {
            TeamLog::record($admin, 'logout', 'account');

            return $response;
        }

        // Only named fields are copied, so passwords can never reach the log
        $item = collect(['name_en', 'name_ar', 'name', 'title_en', 'title_ar', 'title', 'reviewer_name', 'code'])
            ->map(function ($field) use ($request) { return $request->input($field); })
            ->first(function ($value) { return is_string($value) && $value !== ''; });

        $details = implode(' | ', array_filter([
            implode(' | ', array_unique($notes)),
            $item,
            is_scalar($id) ? '#' . $id : null,
        ]));

        TeamLog::record($admin, $this->action($request, $route), TeamLog::sectionFor($route), $details);

        return $response;
    }

    // Refused requests, validation errors and error messages changed nothing
    private function failed(Request $request, $response)
    {
        if ($response->getStatusCode() >= 400) {
            return true;
        }

        $flashed = $request->hasSession() ? (array) $request->session()->get('_flash.new', []) : [];

        return (bool) array_intersect($flashed, ['errors', 'error']);
    }

    private function action(Request $request, $route)
    {
        if ($route === 'admin.update_database') {
            return 'database_update';
        }
        if ($route === 'admin.start_order') {
            return 'start_order';
        }
        if ($route === 'admin.abandoned-carts.notify') {
            return 'notify';
        }
        if ($route === 'admin.invoice.pay') {
            return 'payment';
        }
        if ($route === 'admin.invoice.cancel') {
            return 'cancel';
        }
        if ($route === 'admin.support.reply') {
            return 'reply';
        }
        if (Str::is(['admin.activate_user', 'admin.suspend_user', 'admin.*.toggle'], $route)) {
            return 'status';
        }
        if (Str::endsWith($route, '_import_excel')) {
            return 'import';
        }
        if ($request->isMethod('delete')) {
            return 'delete';
        }

        return Str::endsWith($route, '.store') ? 'add' : 'edit';
    }
}
