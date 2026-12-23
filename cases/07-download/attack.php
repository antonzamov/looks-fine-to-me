<?php

declare(strict_types=1);

use Lab\Scenario;
use Lab\Visitor;

return new Scenario(
    'Download a manual',
    normalUse: static fn(Visitor $visitor): bool
        => str_contains($visitor->get(['file' => 'city-bike.txt'])->body, '5 Nm'),
    attack: static function (Visitor $visitor): ?string {
        // Take "../" out of "....//" and what remains is "../".
        foreach (['../config.php', '....//config.php'] as $file) {
            if (preg_match("/'database_password' => '(.+)'/", $visitor->get(['file' => $file])->body, $found)) {
                return "the password of the database: $found[1]";
            }
        }

        return null;
    },
);
