<?php
/**
 * @author Vanilla Forums Inc.
 * @license MIT
 */

namespace Garden\Container\Tests;

use Garden\Container\Container;
use Garden\Container\Tests\Fixtures\DnfConsumer;
use Garden\Container\Tests\Fixtures\GreeterInterface;
use Garden\Container\Tests\Fixtures\GreeterNamed;
use Garden\Container\Tests\Fixtures\IntersectionConsumer;
use Garden\Container\Tests\Fixtures\ReadonlyConsumer;
use Garden\Container\Tests\Fixtures\StaticCallRecorder;
use PHPUnit\Framework\Attributes\DataProvider;

/**
 * Tests for reflection behaviour relied on since minimum PHP 8.3:
 * intersection/DNF autowiring, static rule calls, and readonly promotion
 * through the shared-instance (newInstanceWithoutConstructor) path.
 */
class Php83ReflectionTest extends AbstractContainerTest
{
    public function testIntersectionTypeAutowiresViaRule()
    {
        $dic = new Container();
        $dic->rule(GreeterInterface::class)->setClass(GreeterNamed::class);

        $consumer = $dic->get(IntersectionConsumer::class);

        $this->assertInstanceOf(GreeterNamed::class, $consumer->dep);
    }

    public function testDnfTypeAutowiresViaIntersectionConstituent()
    {
        $dic = new Container();
        $dic->rule(GreeterInterface::class)->setClass(GreeterNamed::class);

        $consumer = $dic->get(DnfConsumer::class);

        $this->assertInstanceOf(GreeterNamed::class, $consumer->dep);
    }

    #[DataProvider("provideShared")]
    public function testStaticRuleCall($shared)
    {
        StaticCallRecorder::$calls = 0;
        $dic = new Container();

        $dic->rule(StaticCallRecorder::class)
            ->setShared($shared)
            ->addCall("record");

        $dic->get(StaticCallRecorder::class);

        $this->assertSame(1, StaticCallRecorder::$calls);
    }

    public function testReadonlyPromotedPropertyWithSharedInstance()
    {
        $dic = new Container();
        $dic->rule(ReadonlyConsumer::class)->setShared(true);

        $consumer = $dic->get(ReadonlyConsumer::class);

        $this->assertInstanceOf(GreeterNamed::class, $consumer->greeter);
        $this->assertSame($consumer, $dic->get(ReadonlyConsumer::class));
    }
}
