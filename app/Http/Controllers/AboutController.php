<?php

namespace App\Http\Controllers;

use App\Models\SiteSetting;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class AboutController extends ContentController
{
    public function __invoke(Request $request): View
    {
        $settings = SiteSetting::query()
            ->whereIn('key', ['site_name', 'about_title', 'about_body'])
            ->pluck('value', 'key');

        return $this->renderPage($request, 'about', [
            'settings' => $settings,
        ]);
    }
}
