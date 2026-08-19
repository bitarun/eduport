<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\EmailSettingRequest;
use App\Http\Requests\GatewaySettingRequest;
use App\Http\Requests\SocialSettingRequest;
use App\Http\Requests\WebsiteSettingRequest;
use App\Services\SettingService;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    protected SettingService $settingService;

    public function __construct(SettingService $settingService)
    {
        $this->settingService = $settingService;
    }

    public function index()
    {
        $settings = $this->settingService->all();
        return view('admin.settings.index', compact('settings'));
    }

    public function website(WebsiteSettingRequest $request)
    {
        $this->settingService->update($request->validated());

        return redirect()
            ->route('admin.settings.index', ['tab' => $request->active_tab])
            ->with('success', 'تنظیمات وبسایت با موفقیت ذخیره شد.');
    }

    public function social(SocialSettingRequest $request)
    {
        $this->settingService->update($request->validated());

        return redirect()
            ->route('admin.settings.index', ['tab' => $request->active_tab])
            ->with('success', 'تنظیمات مربوط به شبکه‌های اجتماعی با موفقیت ذخیره شد.');
    }

    public function email(EmailSettingRequest $request)
    {
        $this->settingService->update($request->validated());

        return redirect()
            ->route('admin.settings.index', ['tab' => $request->active_tab])
            ->with('success', 'تنظیمات مربوط به ایمیل با موفقیت ذخیره شد.');
    }

    public function gateway(GatewaySettingRequest $request)
    {
        $this->settingService->update($request->validated());

        return redirect()
            ->route('admin.settings.index', ['tab' => $request->active_tab])
            ->with('success', 'تنظیمات درگاه پرداخت با موفقیت ذخیره شد.');
    }
}
