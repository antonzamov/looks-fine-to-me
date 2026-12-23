<?php

declare(strict_types=1);

use Lab\Scenario;
use Lab\Visitor;

return new Scenario(
    'Send a password reset link',
    normalUse: static function (Visitor $ben): bool {
        $ben->post(['email' => 'ben@shop.test'], ['Host: shop.test']);

        return str_contains($ben->mailTo('ben@shop.test'), 'https://shop.test/reset?token=');
    },
    attack: static function (Visitor $ben): ?string {
        $ben->post(['email' => 'anna@shop.test'], ['Host: evil.example']);

        // Anna gets a genuine mail from the shop. When she clicks, her token
        // arrives at the server of the attacker.
        return str_contains($ben->mailTo('anna@shop.test'), 'https://evil.example/reset?token=')
            ? 'a mail from the shop to Anna, with her token in a link to evil.example'
            : null;
    },
);
