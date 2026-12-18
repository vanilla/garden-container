<?php
/**
 * @author Vanilla Forums Inc.
 * @license MIT
 */

namespace Garden\Container\Tests\Fixtures;

/**
 * Test fixture that records static rule calls.
 */
class StaticCallRecorder
{
    public static int $calls = 0;

    /**
     * Record a call.
     */
    public static function record(): void
    {
        self::$calls++;
    }
}
