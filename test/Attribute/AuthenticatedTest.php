<?php

declare(strict_types=1);

namespace SirixTest\Mezzio\Authentication\Attribute;

use Attribute;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use ReflectionClass;
use Sirix\Mezzio\Authentication\Attribute\Authenticated;
use Sirix\Mezzio\Authentication\Factory\ProfileMiddlewareFactory;
use Sirix\Mezzio\Authentication\Middleware\AuthenticateMiddleware;
use Sirix\Mezzio\Routing\Contracts\AggregatingRouteAttributeModifierInterface;
use Sirix\Mezzio\Routing\Contracts\MiddlewareSpecification;
use Sirix\Mezzio\Routing\Contracts\RouteAttributeModifierInterface;

use function array_keys;

final class AuthenticatedTest extends TestCase
{
    #[Test]
    public function implementsRouteAttributeModifierInterface(): void
    {
        $authenticated = new Authenticated();
        self::assertInstanceOf(RouteAttributeModifierInterface::class, $authenticated);
    }

    #[Test]
    public function implementsAggregatingRouteAttributeModifierInterface(): void
    {
        self::assertInstanceOf(AggregatingRouteAttributeModifierInterface::class, new Authenticated());
    }

    #[Test]
    public function returnsNoPlainMiddleware(): void
    {
        self::assertSame([], (new Authenticated())->getMiddleware());
        self::assertSame([], (new Authenticated(profile: 'api'))->getMiddleware());
    }

    #[Test]
    public function returnsUniqueAuthenticateMiddleware(): void
    {
        self::assertSame(
            [
                'sirix.authentication.authenticate' => AuthenticateMiddleware::class,
            ],
            (new Authenticated())->getUniqueMiddleware(),
        );
    }

    #[Test]
    public function returnsUniqueMiddlewareSpecificationForNamedProfile(): void
    {
        $middleware = (new Authenticated(profile: 'api'))->getUniqueMiddleware();

        self::assertSame(['sirix.authentication.authenticate'], array_keys($middleware));
        $specification = $middleware['sirix.authentication.authenticate'];
        self::assertInstanceOf(MiddlewareSpecification::class, $specification);
        self::assertSame(AuthenticateMiddleware::class, $specification->service);
        self::assertSame(ProfileMiddlewareFactory::class, $specification->factory);
        self::assertSame([
            'profile' => 'api',
        ], $specification->arguments);
    }

    #[Test]
    public function mergeDefaultsReturnsDefaultsUnchanged(): void
    {
        self::assertSame([
            'a' => 1,
        ], (new Authenticated(profile: 'api'))->mergeDefaults([
            'a' => 1,
        ]));
    }

    #[Test]
    public function returnsEmptyDefaults(): void
    {
        $authenticated = new Authenticated();
        self::assertSame([], $authenticated->getDefaults());
    }

    #[Test]
    public function returnsEmptyDefaultsForNamedProfile(): void
    {
        $authenticated = new Authenticated(profile: 'api');
        self::assertSame([], $authenticated->getDefaults());
    }

    #[Test]
    public function isAttribute(): void
    {
        $reflectionClass = new ReflectionClass(Authenticated::class);
        $attributes      = $reflectionClass->getAttributes();

        self::assertCount(1, $attributes);
        self::assertSame(Attribute::class, $attributes[0]->getName());
    }
}
