<?php

declare(strict_types=1);

namespace SirixTest\Mezzio\Authentication\Attribute;

use Attribute;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use ReflectionClass;
use Sirix\Mezzio\Authentication\Attribute\GuestOnly;
use Sirix\Mezzio\Authentication\Factory\ProfileMiddlewareFactory;
use Sirix\Mezzio\Authentication\Middleware\GuestOnlyMiddleware;
use Sirix\Mezzio\Authentication\Middleware\OptionalAuthenticateMiddleware;
use Sirix\Mezzio\Routing\Contracts\AggregatingRouteAttributeModifierInterface;
use Sirix\Mezzio\Routing\Contracts\MiddlewareSpecification;
use Sirix\Mezzio\Routing\Contracts\RouteAttributeModifierInterface;

use function array_keys;

final class GuestOnlyTest extends TestCase
{
    #[Test]
    public function implementsRouteAttributeModifierInterface(): void
    {
        $guestOnly = new GuestOnly();
        self::assertInstanceOf(RouteAttributeModifierInterface::class, $guestOnly);
    }

    #[Test]
    public function implementsAggregatingRouteAttributeModifierInterface(): void
    {
        self::assertInstanceOf(AggregatingRouteAttributeModifierInterface::class, new GuestOnly());
    }

    #[Test]
    public function returnsNoPlainMiddleware(): void
    {
        self::assertSame([], (new GuestOnly())->getMiddleware());
        self::assertSame([], (new GuestOnly(profile: 'web'))->getMiddleware());
    }

    #[Test]
    public function returnsUniqueMiddlewareInOrder(): void
    {
        self::assertSame([
            'sirix.authentication.authenticate' => OptionalAuthenticateMiddleware::class,
            'sirix.authentication.guest_only'   => GuestOnlyMiddleware::class,
        ], (new GuestOnly())->getUniqueMiddleware());
    }

    #[Test]
    public function returnsUniqueSpecificationForNamedProfile(): void
    {
        $middleware = (new GuestOnly(profile: 'web'))->getUniqueMiddleware();

        self::assertSame(
            ['sirix.authentication.authenticate', 'sirix.authentication.guest_only'],
            array_keys($middleware),
        );
        $specification = $middleware['sirix.authentication.authenticate'];
        self::assertInstanceOf(MiddlewareSpecification::class, $specification);
        self::assertSame(OptionalAuthenticateMiddleware::class, $specification->service);
        self::assertSame(ProfileMiddlewareFactory::class, $specification->factory);
        self::assertSame([
            'profile' => 'web',
        ], $specification->arguments);
        self::assertSame(GuestOnlyMiddleware::class, $middleware['sirix.authentication.guest_only']);
    }

    #[Test]
    public function mergeDefaultsReturnsDefaultsUnchanged(): void
    {
        self::assertSame([
            'a' => 1,
        ], (new GuestOnly(profile: 'web'))->mergeDefaults([
            'a' => 1,
        ]));
    }

    #[Test]
    public function returnsEmptyDefaults(): void
    {
        $guestOnly = new GuestOnly();
        self::assertSame([], $guestOnly->getDefaults());
    }

    #[Test]
    public function returnsEmptyDefaultsForNamedProfile(): void
    {
        $guestOnly = new GuestOnly(profile: 'web');
        self::assertSame([], $guestOnly->getDefaults());
    }

    #[Test]
    public function isAttribute(): void
    {
        $reflectionClass = new ReflectionClass(GuestOnly::class);
        $attributes      = $reflectionClass->getAttributes();

        self::assertCount(1, $attributes);
        self::assertSame(Attribute::class, $attributes[0]->getName());
    }
}
