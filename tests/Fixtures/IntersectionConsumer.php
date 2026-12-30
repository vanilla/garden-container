<?php
/**
 * @author Vanilla Forums Inc.
 * @license MIT
 */

namespace Garden\Container\Tests\Fixtures;

/**
 * Test fixture with an intersection-typed dependency.
 */
class IntersectionConsumer
{
    public GreeterInterface&NamedInterface $dep;

    /**
     * Create an IntersectionConsumer with the given dependency.
     */
    public function __construct(GreeterInterface&NamedInterface $dep)
    {
        $this->dep = $dep;
    }
}
