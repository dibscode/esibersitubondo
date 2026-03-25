<?php

namespace App\Http\Controllers\Admin;

use App\Models\SliderImage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class SliderController
{
    public function index(): View
    {
        $images = SliderImage::query()->orderByDesc('created_at')->get();

        return view('admin.slider.index', [
            'images' => $images,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'image' => ['required', 'image', 'max:5120', 'mimes:jpg,jpeg,png'],
        ]);

        $path = $request->file('image')->store('sliders', 'public');

        SliderImage::query()->create([
            'image_path' => $path,
            'uploaded_by' => $request->user()?->id,
        ]);

        return back()->with('status', 'Gambar slider berhasil ditambahkan.');
    }

    public function destroy(SliderImage $sliderImage): RedirectResponse
    {
        if (Storage::disk('public')->exists($sliderImage->image_path)) {
            Storage::disk('public')->delete($sliderImage->image_path);
        }

        $sliderImage->delete();

        return back()->with('status', 'Gambar slider berhasil dihapus.');
    }
}
