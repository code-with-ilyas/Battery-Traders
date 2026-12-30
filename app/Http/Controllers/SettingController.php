<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Support\PublicUpload;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function index(): View
    {
        $settings = [];
        foreach (Setting::defaults() as $key => $default) {
            $settings[$key] = $key === 'company_address' ? Setting::companyAddress() : Setting::get($key, $default);
        }

        return view('settings.index', ['settings' => $settings]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'software_name' => ['required', 'string', 'max:120'],
            'software_subtitle' => ['nullable', 'string', 'max:120'],
            'company_name' => ['required', 'string', 'max:120'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,svg', 'max:5120'],
            'remove_logo' => ['nullable', 'boolean'],
            'favicon' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,svg,ico', 'max:2048'],
            'remove_favicon' => ['nullable', 'boolean'],
            'company_tagline' => ['nullable', 'string', 'max:160'],
            'company_address' => ['nullable', 'string', 'max:255'],
            'company_phone' => ['nullable', 'string', 'max:40'],
            'company_whatsapp' => ['nullable', 'string', 'max:40'],
            'company_email' => ['nullable', 'email', 'max:120'],
            'bank_name' => ['nullable', 'string', 'max:80'],
            'bank_account_title' => ['nullable', 'string', 'max:120'],
            'bank_iban' => ['nullable', 'string', 'max:60'],
            'currency' => ['required', 'string', 'max:10'],
            'date_format' => ['required', 'in:d-m-Y,Y-m-d,d/m/Y'],
            'invoice_prefix' => ['required', 'string', 'max:20'],
            'tax_percent' => ['required', 'numeric', 'min:0', 'max:100'],
            'default_warranty_months' => ['required', 'integer', 'min:0', 'max:120'],
        ]);

        if ($request->boolean('remove_logo')) {
            PublicUpload::delete(Setting::get('company_logo'));
            Setting::set('company_logo', '');
        }
        if ($request->hasFile('logo')) {
            PublicUpload::delete(Setting::get('company_logo'));
            Setting::set('company_logo', PublicUpload::store($request->file('logo'), 'settings'));
        }
        if ($request->boolean('remove_favicon')) {
            PublicUpload::delete(Setting::get('company_favicon'));
            Setting::set('company_favicon', '');
        }
        if ($request->hasFile('favicon')) {
            PublicUpload::delete(Setting::get('company_favicon'));
            Setting::set('company_favicon', PublicUpload::store($request->file('favicon'), 'settings'));
        }
        unset($data['logo'], $data['remove_logo'], $data['favicon'], $data['remove_favicon']);

        foreach ($data as $key => $value) {
            Setting::set($key, $value ?? '');
        }

        return redirect()->route('settings.index')->with('success', 'Settings saved successfully.');
    }
}
