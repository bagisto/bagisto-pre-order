<?php

namespace Webkul\PreOrder\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;
use Webkul\Core\Models\Channel;
use Webkul\Core\Models\CoreConfig;
use Webkul\Core\Models\Locale;

class ConfigSeeder extends Seeder
{
    /**
     * The settings a fresh install starts with.
     *
     * The three limits -- `max_qty`, `accept_until` and `auto_cancel_days` -- are deliberately
     * left empty: capping quantities, closing pre-orders on a date and cancelling a customer's
     * reservation are all merchant policy, and guessing them would quietly change how the shop
     * behaves.
     *
     * @var array<string, mixed>
     */
    protected array $defaults = [
        'enable_pre_order' => 1,
        'pre_order_type' => 'partial',
        'percent' => 50,
        'enable_auto_mail' => 1,
    ];

    /**
     * Seed the pre-order settings.
     */
    public function run(): void
    {
        foreach ($this->defaults as $field => $value) {
            $this->write($field, fn () => $value);
        }

        /* The storefront message is shown to shoppers, so it is written in their language. */
        $this->write('message', fn (?string $locale) => trans(
            'pre_order::app.admin.configuration.system.default-message',
            [],
            $locale ?? app()->getLocale(),
        ));

        Cache::flush();
    }

    /**
     * Write one setting into every scope the field is defined for.
     *
     * A field that is not channel or locale based gets a single row; one that is gets a row
     * per channel, per locale, or per combination of the two. Existing rows are left alone --
     * re-running the installer must not overwrite what a merchant has since configured.
     */
    protected function write(string $field, callable $value): void
    {
        [$perChannel, $perLocale] = $this->scopeOf($field);

        $channels = $perChannel ? Channel::pluck('code')->all() : [null];
        $locales = $perLocale ? Locale::pluck('code')->all() : [null];

        foreach ($channels as $channel) {
            foreach ($locales as $locale) {
                $keys = [
                    'code' => "pre-order.settings.general.{$field}",
                    'channel_code' => $channel,
                    'locale_code' => $locale,
                ];

                if (CoreConfig::where($keys)->exists()) {
                    continue;
                }

                CoreConfig::create($keys + ['value' => $value($locale)]);
            }
        }
    }

    /**
     * Whether the field is channel based and whether it is locale based.
     *
     * Read from the field's own definition in `Config/system.php` rather than hard-coded, so
     * changing a field's scope there does not silently leave the seeder writing the wrong rows.
     *
     * @return array{bool, bool}
     */
    protected function scopeOf(string $field): array
    {
        foreach (config('core') as $item) {
            if (($item['key'] ?? null) !== 'pre-order.settings.general') {
                continue;
            }

            foreach ($item['fields'] ?? [] as $definition) {
                if ($definition['name'] === $field) {
                    return [
                        ! empty($definition['channel_based']),
                        ! empty($definition['locale_based']),
                    ];
                }
            }
        }

        return [false, false];
    }
}
