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

        return $all[$key] ?? $default;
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
     * Favicon is always the Design 10 circle badge. An uploaded logo is
     * usually a square/box image, so it must never become the favicon —
     * otherwise the browser tab shows a box instead of the circle.
     * ?v=circle busts the browser cache of the old box icon.
     */
    public static function faviconUrl(): string
    {
        return asset('images/favicon.svg').'?v=circle';
    }

    public static function defaults(): array
    {
        return [
            'software_name' => 'Sanan Battery Traders',
            'software_subtitle' => 'Battery Management System',
            'company_logo' => '',
            'company_name' => 'Sanan Battery Traders',
            'company_tagline' => 'Battery Sales, Exchange & Warranty',
            'company_address' => 'Irum Plaza, Near Kohat Road Flyover, Ring Road, Peshawar',
            'company_phone' => '',
            'company_whatsapp' => '',
            'company_email' => '',
            'currency' => 'PKR',
            'date_format' => 'd-m-Y',
            'invoice_prefix' => 'INV-',
            'tax_percent' => '0',
            'default_warranty_months' => '12',
        ];
    }
}
