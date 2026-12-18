<?php
/**
 * @author Vanilla Forums Inc.
 * @license MIT
 */

namespace Garden\Container\Tests\Fixtures;

class DnfConsumer
{
    public (GreeterInterface&NamedInterface)|GreeterNamed $dep;

    public function __construct((GreeterInterface&NamedInterface)|GreeterNamed $dep)
    {
        $this->dep = $dep;
    }
}
