<?php

namespace App\Http\Controllers;

use Inertia\Inertia;

class LandingPageController extends Controller
{
    public function landing() {
        return Inertia::render('LandingPage');
    }
}
