<?php

namespace App\Http\Controllers\panel;

use App\Http\Controllers\Controller;
use App\Models\SeoSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class SeoSettingController extends Controller
{
    public function index(): View
    {
        $settings = SeoSetting::orderByDesc('id')->paginate(10);
        return view('panel.main.seo.index', compact('settings'));
    }

    public function create(): View|RedirectResponse
    {
        if (SeoSetting::exists()) {
            return redirect()->route('panel.seo-settings.index')
                ->with('error', 'تنظیمات SEO قبلاً ساخته شده است.');
        }
        return view('panel.main.seo.create');
    }

    public function store(Request $request): RedirectResponse
    {
        if (SeoSetting::exists()) {
            return redirect()->route('panel.seo-settings.index')
                ->with('error', 'تنظیمات SEO قبلاً ساخته شده است.');
        }

        $validated = $request->validate([
            'site_title'       => ['nullable', 'string', 'max:150'],
            'site_description' => ['nullable', 'string'],
            'favicon'          => ['nullable', 'image', 'mimes:png,jpg,jpeg,ico,svg', 'max:1024'], // حداکثر 1 مگابایت
        ]);

        if ($request->hasFile('favicon')) {
            $validated['favicon'] = $request->file('favicon')->store('seo', 'public');
        }

        SeoSetting::create($validated);

        return redirect()->route('panel.seo-settings.index')
            ->with('status', 'تنظیمات SEO ساخته شد.');
    }

    public function show(SeoSetting $seo_setting): View
    {
        return view('panel.main.seo.show', ['setting' => $seo_setting]);
    }

    public function edit(SeoSetting $seo_setting): View
    {
        return view('panel.main.seo.edit', ['setting' => $seo_setting]);
    }

    public function update(Request $request, SeoSetting $seo_setting): RedirectResponse
    {
        $validated = $request->validate([
            'site_title'       => ['nullable', 'string', 'max:150'],
            'site_description' => ['nullable', 'string'],
            'favicon'          => ['nullable', 'image', 'mimes:png,jpg,jpeg,ico,svg', 'max:1024'],
        ]);

        if ($request->hasFile('favicon')) {
            if ($seo_setting->favicon) {
                Storage::disk('public')->delete($seo_setting->favicon);
            }
            $validated['favicon'] = $request->file('favicon')->store('seo', 'public');
        } else {
            unset($validated['favicon']);
        }

        $seo_setting->update($validated);

        return redirect()->route('panel.seo-settings.index')
            ->with('status', 'تنظیمات SEO بروزرسانی شد.');
    }

    public function destroy(SeoSetting $seo_setting): RedirectResponse
    {
        if ($seo_setting->favicon) {
            Storage::disk('public')->delete($seo_setting->favicon);
        }

        $seo_setting->delete();

        return redirect()->route('panel.seo-settings.index')
            ->with('status', 'تنظیمات SEO حذف شد.');
    }
}