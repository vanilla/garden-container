<?php
/**
 * @author Vanilla Forums Inc.
 * @license MIT
 */

namespace Garden\Container\Tests\Fixtures;

/**
 * Test fixture with a DNF-typed dependency ((A&B)|C) for autowiring tests.
 */
class DnfConsumer
{
    public (GreeterInterface&NamedInterface)|GreeterNamed $dep;

    /**
     * Create a DnfConsumer with the given dependency.
     */
    public function __construct((GreeterInterface&NamedInterface)|GreeterNamed $dep)
    {
        $this->dep = $dep;
    }
}
