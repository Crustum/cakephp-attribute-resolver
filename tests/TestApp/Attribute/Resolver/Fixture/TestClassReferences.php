<?php
declare(strict_types=1);

/**
 * Uses an attribute whose argument array references classes via `::class`.
 */
namespace TestApp\Attribute\Resolver\Fixture;

use TestApp\Attribute\Resolver\TestClassReference;
use TestApp\Attribute\Resolver\TestRoute;
use TestApp\Attribute\Resolver\TestStatus;

#[TestClassReference([TestRoute::class, TestStatus::class])]
class TestClassReferences
{
}
