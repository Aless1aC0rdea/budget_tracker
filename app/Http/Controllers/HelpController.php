<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

/**
 * Pagina Help (spec 3.9): câte o secțiune pentru fiecare pagină 3.2–3.8,
 * în limba curentă. Textele sunt în lang/ro/help.php și lang/en/help.php.
 */
class HelpController extends Controller
{
    public function index(): View
    {
        return view('help', ['sections' => __('help.sections')]);
    }
}
