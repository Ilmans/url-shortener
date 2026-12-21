<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ShortLink;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $stats = [
            'users' => User::count(),
            'links' => ShortLink::count(),
            'clicks' => ShortLink::sum('click_count'),
        ];

        $users = User::query()
            ->withCount('shortLinks')
            ->latest()
            ->paginate(12);

        $recentLinks = ShortLink::query()
            ->with('user:id,name,email')
            ->latest()
            ->limit(8)
            ->get();

        return view('admin.dashboard', compact('stats', 'users', 'recentLinks'));
    }
}
