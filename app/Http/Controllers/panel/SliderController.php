<?php

namespace App\Http\Controllers\panel;

use App\Http\Controllers\Controller;
use App\Models\Slider;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class SliderController extends Controller
{
    public function index(): View
    {
        $sliders = Slider::orderBy('order')->paginate(10);
        return view('panel.main.slider.index', compact('sliders'));
    }

    public function create(): View
    {
        return view('panel.main.slider.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'eyebrow' => ['nullable', 'string', 'max:100'],
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['image'] = $request->file('image')->store('sliders', 'public');
        $validated['is_active'] = $request->boolean('is_active'); // ← اصلاح شد
        $validated['order'] = $validated['order'] ?? 0;

        Slider::create($validated);

        return redirect()
            ->route('panel.sliders.index')
            ->with('status', 'اسلاید جدید ساخته شد.');
    }

    public function show(Slider $slider): View
    {
        return view('panel.main.slider.show', compact('slider'));
    }

    public function edit(Slider $slider): View
    {
        return view('panel.main.slider.edit', compact('slider'));
    }

    public function update(Request $request, Slider $slider): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'eyebrow' => ['nullable', 'string', 'max:100'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        if ($request->hasFile('image')) {
            if ($slider->image) {
                Storage::disk('public')->delete($slider->image);
            }
            $validated['image'] = $request->file('image')->store('sliders', 'public');
        } else {
            unset($validated['image']);
        }

        $validated['is_active'] = $request->boolean('is_active'); // ← اصلاح شد
        $validated['order'] = $validated['order'] ?? 0;

        $slider->update($validated);

        return redirect()
            ->route('panel.sliders.index')
            ->with('status', 'اسلاید بروزرسانی شد.');
    }

    public function destroy(Slider $slider): RedirectResponse
    {
        if ($slider->image) {
            Storage::disk('public')->delete($slider->image);
        }

        $slider->delete();

        return redirect()
            ->route('panel.sliders.index')
            ->with('status', 'اسلاید حذف شد.');
    }
}