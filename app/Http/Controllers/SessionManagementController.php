<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class SessionManagementController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $activeAfter = now()
            ->subMinutes(config('session.lifetime'))
            ->timestamp;

        $sessions = DB::table('sessions')
            ->join('users', 'users.id', '=', 'sessions.user_id')
            ->leftJoin('branches', 'branches.id', '=', 'users.branch_id')
            ->where('users.company_id', $user->company_id)
            ->where('sessions.last_activity', '>=', $activeAfter)
            ->when($user->branch_id, function ($query) use ($user) {
                $query->where('users.branch_id', $user->branch_id);
            })
            ->select(
                'sessions.id as session_id',
                'sessions.user_id',
                'sessions.ip_address',
                'sessions.user_agent',
                'sessions.last_activity',
                'users.name as user_name',
                'users.branch_id',
                'branches.branch_name'
            )
            ->latest('sessions.last_activity')
            ->paginate(20);

        $activeCount = $sessions->total();

        $userCount = DB::table('sessions')
            ->join('users', 'users.id', '=', 'sessions.user_id')
            ->where('users.company_id', $user->company_id)
            ->where('sessions.last_activity', '>=', $activeAfter)
            ->when($user->branch_id, function ($query) use ($user) {
                $query->where('users.branch_id', $user->branch_id);
            })
            ->distinct()
            ->count('sessions.user_id');

        return view('session-management.index', compact(
            'sessions',
            'activeCount',
            'userCount'
        ));
    }

    public function destroy(string $sessionId)
    {
        $user = auth()->user();

        if ($sessionId === Session::getId()) {
            return back()->with('error', 'You cannot terminate your current session here.');
        }

        $target = DB::table('sessions')
            ->join('users', 'users.id', '=', 'sessions.user_id')
            ->where('sessions.id', $sessionId)
            ->where('users.company_id', $user->company_id)
            ->when($user->branch_id, function ($query) use ($user) {
                $query->where('users.branch_id', $user->branch_id);
            })
            ->select('sessions.id')
            ->first();

        if (!$target) {
            abort(404);
        }

        DB::table('sessions')->where('id', $sessionId)->delete();

        return back()->with('success', 'Session terminated successfully.');
    }

    public function destroyUser(int $userId)
    {
        $user = auth()->user();

        $targetUser = DB::table('users')
            ->where('id', $userId)
            ->where('company_id', $user->company_id)
            ->when($user->branch_id, function ($query) use ($user) {
                $query->where('branch_id', $user->branch_id);
            })
            ->first();

        if (!$targetUser) {
            abort(404);
        }

        DB::table('sessions')
            ->where('user_id', $userId)
            ->where('id', '!=', Session::getId())
            ->delete();

        return back()->with(
            'success',
            'Other sessions for this user have been terminated.'
        );
    }
}
