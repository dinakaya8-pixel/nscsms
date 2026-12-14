<?php

namespace App\Http\Controllers;

use App\Services\LandingPageData;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __construct(private LandingPageData $landingPageData) {}

    public function index(): View
    {
        return view('landing', $this->landingPageData->home());
    }
}
