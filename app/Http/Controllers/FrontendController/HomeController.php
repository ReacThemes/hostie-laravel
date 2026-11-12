<?php

namespace App\Http\Controllers\FrontendController;

use App\Http\Controllers\Controller;

class HomeController extends Controller
{
    // Default home page (formerly Home Two)
    public function index()
    {
        $bodyClass = 'page-template template-two';
        return view('Frontend.Homes.index', compact('bodyClass'));
    }
}
