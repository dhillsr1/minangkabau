<?php

namespace App\Http\Controllers;

use App\Models\DesktopApp;
use Illuminate\Http\JsonResponse;

class DesktopAppController extends Controller
{
    public function index(): JsonResponse
    {
        $apps = DesktopApp::query()
            ->visible()
            ->get(['app_id', 'title', 'icon', 'url'])
            ->map(fn (DesktopApp $app) => [
                'id' => $app->app_id,
                'title' => $app->title,
                'icon' => $app->icon,
                'url' => $app->url,
            ])
            ->values();

        return response()->json($apps);
    }
}
