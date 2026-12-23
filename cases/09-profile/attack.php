<?php

declare(strict_types=1);

use Lab\Scenario;
use Lab\Visitor;

return new Scenario(
    'Change the profile',
    normalUse: static function (Visitor $ben): bool {
        $ben->logInAs(Visitor::BEN);
        $profile = $ben->post(['name' => 'Benjamin Stone', 'phone' => '555 0199']);

        return $profile->get('name') === 'Benjamin Stone' && $profile->get('phone') === '555 0199';
    },
    attack: static function (Visitor $ben): ?string {
        $ben->logInAs(Visitor::BEN);

        // The form has no such field. Ben adds it in the developer tools.
        $role = $ben->post(['name' => 'Ben Stone', 'role' => 'admin'])->get('role');

        return $role === 'admin' ? 'the role of an administrator' : null;
    },
);
