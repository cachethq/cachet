<?php

/*
 * This file is part of Cachet.
 *
 * (c) Alt Three Services Limited
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

/**
 * Flatten an array to its dot-separated key paths.
 *
 * @return list<string>
 */
function flattenConfigKeys(array $config, string $prefix = ''): array
{
    $keys = [];
    foreach ($config as $key => $value) {
        $keys[] = $prefix.$key;
        if (is_array($value)) {
            $keys = array_merge($keys, flattenConfigKeys($value, $prefix.$key.'.'));
        }
    }

    return $keys;
}

it('ships the same cachet config keys as the installed core', function () {
    $coreConfig = require base_path('vendor/cachethq/core/config/cachet.php');

    // The published config/cachet.php is a copy of the core's. When the core
    // adds a key (e.g. uploads or mcp_middleware), a stale copy silently
    // disables the feature, so keep the key sets identical.
    expect(flattenConfigKeys(config('cachet')))
        ->toBe(flattenConfigKeys($coreConfig));
});
