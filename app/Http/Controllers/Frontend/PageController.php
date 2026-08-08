<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\View\View;

class PageController extends Controller
{
    public function guide(): View
    {
        $setting = Setting::current();

        return view('frontend.guide', compact('setting'));
    }
}
