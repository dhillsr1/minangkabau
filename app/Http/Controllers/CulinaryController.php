<?php

namespace App\Http\Controllers;

use App\Models\Culinary;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class CulinaryController extends ContentController
{
    public function index(Request $request): View
    {
        $culinaries = Culinary::query()->visible()->get();

        return $this->renderPage($request, 'culinary', [
            'culinaries' => $culinaries,
        ]);
    }

    public function show(Request $request, Culinary $culinary): View
    {
        abort_unless($culinary->is_visible, 404);

        return $this->renderPage($request, 'culinary-show', [
            'culinary' => $culinary,
        ]);
    }
}
