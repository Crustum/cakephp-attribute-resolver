<?php
declare(strict_types=1);

/**
 * CakePHP(tm) : Rapid Development Framework (https://cakephp.org)
 * Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 *
 * Licensed under The MIT License
 * For full copyright and license information, please see the LICENSE.txt
 * Redistributions of files must retain the above copyright notice.
 *
 * @copyright     Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 * @link          https://cakephp.org CakePHP(tm) Project
 * @since         6.0.0
 * @license       https://opensource.org/licenses/mit-license.php MIT License
 */
namespace Cake\AttributeResolver\Container;

use Cake\Core\ContainerInterface;
use ReflectionClass;
use ReflectionNamedType;
use ReflectionParameter;

/**
 * Builds services, resolving constructor parameters through attributes first.
 *
 * For each constructor parameter, a resolvable attribute (implementing
 * {@see ResolvableAttributeInterface}) wins; otherwise the parameter type is pulled
 * from the container (autowiring). Scalar parameters fall back to their default
 * value, and finally to a container lookup by parameter name.
 *
 * This is the DI half of the attribute system; it belongs in the Container layer
 * (destined for `Cake\Core\Container`) rather than the attribute-metadata plugin.
 */
class AttributeBuilder
{
    /**
     * Resolve a constructor parameter through a resolvable attribute, if present.
     *
     * Mirrors `Cake\Controller\ControllerFactory::resolveParameterAttribute` but
     * operates on the DI container instead of a ServerRequest. Iterates the
     * parameter's attributes and, when one implements {@see ResolvableAttributeInterface},
     * returns the value from its static `resolve()` method.
     *
     * @param \ReflectionParameter $parameter The constructor parameter.
     * @param \Cake\Core\ContainerInterface $container The application container.
     * @return mixed The resolved value, or null when no resolvable attribute is present.
     */
    public static function resolveParameter(ReflectionParameter $parameter, ContainerInterface $container): mixed
    {
        foreach ($parameter->getAttributes() as $attribute) {
            $instance = $attribute->newInstance();
            if ($instance instanceof ResolvableAttributeInterface) {
                return $instance::resolve($parameter, $container);
            }
        }

        return null;
    }

    /**
     * Build a class resolving constructor parameters through attributes first.
     *
     * @param \Cake\Core\ContainerInterface $container The application container.
     * @param class-string $class The service class to build.
     * @return object The built instance.
     */
    public static function buildWithAttributes(ContainerInterface $container, string $class): object
    {
        $ref = new ReflectionClass($class);
        $ctor = $ref->getConstructor();
        if ($ctor === null) {
            return $ref->newInstance();
        }

        $args = [];
        foreach ($ctor->getParameters() as $param) {
            $resolved = static::resolveParameter($param, $container);
            if ($resolved !== null) {
                $args[] = $resolved;
                continue;
            }

            $type = $param->getType();
            if ($type instanceof ReflectionNamedType && ! $type->isBuiltin()) {
                $args[] = $container->get($type->getName());
                continue;
            }

            if ($param->isDefaultValueAvailable()) {
                $args[] = $param->getDefaultValue();
                continue;
            }

            $args[] = $container->get($param->getName());
        }

        return $ref->newInstanceArgs($args);
    }
}
