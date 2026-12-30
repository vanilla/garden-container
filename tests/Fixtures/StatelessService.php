<?php
/**
 * @copyright 2009-2026 Vanilla Forums Inc.
 * @license MIT
 */

namespace Garden\Container\Tests\Fixtures;

/**
 * Test fixture without instance properties, which PHP cannot make lazy.
 */
class StatelessService
{
    public static int $constructed = 0;

    public function __construct()
    {
        self::$constructed++;
    }
}
