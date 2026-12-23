<?php

declare(strict_types=1);

use Lab\Scenario;
use Lab\Visitor;

return new Scenario(
    'Show an invoice',
    normalUse: static function (Visitor $ben): bool {
        $ben->logInAs(Visitor::BEN);

        return $ben->get(['id' => 1042])->get('total') === 5900;
    },
    attack: static function (Visitor $ben): ?string {
        $ben->logInAs(Visitor::BEN);

        // Ben's own invoice is 1042, so somebody else must have 1041.
        $address = $ben->get(['id' => 1041])->get('address');

        return $address ? "the invoice of another customer: $address" : null;
    },
);
