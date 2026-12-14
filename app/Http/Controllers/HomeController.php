<?php

namespace App\Http\Controllers;

use App\Services\LandingPageData;
use Illuminate\Support\Facades\Crypt;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __construct(private LandingPageData $landingPageData) {}

    public function index(): View
    {
        $landingData = $this->landingPageData->home();
        $landingData['contactFormStartedAt'] = Crypt::encryptString((string) now()->getTimestamp());

        return view('landing', $landingData);
    }
}
