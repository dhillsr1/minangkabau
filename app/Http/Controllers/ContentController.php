<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

abstract class ContentController extends Controller
{
    protected function renderPage(Request $request, string $page, array $data = []): View
    {
        $isPartial = $request->boolean('partial') || $request->ajax() || $request->headers->get('X-Partial') === '1';

        $data['isPartial'] = $isPartial;
        $data['pageId'] = $page;

        // Mode isi-window: kembalikan dokumen HTML minimal (tanpa shell desktop)
        // agar aman dimuat via iframe (src url?partial=1) maupun fetch-insert.
        if ($isPartial) {
            return view('pages._partial-content', $data);
        }

        // Mode URL langsung: bungkus dengan layout desktop (Orang 1) bila ada.
        return view('pages._window-content', $data);
    }
}
