<?php
/**
 * @author Vanilla Forums Inc.
 * @license MIT
 */

namespace Garden\Container\Tests\Fixtures;

/**
 * Test fixture with a readonly promoted property.
 */
class ReadonlyConsumer
{
    /**
     * Create a ReadonlyConsumer with the given greeter.
     */
    public function __construct(public readonly GreeterNamed $greeter)
    {
    }
}
