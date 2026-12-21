<?php

namespace App\Http\Controllers;

use App\Models\ShortLink;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;

class ShortLinkRedirectController extends Controller
{
    public function __invoke(Request $request, string $code): RedirectResponse|Response
    {
        $shortLink = ShortLink::where('code', $code)->firstOrFail();

        if ($shortLink->isExpired()) {
            return response()->view('links.expired', status: 410);
        }

        $referer = $request->headers->get('referer');
        $referrerHost = $referer ? parse_url($referer, PHP_URL_HOST) : null;
        $referrerHost = is_string($referrerHost) ? mb_substr($referrerHost, 0, 255) : null;

        DB::transaction(function () use ($shortLink, $referrerHost): void {
            $shortLink->increment('click_count');
            $shortLink->clicks()->create([
                'clicked_at' => now(),
                'referrer_host' => $referrerHost,
            ]);
        });

        return redirect()->away($shortLink->destination_url);
    }
}
