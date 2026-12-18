<?php
/**
 * @author Vanilla Forums Inc.
 * @license MIT
 */

namespace Garden\Container\Tests\Fixtures;

class IntersectionConsumer
{
    public GreeterInterface&NamedInterface $dep;

    public function __construct(GreeterInterface&NamedInterface $dep)
    {
        $this->dep = $dep;
    }
}
