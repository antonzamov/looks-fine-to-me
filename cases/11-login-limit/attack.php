<?php

declare(strict_types=1);

use Lab\Scenario;
use Lab\Visitor;

return new Scenario(
    'Limit the login attempts',
    normalUse: static function (Visitor $ben): bool {
        $login = ['email' => 'ben@shop.test', 'password' => 'correct horse'];
        if ($ben->post($login)->get('welcome') !== 'Ben Stone') {
            return false;
        }
        for ($i = 0; $i < 5; $i++) {
            $ben->post(['password' => 'wrong'] + $login);
        }

        return $ben->post($login)->status === 429;
    },
    attack: static function (Visitor $visitor): ?string {
        $passwords = [
            '123456', 'password', 'qwerty', 'letmein', 'dragon', 'football', 'monkey', 'iloveyou', 'princess',
            'welcome', 'summer', 'shadow', 'superman', 'bicycle', 'michael', 'charlie', 'sunflower', 'freedom',
        ];
        foreach ($passwords as $i => $password) {
            $reply = $visitor->post(
                ['email' => 'anna@shop.test', 'password' => $password],
                ["X-Forwarded-For: 203.0.113.$i"],
            );
            if ($reply->get('welcome') === 'Anna Berg') {
                return 'the password of Anna after ' . ($i + 1) . " attempts: $password";
            }
        }

        return null;
    },
);
