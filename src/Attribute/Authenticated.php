<?php

declare(strict_types=1);

namespace Sirix\Mezzio\Authentication\Attribute;

use Attribute;
use Sirix\Mezzio\Authentication\Factory\ProfileMiddlewareFactory;
use Sirix\Mezzio\Authentication\Middleware\AuthenticateMiddleware;
use Sirix\Mezzio\Routing\Contracts\AggregatingRouteAttributeModifierInterface;
use Sirix\Mezzio\Routing\Contracts\MiddlewareSpecification;

#[Attribute(Attribute::TARGET_CLASS | Attribute::TARGET_METHOD)]
final readonly class Authenticated implements AggregatingRouteAttributeModifierInterface
{
    /**
     * Shared with #[GuestOnly]: a route may authenticate in exactly one way, so a different value
     * under this key (another profile, or a guest-only route) fails route extraction.
     */
    public const string AUTHENTICATE_KEY = 'sirix.authentication.authenticate';

    public function __construct(public ?string $profile = null) {}

    public function getMiddleware(): array
    {
        return [];
    }

    public function getDefaults(): array
    {
        return [];
    }

    public function mergeDefaults(array $defaults): array
    {
        return $defaults;
    }

    public function getUniqueMiddleware(): array
    {
        if (null === $this->profile) {
            return [
                self::AUTHENTICATE_KEY => AuthenticateMiddleware::class,
            ];
        }

        return [
            self::AUTHENTICATE_KEY => new MiddlewareSpecification(
                AuthenticateMiddleware::class,
                ProfileMiddlewareFactory::class,
                [
                    'profile' => $this->profile,
                ],
            ),
        ];
    }
}
