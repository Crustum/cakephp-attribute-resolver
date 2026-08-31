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
use League\Container\ReflectionContainer;
use Override;
use ReflectionClass;

/**
 * Container delegate that resolves constructor parameters through attributes.
 *
 * Registered via `Container::delegate()`, this container augments the framework's
 * autowiring (`ReflectionContainer`) with attribute-driven dependency resolution:
 * when a class being built has a constructor parameter tagged with an attribute
 * implementing {@see ResolvableAttributeInterface}, that parameter is produced by the
 * attribute's `resolve()` method instead of being pulled from the container by type.
 * All other parameters fall back to the standard reflection-based build.
 *
 * This is the container-integration counterpart of
 * {@see AttributeBuilder::buildWithAttributes()} and is what makes attribute
 * resolution hook into `Container::get()`/`make()` without modifying framework core.
 */
class AttributeResolvingContainer extends ReflectionContainer
{
    /**
     * @var \Cake\Core\ContainerInterface The application container that owns this delegate.
     */
    private ContainerInterface $root;

    /**
     * Constructor.
     *
     * @param \Cake\Core\ContainerInterface $root The application container (used to resolve dependencies).
     * @param bool $cache Whether to cache reflected resolutions.
     */
    public function __construct(ContainerInterface $root, bool $cache = false)
    {
        $this->root = $root;

        parent::__construct($cache);
    }

    /**
     * Resolve a service, applying attribute-based resolution when applicable.
     *
     * @param string $id The service/class identifier.
     * @param array<string, mixed> $args Named arguments passed to the constructor.
     * @return mixed The built service.
     */
    #[Override]
    public function get(string $id, array $args = []): mixed
    {
        if (class_exists($id) && $this->hasResolvableParameter($id)) {
            return AttributeBuilder::buildWithAttributes($this->root, $id);
        }

        return parent::get($id, $args);
    }

    /**
     * Whether a class has at least one constructor parameter tagged with a resolvable attribute.
     *
     * @param class-string $class The class to inspect.
     */
    private function hasResolvableParameter(string $class): bool
    {
        $ctor = (new ReflectionClass($class))->getConstructor();
        if ($ctor === null) {
            return false;
        }

        foreach ($ctor->getParameters() as $param) {
            foreach ($param->getAttributes() as $attribute) {
                if (is_subclass_of($attribute->getName(), ResolvableAttributeInterface::class)) {
                    return true;
                }
            }
        }

        return false;
    }
}
