<?php
/**
 * @author Todd Burry <todd@vanillaforums.com>
 * @copyright 2009-2017 Vanilla Forums Inc.
 * @license MIT
 * @internal
 */

namespace Garden\Container;

/**
 * A placeholder for a required parameter.
 */
final class RequiredParameter extends DefaultReference
{
    private $parameter;
    private $function;

    /**
     * RequiredParameter constructor.
     *
     * @param \ReflectionParameter $param The required parameter.
     */
    public function __construct(\ReflectionParameter $param)
    {
        $classString = "";
        $reflectionType = $param->getType();
        if ($reflectionType instanceof \ReflectionNamedType && !$reflectionType->isBuiltin()) {
            $classString = $reflectionType->getName();
        } elseif (
            $reflectionType instanceof \ReflectionIntersectionType ||
            $reflectionType instanceof \ReflectionUnionType
        ) {
            // Report the first non-builtin constituent (covers `A&B` and DNF `(A&B)|C` types).
            foreach ($reflectionType->getTypes() as $memberType) {
                $memberTypes =
                    $memberType instanceof \ReflectionIntersectionType ? $memberType->getTypes() : [$memberType];
                foreach ($memberTypes as $namedType) {
                    if ($namedType instanceof \ReflectionNamedType && !$namedType->isBuiltin()) {
                        $classString = $namedType->getName();
                        break 2;
                    }
                }
            }
        }

        parent::__construct($classString);

        $this->parameter = $param->name;
        $this->function =
            ($param->getDeclaringClass() ? $param->getDeclaringClass()->name . "::" : "") .
            $param->getDeclaringFunction()->name .
            "()";
    }

    /**
     * Get the name.
     *
     * @return string Returns the name.
     */
    public function getParameter()
    {
        return $this->parameter;
    }

    /**
     * Get the function.
     *
     * @return string Returns the function.
     */
    public function getFunction()
    {
        return $this->function;
    }

    /**
     * {@inheritdoc}
     *
     * @throws MissingArgumentException Always throws an exception.
     */
    #[\Override]
    public function resolve(Container $container, $instance = null)
    {
        throw new MissingArgumentException($this->getParameter(), $this->getFunction());
    }
}
