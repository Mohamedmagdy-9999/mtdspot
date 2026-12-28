<?php

namespace App\Http\Controllers;

use App\Models\TeamLog;
use Illuminate\Http\Request;

/** "Team logs" (owner accounts only, see App\Models\Admin). Records cannot be edited or deleted. */
class TeamLogController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'member'  => 'nullable|integer',
            'account' => 'nullable|in:team,owner',
            'action'  => 'nullable|in:' . implode(',', TeamLog::ACTIONS),
            'section' => 'nullable|in:' . implode(',', TeamLog::sections()),
            'from'    => 'nullable|date',
            'to'      => 'nullable|date|after_or_equal:from',
            'search'  => 'nullable|string|max:100',
        ]);

        $ready = TeamLog::ready();
        $logs = null;
        $members = collect();

        if ($ready) {
            $query = TeamLog::query();

            if ($request->filled('member')) {
                $query->where('admin_id', $filters['member']);
            }
            if ($request->filled('account')) {
                $query->where('is_team', $filters['account'] === 'team');
            }
            foreach (['action', 'section'] as $field) {
                if ($request->filled($field)) {
                    $query->where($field, $filters[$field]);
                }
            }
            if ($request->filled('from')) {
                $query->whereDate('created_at', '>=', $filters['from']);
            }
            if ($request->filled('to')) {
                $query->whereDate('created_at', '<=', $filters['to']);
            }
            if ($request->filled('search')) {
                $query->where('details', 'like', '%' . addcslashes($filters['search'], '%_\\') . '%');
            }

            $logs = $query->orderByDesc('id')->paginate(50)->withQueryString();

            // Everyone who appears in the log, including members since deleted
            $members = TeamLog::orderByDesc('id')->get(['admin_id', 'admin_name'])->unique('admin_id')->sortBy('admin_name');
        }

        return view('admin.team-log.index', compact('ready', 'logs', 'members'));
    }
}
