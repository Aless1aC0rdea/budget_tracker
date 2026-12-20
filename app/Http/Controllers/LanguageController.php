<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Comutatorul de limbă RO / EN (spec 3.10).
 * Schimbă limba pe pagina curentă, fără deconectare, și o păstrează:
 *  - în sesiune (navigarea între pagini);
 *  - pe contul utilizatorului (următoarea autentificare);
 *  - într-un cookie valabil un an (paginile vizitate fără cont).
 */
class LanguageController extends Controller
{
    public function switch(Request $request, string $locale): RedirectResponse
    {
        $request->session()->put('locale', $locale);
        $request->user()?->update(['locale' => $locale]);

        return redirect()->back(fallback: route('dashboard'))
            ->withCookie(cookie()->forever('locale', $locale));
    }
}
