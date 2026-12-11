<?php

namespace Laragear\MetaTesting\Auth;

use Illuminate\Contracts\Auth\Access\Gate;
use Illuminate\Support\Collection;
use PHPUnit\Framework\Assert as PHPUnit;

trait InteractsWithAuthorization
{
    /**
     * Assert that the authenticated user is authorized for a given ability.
     */
    public function assertCan(iterable|string $ability, mixed $parameters = []): void
    {
        PHPUnit::assertThat(
            $this->app->make(Gate::class)->check($ability, $parameters),
            PHPUnit::isTrue(),
            "The '{$this->abilityName($ability)}' ability is not authorized."
        );
    }

    /**
     * Assert that the authenticated user is not authorized for a given ability.
     */
    public function assertCannot(iterable|string $ability, mixed $parameters = []): void
    {
        PHPUnit::assertThat(
            $this->app->make(Gate::class)->check($ability, $parameters),
            PHPUnit::isFalse(),
            "The '{$this->abilityName($ability)}' ability is authorized."
        );
    }

    /**
     * Assert that the authenticated user is not authorized for a given ability.
     */
    public function assertCant(iterable|string $ability, mixed $parameters = []): void
    {
        $this->assertCannot($ability, $parameters);
    }

    /**
     * Assert that the given user is authorized for a given ability.
     */
    public function assertUserCan(mixed $user, iterable|string $ability, mixed $parameters = []): void
    {
        PHPUnit::assertThat(
            $this->app->make(Gate::class)->forUser($user)->check($ability, $parameters),
            PHPUnit::isTrue(),
            "The '{$this->abilityName($ability)}' ability is not authorized."
        );
    }

    /**
     * Assert that the given user is not authorized for a given ability.
     */
    public function assertUserCannot(mixed $user, iterable|string $ability, mixed $parameters = []): void
    {
        PHPUnit::assertThat(
            $this->app->make(Gate::class)->forUser($user)->check($ability, $parameters),
            PHPUnit::isFalse(),
            "The '{$this->abilityName($ability)}' ability is authorized."
        );
    }

    /**
     * Assert that the given user is not authorized for a given ability.
     */
    public function assertUserCant(mixed $user, iterable|string $ability, mixed $parameters = []): void
    {
        $this->assertUserCannot($user, $ability, $parameters);
    }

    /**
     * Return the ability, or abilities, as a string for the failure message.
     */
    protected function abilityName(iterable|string $ability): string
    {
        return Collection::make($ability)->implode(', ');
    }
}
