<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class SiteSettings
{
    /** @return array<string, mixed> */
    public function all(): array
    {
        $settings = config('brand', []);
        foreach (DB::table('site_settings')->pluck('value', 'key') as $key => $value) {
            $decoded = is_string($value) ? json_decode($value, true) : $value;
            if (json_last_error() === JSON_ERROR_NONE || ! is_string($value)) {
                $settings[$key] = $decoded;
            }
        }

        return $settings;
    }

    /** @param array<string, mixed> $settings */
    public function save(array $settings): void
    {
        $now = now();
        foreach ($settings as $key => $value) {
            $setting = ['value' => json_encode($value, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR), 'updated_by' => auth()->id(), 'updated_at' => $now];
            $exists = DB::table('site_settings')->where('key', $key)->exists();
            if ($exists) {
                DB::table('site_settings')->where('key', $key)->update($setting);
            } else {
                DB::table('site_settings')->insert($setting + ['key' => $key, 'created_at' => $now]);
            }
        }
    }
}
