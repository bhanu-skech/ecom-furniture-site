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
        $data = $request->validate([
            'store_name' => 'nullable|string|max:255',
            'store_email' => 'nullable|email|max:255',
            'store_phone' => 'nullable|string|max:30',
            'address' => 'nullable|string|max:1000',
            'theme' => 'required|in:light,orange,dark',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $settings = Setting::firstOrCreate([], [
            'store_name' => 'S. Kumar Furniture',
            'theme' => 'light',
        ]);

        if ($request->hasFile('logo')) {
            if ($settings->logo) {
                Storage::disk('public')->delete($settings->logo);
            }

            $logoPath = $request->file('logo')->store('admin-logo', 'public');
            $data['logo'] = $logoPath;
        }

        $settings->update($data);

        return back()->with('success', 'Settings saved successfully');
    }
}
