<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Setting;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    public function index()
    {
        $settings = Setting::first();

        if (!$settings) {
            $settings = Setting::create([
                'store_name' => 'S. Kumar Furniture',
                'theme' => 'light'
            ]);
        }

        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $settings = Setting::first();

        if ($request->hasFile('logo')) {
            if ($settings->logo) {
                Storage::disk('public')->delete($settings->logo);
            }

            $logoPath = $request->file('logo')->store('admin-logo', 'public');
            $settings->logo = $logoPath;
        }

        $settings->update([
            'store_name'  => $request->store_name,
            'store_email' => $request->store_email,
            'store_phone' => $request->store_phone,
            'address'     => $request->address,
            'theme'       => $request->theme
        ]);

        return back()->with('success', 'Settings saved successfully');
    }
}