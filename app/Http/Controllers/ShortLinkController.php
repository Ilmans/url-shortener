<?php

namespace App\Http\Controllers;

use App\Models\ShortLink;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ShortLinkController extends Controller
{
    private const RESERVED_ALIASES = [
        'admin', 'api', 'dashboard', 'login', 'logout', 'register',
        'links', 'up', 'build', 'storage', 'favicon.ico', 'robots.txt',
    ];

    public function store(Request $request): RedirectResponse
    {
        $request->merge([
            'custom_alias' => $request->filled('custom_alias')
                ? Str::lower(trim((string) $request->input('custom_alias')))
                : null,
        ]);

        $validated = $request->validate([
            'destination_url' => ['required', 'string', 'max:2048', 'url:http,https'],
            'custom_alias' => [
                'nullable',
                'string',
                'min:3',
                'max:50',
                'regex:/\A[a-z0-9_-]+\z/',
                Rule::notIn(self::RESERVED_ALIASES),
                Rule::unique('short_links', 'code'),
            ],
            'expires_at' => ['nullable', 'date', 'after:now'],
        ], [
            'custom_alias.not_in' => 'That alias is reserved for the application.',
            'custom_alias.unique' => 'That alias is already in use. Try another one.',
            'custom_alias.regex' => 'Use only letters, numbers, dashes, or underscores.',
        ]);

        $code = $validated['custom_alias'] ?? $this->generateCode();

        $request->user()->shortLinks()->create([
            'destination_url' => $validated['destination_url'],
            'code' => $code,
            'expires_at' => $validated['expires_at'] ?? null,
        ]);

        return redirect()->route('dashboard')->with('status', 'Your short link is ready.');
    }

    public function destroy(Request $request, ShortLink $shortLink): RedirectResponse
    {
        $ownedLink = $request->user()->shortLinks()->findOrFail($shortLink->id);
        $ownedLink->delete();

        return redirect()->route('dashboard')->with('status', 'Link deleted.');
    }

    private function generateCode(): string
    {
        do {
            $code = Str::lower(Str::random(7));
        } while (
            ShortLink::where('code', $code)->exists()
            || in_array($code, self::RESERVED_ALIASES, true)
        );

        return $code;
    }
}
