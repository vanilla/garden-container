<?php
/**
 * @author Vanilla Forums Inc.
 * @license MIT
 */

namespace Garden\Container\Tests\Fixtures;

class ReadonlyConsumer
{
    public function __construct(public readonly GreeterNamed $greeter)
    {
    }
}
