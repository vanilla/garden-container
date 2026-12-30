<?php
/**
 * @copyright 2009-2026 Vanilla Forums Inc.
 * @license MIT
 */

namespace Garden\Container;

/**
 * Inject a fully constructed object into a parameter, regardless of the object's rule.
 *
 * This takes precedence over {@link InjectLazy}.
 */
#[\Attribute(\Attribute::TARGET_PARAMETER)]
final class InjectEager
{
}
