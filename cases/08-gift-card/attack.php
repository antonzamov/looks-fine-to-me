<?php

declare(strict_types=1);

use Lab\Response;
use Lab\Scenario;
use Lab\Visitor;

return new Scenario(
    'Pay with a gift card',
    normalUse: static fn(Visitor $ben): bool
        => is_int($ben->post(['code' => 'GIFT-50'])->get('order'))
        && $ben->post(['code' => 'GIFT-50'])->status === 402,
    attack: static function (Visitor $ben): ?string {
        $replies = $ben->postAtOnce(['code' => 'GIFT-50'], 2);
        $orders = count(array_unique(array_filter(array_map(static fn(Response $reply) => $reply->get('order'), $replies))));

        return $orders > 1 ? "$orders orders for 50 euros each, paid with one card of 50 euros" : null;
    },
);
