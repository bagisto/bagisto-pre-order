<?php

namespace Webkul\PreOrder\Tests\Concerns;

use Illuminate\Support\Facades\Cache;
use Webkul\Core\Models\CoreConfig;

trait PreOrderConfig
{
    /**
     * Write a pre-order setting the way the admin panel would.
     *
     * The channel and locale are taken from the field's own definition, because
     * `getConfigData()` looks the value up with exactly that scope. Passing `null` removes
     * the row, which is what an empty setting means -- the column is not nullable.
     *
     * The cache is flushed as well: the config repository caches its lookups, and this
     * package's service provider already read the setting while booting, to decide whether
     * the admin menu entry should be merged.
     */
    public function setPreOrderConfig(string $field, mixed $value): void
    {
        $code = "pre-order.settings.general.{$field}";

        [$channel, $locale] = $this->preOrderConfigScope($code);

        $keys = [
            'code' => $code,
            'channel_code' => $channel,
            'locale_code' => $locale,
        ];

        if ($value === null) {
            CoreConfig::where($keys)->delete();
        } else {
            CoreConfig::updateOrCreate($keys, ['value' => $value]);
        }

        Cache::flush();
    }

    /**
     * Switch pre-ordering on or off.
     */
    public function enablePreOrdering(bool $enabled = true): void
    {
        $this->setPreOrderConfig('enable_pre_order', $enabled ? 1 : 0);
    }

    /**
     * The channel and locale a field is stored against.
     */
    protected function preOrderConfigScope(string $code): array
    {
        foreach (config('core') as $item) {
            foreach ($item['fields'] ?? [] as $field) {
                if ($code !== $item['key'].'.'.$field['name']) {
                    continue;
                }

                return [
                    empty($field['channel_based']) ? null : core()->getRequestedChannelCode(),
                    empty($field['locale_based']) ? null : core()->getRequestedLocaleCode(),
                ];
            }
        }

        return [null, null];
    }
}
