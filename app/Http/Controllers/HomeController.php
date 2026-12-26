<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $settings = [];
        try {
            foreach (Setting::defaults() as $key => $default) {
                $settings[$key] = Setting::get($key, $default);
            }
        } catch (\Throwable) {
            $settings = Setting::defaults();
        }

        return view('home', ['settings' => $settings]);
    }
}
