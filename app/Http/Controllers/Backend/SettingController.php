<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\SettingRequest;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function edit(): View
    {
        return view('backend.settings.edit', [
            'setting' => Setting::query()->firstOrCreate([]),
        ]);
    }

    public function update(SettingRequest $request): RedirectResponse
    {
        $setting = Setting::query()->firstOrCreate([]);
        $data = $request->validated();
        $data['maintenance_mode'] = $request->boolean('maintenance_mode');
        $setting->update($data);

        return back()->with('success', 'Settings updated successfully.');
    }

}
