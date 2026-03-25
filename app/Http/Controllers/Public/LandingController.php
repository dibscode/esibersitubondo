<?php

namespace App\Http\Controllers\Public;

use App\Models\SliderImage;
use Illuminate\View\View;

class LandingController
{
    public function __invoke(): View
    {
        $images = SliderImage::query()->latest()->get();

        return view('public.landing', [
            'images' => $images,
        ]);
    }
}
