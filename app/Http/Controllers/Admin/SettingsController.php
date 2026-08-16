<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class SettingsController extends Controller
{
    protected array $groups = [
        'identity' => 'هوية الجمعية',
        'colors' => 'ألوان الموقع',
        'fonts' => 'الخطوط',
        'contact' => 'معلومات التواصل',
        'social' => 'وسائل التواصل الاجتماعي',
        'home' => 'عناوين الصفحة الرئيسية',
        'integrations' => 'التكامل مع الخدمات الخارجية',
        'general' => 'عام',
    ];

    /** خيارات الخطوط المتاحة (القيمة = عائلة CSS، وما بعد "google:" يُحمّل من Google Fonts) */
    public const FONT_OPTIONS = [
        '"SFProAR", Helvetica, sans-serif' => 'الافتراضي (SF Pro Arabic)',
        '"EXPO Arabic", sans-serif' => 'إكسبو عربي (EXPO Arabic)',
        '"Mirsal", sans-serif' => 'مرسال (Mirsal)',
        'google:Tajawal' => 'Tajawal (يتطلب إنترنت)',
        'google:Cairo' => 'Cairo (يتطلب إنترنت)',
        'google:Almarai' => 'Almarai (يتطلب إنترنت)',
    ];

    public function edit()
    {
        abort_unless(auth()->user()?->hasPermission('settings', 'view'), 403, 'ليس لديك صلاحية للإعدادات.');
        $settings = Setting::orderBy('group')->orderBy('sort_order')->get()->groupBy('group');
        $groups = $this->groups;
        $fontOptions = self::FONT_OPTIONS;

        return view('admin.settings', compact('settings', 'groups', 'fontOptions'));
    }

    public function update(Request $request)
    {
        abort_unless(auth()->user()?->hasPermission('settings', 'edit'), 403, 'ليس لديك صلاحية لتعديل الإعدادات.');
        $settings = Setting::all();

        foreach ($settings as $setting) {
            if ($setting->type === 'image') {
                if ($request->hasFile('settings.' . $setting->key)) {
                    $file = $request->file('settings.' . $setting->key);
                    $dir = public_path('uploads/settings');
                    File::ensureDirectoryExists($dir);
                    $name = date('Ymd_His') . '_' . Str::random(6) . '.' . $file->getClientOriginalExtension();
                    $file->move($dir, $name);
                    $setting->value = 'uploads/settings/' . $name;
                    $setting->save();
                }
                continue;
            }

            $value = $request->input('settings.' . $setting->key);
            $setting->value = $value;
            $setting->save();
        }

        return redirect()->route('admin.settings.edit')->with('success', 'تم حفظ الإعدادات بنجاح.');
    }
}
