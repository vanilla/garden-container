<?php
/**
 * @author Vanilla Forums Inc.
 * @license MIT
 */

namespace Garden\Container\Tests\Fixtures;

class GreeterNamed implements GreeterInterface, NamedInterface
{
    public function greet(): string
    {
        return "hello";
    }

    public function name(): string
    {
        return "greeter";
    }
}
