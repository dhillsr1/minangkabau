<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\SiteSetting;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ContactController extends ContentController
{
    public function show(Request $request): View
    {
        $settings = SiteSetting::query()
            ->whereIn('key', ['contact_email', 'contact_location', 'site_name'])
            ->pluck('value', 'key');

        return $this->renderPage($request, 'contact', [
            'settings' => $settings,
        ]);
    }

    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150'],
            'message' => ['required', 'string', 'max:2000'],
        ]);

        ContactMessage::query()->create($validated);

        if ($request->boolean('partial') || $request->ajax() || $request->headers->get('X-Partial') === '1') {
            return response()->json([
                'ok' => true,
                'message' => 'Pesan terkirim. Terima kasih!',
            ]);
        }

        return redirect()
            ->route('contact')
            ->with('contact_sent', true);
    }
}
