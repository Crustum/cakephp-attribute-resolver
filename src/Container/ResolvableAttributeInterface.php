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
use ReflectionParameter;

/**
 * Contract for attributes that resolve a constructor parameter into a dependency.
 *
 * This is the container counterpart of
 * `Cake\Controller\ParameterAttributeInterface`: when the container builds a service
 * via {@see AttributeBuilder::buildWithAttributes()}, any constructor parameter
 * tagged with an attribute implementing this interface receives the value returned
 * by `resolve()` instead of being pulled from the container by type.
 */
interface ResolvableAttributeInterface
{
    /**
     * Build the dependency described by this attribute.
     *
     * @param \ReflectionParameter $parameter The parameter the attribute is attached to.
     * @param \Cake\Core\ContainerInterface $container The application container.
     * @return mixed The resolved dependency.
     */
    public static function resolve(ReflectionParameter $parameter, ContainerInterface $container): mixed;
}
