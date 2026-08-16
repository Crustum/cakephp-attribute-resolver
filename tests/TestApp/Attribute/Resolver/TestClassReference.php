<?php
declare(strict_types=1);

/**
 * Test attribute mirroring routing-style arguments that reference other classes
 * with `::class` (e.g. `ApiActions`, `routeClass:`).
 */
namespace TestApp\Attribute\Resolver;

use Attribute;

#[Attribute(Attribute::TARGET_CLASS | Attribute::IS_REPEATABLE)]
class TestClassReference
{
    public function __construct(
        public string|array $actions,
        public ?string $routeClass = null,
        public ?string $name = null,
    ) {
    }
}
