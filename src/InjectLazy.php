<?php
/**
 * @copyright 2009-2026 Vanilla Forums Inc.
 * @license MIT
 */

namespace Garden\Container;

/**
 * Inject a lazy object into a parameter, regardless of the object's rule.
 *
 * This has no effect before PHP 8.4 or on objects that cannot be lazy.
 */
#[\Attribute(\Attribute::TARGET_PARAMETER)]
final class InjectLazy
{
}
