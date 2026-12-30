<?php
/**
 * @copyright 2009-2026 Vanilla Forums Inc.
 * @license MIT
 */

namespace Garden\Container\Tests\Fixtures;

/**
 * Test fixture that records when it is constructed and called.
 */
class LazyService implements LazyServiceInterface
{
    /** @var string[] */
    public static array $log = [];
    public static bool $fail = false;

    public string $name;

    public function __construct(string $name = "default")
    {
        self::$log[] = "construct $name";
        if (self::$fail) {
            throw new \RuntimeException("Construction failed.");
        }
        $this->name = $name;
    }

    public function rename(string $name): void
    {
        self::$log[] = "rename $name";
        $this->name = $name;
    }
}
