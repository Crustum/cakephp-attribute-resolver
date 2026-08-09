<?php
declare(strict_types=1);

namespace TestApp\Attribute\Resolver\Fixture;

use TestApp\Attribute\Resolver\TestRoute;

#[TestRoute('/test')]
class TestController
{
    protected bool $flag;

    #[TestRoute('/public')]
    public function publicMethod(): void
    {
    }

    #[TestRoute('/protected')]
    protected function protectedMethod(): void
    {
        $this->privateMethod();
    }

    #[TestRoute('/private')]
    private function privateMethod(): void
    {
        $this->flag = false;
    }

    #[TestRoute('/static')]
    public static function staticMethod(): void
    {
    }
}
