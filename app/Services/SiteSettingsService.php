<?php

namespace App\Services;

use App\Models\SiteSetting;
use Illuminate\Support\Facades\Cache;

class SiteSettingsService
{
    public const DEFAULTS = [
        'site_name' => ['value' => 'Discourse PHP', 'type' => 'string', 'group' => 'general', 'label' => 'Site name'],
        'site_description' => ['value' => 'A modern forum platform.', 'type' => 'text', 'group' => 'general', 'label' => 'Site description'],
        'topics_per_page' => ['value' => '30', 'type' => 'integer', 'group' => 'general', 'label' => 'Topics per page'],
        'posts_per_page' => ['value' => '50', 'type' => 'integer', 'group' => 'general', 'label' => 'Posts per page'],
        'allow_registration' => ['value' => '1', 'type' => 'boolean', 'group' => 'general', 'label' => 'Allow registration'],

        'allow_pms' => ['value' => '1', 'type' => 'boolean', 'group' => 'privacy', 'label' => 'Allow private messages'],
        'allow_likes' => ['value' => '1', 'type' => 'boolean', 'group' => 'privacy', 'label' => 'Allow likes'],
        'show_online_users' => ['value' => '1', 'type' => 'boolean', 'group' => 'privacy', 'label' => 'Show online users'],

        'default_trust_level' => ['value' => '0', 'type' => 'integer', 'group' => 'trust', 'label' => 'Default trust level for new users'],
        'min_trust_to_edit' => ['value' => '1', 'type' => 'integer', 'group' => 'trust', 'label' => 'Min trust level to edit posts'],

        'max_title_length' => ['value' => '255', 'type' => 'integer', 'group' => 'content', 'label' => 'Max title length'],
        'max_post_length' => ['value' => '20000', 'type' => 'integer', 'group' => 'content', 'label' => 'Max post length'],
    ];

    public function get(string $key, mixed $default = null): mixed
    {
        $all = $this->all();
        return $all[$key] ?? $default;
    }

    public function all(): array
    {
        return Cache::store('file')->remember('site_settings', null, function () {
            $settings = SiteSetting::all()->keyBy('key');
            $result = [];
            foreach (self::DEFAULTS as $key => $default) {
                $result[$key] = $settings[$key]->value ?? $default['value'];
            }
            return $result;
        });
    }

    public function set(string $key, mixed $value): void
    {
        $default = self::DEFAULTS[$key] ?? ['type' => 'string', 'group' => 'general', 'label' => ucfirst($key)];

        SiteSetting::updateOrCreate(
            ['key' => $key],
            [
                'value' => (string) $value,
                'type' => $default['type'],
                'group' => $default['group'],
                'label' => $default['label'] ?? null,
                'description' => $default['description'] ?? null,
            ]
        );

        Cache::store('file')->forget('site_settings');
    }

    public function getBool(string $key, bool $default = false): bool
    {
        return (bool) $this->get($key, $default ? '1' : '0');
    }

    public function ensureDefaults(): void
    {
        foreach (self::DEFAULTS as $key => $default) {
            if (!SiteSetting::where('key', $key)->exists()) {
                SiteSetting::create([
                    'key' => $key,
                    'value' => $default['value'],
                    'type' => $default['type'],
                    'group' => $default['group'],
                    'label' => $default['label'] ?? null,
                    'description' => $default['description'] ?? null,
                ]);
            }
        }
    }
}