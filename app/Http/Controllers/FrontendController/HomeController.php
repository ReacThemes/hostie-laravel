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

    public function indexOne()
    {
        $bodyClass = '';

        return view('Frontend.Homes.indexOne', compact('bodyClass'));
    }

    // Home Two is the default home page
    public function indexTwo()
    {
        return $this->index();
    }

    public function indexThree()
    {
        $bodyClass = 'home-three';

        return view('Frontend.Homes.indexThree', compact('bodyClass'));
    }

    public function indexFour()
    {
        $bodyClass = '';

        return view('Frontend.Homes.indexFour', compact('bodyClass'));
    }

    public function indexFive()
    {
        $bodyClass = '';

        return view('Frontend.Homes.indexFive', compact('bodyClass'));
    }

    public function indexSix()
    {
        $bodyClass = '';

        return view('Frontend.Homes.indexSix', compact('bodyClass'));
    }

    public function indexSeven()
    {
        $bodyClass = 'template-game';

        return view('Frontend.Homes.indexSeven', compact('bodyClass'));
    }

    public function indexEight()
    {
        $bodyClass = 'cloud__hosting';

        return view('Frontend.Homes.indexEight', compact('bodyClass'));
    }

    public function indexNine()
    {
        $bodyClass = '';

        return view('Frontend.Homes.indexNine', compact('bodyClass'));
    }

    public function indexTen()
    {
        $bodyClass = '';

        return view('Frontend.Homes.indexTen', compact('bodyClass'));
    }

    public function indexEleven()
    {
        $bodyClass = 'style__eleven';

        return view('Frontend.Homes.indexEleven', compact('bodyClass'));
    }
}
