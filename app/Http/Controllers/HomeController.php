<?php

namespace App\Http\Controllers;

use App\Models\Culinary;
use App\Models\Destination;
use App\Models\SiteSetting;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class HomeController extends ContentController
{
    public function __invoke(Request $request): View
    {
        $settings = SiteSetting::query()
            ->whereIn('key', ['site_name', 'tagline', 'home_intro'])
            ->pluck('value', 'key');

        $featuredDestinations = Destination::query()->visible()->limit(3)->get();
        $featuredCulinaries = Culinary::query()->visible()->limit(3)->get();

        return $this->renderPage($request, 'home', [
            'settings' => $settings,
            'featuredDestinations' => $featuredDestinations,
            'featuredCulinaries' => $featuredCulinaries,
        ]);
    }
}
