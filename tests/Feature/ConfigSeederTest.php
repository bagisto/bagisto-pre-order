<?php

use Webkul\Core\Models\CoreConfig;
use Webkul\Core\Models\Locale;
use Webkul\PreOrder\Database\Seeders\ConfigSeeder;
use Webkul\PreOrder\Tests\PreOrderTestCase;

uses(PreOrderTestCase::class);

function seedPreOrderConfig(): void
{
    CoreConfig::where('code', 'like', 'pre-order.settings.general.%')->delete();

    (new ConfigSeeder)->run();
}

function preOrderConfigRow(string $field)
{
    return CoreConfig::where('code', "pre-order.settings.general.{$field}")->first();
}

it('gives a fresh install a working set of settings', function () {
    seedPreOrderConfig();

    expect(core()->getConfigData('pre-order.settings.general.enable_pre_order'))->toBe('1')
        ->and(core()->getConfigData('pre-order.settings.general.pre_order_type'))->toBe('partial')
        ->and(core()->getConfigData('pre-order.settings.general.percent'))->toBe('50')
        ->and(core()->getConfigData('pre-order.settings.general.enable_auto_mail'))->toBe('1')
        ->and(core()->getConfigData('pre-order.settings.general.message'))->not->toBeEmpty();
});

it('writes each setting in the scope its own field definition asks for', function () {
    seedPreOrderConfig();

    /* Not channel or locale based: exactly one row, with neither set. */
    $global = preOrderConfigRow('enable_pre_order');

    expect($global->channel_code)->toBeNull()
        ->and($global->locale_code)->toBeNull();

    /* Channel based only. */
    $perChannel = preOrderConfigRow('pre_order_type');

    expect($perChannel->channel_code)->not->toBeNull()
        ->and($perChannel->locale_code)->toBeNull();

    /* Channel and locale based: one row per locale. */
    expect(CoreConfig::where('code', 'pre-order.settings.general.message')->count())
        ->toBe(Locale::count());
});

it('leaves the limits unset, because they are the merchant\'s policy', function () {
    seedPreOrderConfig();

    expect(core()->getConfigData('pre-order.settings.general.max_qty'))->toBeNull()
        ->and(core()->getConfigData('pre-order.settings.general.accept_until'))->toBeNull()
        ->and(core()->getConfigData('pre-order.settings.general.auto_cancel_days'))->toBeNull();
});

it('never overwrites a setting the merchant has already changed', function () {
    seedPreOrderConfig();

    preOrderConfigRow('percent')->update(['value' => 25]);

    (new ConfigSeeder)->run();

    expect(preOrderConfigRow('percent')->refresh()->value)->toBe('25');
});

it('writes the storefront message in each locale', function () {
    Locale::firstOrCreate(['code' => 'fr'], ['name' => 'French', 'direction' => 'ltr']);

    seedPreOrderConfig();

    $messages = CoreConfig::where('code', 'pre-order.settings.general.message')
        ->pluck('value', 'locale_code');

    expect($messages['en'])->toBe(trans('pre_order::app.admin.configuration.system.default-message', [], 'en'));

    expect($messages->unique()->count())->toBeGreaterThan(1);
});
