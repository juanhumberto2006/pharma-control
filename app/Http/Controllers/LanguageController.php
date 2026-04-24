<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;

class LanguageController extends Controller
{
    public function switch(Request $request, string $lang)
    {
        if (!in_array($lang, ['es', 'en'])) {
            abort(400);
        }

        session(['locale' => $lang]);
        App::setLocale($lang);

        return redirect()->back();
    }
}
