<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminActivityLog;
use App\Models\AdminSetting;
use Illuminate\Http\Request;

class AdminSettingsController extends Controller
{
    public function index()
    {
        $settings = AdminSetting::all()->keyBy('key');
        return view('admin.settings', compact('settings'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'settings' => ['required', 'array'],
        ]);

        $adminId = session('admin_id');
        $changed = [];

        foreach ($data['settings'] as $key => $value) {
            $setting = AdminSetting::where('key', $key)->first();
            if ($setting) {
                $oldVal = $setting->value;
                if ($oldVal !== $value) {
                    $setting->update(['value' => $value]);
                    $changed[$key] = [
                        'old' => $setting->type === 'password' ? '*****' : $oldVal,
                        'new' => $setting->type === 'password' ? '*****' : $value
                    ];
                }
            } else {
                // If it doesn't exist, create it
                AdminSetting::create([
                    'key' => $key,
                    'value' => $value,
                    'type' => 'text'
                ]);
                $changed[$key] = [
                    'old' => null,
                    'new' => $value
                ];
            }
        }

        if (!empty($changed)) {
            AdminActivityLog::log($adminId, 'settings_update', null, $changed);
        }

        return redirect()->route('admin.settings')->with('success', 'System configurations updated successfully.');
    }
}
