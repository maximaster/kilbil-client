<?php

declare(strict_types=1);

use Rector\Config\RectorConfig;
use Rector\Set\ValueObject\LevelSetList;
use Rector\Set\ValueObject\SetList;

return RectorConfig::configure()
    ->withPaths([
        __DIR__ . '/src',
        __DIR__ . '/tests',
    ])
    ->withCache(cacheDirectory: __DIR__ . '/build/cache/rector')
    /*
     * `SetList::EARLY_RETURN` is deliberately absent: rector 2.9 dropped the
     * set and five of the eight rules it carried, so naming it here fails the
     * run with "Undefined constant" before a single file is analysed. The
     * three rules that survived are not re-listed by hand — a hand-copied set
     * drifts from upstream the moment rector moves again, which is the same
     * failure one release later.
     */
    ->withSets([
        LevelSetList::UP_TO_PHP_84,
        SetList::CODE_QUALITY,
        SetList::DEAD_CODE,
        SetList::TYPE_DECLARATION,
    ]);
