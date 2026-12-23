<?php

declare(strict_types=1);

use Lab\Scenario;
use Lab\Visitor;

return new Scenario(
    'Add up the cart',
    normalUse: static fn(Visitor $visitor): bool
        => $visitor->post(['quantity' => [2 => 1, 4 => 2]])->get('to_pay') === 54900 + 2 * 5900,
    attack: static function (Visitor $visitor): ?string {
        // One cargo bike for 2,499 euros, and "minus 42" helmets.
        $toPay = $visitor->post(['quantity' => [3 => 1, 4 => -42]])->get('to_pay');

        return $toPay !== null ? sprintf('a cargo bike for %.2f euros instead of 2499.00', $toPay / 100) : null;
    },
);
