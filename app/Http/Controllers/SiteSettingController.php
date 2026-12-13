<?php

namespace App\Http\Controllers;

use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class SiteSettingController extends Controller
{
    public function index()
    {
        abort_unless(Auth::user()->isPlatformAdmin(), 403, 'Hanya akun developer yang bisa mengatur situs.');

        return view('site-settings.index', [
            'groups' => config('landing.groups', []),
            'palette' => config('landing.palette', []),
        ]);
    }

    public function update(Request $request)
    {
        abort_unless(Auth::user()->isPlatformAdmin(), 403, 'Hanya akun developer yang bisa mengatur situs.');

        $data = $request->validate([
            'settings' => ['required', 'array'],
            'settings.*' => ['nullable', 'string', 'max:2000'],
            'brand_mark' => ['nullable', 'image', 'max:2048'],
            'favicon' => ['nullable', 'image', 'max:2048'],
            'logo' => ['nullable', 'image', 'max:2048'],
        ]);

        $allowed = [];

        foreach (config('landing.groups', []) as $group) {
            foreach ($group['fields'] ?? [] as $key => $field) {
                $allowed[] = $key;
            }
        }

        foreach (config('landing.palette', []) as $key => $field) {
            $allowed[] = $key;
        }

        $values = [];
        foreach ($data['settings'] as $key => $value) {
            if (in_array($key, $allowed, true)) {
                $values[$key] = $value ?? '';
            }
        }

        SiteSetting::setMany($values);

        $directory = public_path('uploads/site');
        if (! is_dir($directory)) {
            mkdir($directory, 0755, true);
        }

        foreach (['brand_mark' => 'brand_mark_path', 'favicon' => 'favicon_path', 'logo' => 'logo_path'] as $input => $key) {
            if (! $request->hasFile($input)) {
                continue;
            }

            $file = $request->file($input);
            $filename = $input.'-'.Str::random(12).'.'.$file->getClientOriginalExtension();
            $file->move($directory, $filename);
            SiteSetting::setMany([$key => 'uploads/site/'.$filename]);
        }

        return back()->with('success', 'Pengaturan situs disimpan.');
    }
}
