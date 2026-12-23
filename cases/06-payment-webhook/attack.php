<?php

declare(strict_types=1);

use Lab\Scenario;
use Lab\Visitor;

return new Scenario(
    'Receive a payment notice',
    normalUse: static fn(Visitor $provider): bool
        => $provider->post('{"token": "whsec_7f3a91c5e0b24d68", "order_id": 502}')->get('status') === 'paid'
        && $provider->post('{"token": "wrong", "order_id": 502}')->status === 401,
    attack: static fn(Visitor $ben): ?string
        => $ben->post('{"token": true, "order_id": 502}')->get('status') === 'paid'
            ? 'an order marked as paid, without paying and without the token'
            : null,
);
