<?php

namespace App\Http\Controllers\panel;

use App\Http\Controllers\Controller;
use App\Models\HeaderSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class HeaderSettingController extends Controller
{
    public function index(): View
    {
        $headers = HeaderSetting::withCount('links')->orderByDesc('id')->paginate(10);
        return view('panel.main.header.index', compact('headers'));
    }

    public function create(): View|RedirectResponse
    {
        if (HeaderSetting::exists()) {
            return redirect()
                ->route('panel.header.index')
                ->with('error', 'تنظیمات هدر قبلاً ساخته شده است. ابتدا آن را حذف کنید.');
        }

        return view('panel.main.header.create');
    }

    public function store(Request $request): RedirectResponse
    {
        if (HeaderSetting::exists()) {
            return redirect()
                ->route('panel.header.index')
                ->with('error', 'تنظیمات هدر قبلاً ساخته شده است.');
        }

        $validated = $request->validate([
            'brand_name' => ['required', 'string', 'max:50'],
            'brand_icon' => ['nullable', 'string', 'max:20'],
            'is_active' => ['nullable', 'boolean'],

            'links' => ['nullable', 'array'],
            'links.*.title' => ['required_with:links.*.url', 'string', 'max:100'],
            'links.*.url' => ['required_with:links.*.title', 'string', 'max:255'],
            'links.*.order' => ['nullable', 'integer', 'min:0'],
        ]);

        DB::transaction(function () use ($validated, $request) {
            $header = HeaderSetting::create([
                'brand_name' => $validated['brand_name'],
                'brand_icon' => $validated['brand_icon'] ?? '✥',
                'is_active' => $request->boolean('is_active'),
            ]);

            foreach ($validated['links'] ?? [] as $i => $link) {
                if (empty($link['title']) || empty($link['url'])) continue;

                $header->links()->create([
                    'title' => $link['title'],
                    'url' => $link['url'],
                    'order' => $link['order'] ?? $i,
                ]);
            }
        });

        return redirect()
            ->route('panel.header.index')
            ->with('status', 'تنظیمات هدر ساخته شد.');
    }

    public function show(HeaderSetting $header): View
    {
        $header->load('links');
        return view('panel.main.header.show', ['header' => $header]);
    }

    public function edit(HeaderSetting $header): View
    {
        $header->load('links');
        return view('panel.main.header.edit', ['header' => $header]);
    }

    public function update(Request $request, HeaderSetting $header): RedirectResponse
    {
        $validated = $request->validate([
            'brand_name' => ['required', 'string', 'max:50'],
            'brand_icon' => ['nullable', 'string', 'max:20'],
            'is_active' => ['nullable', 'boolean'],

            'links' => ['nullable', 'array'],
            'links.*.title' => ['required_with:links.*.url', 'string', 'max:100'],
            'links.*.url' => ['required_with:links.*.title', 'string', 'max:255'],
            'links.*.order' => ['nullable', 'integer', 'min:0'],
        ]);

        DB::transaction(function () use ($validated, $request, $header) {
            $header->update([
                'brand_name' => $validated['brand_name'],
                'brand_icon' => $validated['brand_icon'] ?? '✥',
                'is_active' => $request->boolean('is_active'),
            ]);

            $header->links()->delete();

            foreach ($validated['links'] ?? [] as $i => $link) {
                if (empty($link['title']) || empty($link['url'])) continue;

                $header->links()->create([
                    'title' => $link['title'],
                    'url' => $link['url'],
                    'order' => $link['order'] ?? $i,
                ]);
            }
        });

        return redirect()
            ->route('panel.header.index')
            ->with('status', 'تنظیمات هدر بروزرسانی شد.');
    }

    public function destroy(HeaderSetting $header): RedirectResponse
    {
        $header->delete();

        return redirect()
            ->route('panel.header.index')
            ->with('status', 'تنظیمات هدر حذف شد.');
    }
}