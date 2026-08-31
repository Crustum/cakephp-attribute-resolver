<?php
declare(strict_types=1);

namespace TestApp\Attribute\Resolver\Container\Fixture;

class TestBuildableService
{
    /**
     * @param string $injected Value produced by `TestResolvableAttribute`.
     * @param \TestApp\Attribute\Resolver\Container\Fixture\TestBuildDependency $dependency Autowired dependency.
     */
    public function __construct(
        #[TestResolvableAttribute]
        public string $injected,
        public TestBuildDependency $dependency,
    ) {
    }
}
