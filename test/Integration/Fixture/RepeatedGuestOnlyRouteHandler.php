<?php

declare(strict_types=1);

namespace SirixTest\Mezzio\Authentication\Integration\Fixture;

use LogicException;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Sirix\Mezzio\Authentication\Attribute\GuestOnly;
use Sirix\Mezzio\Routing\Attributes\Attribute\Get;

#[GuestOnly(profile: 'web')]
final class RepeatedGuestOnlyRouteHandler
{
    #[Get('/integration/repeated-guest', name: 'integration.repeated_guest')]
    #[GuestOnly(profile: 'web')]
    public function show(ServerRequestInterface $request): ResponseInterface
    {
        throw new LogicException('Not dispatched in tests: ' . $request->getMethod());
    }
}
