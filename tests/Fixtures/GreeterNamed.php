<?php
/**
 * @author Vanilla Forums Inc.
 * @license MIT
 */

namespace Garden\Container\Tests\Fixtures;

/**
 * Test fixture implementing GreeterInterface and NamedInterface.
 */
class GreeterNamed implements GreeterInterface, NamedInterface
{
    /**
     * Return a greeting.
     */
    public function greet(): string
    {
        return "hello";
    }

    /**
     * Return the fixture's name.
     */
    public function name(): string
    {
        return "greeter";
    }
}
