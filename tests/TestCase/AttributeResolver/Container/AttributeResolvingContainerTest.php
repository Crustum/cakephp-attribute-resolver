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

use Cake\AttributeResolver\Container\AttributeResolvingContainer;
use Cake\Core\Container;
use Cake\TestSuite\TestCase;
use TestApp\Attribute\Resolver\Container\Fixture\TestBuildableService;
use TestApp\Attribute\Resolver\Container\Fixture\TestBuildDependency;

class AttributeResolvingContainerTest extends TestCase
{
    public function testGetResolvesAttributeTaggedParameters(): void
    {
        $container = new Container();
        $container->delegate(new AttributeResolvingContainer($container, true));
        $container->add(TestBuildDependency::class);

        $service = $container->get(TestBuildableService::class);

        $this->assertInstanceOf(TestBuildableService::class, $service);
        $this->assertSame('resolved-value', $service->injected);
        $this->assertInstanceOf(TestBuildDependency::class, $service->dependency);
    }

    public function testGetFallsBackToAutowiringForPlainClasses(): void
    {
        $container = new Container();
        $container->delegate(new AttributeResolvingContainer($container, true));

        $service = $container->get(TestBuildDependency::class);

        $this->assertInstanceOf(TestBuildDependency::class, $service);
    }

    public function testGetReturnsRegisteredServiceForPlainClass(): void
    {
        $container = new Container();
        $container->delegate(new AttributeResolvingContainer($container, true));
        $container->addShared(TestBuildDependency::class);

        $this->assertInstanceOf(TestBuildDependency::class, $container->get(TestBuildDependency::class));
    }
}
