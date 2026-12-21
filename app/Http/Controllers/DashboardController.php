<?php

namespace App\Http\Controllers;

use App\Models\LinkClick;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();
        $search = trim((string) $request->query('q', ''));

        $links = $user->shortLinks()
            ->withCount('clicks')
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where(function (Builder $query) use ($search): void {
                    $query->where('code', 'like', "%{$search}%")
                        ->orWhere('destination_url', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(8)
            ->withQueryString();

        $stats = [
            'links' => $user->shortLinks()->count(),
            'clicks' => $user->shortLinks()->sum('click_count'),
            'active' => $user->shortLinks()
                ->where(fn (Builder $query) => $query->whereNull('expires_at')->orWhere('expires_at', '>', now()))
                ->count(),
        ];

        $clicksByDay = LinkClick::query()
            ->whereHas('shortLink', fn (Builder $query) => $query->where('user_id', $user->id))
            ->where('clicked_at', '>=', now()->subDays(6)->startOfDay())
            ->selectRaw('DATE(clicked_at) as click_day, COUNT(*) as total')
            ->groupBy('click_day')
            ->pluck('total', 'click_day');

        $chart = collect(range(6, 0))->map(function (int $daysAgo) use ($clicksByDay): array {
            $day = Carbon::today()->subDays($daysAgo);

            return [
                'label' => $day->format('D'),
                'date' => $day->format('M j'),
                'count' => (int) $clicksByDay->get($day->toDateString(), 0),
            ];
        });

        return view('dashboard', compact('links', 'search', 'stats', 'chart'));
    }
}
