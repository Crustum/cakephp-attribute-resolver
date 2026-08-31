<?php
declare(strict_types=1);

namespace TestApp\Attribute\Resolver\Container\Fixture;

use Attribute;
use Cake\AttributeResolver\Container\ResolvableAttributeInterface;
use Cake\Core\ContainerInterface;
use ReflectionParameter;

#[Attribute(Attribute::TARGET_PARAMETER)]
class TestResolvableAttribute implements ResolvableAttributeInterface
{
    public static function resolve(ReflectionParameter $parameter, ContainerInterface $container): string
    {
        return 'resolved-value';
    }
}
