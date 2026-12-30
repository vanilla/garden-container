<?php
/**
 * @copyright 2009-2026 Vanilla Forums Inc.
 * @license MIT
 */

namespace Garden\Container\Tests\Fixtures;

use Garden\Container\InjectEager;
use Garden\Container\InjectLazy;

/**
 * Test fixture with a parameter for each way of choosing laziness.
 */
class LazyConsumer
{
    public ?LazyService $called = null;

    public function __construct(
        #[InjectLazy] public LazyService $lazy,
        #[InjectEager] public LazyService $eager,
        #[InjectLazy] #[InjectEager] public LazyService $both,
        public LazyService $plain,
    ) {
    }

    public function setCalled(#[InjectLazy] LazyService $called): void
    {
        $this->called = $called;
    }
}
