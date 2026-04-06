<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function edit()
    {
        $settings = Setting::getSettings();

        return view('settings.edit', compact('settings'));
    }

    public function update(Request $request)
    {
        $settings = Setting::getSettings();

        $data = $request->validate([
            'company_name' => 'nullable|string|max:255',
            'owner_name' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:50',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
        ]);

        if ($request->hasFile('logo')) {
            $path = $request->file('logo')->store('logos', 'public');
            $data['logo'] = $path;
        }

        $settings->update($data);

        return redirect()->route('settings.edit')->with('success', 'Configuración guardada correctamente');
    }
}
