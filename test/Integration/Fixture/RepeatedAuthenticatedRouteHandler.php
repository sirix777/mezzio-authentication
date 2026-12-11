<?php

declare(strict_types=1);

namespace SirixTest\Mezzio\Authentication\Integration\Fixture;

use LogicException;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Sirix\Mezzio\Authentication\Attribute\Authenticated;
use Sirix\Mezzio\Routing\Attributes\Attribute\Get;

#[Authenticated(profile: 'web')]
final class RepeatedAuthenticatedRouteHandler
{
    #[Get('/integration/repeated-authenticated', name: 'integration.repeated_authenticated')]
    #[Authenticated(profile: 'web')]
    public function show(ServerRequestInterface $request): ResponseInterface
    {
        throw new LogicException('Not dispatched in tests: ' . $request->getMethod());
    }
}
