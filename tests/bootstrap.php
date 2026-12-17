<?php

/**
 * Bootstraps the package's own test suite:
 *
 *     vendor/bin/pest -c packages/Webkul/PreOrder/phpunit.xml
 *
 * The test case is required by hand because the package's test namespace is not in the
 * application's autoload-dev map, and adding it there would mean editing a file outside
 * this package.
 */
require_once __DIR__.'/../../../../vendor/autoload.php';

require_once __DIR__.'/Concerns/PreOrderConfig.php';

require_once __DIR__.'/PreOrderTestCase.php';
