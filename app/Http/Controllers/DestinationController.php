<?php

namespace App\Http\Controllers;

use App\Models\Destination;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class DestinationController extends ContentController
{
    public function index(Request $request): View
    {
        $destinations = Destination::query()->visible()->get();

        return $this->renderPage($request, 'destinations', [
            'destinations' => $destinations,
        ]);
    }

    public function show(Request $request, Destination $destination): View
    {
        abort_unless($destination->is_visible, 404);

        return $this->renderPage($request, 'destination-show', [
            'destination' => $destination,
        ]);
    }
}
