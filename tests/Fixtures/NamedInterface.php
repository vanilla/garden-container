<?php
/**
 * @author Vanilla Forums Inc.
 * @license MIT
 */

namespace Garden\Container\Tests\Fixtures;

/**
 * Test fixture interface paired with GreeterInterface in intersection/DNF types.
 */
interface NamedInterface
{
    /**
     * Return the fixture's name.
     */
    public function name(): string;
}
