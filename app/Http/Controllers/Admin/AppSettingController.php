<?php

namespace App\Http\Controllers\Admin;

use App\CPU\Helpers;
use App\Http\Controllers\Controller;
use App\Models\AppSetting;
use Exception;
use Illuminate\Http\Request;

class AppSettingController extends Controller
{
    public function update(Request $request)
    {
        try {
            foreach ($request->all() as $key => $value) {
                if ($key != '_token' && $value != null) {
                    if ($key != 'app_logo' || $key != 'short_logo') {
                        $this->setPaginateSetting($key, $value);
                        Helpers::updateEnvCredentials($key, $value);
                    }
                    if ($key == 'app_logo' || $key == 'short_logo') {
                        $this->setImageSetting($key, $value);
                    }
                }
            }

            return back()->with('update', 'Settings Updated Successfully');
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }

    }

    private function setPaginateSetting($key, $value)
    {
        session([$key => $value]);
        AppSetting::updateOrCreate(['key' => $key], ['value' => $value]);
    }

    private function setImageSetting($key, $value)
    {
        $currentValue = AppSetting::where('key', $key)->value('value');

        if ($currentValue) {
            $previousImagePath = public_path('storage/images/settings/'.$currentValue);
            if (file_exists($previousImagePath)) {
                unlink($previousImagePath);
            }
        }

        $fileName = time().rand(100, 999).'.'.$value->getClientOriginalExtension();
        $value->storeAs('public/images/settings', $fileName);

        session([$key => $fileName]);
        AppSetting::updateOrCreate(['key' => $key], ['value' => $fileName]);
    }
}
