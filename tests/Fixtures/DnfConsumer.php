<?php
/**
 * @author Vanilla Forums Inc.
 * @license MIT
 */

namespace Garden\Container\Tests\Fixtures;

/**
 * Test fixture with a DNF-typed dependency ((A&B)|C).
 */
class DnfConsumer
{
    public (GreeterInterface&NamedInterface)|StaticCallRecorder $dep;

    /**
     * Create a DnfConsumer with the given dependency.
     */
    public function __construct((GreeterInterface&NamedInterface)|StaticCallRecorder $dep)
    {
        $this->dep = $dep;
    }
}
