<?php

namespace App\Http\Controllers;

use App\Models\Service;

class HomeController extends Controller
{
    public function __invoke()
    {
        $services = Service::where('is_active', true)->orderBy('name')->get();

        return view('home', compact('services'));
    }
}
