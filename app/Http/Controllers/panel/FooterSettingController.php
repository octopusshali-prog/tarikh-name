<?php

namespace App\Http\Controllers\panel;

use App\Http\Controllers\Controller;
use App\Models\FooterSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class FooterSettingController extends Controller
{
    public function index(): View
    {
        $footers = FooterSetting::withCount('links')
            ->orderByDesc('id')
            ->paginate(10);

        return view('panel.main.footer.index', compact('footers'));
    }

    public function create(): View|RedirectResponse
    {
        if (FooterSetting::exists()) {
            return redirect()
                ->route('panel.footer.index')
                ->with('error', 'تنظیمات فوتر قبلاً ساخته شده است. ابتدا آن را حذف کنید.');
        }

        return view('panel.main.footer.create');
    }

    public function store(Request $request): RedirectResponse
    {
        if (FooterSetting::exists()) {
            return redirect()
                ->route('panel.footer.index')
                ->with('error', 'تنظیمات فوتر قبلاً ساخته شده است.');
        }

        $validated = $request->validate([
            // تصویر
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],

            // نام و توضیحات
            'name' => ['required', 'string', 'max:100'],
            'description' => ['required', 'string'],

            // عنوان ستون‌ها
            'links_title' => ['required', 'string', 'max:100'],
            'contact_title' => ['required', 'string', 'max:100'],

            // اطلاعات تماس
            'email' => ['nullable', 'email', 'max:150'],
            'phone' => ['nullable', 'string', 'max:50'],

            'is_active' => ['nullable', 'boolean'],

            // لینک‌ها
            'links' => ['nullable', 'array'],
            'links.*.title' => ['required_with:links.*.url', 'string', 'max:100'],
            'links.*.url' => ['required_with:links.*.title', 'string', 'max:255'],
            'links.*.order' => ['nullable', 'integer', 'min:0'],
        ]);

        $imagePath = null;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('footer', 'public');
        }

        try {
            DB::transaction(function () use ($validated, $request, $imagePath) {

                $footer = FooterSetting::create([
                    'image' => $imagePath,
                    'name' => $validated['name'],
                    'description' => $validated['description'],
                    'links_title' => $validated['links_title'],
                    'contact_title' => $validated['contact_title'],
                    'email' => $validated['email'] ?? null,
                    'phone' => $validated['phone'] ?? null,
                    'is_active' => $request->boolean('is_active'),
                ]);

                foreach ($validated['links'] ?? [] as $i => $link) {

                    if (empty($link['title']) || empty($link['url'])) {
                        continue;
                    }

                    $footer->links()->create([
                        'title' => $link['title'],
                        'url' => $link['url'],
                        'order' => $link['order'] ?? $i,
                    ]);
                }
            });
        } catch (\Throwable $e) {

            if ($imagePath) {
                Storage::disk('public')->delete($imagePath);
            }

            throw $e;
        }

        return redirect()
            ->route('panel.footer.index')
            ->with('status', 'تنظیمات فوتر ساخته شد.');
    }

    public function show(FooterSetting $footer): View
    {
        $footer->load('links');

        return view('panel.main.footer.show', [
            'footer' => $footer,
        ]);
    }

    public function edit(FooterSetting $footer): View
    {
        $footer->load('links');

        return view('panel.main.footer.edit', [
            'footer' => $footer,
        ]);
    }

    public function update(Request $request, FooterSetting $footer): RedirectResponse
    {
        $validated = $request->validate([
            // تصویر جدید (اختیاری)
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],

            // نام و توضیحات
            'name' => ['required', 'string', 'max:100'],
            'description' => ['required', 'string'],

            // عنوان ستون‌ها
            'links_title' => ['required', 'string', 'max:100'],
            'contact_title' => ['required', 'string', 'max:100'],

            // اطلاعات تماس
            'email' => ['nullable', 'email', 'max:150'],
            'phone' => ['nullable', 'string', 'max:50'],

            'is_active' => ['nullable', 'boolean'],

            // لینک‌ها
            'links' => ['nullable', 'array'],
            'links.*.title' => ['required_with:links.*.url', 'string', 'max:100'],
            'links.*.url' => ['required_with:links.*.title', 'string', 'max:255'],
            'links.*.order' => ['nullable', 'integer', 'min:0'],
        ]);

        $oldImage = $footer->image;
        $newImage = null;

        if ($request->hasFile('image')) {
            $newImage = $request->file('image')->store('footer', 'public');
        }

        try {
            DB::transaction(function () use ($validated, $request, $footer, $newImage) {

                $footer->update([
                    'image' => $newImage ?? $footer->image,
                    'name' => $validated['name'],
                    'description' => $validated['description'],
                    'links_title' => $validated['links_title'],
                    'contact_title' => $validated['contact_title'],
                    'email' => $validated['email'] ?? null,
                    'phone' => $validated['phone'] ?? null,
                    'is_active' => $request->boolean('is_active'),
                ]);

                // حذف لینک‌های قبلی
                $footer->links()->delete();

                // ثبت لینک‌های جدید
                foreach ($validated['links'] ?? [] as $i => $link) {

                    if (empty($link['title']) || empty($link['url'])) {
                        continue;
                    }

                    $footer->links()->create([
                        'title' => $link['title'],
                        'url' => $link['url'],
                        'order' => $link['order'] ?? $i,
                    ]);
                }
            });
        } catch (\Throwable $e) {

            if ($newImage) {
                Storage::disk('public')->delete($newImage);
            }

            throw $e;
        }

        // حذف تصویر قبلی فقط پس از ذخیره موفق اطلاعات جدید
        if ($newImage && $oldImage) {
            Storage::disk('public')->delete($oldImage);
        }

        return redirect()
            ->route('panel.footer.index')
            ->with('status', 'تنظیمات فوتر بروزرسانی شد.');
    }

    public function destroy(FooterSetting $footer): RedirectResponse
    {
        $image = $footer->image;

        DB::transaction(function () use ($footer) {
            $footer->delete();
        });

        // حذف تصویر بعد از حذف موفق تنظیمات
        if ($image) {
            Storage::disk('public')->delete($image);
        }

        return redirect()
            ->route('panel.footer.index')
            ->with('status', 'تنظیمات فوتر حذف شد.');
    }
}