<?php
declare(strict_types=1);

/**
 * Uses an attribute where `::class` is followed by another named argument —
 * the case that previously broke class detection.
 */
namespace TestApp\Attribute\Resolver\Fixture;

use TestApp\Attribute\Resolver\TestClassReference;
use TestApp\Attribute\Resolver\TestRoute;

#[TestClassReference(actions: ['index'], routeClass: TestRoute::class, name: 'list')]
class TestClassReferenceWithFollowup
{
}
