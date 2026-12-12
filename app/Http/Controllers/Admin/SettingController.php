<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesUploads;
use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Validation\Rule;

class SettingController extends Controller
{
    use HandlesUploads;

    public function edit()
    {
        $setting = Setting::current();
        return view('admin.settings.edit', compact('setting'));
    }

    public function update(Request $request)
    {
        $demos = array_keys(Setting::demoImages());

        $data = $request->validate([
            'logo_dark'     => 'nullable|image|max:2048',
            'logo_light'    => 'nullable|image|max:2048',
            'logo_header_h' => 'nullable|integer|min:20|max:120',
            'logo_footer_h' => 'nullable|integer|min:20|max:140',
            'logo_admin_h'  => 'nullable|integer|min:20|max:80',
            'bg_image'      => 'nullable|image|max:6144',
            'remove_bg'     => 'nullable|boolean',
            'bg_mode'       => ['required', Rule::in(Setting::BG_MODES)],
            'bg_dark_demo'  => ['nullable', Rule::in($demos)],
            'bg_light_demo' => ['nullable', Rule::in($demos)],
            'bg_fit'        => 'required|in:cover,contain,stretch',
            'bg_position'   => 'required|in:top,center,bottom',
            'bg_blur'       => 'required|integer|min:0|max:12',
            'bg_veil'       => 'required|integer|min:0|max:100',
            'bg_brightness' => 'required|integer|min:60|max:140',
            'bg_saturation' => 'required|integer|min:50|max:150',
            'theme_a'       => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'theme_b'       => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'font_body'     => ['required', Rule::in(Setting::FONTS)],
            'font_heading'  => ['required', Rule::in(Setting::FONTS)],
            'hero_text'       => ['required', Rule::in(Setting::HERO_TEXT)],
            'hero_text_color' => ['nullable', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'header_shade_default' => 'nullable|boolean',
            'header_shade'    => ['nullable', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'header_design'   => ['required', Rule::in(Setting::HEADER_DESIGNS)],
        ]);

        $attributes = Arr::except($data, ['logo_dark', 'logo_light', 'bg_image', 'remove_bg', 'header_shade_default']);
        foreach (['logo_header_h', 'logo_footer_h', 'logo_admin_h'] as $column) {
            $attributes[$column] = $request->filled($column) ? (int) $data[$column] : null;
        }
        foreach (['bg_dark_demo', 'bg_light_demo'] as $column) {
            if (! $request->filled($column)) {
                unset($attributes[$column]);
            }
        }

        $attributes['theme_a'] = strtoupper($data['theme_a']);
        $attributes['theme_b'] = strtoupper($data['theme_b']);
        $attributes['hero_text_color'] = strtoupper($data['hero_text_color'] ?? Setting::DEFAULT_HERO_CUSTOM);
        $attributes['header_shade'] = $request->boolean('header_shade_default') || ! $request->filled('header_shade')
            ? null
            : strtoupper($data['header_shade']);

        if ($request->hasFile('bg_image')) {
            $attributes['bg_mode'] = 'upload';
        } elseif ($request->boolean('remove_bg')) {
            $attributes['bg_image_path'] = null;
        }

        $this->saveWithUploads(Setting::current(), $attributes, [
            'logo_dark_path' => [$request->file('logo_dark'), 'settings', 'logo_dark'],
            'logo_light_path' => [$request->file('logo_light'), 'settings', 'logo_light'],
            'bg_image_path' => [$request->file('bg_image'), 'settings', 'bg_image'],
        ]);

        return redirect()->route('admin.settings.edit')->with('status', 'Settings saved.');
    }

    /** Quick dark / light switch used by the admin sidebar (no full settings form needed). */
    public function mode(Request $request)
    {
        $data = $request->validate([
            'site_mode' => ['required', Rule::in(Setting::SITE_MODES)],
        ]);

        $setting = Setting::current();
        $setting->site_mode = $data['site_mode'];
        $setting->save(); // clears the cached copy the public pages read

        return response()->json(['site_mode' => $setting->siteMode()]);
    }
}