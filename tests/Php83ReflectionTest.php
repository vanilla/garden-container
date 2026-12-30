<?php
/**
 * @author Vanilla Forums Inc.
 * @license MIT
 */

namespace Garden\Container\Tests;

use Garden\Container\Container;
use Garden\Container\MissingArgumentException;
use Garden\Container\Tests\Fixtures\DnfConsumer;
use Garden\Container\Tests\Fixtures\GreeterInterface;
use Garden\Container\Tests\Fixtures\GreeterNamed;
use Garden\Container\Tests\Fixtures\IntersectionConsumer;
use Garden\Container\Tests\Fixtures\ReadonlyConsumer;
use Garden\Container\Tests\Fixtures\StaticCallRecorder;
use PHPUnit\Framework\Attributes\DataProvider;

/**
 * Tests for reflection behaviour relied on since minimum PHP 8.3:
 * intersection autowiring, DNF types, static rule calls, and readonly promotion
 * through the shared-instance (newInstanceWithoutConstructor) path.
 */
class Php83ReflectionTest extends AbstractContainerTest
{
    /**
     * Intersection types autowire via a ruled constituent.
     */
    public function testIntersectionTypeAutowiresViaRule()
    {
        $dic = new Container();
        $dic->rule(GreeterInterface::class)->setClass(GreeterNamed::class);

        $consumer = $dic->get(IntersectionConsumer::class);

        $this->assertInstanceOf(GreeterNamed::class, $consumer->dep);
    }

    /**
     * DNF types are unions, so they are not autowired even when the container could make one of their types.
     */
    #[DataProvider("provideShared")]
    public function testDnfTypeIsNotAutowired($shared)
    {
        $dic = new Container();
        $dic->setShared($shared)->rule(GreeterInterface::class)->setClass(GreeterNamed::class);

        $this->expectException(MissingArgumentException::class);
        $dic->get(DnfConsumer::class);
    }

    /**
     * DNF types accept a value for any of their types, by name or position.
     */
    #[DataProvider("provideShared")]
    public function testDnfTypeAcceptsConfiguredValue($shared)
    {
        foreach (["dep", 0] as $key) {
            foreach ([new GreeterNamed(), new StaticCallRecorder()] as $dep) {
                $dic = new Container();
                $dic->setShared($shared)->rule(GreeterInterface::class)->setClass(GreeterNamed::class);
                $this->assertSame($dep, $dic->getArgs(DnfConsumer::class, [$key => $dep])->dep);

                $dic = new Container();
                $dic->setShared($shared)->rule(GreeterInterface::class)->setClass(GreeterNamed::class);
                $dic->rule(DnfConsumer::class)->setConstructorArgs([$key => $dep]);
                $this->assertSame($dep, $dic->get(DnfConsumer::class)->dep);
            }
        }
    }

    /**
     * Static methods can be invoked via rule calls, shared or not.
     */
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

    /**
     * Readonly promoted properties survive the shared-instance path.
     */
    public function testReadonlyPromotedPropertyWithSharedInstance()
    {
        $dic = new Container();
        $dic->rule(ReadonlyConsumer::class)->setShared(true);

        $consumer = $dic->get(ReadonlyConsumer::class);

        $this->assertInstanceOf(GreeterNamed::class, $consumer->greeter);
        $this->assertSame($consumer, $dic->get(ReadonlyConsumer::class));
    }
}
