<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    protected $fillable = ['key', 'value', 'group'];

    public static function get(string $key, mixed $default = null): mixed
    {
        $all = Cache::rememberForever('settings.all', fn () => static::query()->pluck('value', 'key')->all());

        // Row maujood hai lekin value khaali/null hai to khaali hi rahegi —
        // default sirf tab jab row bani hi nahi. Empty means empty.
        return is_array($all) && array_key_exists($key, $all) ? ($all[$key] ?? '') : $default;
    }

    public static function set(string $key, mixed $value, string $group = 'general'): void
    {
        static::query()->updateOrCreate(['key' => $key], ['value' => $value, 'group' => $group]);
        Cache::forget('settings.all');
    }

    public static function softwareName(): string
    {
        try {
            return static::get('software_name', 'Sanan Battery Traders') ?: 'Sanan Battery Traders';
        } catch (\Throwable) {
            return 'Sanan Battery Traders';
        }
    }

    public static function softwareSubtitle(): string
    {
        try {
            return static::get('software_subtitle', 'Battery Management System') ?: 'Battery Management System';
        } catch (\Throwable) {
            return 'Battery Management System';
        }
    }

    public static function logoUrl(): string
    {
        try {
            $logo = static::get('company_logo', '');
        } catch (\Throwable) {
            $logo = '';
        }

        // ?v=design10 busts the browser cache so the Design 10 logo shows at once.
        return $logo ? asset($logo) : asset('images/logo-circle.svg').'?v=design10';
    }

    /**
     * Full logo for the login page: the Settings-uploaded logo wins,
     * otherwise the Design 10 full logo (circle + name) is shown.
     */
    public static function fullLogoUrl(): string
    {
        try {
            $logo = static::get('company_logo', '');
        } catch (\Throwable) {
            $logo = '';
        }

        return $logo ? asset($logo) : asset('images/logo.svg').'?v=design10';
    }

    /**
     * Favicon comes from the Settings "Favicon Upload" option. Without an
     * uploaded favicon the Design 10 circle badge is used. The uploaded
     * company logo never becomes the favicon (it is usually square/box).
     * ?v=circle busts the browser cache of the old box icon.
     */
    public static function faviconUrl(): string
    {
        try {
            $favicon = static::get('company_favicon', '');
        } catch (\Throwable) {
            $favicon = '';
        }

        // Uploaded favicon is always served circle-cropped (transparent
        // corners) so a square upload never shows as a box in the tab.
        return $favicon
            ? url('/favicon-circle').'?v='.substr(md5($favicon), 0, 8)
            : asset('images/favicon.svg').'?v=circle';
    }

    public static function faviconType(): string
    {
        try {
            $favicon = (string) static::get('company_favicon', '');
        } catch (\Throwable) {
            $favicon = '';
        }

        return match (strtolower(pathinfo($favicon, PATHINFO_EXTENSION))) {
            'svg' => 'image/svg+xml',
            '' => 'image/svg+xml',
            // Raster uploads are served as circle-cropped PNG.
            default => 'image/png',
        };
    }

    /**
     * Address/numbers/bank: Settings se truly dynamic.
     * Empty means empty — Settings mein khaali chhora to kahin show nahi hoga,
     * old hardcoded value kabhi wapas nahi ayegi. Default sirf tab hai jab
     * setting row abhi bani hi nahi (fresh install / naye bank fields).
     */
    private static function dynamic(string $key): string
    {
        try {
            return trim((string) static::get($key, static::defaults()[$key] ?? ''));
        } catch (\Throwable) {
            return '';
        }
    }

    public static function companyAddress(): string
    {
        $address = static::dynamic('company_address');
        // Purana default address card walay Urdu address se badal gaya hai —
        // sequence card wali hi hai. User ka apna likha address waisa hi rahega,
        // khaali chhora ho to khaali hi rahega (empty means empty).
        return in_array($address, ['Irum Plaza, Near Kohat Road Flyover, Ring Road, Peshawar', 'ایڈریس: دکان نمبر 2 مشترکہ مارکیٹ نزد Daewoo بس اڈہ حاجی کیمپ پشاور'], true) ? 'ایڈریس: دکان نمبر 2، مشترکہ مارکیٹ، نزد Daewoo بس اڈہ، حاجی کیمپ، پشاور' : $address;
    }
    public static function companyWhatsapp(): string { return static::dynamic('company_whatsapp'); }
    public static function companyPhone(): string { return static::dynamic('company_phone'); }
    public static function bankName(): string { return static::dynamic('bank_name'); }
    public static function bankAccountTitle(): string { return static::dynamic('bank_account_title'); }
    public static function bankIban(): string { return static::dynamic('bank_iban'); }

    public static function defaults(): array
    {
        return [
            'software_name' => 'Sanan Battery Traders',
            'software_subtitle' => 'Battery Management System',
            'company_logo' => '',
            'company_favicon' => '',
            'company_name' => 'Sanan Battery Traders',
            'company_tagline' => 'Battery Sales, Exchange & Warranty',
            'company_address' => 'ایڈریس: دکان نمبر 2، مشترکہ مارکیٹ، نزد Daewoo بس اڈہ، حاجی کیمپ، پشاور',
            'company_phone' => '03139777379',
            'company_whatsapp' => '03336268019',
            'bank_name' => 'Meezan Bank',
            'bank_account_title' => 'SANAN TRADERS',
            'bank_iban' => 'PK84 MEZN 0007 1401 1240 7190',
            'company_email' => '',
            'currency' => 'PKR',
            'date_format' => 'd-m-Y',
            'invoice_prefix' => 'INV-',
            'tax_percent' => '0',
            'default_warranty_months' => '12',
        ];
    }
}
