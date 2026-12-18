<?php
/**
 * @author Vanilla Forums Inc.
 * @license MIT
 */

namespace Garden\Container\Tests\Fixtures;

class StaticCallRecorder
{
    public static int $calls = 0;

    public static function record(): void
    {
        self::$calls++;
    }
}
