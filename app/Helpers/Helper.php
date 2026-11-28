<?php

use Filament\Facades\Filament;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Number;
use Illuminate\Support\Str;

function hcDateTimeFormate($date, $format = 'Y-m-d H:i:s')
{
    $dateTime = new DateTime($date);
    return $dateTime->format($format);
}

function hcGlobalDateFormat($format = "d F Y")
{
    return $format;
}
function hcGlobalDateTimeFormat($format = "d F Y h:i:a")
{
    return $format;
}
function hcNumberToWord($number = 0)
{
    return Number::spell($number);
}

function hcDateFormate($date = null, $formate = "Y-m-d")
{
    return $date ? date($formate, strtotime($date)) : date($formate);
}

function hcAuthUser()
{
    return Auth::user() ?? (object) ['id' => null];
}

function hcGetSlug($string)
{
    // Treat "+" as a word separator so "RO+UV" becomes "ro-uv", not "rouv".
    return Str::slug(str_replace('+', ' ', (string) $string));
}

function hcGetUuid()
{
    return Str::uuid();
};


function hcGetLang($list = '')
{
    $defaultLangList = __("list.$list");

    return $defaultLangList;
}

/**
 * Public URL for a stored media path. Absolute URLs (e.g. CDN images) pass through untouched.
 */
function hcMediaUrl(?string $path, string $disk = 'public'): ?string
{
    if (blank($path)) {
        return null;
    }

    if (Str::startsWith($path, ['http://', 'https://', '//', 'data:'])) {
        return $path;
    }

    return \Illuminate\Support\Facades\Storage::disk($disk)->url($path);
}

/** Read a site setting (see App\Support\SiteSettings for keys and defaults). */
function hcSetting(string $key, mixed $default = null): mixed
{
    return \App\Support\SiteSettings::get($key, $default);
}

function hcIsAdmin(): bool
{
    return (hcAuthUser()->role ?? null) === 'admin';
}
