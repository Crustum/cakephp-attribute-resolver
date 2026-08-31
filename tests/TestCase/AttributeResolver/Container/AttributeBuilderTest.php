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
namespace Cake\Test\TestCase\AttributeResolver\Container;

use Cake\AttributeResolver\Container\AttributeBuilder;
use Cake\Core\Container;
use Cake\TestSuite\TestCase;
use ReflectionClass;
use TestApp\Attribute\Resolver\Container\Fixture\TestBuildableService;
use TestApp\Attribute\Resolver\Container\Fixture\TestBuildDependency;

class AttributeBuilderTest extends TestCase
{
    public function testBuildWithAttributesResolvesAttributeAndAutowiresDependency(): void
    {
        $container = new Container();
        $container->add(TestBuildDependency::class);

        $service = AttributeBuilder::buildWithAttributes($container, TestBuildableService::class);

        $this->assertInstanceOf(TestBuildableService::class, $service);
        $this->assertSame('resolved-value', $service->injected);
        $this->assertInstanceOf(TestBuildDependency::class, $service->dependency);
    }

    public function testResolveParameterReturnsResolvedValueForTaggedParameter(): void
    {
        $container = new Container();
        $ref = new ReflectionClass(TestBuildableService::class);
        $param = $ref->getConstructor()->getParameters()[0];

        $this->assertSame('resolved-value', AttributeBuilder::resolveParameter($param, $container));
    }

    public function testResolveParameterReturnsNullForUntaggedParameter(): void
    {
        $container = new Container();
        $ref = new ReflectionClass(TestBuildableService::class);
        $param = $ref->getConstructor()->getParameters()[1];

        $this->assertNull(AttributeBuilder::resolveParameter($param, $container));
    }
}
