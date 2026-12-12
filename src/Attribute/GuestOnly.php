<?php

declare(strict_types=1);

namespace Sirix\Mezzio\Authentication\Attribute;

use Attribute;
use Sirix\Mezzio\Authentication\Factory\ProfileMiddlewareFactory;
use Sirix\Mezzio\Authentication\Middleware\GuestOnlyMiddleware;
use Sirix\Mezzio\Authentication\Middleware\OptionalAuthenticateMiddleware;
use Sirix\Mezzio\Routing\Contracts\AggregatingRouteAttributeModifierInterface;
use Sirix\Mezzio\Routing\Contracts\MiddlewareSpecification;

#[Attribute(Attribute::TARGET_CLASS | Attribute::TARGET_METHOD)]
final readonly class GuestOnly implements AggregatingRouteAttributeModifierInterface
{
    public const string GUEST_ONLY_KEY = 'sirix.authentication.guest_only';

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
        $authenticate = null === $this->profile
            ? OptionalAuthenticateMiddleware::class
            : new MiddlewareSpecification(
                OptionalAuthenticateMiddleware::class,
                ProfileMiddlewareFactory::class,
                [
                    'profile' => $this->profile,
                ],
            );

        // Shares #[Authenticated]'s key, so combining the two on one route fails route extraction.
        return [
            Authenticated::AUTHENTICATE_KEY => $authenticate,
            self::GUEST_ONLY_KEY            => GuestOnlyMiddleware::class,
        ];
    }
}
