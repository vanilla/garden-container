<?php
/**
 * @author Vanilla Forums Inc.
 * @license MIT
 */

namespace Garden\Container\Tests\Fixtures;

/**
 * Test fixture interface for intersection and DNF type tests.
 */
interface GreeterInterface
{
    /**
     * Return a greeting.
     */
    public function greet(): string;
}
