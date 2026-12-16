<?php

namespace Webkul\PreOrder\Tests;

use Tests\TestCase;
use Webkul\PreOrder\Tests\Concerns\PreOrderConfig;

/**
 * The package ships its own phpunit.xml so the suite can run without registering a
 * testsuite in the application's root configuration:
 *
 *     vendor/bin/pest -c packages/Webkul/PreOrder/phpunit.xml
 *
 * `Tests\TestCase` brings `DatabaseTransactions`, so everything a test writes is rolled
 * back and the store's own data is left untouched.
 */
class PreOrderTestCase extends TestCase
{
    use PreOrderConfig;

    /**
     * Serve the test requests from the domain root.
     *
     * A store installed in a sub-directory carries that path in `APP_URL`, and the test
     * client prepends it to every relative URI it is given. Nothing rewrites it away the
     * way a web server does, so `complete-preorder/{token}` would arrive as
     * `/sub/dir/complete-preorder/{token}`, miss every route and fall through to the shop's
     * catch-all -- an assertion would then be made against the home page.
     */
    protected function setUp(): void
    {
        parent::setUp();

        config(['app.url' => 'http://localhost']);

        url()->forceRootUrl('http://localhost');
    }
}
