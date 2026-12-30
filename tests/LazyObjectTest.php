<?php
/**
 * @copyright 2009-2026 Vanilla Forums Inc.
 * @license MIT
 */

namespace Garden\Container\Tests;

use Garden\Container\Container;
use Garden\Container\InjectEager;
use Garden\Container\InjectLazy;
use Garden\Container\NotFoundException;
use Garden\Container\Reference;
use Garden\Container\Tests\Fixtures\CircleA;
use Garden\Container\Tests\Fixtures\LazyChildService;
use Garden\Container\Tests\Fixtures\LazyConsumer;
use Garden\Container\Tests\Fixtures\LazyService;
use Garden\Container\Tests\Fixtures\LazyServiceInterface;
use Garden\Container\Tests\Fixtures\StatelessService;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\RequiresPhp;

/**
 * Tests for lazy objects.
 */
class LazyObjectTest extends AbstractContainerTest
{
    protected function setUp(): void
    {
        LazyService::$log = [];
        LazyService::$fail = false;
        StatelessService::$constructed = 0;
    }

    private function assertLazy(object $object): void
    {
        $this->assertTrue((new \ReflectionClass($object))->isUninitializedLazyObject($object), "Object is not lazy.");
    }

    private function assertNotLazy(object $object): void
    {
        $this->assertFalse((new \ReflectionClass($object))->isUninitializedLazyObject($object), "Object is lazy.");
    }

    public function testGetterSetter(): void
    {
        $dic = new Container();
        $this->assertFalse($dic->isLazy());
        $this->assertSame($dic, $dic->setLazy(true));
        $this->assertTrue($dic->isLazy());
        $this->assertFalse($dic->setLazy(false)->isLazy());
    }

    #[RequiresPhp("< 8.4.0")]
    public function testEagerBeforePhp84(): void
    {
        $dic = new Container();
        $dic->setLazy(true);

        $dic->get(LazyConsumer::class);
        $this->assertSame(array_fill(0, 4, "construct default"), LazyService::$log);
    }

    #[RequiresPhp(">= 8.4.0")]
    public function testEagerByDefault(): void
    {
        $this->assertNotLazy((new Container())->get(LazyService::class));
        $this->assertSame(["construct default"], LazyService::$log);
    }

    #[DataProvider("provideShared")]
    #[RequiresPhp(">= 8.4.0")]
    public function testDefaultRule(bool $shared): void
    {
        $dic = new Container();
        $dic->defaultRule()->setLazy(true)->setShared($shared);

        $first = $dic->get(LazyService::class);
        $second = $dic->get(LazyService::class);
        $this->assertLazy($first);
        $this->assertLazy($second);
        $this->assertSame([], LazyService::$log);
        $this->assertSame($shared, $first === $second);

        $this->assertSame("default", $first->name);
        $this->assertSame(["construct default"], LazyService::$log);
        $this->assertSame($shared, $first === $dic->get(LazyService::class));
    }

    /**
     * Rules are listed from the lowest to the highest precedence, so the last one should win.
     */
    public static function providePrecedence(): array
    {
        return [
            "interface over default" => [["*", LazyServiceInterface::class]],
            "parent over interface" => [["*", LazyServiceInterface::class, LazyService::class]],
            "class over parent" => [["*", LazyServiceInterface::class, LazyService::class, LazyChildService::class]],
        ];
    }

    #[DataProvider("providePrecedence")]
    #[RequiresPhp(">= 8.4.0")]
    public function testRulePrecedence(array $rules): void
    {
        foreach ([true, false] as $lazy) {
            $dic = new Container();
            foreach ($rules as $rule) {
                $dic->rule($rule)->setLazy(!$lazy);
            }
            $dic->setLazy($lazy);

            $object = $dic->get(LazyChildService::class);
            $lazy ? $this->assertLazy($object) : $this->assertNotLazy($object);
        }
    }

    #[RequiresPhp(">= 8.4.0")]
    public function testInterfaceRuleWithoutInherit(): void
    {
        $dic = new Container();
        $dic->rule(LazyServiceInterface::class)->setLazy(true)->setInherit(false);

        $this->assertNotLazy($dic->get(LazyService::class));
    }

    #[DataProvider("provideShared")]
    #[RequiresPhp(">= 8.4.0")]
    public function testParameterAttributes(bool $containerIsLazy): void
    {
        $dic = new Container();
        $dic->setLazy($containerIsLazy)->rule(LazyConsumer::class)->setLazy(false)->addCall("setCalled");

        $consumer = $dic->get(LazyConsumer::class);

        $this->assertLazy($consumer->lazy);
        $this->assertNotLazy($consumer->eager);
        $this->assertNotLazy($consumer->both);
        $this->assertLazy($consumer->called);
        $containerIsLazy ? $this->assertLazy($consumer->plain) : $this->assertNotLazy($consumer->plain);
    }

    #[RequiresPhp(">= 8.4.0")]
    public function testParameterAttributesOnCallAndFactory(): void
    {
        $dic = new Container();
        $check = function (#[InjectLazy] LazyService $lazy, #[InjectEager] LazyService $eager): object {
            $this->assertLazy($lazy);
            $this->assertNotLazy($eager);
            return new \stdClass();
        };

        $dic->call($check);
        $dic->rule("factory")->setFactory($check);
        $dic->get("factory");
    }

    #[RequiresPhp(">= 8.4.0")]
    public function testAttributeDoesNotChangeExplicitArgs(): void
    {
        $dic = new Container();
        $dic->rule(LazyConsumer::class)->setConstructorArgs(["lazy" => new Reference(LazyService::class)]);

        $this->assertNotLazy($dic->get(LazyConsumer::class)->lazy);
    }

    /**
     * A lazy parameter should not make later retrievals of a non-shared object lazy.
     */
    #[RequiresPhp(">= 8.4.0")]
    public function testLazyParameterDoesNotLeak(): void
    {
        $dic = new Container();
        $dic->get(LazyConsumer::class);

        $this->assertNotLazy($dic->get(LazyService::class));
    }

    #[RequiresPhp(">= 8.4.0")]
    public function testAttributesOnSharedInstance(): void
    {
        $dic = new Container();
        $dic->rule(LazyService::class)->setShared(true)->addAlias("alias");

        $lazy = $dic->getLazy("alias");
        $this->assertLazy($lazy);
        $this->assertTrue($dic->hasInstance(LazyService::class));

        $this->assertSame($lazy, $dic->getEager("alias"));
        $this->assertNotLazy($lazy);
        $this->assertSame($lazy, $dic->getLazy(LazyService::class));
        $this->assertSame(["construct default"], LazyService::$log);
    }

    #[RequiresPhp(">= 8.4.0")]
    public function testCircularReference(): void
    {
        $dic = new Container();
        $dic->setShared(true)->setLazy(true);

        $a = $dic->get(CircleA::class);
        $this->assertLazy($a);
        $this->assertLazy($a->ref);
        $this->assertSame($a, $a->ref->ref->ref);
    }

    #[DataProvider("provideShared")]
    #[RequiresPhp(">= 8.4.0")]
    public function testArgsAndCalls(bool $shared): void
    {
        $dic = new Container();
        $dic->rule(LazyService::class)
            ->setShared($shared)
            ->setLazy(true)
            ->addCall("rename", ["called"]);

        $object = $dic->getArgs(LazyService::class, ["passed"]);
        $this->assertSame([], LazyService::$log);

        $this->assertSame("called", $object->name);
        $this->assertSame(["construct passed", "rename called"], LazyService::$log);
    }

    #[RequiresPhp(">= 8.4.0")]
    public function testAddCallToUninitializedInstance(): void
    {
        $dic = new Container();
        $dic->rule(LazyService::class)->setShared(true)->setLazy(true)->addCall("rename", ["first"]);

        $object = $dic->get(LazyService::class);
        $dic->addCall("rename", ["second"]);

        $this->assertSame("second", $object->name);
        // PHP starts running rename("second") before it touches a property and triggers the constructor.
        sort(LazyService::$log);
        $this->assertSame(["construct default", "rename first", "rename second"], LazyService::$log);
    }

    #[RequiresPhp(">= 8.4.0")]
    public function testFactoryIsEager(): void
    {
        $dic = new Container();
        $dic->rule(LazyService::class)
            ->setLazy(true)
            ->setFactory(fn() => new LazyChildService());

        $this->assertNotLazy($dic->get(LazyService::class));
        $this->assertNotLazy($dic->getLazy(LazyService::class));
    }

    #[DataProvider("provideShared")]
    #[RequiresPhp(">= 8.4.0")]
    public function testClassesThatCannotBeLazy(bool $shared): void
    {
        $dic = new Container();
        $dic->setLazy(true)->setShared($shared);

        $dic->get(StatelessService::class);
        $this->assertSame(1, StatelessService::$constructed);

        $internalChild = new class extends \ArrayObject {
            public string $name = "child";
        };
        $this->assertNotLazy($dic->get(\ArrayObject::class));
        $this->assertNotLazy($dic->get($internalChild::class));
    }

    public function testNotFound(): void
    {
        $dic = new Container();
        $dic->setLazy(true);

        $this->expectException(NotFoundException::class);
        $dic->get("NotAClass");
    }

    #[RequiresPhp(">= 8.4.0")]
    public function testFailedConstructorCanBeRetried(): void
    {
        $dic = new Container();
        $dic->setShared(true)->setLazy(true);
        $object = $dic->get(LazyService::class);

        LazyService::$fail = true;
        try {
            $object->name;
            $this->fail("The constructor should have thrown.");
        } catch (\RuntimeException $ex) {
            $this->assertSame("Construction failed.", $ex->getMessage());
        }
        $this->assertLazy($object);

        LazyService::$fail = false;
        $this->assertSame("default", $object->name);
        $this->assertSame($object, $dic->get(LazyService::class));
    }
}
